<?php

namespace App\Services\Logistics;

use App\Models\OrganizationModule;
use App\Models\User;

class LogisticsAccess
{
    public function enabled(): bool
    {
        return (bool) config('senvios.features.logistics', false);
    }

    public function organizationEnabled(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        // Super admins bypass organization-level gating.
        if ($user->hasRole('super_admin')) {
            return true;
        }

        $organization = $user->company;
        if (! $organization) {
            return false;
        }

        return OrganizationModule::query()
            ->where('organization', $organization)
            ->where('module', 'logistics')
            ->where('enabled', true)
            ->exists();
    }

    public function canAccess(?User $user): bool
    {
        if (! $this->enabled() || ! $user) {
            return false;
        }

        if (! $this->organizationEnabled($user)) {
            return false;
        }

        return $user->hasPermissionTo(LogisticsPermissions::ACCESS) || $user->hasRole('super_admin');
    }

    public function organizations(): array
    {
        return \App\Models\User::query()
            ->whereNotNull('company')
            ->distinct()
            ->orderBy('company')
            ->pluck('company')
            ->filter()
            ->values()
            ->all();
    }
}
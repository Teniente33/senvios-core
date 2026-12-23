<?php

namespace App\Services\Skins;

use App\Models\OrganizationSkin;
use App\Models\User;

/**
 * Resuelve el skin visual activo sin alterar rutas, permisos ni lógica de negocio.
 *
 * Prioridad:
 *  1. Feature Flag apagado => siempre "classic".
 *  2. Preferencia explícita del usuario (users.skin).
 *  3. Skin de la organización del usuario (users.company => organization_skins.skin).
 *  4. "classic" por defecto.
 */
class SkinService
{
    public const CLASSIC = 'classic';

    public const BUSINESS = 'business';

    public const CORPORATIVO = 'corporativo';

    public function enabled(): bool
    {
        return (bool) config('senvios.features.business_skin', false);
    }

    /** @return array<string, string> */
    public function skins(): array
    {
        return [
            self::CLASSIC => 'Senvios Classic',
            self::BUSINESS => 'Senvios Business',
            self::CORPORATIVO => 'Senvios Corporativo',
        ];
    }

    public function resolve(?User $user): string
    {
        if (! $this->enabled() || ! $user) {
            return self::CLASSIC;
        }

        if (in_array($user->skin, [self::CLASSIC, self::BUSINESS, self::CORPORATIVO], true)) {
            return $user->skin;
        }

        $organization = trim((string) $user->company);
        if ($organization !== '') {
            $organizationSkin = OrganizationSkin::query()
                ->where('organization', $organization)
                ->value('skin');

            if (in_array($organizationSkin, [self::CLASSIC, self::BUSINESS, self::CORPORATIVO], true)) {
                return $organizationSkin;
            }
        }

        return self::CLASSIC;
    }

    /**
     * Guarda la preferencia del usuario. Null o "inherit" borra la preferencia
     * para heredar el skin de su organización.
     */
    public function setUserPreference(User $user, ?string $preference): void
    {
        $skin = in_array($preference, [self::CLASSIC, self::BUSINESS, self::CORPORATIVO], true) ? $preference : null;

        $user->forceFill(['skin' => $skin])->save();
    }

    public function organizationSkin(string $organization): ?string
    {
        return OrganizationSkin::query()
            ->where('organization', $organization)
            ->value('skin');
    }

    public function setOrganizationSkin(string $organization, string $skin): OrganizationSkin
    {
        return OrganizationSkin::updateOrCreate(
            ['organization' => $organization],
            ['skin' => in_array($skin, [self::CLASSIC, self::BUSINESS, self::CORPORATIVO], true) ? $skin : self::CLASSIC]
        );
    }

    /** @return array<int, string> */
    public function organizations(): array
    {
        return User::query()
            ->whereNotNull('company')
            ->where('company', '!=', '')
            ->distinct()
            ->orderBy('company')
            ->pluck('company')
            ->merge(OrganizationSkin::query()->orderBy('organization')->pluck('organization'))
            ->unique()
            ->values()
            ->all();
    }
}

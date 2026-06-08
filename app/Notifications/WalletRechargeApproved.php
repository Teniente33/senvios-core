<?php

namespace App\Notifications;

use App\Models\WalletRecharge;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WalletRechargeApproved extends Notification
{
    use Queueable;

    public function __construct(
        public WalletRecharge $recharge
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'wallet_recharge_approved',
            'title' => 'Recarga aprobada',
            'message' => 'Tu recarga por $' . number_format($this->recharge->amount, 2) . ' fue aprobada.',
            'recharge_id' => $this->recharge->id,
            'recharge_number' => $this->recharge->recharge_number,
            'amount' => $this->recharge->amount,
            'status' => $this->recharge->status,
            'url' => route('wallet.recharges.index'),
        ];
    }
}

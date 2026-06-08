<?php

namespace App\Notifications;

use App\Models\WalletRecharge;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WalletRechargeRequested extends Notification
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
            'type' => 'wallet_recharge_requested',
            'title' => 'Nueva solicitud de recarga',
            'message' => 'Se recibió una solicitud de recarga por $' . number_format($this->recharge->amount, 2),
            'recharge_id' => $this->recharge->id,
            'recharge_number' => $this->recharge->recharge_number,
            'amount' => $this->recharge->amount,
            'status' => $this->recharge->status,
            'url' => route('admin.finance.recharges.show', $this->recharge),
        ];
    }
}

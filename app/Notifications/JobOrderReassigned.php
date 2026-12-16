<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class JobOrderReassigned extends Notification
{
    public function __construct(public int $jobOrderId) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array{job_order_id: int} */
    public function toArray(object $notifiable): array
    {
        return ['job_order_id' => $this->jobOrderId];
    }
}

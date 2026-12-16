<?php

namespace App\View\Components;

use App\Models\JobOrder;
use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        $codes = [];
        $user = auth()->user();
        if ($user?->isMechanic() && session()->has('reassignment_notices')) {
            $notices = $user->unreadNotifications()->whereKey(session()->pull('reassignment_notices'))->get();
            $codes = JobOrder::whereKey($notices->pluck('data.job_order_id'))
                ->where('created_by', $user->id)
                ->whereHas('assignments')
                ->whereDoesntHave('assignments.staff', fn ($staff) => $staff->where('user_id', $user->id))
                ->get()->pluck('code')->all();
            $notices->markAsRead();
        }

        return view('layouts.app', ['reassignedCodes' => $codes]);
    }
}

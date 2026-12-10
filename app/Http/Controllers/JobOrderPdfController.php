<?php

namespace App\Http\Controllers;

use App\Models\JobOrder;
use Barryvdh\DomPDF\Facade\Pdf;

class JobOrderPdfController extends Controller
{
    public function show(JobOrder $jobOrder)
    {
        $jobOrder->load([
            'customer',
            'vehicle',
            'services',
            'creator',
            'assignments.staff.user',
            'approvals.approvedBy',
        ]);

        return Pdf::loadView('pdf.job-order', compact('jobOrder'))
            ->setPaper('a4', 'portrait')
            ->stream('JobOrder-' . $jobOrder->code . '.pdf'); // ->download(...) to force a download
    }
}
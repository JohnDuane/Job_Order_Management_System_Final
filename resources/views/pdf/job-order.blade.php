<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Job Order {{ $code ?? '' }}</title>

@php
    /*
    |--------------------------------------------------------------------------
    | Data prep (keeps the markup below clean)
    |--------------------------------------------------------------------------
    */

    // Logo as base64 so DOMPDF never needs remote/file access
    $logoPath = public_path('images/logobsa.png');
    $logo = file_exists($logoPath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : null;

    $customer = $jobOrder->customer;
    $vehicle  = $jobOrder->vehicle;

    $code = $jobOrder->code
        ?? 'JO-' . str_pad($jobOrder->job_order_id, 6, '0', STR_PAD_LEFT);

    $customerName = trim(
        ($customer->first_name ?? '') . ' ' .
        ($customer->middle_name ? $customer->middle_name . ' ' : '') .
        ($customer->last_name ?? '')
    );

    $vehicleName = trim(($vehicle->make ?? '') . ' ' . ($vehicle->model ?? ''));

    $dateIssued = $jobOrder->date_issued
        ? \Carbon\Carbon::parse($jobOrder->date_issued)->format('M d, Y')
        : '—';

    $dateNeeded = $jobOrder->expected_empl_date
        ? \Carbon\Carbon::parse($jobOrder->expected_empl_date)->format('M d, Y')
        : '—';

    $status = str_replace('_', ' ', ucwords($jobOrder->status ?? ''));

    $mechanics = $jobOrder->assignments
        ->map(fn ($a) => $a->staff?->user?->name)
        ->filter()
        ->unique()
        ->join(', ');

    $preparedBy = $jobOrder->creator?->name;

    $approvedBy = $jobOrder->approvals
        ->where('status', 'approved')
        ->sortByDesc('id')
        ->first()?->approvedBy?->name;

    $services = $jobOrder->services;
    $minRows  = 7; // empty ruled rows are added until the table has at least this many

    // Section title: red dash + label (table-based so DOMPDF renders it reliably)
    $section = fn (string $title) =>
        '<table class="s"><tr>'
        . '<td style="width:30px;vertical-align:middle;"><div class="dash"></div></td>'
        . '<td style="vertical-align:middle;">' . e($title) . '</td>'
        . '</tr></table>';
@endphp

<style>
    /* A4 with no page margin; bottom margin is reserved for the fixed footer */
    @page { margin: 0 0 66px 0; }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        padding: 0;
        font-family: 'DejaVu Sans', sans-serif; /* has the peso sign (₱) */
        font-size: 9.5px;
        color: #0b0f19;
    }

    table { border-collapse: collapse; width: 100%; }

    /* ---------- header ---------- */
    .header { background: #070b14; width: 100%; }
    .header td { vertical-align: middle; }
    .logo-tile {
        width: 56px; height: 56px;
        background: #ffffff;
        border-radius: 8px;
        text-align: center;
    }
    .logo-tile img { width: 46px; height: 45px; margin-top: 5px; }
    .brand-name { font-size: 17px; font-weight: bold; color: #ffffff; }
    .brand-sub  { font-size: 8px; color: #9aa3b2; margin-top: 3px; }
    .doc-label  { font-size: 7.5px; letter-spacing: 3px; color: #9aa3b2; }
    .doc-title  { font-size: 21px; font-weight: bold; letter-spacing: 1px; color: #ffffff; }
    .jo-badge {
        background: #dc2626; color: #ffffff;
        font-size: 10px; font-weight: bold;
        padding: 4px 12px;
        border-radius: 5px;
    }

    /* ---------- content ---------- */
    .content { padding: 0 48px; }

    .s { width: auto; margin: 16px 0 6px 0; font-size: 9px; font-weight: bold; letter-spacing: 1.5px; }
    .dash { width: 22px; height: 2px; background: #dc2626; }

    .f td {
        border: 1px solid #d9dce2;
        padding: 6px 8px;
        vertical-align: top;
    }
    .l {
        display: block;
        font-size: 7px; font-weight: bold;
        text-transform: uppercase; letter-spacing: 1.2px;
        color: #dc2626;
        margin-bottom: 4px;
    }
    .v { font-size: 10px; font-weight: bold; color: #0b0f19; }

    .it th {
        background: #0b0f19; color: #ffffff;
        font-size: 8px; text-transform: uppercase; letter-spacing: 1px;
        text-align: left;
        padding: 8px;
        border: 1px solid #0b0f19;
    }
    .it td {
        border: 1px solid #d9dce2;
        padding: 6px 8px;
        height: 25px;
        vertical-align: middle;
    }
    .it tr { page-break-inside: avoid; }
    .svc-name { font-weight: bold; }
    .svc-desc { font-size: 8px; color: #6b7280; margin-top: 1px; }
    .c { text-align: center; }
    .r { text-align: right; }

    .total-label { background: #f3f4f6; font-weight: bold; text-align: right; }
    .total-value { background: #dc2626; color: #ffffff; font-weight: bold; text-align: right; border-color: #dc2626 !important; }

    /* ---------- signatures ---------- */
    .sig { margin-top: 38px; page-break-inside: avoid; }
    .sig td { text-align: center; vertical-align: bottom; }
    .sig .name { height: 16px; font-size: 9px; font-weight: bold; }
    .sig .line {
        border-top: 1px solid #0b0f19;
        padding-top: 4px;
        font-size: 8px; color: #444444;
    }

    /* ---------- footer (repeats on every page, sits in the bottom margin) ---------- */
    .footer { position: fixed; left: 0; right: 0; bottom: -66px; height: 66px; }
    .footer .red { height: 3px; background: #dc2626; }
    .footer table { background: #070b14; }
    .footer td { padding: 14px 48px; font-size: 8px; color: #ffffff; }
    .footer .muted { color: #9aa3b2; }
</style>
</head>

<body>

{{-- ============================================================ --}}
{{-- FOOTER (fixed) --}}
{{-- ============================================================ --}}
<div class="footer">
    <div class="red"></div>
    <table>
        <tr>
            <td>
                <b>BSA Auto Repair Shop</b>
                <span class="muted"> · Prk 6, Ising, Carmen, Davao del Norte</span>
            </td>
            <td style="text-align:right;" class="muted">
                &copy; {{ date('Y') }} BSA Auto Repair Shop
            </td>
        </tr>
    </table>
</div>


{{-- ============================================================ --}}
{{-- HEADER (full-bleed black band) --}}
{{-- ============================================================ --}}
<table class="header">
    <tr>
        <td style="padding:24px 0 24px 48px; width:60%;">
            <table>
                <tr>
                    <td style="width:70px;">
                        <div class="logo-tile">
                            @if ($logo)
                                <img src="{{ $logo }}" alt="BSA">
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="brand-name">BSA Auto Repair</div>
                        <div class="brand-sub">Vehicle repair and maintenance</div>
                        <div class="brand-sub">Prk 6, Ising, Carmen, Davao del Norte</div>
                    </td>
                </tr>
            </table>
        </td>

        <td style="padding:24px 48px 24px 0; text-align:right;">
            <div class="doc-label">DOCUMENT</div>
            <div class="doc-title">JOB ORDER</div>
            <div style="margin-top:6px;">
                <span class="jo-badge">No. {{ $code }}</span>
            </div>
        </td>
    </tr>
</table>


<div class="content">

    {{-- ============================================================ --}}
    {{-- CUSTOMER & VEHICLE --}}
    {{-- ============================================================ --}}
    {!! $section('CUSTOMER & VEHICLE') !!}

    <table class="f">
        <tr>
            <td style="width:44%;">
                <span class="l">Customer Name</span>
                <div class="v">{{ $customerName ?: '—' }}</div>
            </td>
            <td>
                <span class="l">Job Order Date</span>
                <div class="v">{{ $dateIssued }}</div>
            </td>
            <td>
                <span class="l">Date Needed</span>
                <div class="v">{{ $dateNeeded }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <span class="l">Contact No.</span>
                <div class="v">{{ $customer->contact_number ?? '—' }}</div>
            </td>
            <td>
                <span class="l">Vehicle / Model</span>
                <div class="v">{{ $vehicleName ?: '—' }}</div>
            </td>
            <td>
                <span class="l">Plate No.</span>
                <div class="v">{{ $vehicle->plate_number ?? '—' }}</div>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <span class="l">Address</span>
                <div class="v">{{ $customer->address ?? '—' }}</div>
            </td>
        </tr>
    </table>


    {{-- ============================================================ --}}
    {{-- SERVICE REQUESTED --}}
    {{-- ============================================================ --}}
    {!! $section('SERVICE REQUESTED') !!}

    <table class="f">
        <tr>
            <td style="height:70px;">
                <span class="l">Job Description / Customer Concern</span>
                <div style="font-size:9.5px; line-height:1.5;">{!! nl2br(e($jobOrder->problem_description ?? '')) !!}</div>
            </td>
        </tr>
    </table>


    {{-- ============================================================ --}}
    {{-- SERVICES & LABOR --}}
    {{-- ============================================================ --}}
    {!! $section('SERVICES & LABOR') !!}

    <table class="it">
        <thead>
            <tr>
                <th style="width:30px;">No.</th>
                <th>Description</th>
                <th style="width:40px;" class="c">Qty</th>
                <th style="width:46px;" class="c">Unit</th>
                <th style="width:76px; text-align:right;">Unit Price</th>
                <th style="width:84px; text-align:right;">Amount</th>
            </tr>
        </thead>

        <tbody>
            {{-- Real services --}}
            @foreach ($services as $i => $service)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>
                        <div class="svc-name">{{ $service->service_name }}</div>
                        @if ($service->job_desc)
                            <div class="svc-desc">{{ $service->job_desc }}</div>
                        @endif
                    </td>
                    <td class="c">1</td>
                    <td class="c">svc</td>
                    <td class="r">&#8369;{{ number_format($service->price, 2) }}</td>
                    <td class="r">&#8369;{{ number_format($service->price, 2) }}</td>
                </tr>
            @endforeach

            {{-- Empty ruled rows so staff can hand-write extra parts/labor --}}
            @for ($i = $services->count(); $i < $minRows; $i++)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor

            <tr>
                <td colspan="5" class="total-label">TOTAL</td>
                <td class="total-value">&#8369;{{ number_format($jobOrder->total_cost, 2) }}</td>
            </tr>
        </tbody>
    </table>


    {{-- ============================================================ --}}
    {{-- ASSIGNMENT / STATUS / REMARKS --}}
    {{-- ============================================================ --}}
    <table class="f" style="margin-top:14px;">
        <tr>
            <td style="width:36%;">
                <span class="l">Assigned Mechanic</span>
                <div class="v">{{ $mechanics ?: 'Not assigned' }}</div>
            </td>
            <td style="width:20%;">
                <span class="l">Status</span>
                <div class="v">{{ $status ?: '—' }}</div>
            </td>
            <td>
                <span class="l">Remarks</span>
                <div style="font-size:9px;">{{ $jobOrder->remarks ?: '—' }}</div>
            </td>
        </tr>
    </table>


    {{-- ============================================================ --}}
    {{-- SIGNATURES --}}
    {{-- ============================================================ --}}
    <table class="sig">
        <tr>
            <td style="width:30%;">
                <div class="name">{{ $preparedBy }}</div>
                <div class="line">Prepared by</div>
            </td>
            <td style="width:5%;"></td>
            <td style="width:30%;">
                <div class="name">{{ $approvedBy }}</div>
                <div class="line">Approved by</div>
            </td>
            <td style="width:5%;"></td>
            <td style="width:30%;">
                <div class="name">&nbsp;</div>
                <div class="line">Customer Signature / Date</div>
            </td>
        </tr>
    </table>

</div>

</body>
</html>
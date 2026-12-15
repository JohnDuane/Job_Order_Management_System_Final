<?php

namespace App\Actions;

use App\Models\JobOrder;
use Illuminate\Database\Eloquent\Builder;

class BuildDashboardActivity
{
    /**
     * @param  Builder<JobOrder>  $orders
     * @return array<string, array{labels: list<string>, total: list<int>, completed: list<int>, pending: list<int>, revision: list<int>}>
     */
    public function handle(Builder $orders): array
    {
        $today = now()->toImmutable()->startOfDay();
        $firstMonth = $today->startOfMonth()->subMonths(5);
        $rows = (clone $orders)
            ->where('date_issued', '>=', $firstMonth->toDateString())
            ->where('date_issued', '<', $today->addDay()->toDateString())
            ->selectRaw('date_issued, status, count(*) as quantity')
            ->groupBy('date_issued', 'status')
            ->get();

        $periods = [
            'days' => [$today->subDays(6), 7, 'day', 'M j'],
            'weeks' => [$today->startOfWeek()->subWeeks(5), 6, 'week', 'M j'],
            'months' => [$firstMonth, 6, 'month', 'M Y'],
        ];

        $activity = [];
        foreach ($periods as $period => [$start, $length, $unit, $format]) {
            $buckets = [];
            for ($i = 0; $i < $length; $i++) {
                $date = $start->add($unit, $i);
                $buckets[$date->toDateString()] = [
                    'labels' => $date->format($format),
                    'total' => 0,
                    'completed' => 0,
                    'pending' => 0,
                    'revision' => 0,
                ];
            }

            foreach ($rows as $row) {
                $key = $row->date_issued->startOf($unit)->toDateString();
                if (! isset($buckets[$key])) {
                    continue;
                }

                $buckets[$key]['total'] += $row->quantity;
                $series = match ($row->status) {
                    'completed' => 'completed',
                    'pending_approval' => 'pending',
                    'rejected', 'needs_revision' => 'revision',
                    default => null,
                };

                if ($series !== null) {
                    $buckets[$key][$series] += $row->quantity;
                }
            }

            foreach (array_keys(reset($buckets)) as $column) {
                $activity[$period][$column] = array_column($buckets, $column);
            }
        }

        return $activity;
    }
}

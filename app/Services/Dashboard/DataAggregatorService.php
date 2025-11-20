<?php


namespace App\Services\Dashboard;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DataAggregatorService
{
    /**
     * Get comprehensive metrics for AI analysis
     */
    public function getMetricsForPeriod(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'period' => [
                'start' => $startDate->toDateString(),
                'end' => $endDate->toDateString(),
                'days' => $startDate->diffInDays($endDate) + 1,
            ],
            'bookings' => $this->getBookingMetrics($startDate, $endDate),
            'facilities' => $this->getFacilityMetrics($startDate, $endDate),
            'users' => $this->getUserMetrics($startDate, $endDate),
            'departments' => $this->getDepartmentMetrics($startDate, $endDate),
            'trends' => $this->getTrendMetrics($startDate, $endDate),
            'operational' => $this->getOperationalMetrics($startDate, $endDate),
        ];
    }

    protected function getBookingMetrics(Carbon $startDate, Carbon $endDate): array
    {
        $bookings = Booking::whereBetween('created_at', [$startDate, $endDate]);
        
        $total = $bookings->count();
        $previousPeriod = Booking::whereBetween(
            'created_at',
            [$startDate->copy()->subDays($startDate->diffInDays($endDate) + 1), $startDate->copy()->subDay()]
        )->count();
        
        $changePercent = $previousPeriod > 0 
            ? round((($total - $previousPeriod) / $previousPeriod) * 100, 1)
            : 0;

        return [
            'total' => $total,
            'by_status' => [
                'pending' => Booking::whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'pending')->count(),
                'approved' => Booking::whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'approved')->count(),
                'denied' => Booking::whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'denied')->count(),
                'cancelled' => Booking::whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'cancelled')->count(),
            ],
            'approval_rate' => $total > 0 
                ? round((Booking::whereBetween('created_at', [$startDate, $endDate])
                    ->where('status', 'approved')->count() / $total) * 100, 1)
                : 0,
            'conflicts' => Booking::whereBetween('created_at', [$startDate, $endDate])
                ->where('has_conflicts', true)->count(),
            'change_from_previous_period' => [
                'absolute' => $total - $previousPeriod,
                'percent' => $changePercent,
            ],
            'average_attendees' => round(
                Booking::whereBetween('created_at', [$startDate, $endDate])->avg('expected_attendees') ?? 0,
                0
            ),
            'overdue_requirements' => Booking::where('status', 'approved')
                ->where('event_date', '<', Carbon::now()->subDays(5))
                ->where(function($q) {
                    $q->whereNull('post_evaluation_path')
                      ->orWhereNull('accomplishment_report_path');
                })->count(),
        ];
    }

    protected function getFacilityMetrics(Carbon $startDate, Carbon $endDate): array
    {
        $facilities = Facility::withCount([
            'bookings as period_bookings_count' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                      ->where('status', 'approved');
            }
        ])->get();

        $topFacilities = $facilities->sortByDesc('period_bookings_count')
            ->take(5)
            ->map(fn($f) => [
                'id' => $f->id,
                'name' => $f->name,
                'bookings' => $f->period_bookings_count,
                'type' => $f->type,
                'capacity' => $f->capacity,
            ])->values();

        $underutilized = $facilities->filter(fn($f) => $f->period_bookings_count < 3)
            ->map(fn($f) => [
                'id' => $f->id,
                'name' => $f->name,
                'bookings' => $f->period_bookings_count,
            ])->values();

        // Calculate capacity utilization
        $totalCapacityDays = $facilities->sum(fn($f) => 
            $f->capacity * $startDate->diffInDays($endDate)
        );
        
        $totalAttendees = Booking::whereBetween('event_date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->sum('expected_attendees');

        return [
            'total_facilities' => $facilities->count(),
            'active_facilities' => Facility::where('is_active', true)->count(),
            'top_utilized' => $topFacilities,
            'underutilized' => $underutilized,
            'capacity_utilization_rate' => $totalCapacityDays > 0 
                ? round(($totalAttendees / $totalCapacityDays) * 100, 1)
                : 0,
            'near_capacity_events' => Booking::whereBetween('event_date', [$startDate, $endDate])
                ->where('status', 'approved')
                ->whereRaw('expected_attendees >= (SELECT capacity * 0.85 FROM facilities WHERE facilities.id = bookings.facility_id)')
                ->count(),
        ];
    }

    protected function getUserMetrics(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'new_users' => User::whereBetween('created_at', [$startDate, $endDate])->count(),
            'active_users' => User::whereHas('bookings', function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })->count(),
            'most_active' => User::withCount([
                'bookings as period_bookings_count' => function($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                }
            ])
            ->having('period_bookings_count', '>', 0)
            ->orderBy('period_bookings_count', 'desc')
            ->limit(5)
            ->get(['id', 'name', 'department', 'period_bookings_count'])
            ->map(fn($u) => [
                'name' => $u->name,
                'department' => $u->department,
                'bookings' => $u->period_bookings_count,
            ]),
        ];
    }

    protected function getDepartmentMetrics(Carbon $startDate, Carbon $endDate): array
    {
        $departmentStats = Booking::whereBetween('created_at', [$startDate, $endDate])
            ->select('department', DB::raw('COUNT(*) as total'), DB::raw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved'))
            ->groupBy('department')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        return [
            'top_departments' => $departmentStats->map(fn($d) => [
                'name' => $d->department,
                'total_bookings' => $d->total,
                'approved' => $d->approved,
                'approval_rate' => $d->total > 0 ? round(($d->approved / $d->total) * 100, 1) : 0,
            ])->toArray(),
        ];
    }

    protected function getTrendMetrics(Carbon $startDate, Carbon $endDate): array
    {
        // Daily booking counts
        $dailyBookings = Booking::whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        // Peak days
        $peakDay = $dailyBookings->sortDesc()->first();
        $averageDaily = $dailyBookings->avg();

        // Day of week analysis
        $dayOfWeekStats = Booking::whereBetween('event_date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->select(DB::raw('DAYNAME(event_date) as day'), DB::raw('COUNT(*) as count'))
            ->groupBy('day')
            ->pluck('count', 'day');

        return [
            'daily_average' => round($averageDaily, 1),
            'peak_day_bookings' => $peakDay,
            'busiest_day_of_week' => $dayOfWeekStats->sortDesc()->keys()->first(),
            'trend_direction' => $this->calculateTrendDirection($dailyBookings->values()->toArray()),
        ];
    }

    protected function getOperationalMetrics(Carbon $startDate, Carbon $endDate): array
    {
        $pendingBookings = Booking::where('status', 'pending')->get();
        $avgResponseTime = Booking::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('approved_at')
            ->get()
            ->avg(fn($b) => $b->created_at->diffInHours($b->approved_at));

        return [
            'pending_requests' => $pendingBookings->count(),
            'oldest_pending_days' => $pendingBookings->min(fn($b) => $b->created_at->diffInDays(now())),
            'average_response_time_hours' => round($avgResponseTime ?? 0, 1),
            'conflicts_resolved' => Booking::whereBetween('updated_at', [$startDate, $endDate])
                ->where('has_conflicts', true)
                ->where('status', 'approved')
                ->count(),
        ];
    }

    protected function calculateTrendDirection(array $values): string
    {
        if (count($values) < 2) return 'stable';
        
        $firstHalf = array_slice($values, 0, (int)(count($values) / 2));
        $secondHalf = array_slice($values, (int)(count($values) / 2));
        
        $avgFirst = array_sum($firstHalf) / count($firstHalf);
        $avgSecond = array_sum($secondHalf) / count($secondHalf);
        
        $change = (($avgSecond - $avgFirst) / $avgFirst) * 100;
        
        if ($change > 10) return 'increasing';
        if ($change < -10) return 'decreasing';
        return 'stable';
    }
}
<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Reusable date-interval filter for listings ("Today", "Last Week", ...).
 *
 * Intervals are rolling windows relative to "now":
 *  - today       => since midnight today
 *  - last_week   => the last 7 days
 *  - last_month  => the last 30 days
 *  - this_month  => since the first of the current month
 *  - all         => no filtering (default)
 */
class PeriodFilter
{
    /**
     * Selectable options in display order (key => label).
     *
     * @var array<string, string>
     */
    public const OPTIONS = [
        'all' => 'All time',
        'this_month' => 'This Month',
        'last_month' => 'Last Month',
        'last_week' => 'Last Week',
        'today' => 'Today',
    ];

    /**
     * Normalise an arbitrary input to a valid period key.
     */
    public static function normalize(?string $period): string
    {
        return array_key_exists($period, self::OPTIONS) ? $period : 'all';
    }

    /**
     * The human label for a period key.
     */
    public static function label(?string $period): string
    {
        return self::OPTIONS[self::normalize($period)];
    }

    /**
     * Apply the period constraint to a query on the given timestamp column.
     */
    public static function apply(Builder $query, ?string $period, string $column = 'created_at'): Builder
    {
        $start = self::startFor(self::normalize($period));

        return $start ? $query->where($column, '>=', $start) : $query;
    }

    /**
     * The window start for a period, or null for "all time".
     */
    protected static function startFor(string $period): ?Carbon
    {
        return match ($period) {
            'today' => Carbon::now()->startOfDay(),
            'last_week' => Carbon::now()->subWeek(),
            'last_month' => Carbon::now()->subMonth(),
            'this_month' => Carbon::now()->startOfMonth(),
            default => null,
        };
    }
}

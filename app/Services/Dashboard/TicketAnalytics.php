<?php

namespace App\Services\Dashboard;

use App\Enums\DashboardStatus;
use App\Enums\Priority;
use App\Enums\PriorityLevel;
use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Perhitungan analisis dashboard. Semua fungsi menerima baris tiket yang
 * sudah dinormalisasi agar mudah diuji tanpa database.
 */
class TicketAnalytics
{
    /**
     * @param  array<int, array<string, mixed>>  $tickets
     * @return array{total: int, open: int, completed: int, average_completion_hours: float|null}
     */
    public function summary(array $tickets): array
    {
        $completed = 0;

        foreach ($tickets as $ticket) {
            if ($this->status($ticket['status'] ?? null) === DashboardStatus::Selesai) {
                $completed++;
            }
        }

        return [
            'total' => count($tickets),
            'open' => count($tickets) - $completed,
            'completed' => $completed,
            'average_completion_hours' => $this->averageCompletionHours($tickets),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $tickets
     * @return array<int, array{type: ServiceType, value: string, label: string, color: string, count: int}>
     */
    public function byServiceType(array $tickets): array
    {
        $counts = [];

        foreach (ServiceType::cases() as $type) {
            $counts[$type->value] = 0;
        }

        foreach ($tickets as $ticket) {
            $type = $this->serviceType($ticket['service_type'] ?? null);
            $counts[$type->value]++;
        }

        return array_map(
            fn (ServiceType $type): array => [
                'type' => $type,
                'value' => $type->value,
                'label' => $type->label(),
                'color' => $type->color(),
                'count' => $counts[$type->value],
            ],
            ServiceType::cases()
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $tickets
     * @return array<int, array{issue: string, count: int}>
     */
    public function topIssues(array $tickets, int $limit = 5): array
    {
        $counts = [];

        foreach ($tickets as $ticket) {
            $issue = trim((string) ($ticket['issue'] ?? ''));

            if ($issue === '') {
                continue;
            }

            $counts[$issue] = ($counts[$issue] ?? 0) + 1;
        }

        arsort($counts);
        $counts = array_slice($counts, 0, max(0, $limit), true);

        $result = [];
        foreach ($counts as $issue => $count) {
            $result[] = ['issue' => (string) $issue, 'count' => $count];
        }

        return $result;
    }

    /**
     * @param  array<int, array<string, mixed>>  $tickets
     * @return array<int, array{key: string, label: string, count: int}>
     */
    public function monthlyTrend(array $tickets, CarbonInterface $anchor, int $months = 6): array
    {
        $anchor = CarbonImmutable::parse($anchor)->startOfMonth();
        $start = $anchor->subMonths(max(0, $months - 1));

        $buckets = [];
        for ($i = 0; $i < $months; $i++) {
            $month = $start->addMonths($i);
            $buckets[$month->format('Y-m')] = [
                'key' => $month->format('Y-m'),
                'label' => $month->format('M'),
                'count' => 0,
            ];
        }

        foreach ($tickets as $ticket) {
            $reportedAt = $this->date($ticket['reported_at'] ?? null);

            if ($reportedAt === null) {
                continue;
            }

            $key = $reportedAt->format('Y-m');

            if (array_key_exists($key, $buckets)) {
                $buckets[$key]['count']++;
            }
        }

        return array_values($buckets);
    }

    /**
     * Rata-rata jam dari laporan sampai selesai. Hanya tiket berstatus
     * Selesai yang punya waktu selesai yang dihitung.
     *
     * @param  array<int, array<string, mixed>>  $tickets
     */
    public function averageCompletionHours(array $tickets): ?float
    {
        $totalSeconds = 0;
        $count = 0;

        foreach ($tickets as $ticket) {
            if ($this->status($ticket['status'] ?? null) !== DashboardStatus::Selesai) {
                continue;
            }

            $reportedAt = $this->date($ticket['reported_at'] ?? null);
            $completedAt = $this->date($ticket['completed_at'] ?? null);

            if ($reportedAt === null || $completedAt === null) {
                continue;
            }

            $seconds = $completedAt->getTimestamp() - $reportedAt->getTimestamp();

            if ($seconds < 0) {
                continue;
            }

            $totalSeconds += $seconds;
            $count++;
        }

        return $count === 0 ? null : round($totalSeconds / $count / 3600, 1);
    }

    public function status(mixed $status): ?DashboardStatus
    {
        if ($status instanceof DashboardStatus) {
            return $status;
        }

        if ($status instanceof TicketStatus) {
            return DashboardStatus::fromTicketStatus($status);
        }

        if (is_string($status)) {
            return DashboardStatus::tryFrom($status)
                ?? DashboardStatus::fromTicketStatus($status);
        }

        return null;
    }

    public function serviceType(mixed $type): ServiceType
    {
        if ($type instanceof ServiceType) {
            return $type;
        }

        if (is_string($type)) {
            return ServiceType::tryFrom($type)
                ?? ServiceType::fromCategory($type);
        }

        return ServiceType::Layanan;
    }

    public function level(mixed $level): PriorityLevel
    {
        if ($level instanceof PriorityLevel) {
            return $level;
        }

        if ($level instanceof Priority) {
            return PriorityLevel::fromPriority($level);
        }

        if (is_string($level)) {
            return PriorityLevel::tryFrom($level)
                ?? PriorityLevel::fromPriority($level);
        }

        return PriorityLevel::Medium;
    }

    private function date(mixed $value): ?CarbonImmutable
    {
        if ($value instanceof CarbonInterface) {
            return CarbonImmutable::instance($value);
        }

        if (is_string($value) && trim($value) !== '') {
            return CarbonImmutable::parse($value);
        }

        return null;
    }
}

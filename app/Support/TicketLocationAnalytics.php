<?php

namespace App\Support;

/**
 * Analitik lokasi tiket (murni, tanpa query DB).
 */
class TicketLocationAnalytics
{
    /**
     * @param  iterable<int, mixed>  $tickets
     * @return array<int, array{key: string, lat: float, lng: float, count: int, lokasiTeks: string|null, topJenis: string|null, ticketIds: array<int, int|string>}>
     */
    public static function titikLokasi(iterable $tickets, int $presisi = 3): array
    {
        $groups = [];

        foreach ($tickets as $ticket) {
            $lat = self::value($ticket, 'lat');
            $lng = self::value($ticket, 'lng');

            if (! is_numeric($lat) || ! is_numeric($lng)) {
                continue;
            }

            $lat = (float) $lat;
            $lng = (float) $lng;
            $key = round($lat, $presisi).':'.round($lng, $presisi);

            if (! isset($groups[$key])) {
                $groups[$key] = [
                    'key' => $key,
                    'lat_sum' => 0.0,
                    'lng_sum' => 0.0,
                    'count' => 0,
                    'lokasi' => [],
                    'jenis' => [],
                    'ticketIds' => [],
                ];
            }

            $groups[$key]['lat_sum'] += $lat;
            $groups[$key]['lng_sum'] += $lng;
            $groups[$key]['count']++;

            $lokasi = self::value($ticket, 'lokasi', self::value($ticket, 'location'));
            if (is_string($lokasi) && trim($lokasi) !== '' && trim($lokasi) !== '—') {
                $lokasi = trim($lokasi);
                $groups[$key]['lokasi'][$lokasi] = ($groups[$key]['lokasi'][$lokasi] ?? 0) + 1;
            }

            $jenis = self::value($ticket, 'topJenis', self::value($ticket, 'service_label', self::value($ticket, 'jenis')));
            if (is_string($jenis) && trim($jenis) !== '') {
                $jenis = trim($jenis);
                $groups[$key]['jenis'][$jenis] = ($groups[$key]['jenis'][$jenis] ?? 0) + 1;
            }

            $id = self::value($ticket, 'id', self::value($ticket, 'ticket_id'));
            if ($id !== null && $id !== '') {
                $groups[$key]['ticketIds'][] = $id;
            }
        }

        $result = [];
        foreach ($groups as $group) {
            $count = $group['count'];
            $result[] = [
                'key' => $group['key'],
                'lat' => $count > 0 ? $group['lat_sum'] / $count : 0.0,
                'lng' => $count > 0 ? $group['lng_sum'] / $count : 0.0,
                'count' => $count,
                'lokasiTeks' => self::mostFrequent($group['lokasi']),
                'topJenis' => self::mostFrequent($group['jenis']),
                'ticketIds' => array_values($group['ticketIds']),
            ];
        }

        usort($result, function (array $a, array $b): int {
            $byCount = $b['count'] <=> $a['count'];
            if ($byCount !== 0) {
                return $byCount;
            }

            return $a['key'] <=> $b['key'];
        });

        return $result;
    }

    /**
     * @param  iterable<int, mixed>  $tickets
     */
    public static function jumlahTanpaKoordinat(iterable $tickets): int
    {
        $count = 0;

        foreach ($tickets as $ticket) {
            $lat = self::value($ticket, 'lat');
            $lng = self::value($ticket, 'lng');

            if (! is_numeric($lat) || ! is_numeric($lng)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @param  array<string, int>  $counts
     */
    private static function mostFrequent(array $counts): ?string
    {
        if ($counts === []) {
            return null;
        }

        arsort($counts);

        return array_key_first($counts);
    }

    private static function value(mixed $item, string $key, mixed $default = null): mixed
    {
        if (is_array($item)) {
            if (array_key_exists($key, $item) && $item[$key] !== null && $item[$key] !== '') {
                return $item[$key];
            }

            return $default;
        }

        if (is_object($item)) {
            if ((isset($item->{$key}) || property_exists($item, $key)) && $item->{$key} !== null && $item->{$key} !== '') {
                return $item->{$key};
            }

            if (method_exists($item, 'getAttribute')) {
                $value = $item->getAttribute($key);
                if ($value !== null && $value !== '') {
                    return $value;
                }
            }
        }

        return $default;
    }
}

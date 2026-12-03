<?php

namespace App\Enums;

/**
 * Lima jenis layanan yang dipakai dashboard.
 *
 * Kategori lama dipetakan tanpa mengubah data kategori di database.
 */
enum ServiceType: string
{
    case PerangkatKeras = 'perangkat_keras';
    case Aplikasi = 'aplikasi';
    case Pembayaran = 'pembayaran';
    case Jaringan = 'jaringan';
    case Layanan = 'layanan';

    public function label(): string
    {
        return match ($this) {
            self::PerangkatKeras => 'Perangkat keras',
            self::Aplikasi => 'Aplikasi',
            self::Pembayaran => 'Pembayaran',
            self::Jaringan => 'Jaringan',
            self::Layanan => 'Layanan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PerangkatKeras => '#38BDF8',
            self::Aplikasi => '#818CF8',
            self::Pembayaran => '#34D399',
            self::Jaringan => '#FBBF24',
            self::Layanan => '#A78BFA',
        };
    }

    /** @return array<int, string> */
    public function categoryNames(): array
    {
        return match ($this) {
            self::PerangkatKeras => ['Perangkat keras'],
            self::Aplikasi => ['Aplikasi kiosk', 'MDM'],
            self::Pembayaran => ['Transaksi'],
            self::Jaringan => ['Jaringan dan M2M'],
            self::Layanan => ['Listrik', 'Penggunaan / non-teknis', 'Permintaan layanan'],
        };
    }

    public static function fromCategory(?string $categoryName): self
    {
        $categoryName = trim((string) $categoryName);

        return match (true) {
            $categoryName === 'Perangkat keras' => self::PerangkatKeras,
            in_array($categoryName, ['Aplikasi kiosk', 'MDM'], true) => self::Aplikasi,
            $categoryName === 'Transaksi' => self::Pembayaran,
            $categoryName === 'Jaringan dan M2M' => self::Jaringan,
            default => self::Layanan,
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type): array => [$type->value => $type->label()])
            ->all();
    }

    /** @return array<int, string> */
    public static function allCategoryNames(): array
    {
        return collect(self::cases())
            ->flatMap(fn (self $type): array => $type->categoryNames())
            ->all();
    }
}

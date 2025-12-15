<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Room;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    // Mengatur agar widget ini refresh otomatis tiap 15 detik (biar live)
    protected static ?string $pollingInterval = '15s';
    protected function getColumns(): int
{
    return 3; // Memaksa layout selalu 3 kolom agar rapi
}

    protected function getStats(): array
    {
        // 1. Hitung Pemasukan Bulan Ini
        $pemasukan = Payment::where('status', 'verified')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount_paid');

        // 2. Hitung Data Kamar
        $kamarKosong = Room::where('status', 'available')->count();
        $totalKamar = Room::count();
        $kamarTerisi = $totalKamar - $kamarKosong;

        // 3. Hitung Tagihan Nunggak
        $tagihanNunggak = Invoice::where('status', 'unpaid')->count();

        return [
            // KARTU 1: Pemasukan (Dengan Grafik Naik)
            Stat::make('Pemasukan Bulan Ini', 'Rp ' . number_format($pemasukan, 0, ',', '.'))
                ->description('Total uang masuk terverifikasi')
                ->descriptionIcon('heroicon-m-arrow-trending-up') // Ikon panah naik
                ->color('success') // Warna Hijau
                ->chart([7, 3, 10, 5, 15, 8, 20]), // Grafik hiasan (dummy data)

            // KARTU 2: Tingkat Hunian (Warna berubah sesuai sisa kamar)
            Stat::make('Okupansi Kamar', $kamarTerisi . ' / ' . $totalKamar . ' Terisi')
                ->description($kamarKosong . ' kamar masih kosong')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color($kamarKosong < 3 ? 'warning' : 'primary') // Kuning jika sisa sedikit, Biru jika aman
                ->chart([$totalKamar-5, $totalKamar-2, $totalKamar-3, $kamarTerisi]),

            // KARTU 3: Tagihan Pending (Merah jika ada tunggakan)
            Stat::make('Tagihan Belum Lunas', $tagihanNunggak . ' Invoice')
                ->description($tagihanNunggak > 0 ? 'Perlu ditagih segera!' : 'Aman, semua lunas')
                ->descriptionIcon($tagihanNunggak > 0 ? 'heroicon-m-exclamation-circle' : 'heroicon-m-check-circle')
                ->color($tagihanNunggak > 0 ? 'danger' : 'success') // Merah jika ada, Hijau jika 0
                ->chart([2, 5, 3, $tagihanNunggak]),
        ];
    }
}

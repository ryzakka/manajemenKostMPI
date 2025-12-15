<?php

namespace App\Filament\Portal\Widgets;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Tenant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TenantStatsOverview extends BaseWidget
{
    // Refresh data setiap 15 detik
    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        // 1. Ambil Data Tenant milik User yang login
        $user = Auth::user();
        $tenant = Tenant::where('user_id', $user->id)->first();

        // Jika user ini belum di-link ke data tenant oleh admin, tampilkan kosong
        if (!$tenant) {
            return [
                Stat::make('Status Akun', 'Belum Terhubung')
                    ->description('Hubungi Admin untuk aktivasi')
                    ->color('gray'),
            ];
        }

        // 2. Hitung Tagihan Belum Lunas (Unpaid)
        $tagihanUnpaid = Invoice::where('tenant_id', $tenant->id)
            ->where('status', 'unpaid')
            ->sum('amount');

        // 3. Cek Sisa Kontrak
        $kontrakAktif = Contract::where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->orderBy('end_date', 'desc')
            ->first();
            
        $sisaHari = 0;
        $keteranganKontrak = 'Tidak ada kontrak aktif';
        $warnaKontrak = 'gray';

        if ($kontrakAktif) {
            $endDate = Carbon::parse($kontrakAktif->end_date);
            $sisaHari = now()->diffInDays($endDate, false); // false agar bisa minus (lewat)
            
            if ($sisaHari > 30) {
                $keteranganKontrak = 'Kontrak Aman';
                $warnaKontrak = 'success'; // Hijau/Teal
            } elseif ($sisaHari > 0) {
                $keteranganKontrak = 'Segera Habis';
                $warnaKontrak = 'warning';
            } else {
                $keteranganKontrak = 'Sudah Berakhir';
                $warnaKontrak = 'danger';
            }
        }

        // 4. Hitung Total yang Sudah Dibayar (Verified)
        // Kita cari Invoice milik tenant ini, lalu cari Payment-nya
        $totalBayar = Payment::whereHas('invoice', function ($query) use ($tenant) {
            $query->where('tenant_id', $tenant->id);
        })->where('status', 'verified')->sum('amount_paid');


        return [
            // KARTU 1: TAGIHAN (Paling Penting)
            Stat::make('Tagihan Anda', 'Rp ' . number_format($tagihanUnpaid, 0, ',', '.'))
                ->description($tagihanUnpaid > 0 ? 'Segera lakukan pembayaran' : 'Tidak ada tagihan pending')
                ->descriptionIcon($tagihanUnpaid > 0 ? 'heroicon-m-exclamation-circle' : 'heroicon-m-check-badge')
                ->color($tagihanUnpaid > 0 ? 'danger' : 'success')
                ->chart($tagihanUnpaid > 0 ? [10, 5, 2, 10] : [1, 5, 10, 20]),

            // KARTU 2: SISA KONTRAK
            Stat::make('Sisa Sewa', $kontrakAktif ? (int)$sisaHari . ' Hari Lagi' : '-')
                ->description($keteranganKontrak)
                ->descriptionIcon('heroicon-m-clock')
                ->color($warnaKontrak)
                ->chart([10, 9, 8, 7, 6, 5]),

            // KARTU 3: TOTAL PENGELUARAN
            Stat::make('Total Pengeluaran', 'Rp ' . number_format($totalBayar, 0, ',', '.'))
                ->description('Riwayat pembayaran valid')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary') // Warna Cyan (sesuai tema portal)
                ->chart([3, 5, 8, 12, 15, 20]),
        ];
    }
}
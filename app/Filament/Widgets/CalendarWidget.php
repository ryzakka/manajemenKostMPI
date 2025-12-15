<?php

namespace App\Filament\Widgets;

use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;
use App\Models\Invoice;
use App\Models\Contract;

class CalendarWidget extends FullCalendarWidget
{
    // Mengambil data event untuk ditampilkan di kalender
    public function fetchEvents(array $fetchInfo): array
    {
        $events = [];

        // 1. Tampilkan Tagihan Jatuh Tempo (Warna Merah)
        $invoices = Invoice::where('status', 'unpaid')
            ->whereBetween('due_date', [$fetchInfo['start'], $fetchInfo['end']])
            ->get();

        foreach ($invoices as $inv) {
            $events[] = [
                'id'    => 'inv-' . $inv->id,
                'title' => 'Bayar: ' . $inv->tenant->name,
                'start' => $inv->due_date,
                'color' => '#ef4444', // Merah
                'url'   => '/admin/invoices/' . $inv->id . '/edit', // Klik lari ke edit
            ];
        }

        // 2. Tampilkan Kontrak Habis (Warna Biru)
        $contracts = Contract::where('status', 'active')
            ->whereBetween('end_date', [$fetchInfo['start'], $fetchInfo['end']])
            ->get();

        foreach ($contracts as $con) {
            $events[] = [
                'id'    => 'con-' . $con->id,
                'title' => 'Kontrak Habis: ' . $con->tenant->name,
                'start' => $con->end_date,
                'color' => '#3b82f6', // Biru
            ];
        }

        return $events;
    }
}

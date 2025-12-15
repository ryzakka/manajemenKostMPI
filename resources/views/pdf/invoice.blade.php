<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .details { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .total { font-weight: bold; text-align: right; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KOST DHIMAS JAYA</h2>
        <p>Jl. Contoh No. 123, Kota Coding</p>
    </div>

    <div class="details">
        <strong>Tagihan Untuk:</strong> {{ $invoice->tenant->name }} <br>
        <strong>No. Invoice:</strong> {{ $invoice->invoice_number }} <br>
        <strong>Tgl Jatuh Tempo:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Biaya Sewa / Tagihan Bulan Ini</td>
                <td>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        <h3>Total: Rp {{ number_format($invoice->amount, 0, ',', '.') }}</h3>
        <p>Status: {{ strtoupper($invoice->status) }}</p>
    </div>
</body>
</html>

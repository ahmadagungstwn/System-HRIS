<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Salary Slip</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .slip-container { max-width: 700px; margin: auto; border: 1px solid #000; padding: 30px; }
        .title { text-align: center; margin-bottom: 30px; }
        .info, .summary { margin-bottom: 20px; }
        .info label, .summary label { font-weight: bold; display: inline-block; width: 150px; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #666; }
        .text-right { text-align: right; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="slip-container">
    <div class="title">
        <h2>Slip Gaji</h2>
        <p>{{ \Carbon\Carbon::parse($payroll->pay_date)->translatedFormat('F Y') }}</p>
    </div>

    <div class="info">
        <p><label>Nama Karyawan:</label> {{ $payroll->employee->fullname ?? '-' }}</p>
        <p><label>Tanggal Gajian:</label> {{ \Carbon\Carbon::parse($payroll->pay_date)->format('d M Y') }}</p>
    </div>

    <div class="summary">
        <p><label>Gaji Pokok:</label> Rp {{ number_format($payroll->salary, 0, ',', '.') }}</p>
        <p><label>Bonus:</label> Rp {{ number_format($payroll->bonuses, 0, ',', '.') }}</p>
        <p><label>Potongan:</label> Rp {{ number_format($payroll->deductions, 0, ',', '.') }}</p>
        <hr>
        <p><label>Gaji Bersih:</label> <strong>Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</strong></p>
    </div>

    <div class="footer">
        <p>Slip ini dicetak secara otomatis oleh sistem.</p>
    </div>
</div>

<div class="no-print text-right" style="margin-top: 20px;">
    <button onclick="window.print()">🖨 Cetak</button>
</div>

</body>
</html>

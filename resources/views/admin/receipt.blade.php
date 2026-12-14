<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi {{ $booking->booking_code }} - Mini GOR Syafea</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            padding: 30px;
            color: #0f172a;
            max-width: 520px;
            margin: auto;
            background: #ffffff;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #0d9488;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .brand {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: #0a1128;
            margin: 0;
        }
        .desc {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
            line-height: 1.4;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            background: #f0fdfa;
            color: #0f766e;
            border: 1px solid #99f6e4;
            border-radius: 999px;
            font-size: 10px;
            font-weight: bold;
            margin-top: 10px;
            letter-spacing: 1px;
        }
        .details {
            margin: 18px 0;
        }
        .row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin: 8px 0;
            gap: 12px;
        }
        .label {
            color: #64748b;
            font-weight: 500;
        }
        .value {
            font-weight: bold;
            color: #0f172a;
            text-align: right;
        }
        .total-box {
            border-top: 2px dashed #0d9488;
            border-bottom: 2px dashed #0d9488;
            padding: 14px 0;
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 900;
            color: #0d9488;
        }
        .sign {
            margin-top: 24px;
            text-align: right;
            font-size: 12px;
        }
        .sign-name {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 45px;
        }
        .footer {
            text-align: center;
            margin-top: 28px;
            font-size: 11px;
            color: #94a3b8;
            line-height: 1.5;
        }
        .no-print {
            margin-top: 20px;
            text-align: center;
        }
        .btn-print {
            padding: 10px 18px;
            background: #0d9488;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
        }
        @media print {
            body { padding: 10px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="brand">MINI GOR SYAFEA</h1>
        <p class="desc">Sistem Informasi Pencatatan Penyewaan Lapangan<br>Panel Administrasi &amp; Pengelola Lapangan</p>
        <span class="badge">NOTA RESMI TRANSAKSI (SALINAN ADMIN)</span>
    </div>

    <div class="details">
        <div class="row"><span class="label">No. Transaksi</span><span class="value">{{ $booking->booking_code }}</span></div>
        <div class="row"><span class="label">Tanggal Booking</span><span class="value">{{ $booking->created_at ? $booking->created_at->format('d-m-Y') : $booking->formatted_date }}</span></div>
        <div class="row"><span class="label">Nama Penyewa</span><span class="value">{{ $booking->full_name }}</span></div>
        <div class="row"><span class="label">No. WhatsApp</span><span class="value">{{ $booking->phone_number }}</span></div>
        <div class="row"><span class="label">Kategori Akun</span><span class="value">{{ $booking->user_type }}</span></div>
        <div class="row"><span class="label">Jadwal Sewa</span><span class="value">{{ $booking->schedule }}</span></div>
        <div class="row"><span class="label">Metode Pembayaran</span><span class="value">{{ strtoupper($booking->payment_method) }}</span></div>
        <div class="row"><span class="label">Status Verifikasi</span><span class="value" style="color:#0f766e;">{{ $booking->status }}</span></div>
        <div class="row"><span class="label">Admin Verifikator</span><span class="value" style="color:#2563eb;">{{ $booking->verified_by ?? $printingAdmin }}</span></div>
        <div class="row"><span class="label">Admin Pencetak</span><span class="value">{{ $printingAdmin }} (Admin Pengelola)</span></div>
    </div>

    <div class="total-box">
        <span>TOTAL PEMBAYARAN</span>
        <span>{{ $booking->formatted_price }}</span>
    </div>

    <div class="sign">
        <div>Admin yang Bertanggung Jawab,</div>
        <div class="sign-name">{{ $booking->verified_by ?? $printingAdmin }}</div>
        <div style="font-size: 10px; color: #94a3b8;">Admin Pengelola Mini GOR Syafea</div>
    </div>

    <div class="footer">
        <p>Dokumen ini adalah bukti transaksi resmi sah yang dicetak dari Sistem Mini GOR Syafea.</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="no-print">
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>

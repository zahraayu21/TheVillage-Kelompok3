<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - The Village</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .success-container {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border-radius: 16px;
            padding: 40px 32px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .success-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #e8f7ed;
            color: #28a745;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #222;
        }

        .description {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .order-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            text-align: left;
            margin-bottom: 28px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-label {
            color: #777;
        }

        .info-value {
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .status {
            color: #28a745;
        }

        .button {
            display: block;
            width: 100%;
            padding: 13px;
            background: #f58220;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
            margin-bottom: 12px;
        }

        .button:hover {
            background: #df6e12;
        }

        .button-outline {
            display: block;
            width: 100%;
            padding: 12px;
            background: #fff;
            color: #e87524;
            border: 1px solid #e87524;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .button-outline:hover {
            background: #fff7f0;
        }

        @media (max-width: 480px) {
            .success-container {
                padding: 30px 20px;
            }

            h1 {
                font-size: 21px;
            }

            .info-row {
                flex-direction: column;
                gap: 4px;
            }

            .info-value {
                text-align: left;
            }
        }
    </style>
</head>

<body>

    <main class="success-container">

        <div class="success-icon">✓</div>

        <h1>Pembayaran Berhasil!</h1>

        <p class="description">
            Terima kasih telah melakukan pemesanan tiket The Village.
            Pembayaran kamu telah berhasil dikonfirmasi.
            E-Tiket kamu sudah tersedia dan dapat dilihat melalui tombol di bawah.
        </p>

        <div class="order-info">

            <div class="info-row">
                <span class="info-label">Kode Transaksi</span>
                <span class="info-value">
                    {{ $pesanan->kode_transaksi }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Nama Pemesan</span>
                <span class="info-value">
                    {{ $pesanan->nama_pemesan }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Tanggal Kunjungan</span>
                <span class="info-value">
                    {{ \Carbon\Carbon::parse($pesanan->tanggal_kunjungan)->format('d M Y') }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Total Pembayaran</span>
                <span class="info-value">
                    Rp{{ number_format($pesanan->total_pembayaran, 0, ',', '.') }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value status">Berhasil</span>
            </div>

        </div>

        <a
            href="{{ route('pesanan.e-tiket', $pesanan->pesanan_id) }}"
            class="button"
        >
            Lihat E-Ticket
        </a>

        <a href="{{ route('home') }}" class="button-outline">
            Kembali ke Beranda
        </a>

    </main>

</body>
</html>
```
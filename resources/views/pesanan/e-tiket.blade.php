<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-Tiket - The Village</title>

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
            background: #f8f8f8;
            color: #333;
            padding: 40px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #e87524;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .order-info {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .order-info h3 {
            color: #e87524;
            margin-bottom: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            font-size: 14px;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .ticket {
            background: white;
            border-radius: 14px;
            margin-bottom: 22px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border: 1px solid #eee;
        }

        .ticket-header {
            background: #e87524;
            color: white;
            padding: 15px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .ticket-header h3 {
            font-size: 16px;
        }

        .ticket-header span {
            font-size: 12px;
        }

        .ticket-body {
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .ticket-details {
            flex: 1;
            min-width: 0;
        }

        .ticket-details p {
            font-size: 13px;
            color: #777;
            margin-bottom: 5px;
        }

        .ticket-details h4 {
            font-size: 15px;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .qr-section {
            text-align: center;
            min-width: 170px;
        }

        .qr-image {
            width: 150px;
            height: 150px;
            margin: auto;
            border: 1px solid #eee;
            padding: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
        }

        .qr-image svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .qr-section p {
            font-size: 11px;
            color: #777;
            margin-top: 8px;
        }

        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            background: #e7f7ec;
            color: #218838;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-ticket {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 12px;
            color: #777;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            padding: 11px 22px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-family: inherit;
            text-align: center;
        }

        .btn-orange {
            background: #e87524;
            color: white;
        }

        .btn-outline {
            background: white;
            color: #e87524;
            border: 1px solid #e87524;
        }

        .btn:hover {
            opacity: 0.9;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .header h1 {
                font-size: 23px;
            }

            .ticket-body {
                flex-direction: column;
                align-items: stretch;
            }

            .qr-section {
                border-top: 1px dashed #ddd;
                padding-top: 20px;
            }

            .info-row {
                flex-direction: column;
                gap: 3px;
            }

            .info-row strong {
                text-align: left;
            }

            .actions {
                flex-direction: column;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .actions {
                display: none;
            }

            .ticket, .order-info {
                box-shadow: none;
                break-inside: avoid;
            }

            .ticket-header {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .status {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>E-Tiket The Village</h1>
        <p>
            Terima kasih telah melakukan pemesanan.
            Berikut E-Tiket kunjungan kamu.
        </p>
    </div>

    <!-- INFORMASI PESANAN -->
    <div class="order-info">

        <h3>Informasi Pesanan</h3>

        <div class="info-row">
            <span>Kode Transaksi</span>
            <strong>{{ $pesanan->kode_transaksi }}</strong>
        </div>

        <div class="info-row">
            <span>Nama Pemesan</span>
            <strong>{{ $pesanan->nama_pemesan }}</strong>
        </div>

        <div class="info-row">
            <span>Email Pemesan</span>
            <strong>{{ $pesanan->email_pemesan }}</strong>
        </div>

        <div class="info-row">
            <span>Nomor HP</span>
            <strong>{{ $pesanan->no_hp_pemesan }}</strong>
        </div>

        <div class="info-row">
            <span>Alamat</span>
            <strong>{{ $pesanan->alamat_pemesan }}</strong>
        </div>

        <div class="info-row">
            <span>Tanggal Kunjungan</span>
            <strong>
                {{ $pesanan->tanggal_kunjungan->translatedFormat('d F Y') }}
            </strong>
        </div>

        <div class="info-row">
            <span>Total Pembayaran</span>
            <strong>
                Rp {{ number_format($pesanan->total_pembayaran, 0, ',', '.') }}
            </strong>
        </div>

        <div class="info-row">
            <span>Status Pembayaran</span>
            <strong class="status">Berhasil</strong>
        </div>

    </div>

    <!-- DAFTAR E-TIKET -->
    @php
        $totalETiket = $pesanan->detailPesanans->sum(
            fn ($detail) => $detail->eTikets->count()
        );
    @endphp

    @if ($totalETiket > 0)

        @foreach ($pesanan->detailPesanans as $detail)

            @foreach ($detail->eTikets as $eticket)

                <div class="ticket">

                    <div class="ticket-header">
                        <h3>THE VILLAGE</h3>
                        <span>E-TIKET PENGUNJUNG</span>
                    </div>

                    <div class="ticket-body">

                        <div class="ticket-details">

                            <p>Kode E-Tiket</p>
                            <h4>{{ $eticket->kode_tiket }}</h4>

                            <p>Nama Pemilik</p>
                            <h4>{{ $eticket->nama_pemilik }}</h4>

                            <p>Jenis Tiket</p>
                            <h4>
                                {{ $detail->tiket->nama_tiket ?? '-' }}
                            </h4>

                            <p>Tanggal Berlaku</p>
                            <h4>
                                {{ $eticket->tanggal_berlaku->translatedFormat('d F Y') }}
                            </h4>

                            <p>Status Tiket</p>
                            <span class="status">
                                {{ str_replace('_', ' ', ucfirst($eticket->status_tiket)) }}
                            </span>

                        </div>

                        <!-- QR CODE -->
                        <div class="qr-section">

                            <div class="qr-image">
                                {!! $eticket->qr_svg !!}
                            </div>

                            <p>
                                Scan QR Code saat memasuki area wisata
                            </p>

                        </div>

                    </div>

                </div>

            @endforeach

        @endforeach

    @else

        <div class="empty-ticket">
            E-Ticket belum tersedia. Silakan periksa kembali beberapa saat lagi.
        </div>

    @endif

    <!-- TOMBOL AKSI -->
<div class="actions">

    <a
        href="{{ route('pesanan.e-tiket.download', $pesanan->pesanan_id) }}"
        class="btn btn-orange"
    >
        Unduh E-Tiket
    </a>

    <a href="{{ route('home') }}" class="btn btn-outline">
        Kembali ke Beranda
    </a>

</div>
</div>

</body>
</html>

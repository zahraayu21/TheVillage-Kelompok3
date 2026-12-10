<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Tiket The Village</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 11px;
        }

        .header {
            background-color: #e87524;
            color: white;
            padding: 16px;
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 5px;
            font-size: 21px;
        }

        .header p {
            margin: 0;
            font-size: 10px;
        }

        .section-title {
            color: #e87524;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .order-info {
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 6px;
            border-bottom: 1px solid #eee;
        }

        .info-table td:first-child {
            width: 35%;
            color: #777;
        }

        .ticket {
            border: 1px solid #ddd;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .ticket-header {
            background-color: #e87524;
            color: white;
            padding: 11px 14px;
        }

        .ticket-header table {
            width: 100%;
        }

        .ticket-header h3 {
            margin: 0;
            font-size: 14px;
        }

        .ticket-header span {
            font-size: 9px;
        }

        .ticket-body {
            padding: 15px;
            width: 100%;
        }

        .ticket-details {
            width: 68%;
            vertical-align: top;
        }

        .qr-section {
            width: 32%;
            text-align: center;
            vertical-align: middle;
        }

        .ticket-details p {
            color: #777;
            margin: 5px 0 3px;
            font-size: 9px;
        }

        .ticket-details h4 {
            margin: 0 0 9px;
            font-size: 12px;
        }

        .qr-image {
            width: 125px;
            height: 125px;
            margin: auto;
        }

        .qr-image svg {
            width: 125px;
            height: 125px;
        }

        .qr-section p {
            font-size: 8px;
            color: #777;
        }

        .status {
            color: #218838;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            color: #888;
            font-size: 9px;
            margin-top: 20px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>THE VILLAGE</h1>
        <p>E-TIKET KUNJUNGAN WISATA</p>
    </div>

    <h3 class="section-title">Informasi Pesanan</h3>

    <div class="order-info">
        <table class="info-table">
            <tr>
                <td>Kode Transaksi</td>
                <td><strong>{{ $pesanan->kode_transaksi }}</strong></td>
            </tr>
            <tr>
                <td>Nama Pemesan</td>
                <td>{{ $pesanan->nama_pemesan }}</td>
            </tr>
            <tr>
                <td>Email Pemesan</td>
                <td>{{ $pesanan->email_pemesan }}</td>
            </tr>
            <tr>
                <td>Nomor HP</td>
                <td>{{ $pesanan->no_hp_pemesan }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>{{ $pesanan->alamat_pemesan }}</td>
            </tr>
            <tr>
                <td>Tanggal Kunjungan</td>
                <td>{{ $pesanan->tanggal_kunjungan->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Total Pembayaran</td>
                <td>
                    Rp {{ number_format($pesanan->total_pembayaran, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Status Pembayaran</td>
                <td class="status">Berhasil</td>
            </tr>
        </table>
    </div>

    <h3 class="section-title">Daftar E-Tiket Pengunjung</h3>

    @foreach ($pesanan->detailPesanans as $detail)

        @foreach ($detail->eTikets as $eticket)

            <div class="ticket">

                <div class="ticket-header">
                    <table>
                        <tr>
                            <td><h3>THE VILLAGE</h3></td>
                            <td align="right">
                                <span>E-TIKET PENGUNJUNG</span>
                            </td>
                        </tr>
                    </table>
                </div>

                <table class="ticket-body">
                    <tr>
                        <td class="ticket-details">

                            <p>Kode E-Tiket</p>
                            <h4>{{ $eticket->kode_tiket }}</h4>

                            <p>Nama Pemilik</p>
                            <h4>{{ $eticket->nama_pemilik }}</h4>

                            <p>Jenis Tiket</p>
                            <h4>{{ $detail->tiket->nama_tiket ?? '-' }}</h4>

                            <p>Tanggal Berlaku</p>
                            <h4>
                                {{ $eticket->tanggal_berlaku->translatedFormat('d F Y') }}
                            </h4>

                            <p>Status Tiket</p>
                            <h4 class="status">
                                {{ str_replace('_', ' ', ucfirst($eticket->status_tiket)) }}
                            </h4>

                        </td>

                        <td class="qr-section">

                            <div class="qr-image">
                                {!! $eticket->qr_svg !!}
                            </div>

                            <p>Scan QR Code saat memasuki area wisata</p>

                        </td>
                    </tr>
                </table>

            </div>

        @endforeach

    @endforeach

    <div class="footer">
        Terima kasih telah berkunjung ke The Village.
        <br>
        Simpan E-Tiket ini dan tunjukkan QR Code saat memasuki area wisata.
    </div>

</body>
</html>

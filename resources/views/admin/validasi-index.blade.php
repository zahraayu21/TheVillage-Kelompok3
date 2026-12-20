@extends('layouts.admin')

@section('title', 'Validasi Tiket')
@section('topbar_title', 'Tiket')

@push('scripts-head')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endpush

@section('content')
    <h1 class="page-title">Validasi Tiket</h1>
    <p class="page-subtitle">Periksa dan validasi E-Tiket pengunjung sebelum memasuki area The Village Purwokerto.</p>

    <form method="GET" action="{{ route('admin.validasi.index') }}" class="filter-bar">
        <input type="text" name="search" class="search-input" value="{{ request('search') }}" placeholder="Cari ID tiket atau nama pengunjung">
        <select name="jenis" class="filter-select" onchange="this.form.submit()">
            <option value="">Jenis ▾</option>
            @foreach ($jenisTikets ?? [] as $jt)
                <option value="{{ $jt->tiket_id }}" {{ request('jenis') == $jt->tiket_id ? 'selected' : '' }}>{{ $jt->nama_tiket }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" class="filter-select" value="{{ request('tanggal') }}" onchange="this.form.submit()">
        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">Status tiket ▾</option>
            <option value="belum_digunakan" {{ request('status') === 'belum_digunakan' ? 'selected' : '' }}>Belum digunakan</option>
            <option value="sudah_digunakan" {{ request('status') === 'sudah_digunakan' ? 'selected' : '' }}>Sudah Digunakan</option>
            <option value="kedaluwarsa" {{ request('status') === 'kedaluwarsa' ? 'selected' : '' }}>Kedaluwarsa</option>
        </select>
    </form>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID Tiket</th>
                    <th>ID Transaksi</th>
                    <th>Jenis</th>
                    <th>Berlaku</th>
                    <th>Pemesan</th>
                    <th>Status Tiket</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if ($tickets->isEmpty())
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 32px;">Tidak ada E-Tiket yang sesuai pencarian.</td>
                    </tr>
                @else
                    @foreach ($tickets as $ticket)
                        <tr>
                            <td><strong>{{ $ticket->kode_tiket }}</strong></td>
                            <td style="color: var(--text-muted);">{{ $ticket->detailPesanan->pesanan->kode_transaksi ?? '-' }}</td>
                            <td>{{ $ticket->detailPesanan->tiket->nama_tiket ?? 'Tiket Masuk' }}</td>
                            <td>{{ \Carbon\Carbon::parse($ticket->tanggal_berlaku)->translatedFormat('d M Y') }}</td>
                            <td>{{ $ticket->nama_pemilik }}</td>
                            <td>
                                @if ($ticket->status_tiket === 'belum_digunakan')
                                    <span class="badge badge-belum">Belum digunakan</span>
                                @elseif ($ticket->status_tiket === 'sudah_digunakan')
                                    <span class="badge badge-sudah">Sudah Digunakan</span>
                                @else
                                    <span class="badge badge-kedaluwarsa">Kedaluwarsa</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="action-link"
                                    data-kode="{{ $ticket->kode_tiket }}"
                                    data-token="{{ $ticket->qr_code_token }}"
                                    data-jenis="{{ $ticket->detailPesanan->tiket->nama_tiket ?? 'Tiket Masuk' }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($ticket->tanggal_berlaku)->translatedFormat('d M Y') }}"
                                    data-pemilik="{{ $ticket->nama_pemilik }}"
                                    data-transaksi="{{ $ticket->detailPesanan->pesanan->kode_transaksi ?? '-' }}"
                                    data-status="{{ $ticket->status_tiket }}"
                                    data-action="{{ route('admin.validasi.konfirmasi', $ticket->eticket_id) }}"
                                    onclick="openTicketDrawer(this)">
                                    Lihat
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <p style="font-size: 12px; color: var(--text-muted); margin-top: 14px;">
        Pilih “Lihat” untuk memeriksa tiket. Konfirmasi masuk hanya tersedia setelah seluruh persyaratan terpenuhi.
    </p>

    <div id="drawerBackdrop" class="drawer-backdrop" onclick="closeTicketDrawer()"></div>
    <aside id="ticketDrawer" class="drawer-panel">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 18px; font-weight: 800;">Detail tiket</h2>
            <button type="button" onclick="closeTicketDrawer()" style="background: none; border: none; font-size: 13px; color: var(--text-muted); cursor: pointer;">Tutup ✕</button>
        </div>

        <div class="qr-preview-box">
            <div id="drawerQrContainer"></div>
        </div>
        <div style="text-align: center; font-size: 11px; color: var(--text-muted); margin-bottom: 20px;">QR Code E-Tiket • contoh</div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <strong id="dKode" style="font-size: 15px;">-</strong>
            <span id="dBadge" class="badge badge-belum">Valid</span>
        </div>

        <div class="info-row" style="grid-template-columns: 145px 1fr;"><span>Jenis tiket</span><span id="dJenis">-</span></div>
        <div class="info-row" style="grid-template-columns: 145px 1fr;"><span>Tanggal kunjungan</span><span id="dTanggal">-</span></div>
        <div class="info-row" style="grid-template-columns: 145px 1fr;"><span>Nama pemilik</span><span id="dPemilik">-</span></div>
        <div class="info-row" style="grid-template-columns: 145px 1fr;"><span>ID transaksi</span><span id="dTransaksi">-</span></div>
        <div class="info-row" style="grid-template-columns: 145px 1fr;"><span>Status penggunaan</span><span id="dStatusText">-</span></div>
        <div class="info-row" style="grid-template-columns: 145px 1fr;">
            <span>Status pembayaran</span>
            <span><span class="badge badge-sudah">Sudah dibayar</span></span>
        </div>

        <div id="dValidBox" class="valid-note-box">
            <strong>Hasil validasi</strong><br>
            Tiket valid dan sudah dibayar. Belum digunakan dan belum kedaluwarsa. Cocokkan identitas sebelum mengonfirmasi masuk.
        </div>

        <form id="dConfirmForm" method="POST" action="">
            @csrf
            <button id="dConfirmBtn" type="submit" class="btn-primary btn-full">Konfirmasi Masuk</button>
        </form>

        <p style="font-size: 11px; color: var(--text-muted); margin-top: 12px; line-height: 1.5;">
            Konfirmasi hanya untuk tiket valid, lunas, belum kedaluwarsa, dan belum digunakan.
        </p>
    </aside>
@endsection

@push('scripts')
<script>
    function openTicketDrawer(btn) {
        const kode = btn.getAttribute('data-kode');
        const token = btn.getAttribute('data-token');
        const jenis = btn.getAttribute('data-jenis');
        const tanggal = btn.getAttribute('data-tanggal');
        const pemilik = btn.getAttribute('data-pemilik');
        const transaksi = btn.getAttribute('data-transaksi');
        const status = btn.getAttribute('data-status');
        const action = btn.getAttribute('data-action');

        document.getElementById('dKode').textContent = kode;
        document.getElementById('dJenis').textContent = jenis;
        document.getElementById('dTanggal').textContent = tanggal;
        document.getElementById('dPemilik').textContent = pemilik;
        document.getElementById('dTransaksi').textContent = transaksi;
        document.getElementById('dConfirmForm').action = action;

        const qrBox = document.getElementById('drawerQrContainer');
        qrBox.innerHTML = '';
        new QRCode(qrBox, {
            text: kode + '|' + token,
            width: 136,
            height: 136,
            colorDark: '#111827',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

        const badge = document.getElementById('dBadge');
        const statusText = document.getElementById('dStatusText');
        const confirmBtn = document.getElementById('dConfirmBtn');
        const validBox = document.getElementById('dValidBox');

        if (status === 'belum_digunakan') {
            badge.className = 'badge badge-belum';
            badge.textContent = 'Valid';
            statusText.textContent = 'Belum digunakan';
            confirmBtn.style.display = 'inline-flex';
            validBox.style.display = 'block';
        } else if (status === 'sudah_digunakan') {
            badge.className = 'badge badge-sudah';
            badge.textContent = 'Sudah Digunakan';
            statusText.textContent = 'Sudah digunakan';
            confirmBtn.style.display = 'none';
            validBox.style.display = 'none';
        } else {
            badge.className = 'badge badge-kedaluwarsa';
            badge.textContent = 'Kedaluwarsa';
            statusText.textContent = 'Kedaluwarsa';
            confirmBtn.style.display = 'none';
            validBox.style.display = 'none';
        }

        document.getElementById('drawerBackdrop').classList.add('open');
        document.getElementById('ticketDrawer').classList.add('open');
    }

    function closeTicketDrawer() {
        document.getElementById('drawerBackdrop').classList.remove('open');
        document.getElementById('ticketDrawer').classList.remove('open');
    }
</script>
@endpush
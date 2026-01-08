<!DOCTYPE html>
<html>
<head>
    <title>Kartu Pendaftaran - {{ $pendaftaran->no_pendaftaran }}</title>
    <style>
        body { 
            font-family: 'Helvetica', sans-serif; 
            color: #333; 
            margin: 0; 
            padding: 20px;
            background-color: #f8f8f8;
        }
        .card {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            background-color: #fff;
        }
        .header {
            background-color: #0a0a0a; /* Dark background for header */
            color: #fff;
            padding: 25px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 5px solid #facc15; /* Yellow accent */
            text-align: center; /* Fallback for older PDF renderers */
        }
        .header img {
            max-height: 60px;
            width: auto;
            margin-right: 20px;
            vertical-align: middle; /* Align image nicely */
        }
        .header-text {
            flex-grow: 1;
            text-align: center;
        }
        .header-text h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: #facc15; /* Yellow for school name */
        }
        .header-text p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #bbb;
        }
        .content {
            padding: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #0a0a0a;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 1px solid #eee;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        table td {
            padding: 10px 0;
            vertical-align: top;
            font-size: 14px;
        }
        table td.label {
            width: 35%;
            font-weight: bold;
            color: #555;
        }
        .no-pendaftaran {
            font-size: 32px;
            font-weight: bold;
            color: #0a0a0a; /* Darker color for emphasis */
            background-color: #facc15;
            padding: 15px 25px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0 30px 0;
            display: inline-block; /* Make it fit content */
            letter-spacing: 2px;
        }
        .barcode-area {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed #ddd;
        }
        .barcode-area img {
            max-width: 200px;
            height: auto;
            margin-bottom: 10px;
        }
        .barcode-area p {
            font-size: 12px;
            color: #777;
        }
        .footer-note {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<script>
    // Memunculkan kotak dialog print secara otomatis saat halaman terbuka
    window.print();
    
    // Opsional: Kembali ke dashboard setelah selesai print/cancel
    window.onafterprint = function() {
        window.location.href = "{{ route('dashboard') }}";
    }
</script>
<body>
    <div class="card">
        <div class="header">
            <img src="{{ public_path('img/logo-smk.png') }}" alt="Logo SMK" style="max-height: 60px;">
            <div class="header-text">
                <h1>SMKS ANTARTIKA 1 SIDOARJO</h1>
                <p>Jalan Digital No. 24, Cyberville, Indonesia</p>
                <p>Tahun Ajaran 2026/2027</p>
            </div>
        </div>

        <div class="content">
            <p style="text-align: center; font-size: 16px; margin-bottom: 25px;">
                <strong>KARTU BUKTI PENDAFTARAN SISWA BARU</strong>
            </p>

            <div style="text-align: center;">
                <div class="no-pendaftaran">{{ $pendaftaran->no_pendaftaran }}</div>
            </div>

            <div class="section-title">Data Calon Siswa</div>
            <table>
                <tr>
                    <td class="label">Nama Lengkap</td>
                    <td>: {{ $pendaftaran->nama_lengkap }}</td>
                </tr>
                <tr>
                    <td class="label">NISN</td>
                    <td>: {{ $pendaftaran->nisn }}</td>
                </tr>
                <tr>
                    <td class="label">Asal Sekolah</td>
                    <td>: {{ $pendaftaran->asal_sekolah }}</td>
                </tr>
                <tr>
                    <td class="label">Jurusan Pilihan</td>
                    <td>: {{ $pendaftaran->jurusan->nama_jurusan }}</td>
                </tr>
                <tr>
                    <td class="label">Nilai Rata-rata Rapor</td>
                    <td>: {{ $pendaftaran->nilai_rata_rata }}</td>
                </tr>
                <tr>
                    <td class="label">Status Pendaftaran</td>
                    <td>: <strong style="color: #facc15;">{{ strtoupper($pendaftaran->status_ppdb) }}</strong></td>
                </tr>
            </table>

            <div class="section-title">Data Kontak Keluarga</div>
            <table>
                @if($pendaftaran->nama_ayah && $pendaftaran->nama_ibu)
                    <tr>
                        <td class="label">Nama Ayah</td>
                        <td>: {{ $pendaftaran->nama_ayah }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nama Ibu</td>
                        <td>: {{ $pendaftaran->nama_ibu }}</td>
                    </tr>
                @elseif($pendaftaran->nama_wali)
                    <tr>
                        <td class="label">Nama Wali</td>
                        <td>: {{ $pendaftaran->nama_wali }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="label">No. HP Orang Tua/Wali</td>
                    <td>: {{ $pendaftaran->no_hp_ortu }}</td>
                </tr>
            </table>

            <div class="barcode-area">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $pendaftaran->no_pendaftaran }}" alt="QR Code Pendaftaran">
                <p>Scan QR Code ini untuk verifikasi</p>
            </div>

            <div class="footer-note">
                <p>Kartu ini dicetak otomatis pada {{ date('d F Y, H:i:s') }}.</p>
                <p>Harap bawa kartu ini saat verifikasi berkas atau ujian seleksi.</p>
            </div>
        </div>
    </div>
</body>
</html>
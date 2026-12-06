<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Data Pencari Kerja</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111;
            background: #e5e7eb;
            margin: 0;
            padding: 0;
            font-size: 12px;
            line-height: 1.4;
        }
        .actions {
            text-align: center;
            padding: 16px;
            background: #fff;
            border-bottom: 1px solid #d1d5db;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .actions a, .actions button {
            display: inline-block;
            padding: 9px 16px;
            background: #1d4ed8;
            color: #fff;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            margin: 0 4px;
        }
        .actions a {
            background: #15803d;
        }
        .paper {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            background: #fff;
            padding: 15mm 18mm;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .head {
            text-align: center;
            border-bottom: 3px double #111;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .head h2 {
            font-size: 16px;
            margin: 0 0 3px 0;
            letter-spacing: 0.5px;
        }
        .head p {
            margin: 2px 0;
            font-size: 13px;
            font-weight: bold;
        }
        .header-sub {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .title-wrap {
            flex: 1;
            text-align: center;
            padding-left: 30mm; /* Menyeimbangkan posisi judul agar tetap di tengah halaman */
        }
        .title {
            font-weight: bold;
            font-size: 15px;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }
        .photo {
            width: 30mm;
            height: 40mm;
            border: 1px solid #333;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            text-align: center;
            color: #444;
            overflow: hidden;
            flex-shrink: 0;
        }
        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .data {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .data th, .data td {
            border: 1px solid #333;
            padding: 6px 8px;
            vertical-align: top;
        }
        .data th {
            background: #f3f4f6;
            font-weight: bold;
            text-align: center;
        }
        .nb {
            font-size: 11px;
            margin: 10px 0 0 0;
            font-style: italic;
        }
        /* Bagian Tanda Tangan Presisi */
        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 28px;
            table-layout: fixed;
            page-break-inside: avoid;
        }
        .sign-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 15px;
            font-size: 12px;
        }
        .sign-space {
            height: 68px; /* Ruang kosong pas untuk tanda tangan & stempel */
        }
        .sign-name {
            display: inline-block;
            min-width: 180px;
            font-weight: bold;
            border-bottom: 1px solid #111;
            padding-bottom: 2px;
        }
        .sign-name.empty {
            font-weight: normal;
            color: #555;
        }
        .admin-note {
            font-size: 10.5px;
            color: #333;
            margin-top: 24px;
            padding-top: 8px;
            border-top: 1px dashed #999;
            page-break-inside: avoid;
        }

        /* Pengaturan Khusus Cetak */
        @page {
            size: A4 portrait;
            margin: 12mm 15mm;
        }
        @media print {
            body {
                background: #fff;
            }
            .actions {
                display: none !important;
            }
            .paper {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            .data th {
                background: #f3f4f6 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="actions">
    <button onclick="window.print()">Cetak / Simpan PDF</button>
    <a href="{{ auth()->user()->role === 'petugas' ? route('petugas.pencari.whatsapp', $pencari) : route('user.pencari.whatsapp', $pencari) }}">Bagikan WhatsApp</a>
</div>

<main class="paper">
    <div class="head">
        <h2>DINAS TENAGA KERJA DAN TRANSMIGRASI</h2>
        <p>KABUPATEN ACEH TAMIANG</p>
        <p style="font-size: 12px; font-weight: normal;">FORMULIR DATA PENCARI KERJA</p>
    </div>

    <div class="header-sub">
        <div class="title-wrap">
            <div class="title">DATA PENCARI KERJA</div>
        </div>
        <div class="photo">
            @if($pencari->foto)
                <img src="{{ asset('storage/'.$pencari->foto) }}" alt="Pas Foto">
            @else
                Pas Foto<br>Warna 3 &times; 4
            @endif
        </div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 34%;">DATA PERORANGAN</th>
                <th style="width: 44%;">DATA</th>
                <th style="width: 22%;">KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @foreach([
                'Nama' => 'nama',
                'Alamat' => 'alamat',
                'No. KK' => 'no_kk',
                'No. KTP / NIK' => 'nik',
                'No. HP / WA / E-mail' => 'no_hp_wa',
                'Ijazah Terakhir' => 'ijazah_terakhir',
                'Usia' => 'usia',
                'Tempat Lahir' => 'tempat_lahir',
                'Tanggal Lahir' => 'tanggal_lahir',
                'Pekerjaan Sebelumnya' => 'pekerjaan_sebelumnya',
                'Lama Bekerja' => 'lama_bekerja',
                'Bidang Pelatihan yang Diinginkan' => 'bidang_pelatihan'
            ] as $label => $field)
                <tr>
                    <td>{{ $label }}</td>
                    <td>{{ $field === 'tanggal_lahir' ? ($pencari->$field?->format('d-m-Y') ?? '-') : ($pencari->$field ?: '-') }}</td>
                    <td></td>
                </tr>
            @endforeach
            <tr>
                <td>Tanggal Pengisian</td>
                <td>{{ $pencari->tanggal_pengisian?->format('d-m-Y') ?? '-' }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p class="nb">NB: Lampirkan fotokopi ijazah dan KTP serta pas foto berwarna ukuran 3 &times; 4.</p>

    <table class="sign-table">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Kepala Dusun</strong>
                <div class="sign-space"></div>
                @if($pencari->nama_kepala_dusun)
                    <span class="sign-name">{{ $pencari->nama_kepala_dusun }}</span>
                @else
                    <span class="sign-name empty">&nbsp;</span>
                @endif
            </td>
            <td>
                Karang Baru, {{ $pencari->tanggal_pengisian?->format('d-m-Y') ?? '....................' }}<br>
                <strong>Yang Mengisi Data</strong>
                <div class="sign-space"></div>
                <span class="sign-name">{{ $pencari->nama }}</span>
            </td>
        </tr>
    </table>

    <p class="admin-note">
        Status administrasi Kepala Dusun: <strong>{{ $pencari->status_kepala_dusun }}</strong>. 
        Tanda tangan Kepala Dusun harus dibubuhkan langsung oleh pejabat yang berwenang. Formulir ini tidak membuat tanda tangan digital.
    </p>
</main>

</body>
</html>
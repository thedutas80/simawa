<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>KRS {{ $mahasiswa->nim }} - {{ $activeYear->tahun_akademik }}</title>
    <style>
        @page {
            margin: 22mm 18mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 10.5px;
            color: #1E293B;
            background: #F5F7FA;
        }

        .preview-bar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 18px;
            background: #14264D;
            color: #fff;
        }

        .preview-bar a,
        .preview-bar button {
            display: inline-block;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 8px 14px;
            background: transparent;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .preview-bar a.primary,
        .preview-bar button.primary {
            background: #fff;
            color: #14264D;
            border-color: #fff;
        }

        .page {
            width: 174mm;
            min-height: 250mm;
            margin: 14px auto;
            padding: 12mm 11mm;
            background: #fff;
            box-shadow: 0 20px 50px rgba(20, 38, 77, 0.12);
        }

        .letterhead {
            display: table;
            width: 100%;
            border-bottom: 2px solid #14264D;
            padding-bottom: 10px;
        }

        .letterhead-logo {
            display: table-cell;
            width: 64px;
            vertical-align: middle;
        }

        .letterhead-logo img {
            width: 52px;
            height: 52px;
        }

        .logo-fallback {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: #14264D;
            color: #fff;
            font-size: 25px;
            font-weight: bold;
            text-align: center;
            line-height: 52px;
        }

        .letterhead-text {
            display: table-cell;
            vertical-align: middle;
            padding-left: 8px;
        }

        .university-name {
            margin: 0;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 0.4px;
            color: #14264D;
        }

        .university-address {
            margin: 2px 0 0;
            font-size: 9px;
            color: #64748B;
        }

        .document-title {
            margin: 18px 0 4px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1.2px;
            color: #14264D;
            text-transform: uppercase;
        }

        .document-period {
            margin: 0 0 16px;
            text-align: center;
            font-size: 10px;
            color: #475569;
        }

        .identity {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .identity td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 10px;
        }

        .identity .label {
            width: 105px;
            color: #64748B;
        }

        .identity .separator {
            width: 10px;
            color: #94A3B8;
        }

        .identity .value {
            font-weight: bold;
            color: #1E293B;
        }

        .courses {
            width: 100%;
            border-collapse: collapse;
        }

        .courses th {
            padding: 7px 6px;
            border: 1px solid #CBD5E1;
            background: #14264D;
            color: #fff;
            font-size: 9px;
            text-align: left;
            letter-spacing: 0.3px;
        }

        .courses td {
            padding: 7px 6px;
            border: 1px solid #E2E8F0;
            font-size: 9.5px;
            vertical-align: top;
        }

        .courses tbody tr:nth-child(even) td {
            background: #F8FAFC;
        }

        .courses .center {
            text-align: center;
        }

        .courses .total-label {
            font-weight: bold;
            text-align: right;
            background: #F1F5F9 !important;
        }

        .courses .total-value {
            font-weight: bold;
            background: #F1F5F9 !important;
        }

        .summary {
            margin-top: 10px;
            font-size: 9.5px;
            color: #475569;
        }

        .signatures {
            width: 100%;
            margin-top: 28px;
            border-collapse: collapse;
        }

        .signatures td {
            width: 50%;
            vertical-align: top;
            font-size: 10px;
            text-align: center;
        }

        .signature-space {
            height: 58px;
        }

        .signature-name {
            display: inline-block;
            min-width: 150px;
            padding-top: 3px;
            border-top: 1px solid #94A3B8;
            color: #334155;
        }

        .print-date {
            margin-top: 18px;
            font-size: 9px;
            color: #64748B;
        }

        @media print {
            body {
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .page {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    @if ($preview)
        <div class="preview-bar no-print">
            <div>
                <strong>Pratinjau KRS</strong>
                <span style="opacity: .65; margin-left: 8px;">{{ $mahasiswa->nim }} &middot; {{ $activeYear->tahun_akademik }} {{ $activeYear->semester }}</span>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ $backUrl ?? route('mahasiswa.krs') }}">Kembali</a>
                <a href="{{ request()->fullUrlWithQuery(['download' => 1]) }}" class="primary">Unduh PDF</a>
                <button type="button" class="primary" onclick="window.print()">Cetak</button>
            </div>
        </div>
    @endif

    <div class="page">
        <div class="letterhead">
            <div class="letterhead-logo">
                @if ($logoData)
                    <img src="{{ $logoData }}" alt="Logo Universitas Werkudara">
                @else
                    <div class="logo-fallback">W</div>
                @endif
            </div>
            <div class="letterhead-text">
                <p class="university-name">UNIVERSITAS WERKUDARA</p>
                <p class="university-address">Jalan Pendidikan No. 1, Kampus Werkudara &middot; Layanan Akademik Terpadu</p>
            </div>
        </div>

        <h1 class="document-title">Kartu Rencana Studi (KRS)</h1>
        <p class="document-period">Tahun Akademik {{ $activeYear->tahun_akademik }} &middot; Semester {{ $activeYear->semester }}</p>

        <table class="identity">
            <tr>
                <td class="label">Nama Mahasiswa</td>
                <td class="separator">:</td>
                <td class="value">{{ $mahasiswa->user->name }}</td>
                <td class="label">NIM</td>
                <td class="separator">:</td>
                <td class="value">{{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td class="label">Program Studi</td>
                <td class="separator">:</td>
                <td class="value">{{ $mahasiswa->programStudi->nama_prodi }}</td>
                <td class="label">Semester</td>
                <td class="separator">:</td>
                <td class="value">{{ $mahasiswa->semester_aktif }}</td>
            </tr>
        </table>

        <table class="courses">
            <thead>
                <tr>
                    <th style="width: 32px; text-align: center;">No</th>
                    <th style="width: 72px;">Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th style="width: 42px; text-align: center;">SKS</th>
                    <th style="width: 190px;">Dosen Pengampu</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($krs->details as $index => $detail)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $detail->jadwalKuliah->mataKuliah->kode_mata_kuliah }}</td>
                        <td>{{ $detail->jadwalKuliah->mataKuliah->nama_mata_kuliah }}</td>
                        <td class="center">{{ $detail->jadwalKuliah->mataKuliah->sks }}</td>
                        <td>{{ $detail->jadwalKuliah->dosen->nama_dosen }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="total-label">Total Mata Kuliah: {{ $krs->details->count() }}</td>
                    <td class="center total-value">{{ $krs->total_sks }}</td>
                    <td class="total-value">Total SKS</td>
                </tr>
            </tbody>
        </table>

        <p class="summary">KRS ini merupakan dokumen resmi rencana studi mahasiswa pada periode akademik yang tercantum di atas.</p>

        <p class="print-date">Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>

        <table class="signatures">
            <tr>
                <td>
                    <p>Mahasiswa</p>
                    <div class="signature-space"></div>
                    <span class="signature-name">{{ $mahasiswa->user->name }}<br>{{ $mahasiswa->nim }}</span>
                </td>
                <td>
                    <p>Dosen Pembimbing Akademik</p>
                    <div class="signature-space"></div>
                    <span class="signature-name">(.......................................)</span>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>

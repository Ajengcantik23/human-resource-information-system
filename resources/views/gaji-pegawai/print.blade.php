<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Surat Pemberitahuan Kenaikan Gaji Berkala</title>
    <style>
        @page {
            margin: 20px 40px;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            /* Reduced from 12pt */
            line-height: 1.3;
            /* Reduced from 1.5 */
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            /* Reduced */
            position: relative;
            border-bottom: 3px double #000;
            padding-bottom: 5px;
            /* Reduced */
        }

        .header img {
            width: 65px;
            /* Slightly smaller */
            position: absolute;
            top: 0;
            left: 0;
        }

        .header-content {
            margin-left: 80px;
        }

        .header h3 {
            margin: 0;
            font-size: 14pt;
            font-weight: normal;
        }

        .header h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
        }

        .header p {
            margin: 0;
            font-size: 9pt;
            /* Reduced */
        }

        .title {
            text-align: center;
            margin: 10px 0;
            /* Reduced */
            text-decoration: underline;
            font-weight: bold;
        }

        .number {
            text-align: center;
            margin-top: -10px;
            margin-bottom: 20px;
            /* Reduced */
        }

        .recipient {
            margin-left: 60%;
            margin-bottom: 10px;
            /* Reduced */
        }

        .content {
            text-align: justify;
        }

        .table-data {
            width: 100%;
            margin-left: 10px;
            /* Reduced */
        }

        .table-data td {
            vertical-align: top;
            padding: 1px 0;
            /* Reduced */
        }

        .label {
            width: 200px;
        }

        .separator {
            width: 10px;
        }

        .footer {
            margin-top: 20px;
            /* Reduced */
            page-break-inside: avoid;
        }

        .keterangan-section {
            float: left;
            width: 50%;
            font-size: 10pt;
            margin-top: 10px;
        }

        .signature-section {
            float: right;
            width: 45%;
            text-align: center;
        }

        .tembusan {
            margin-top: 20px;
            font-size: 9pt;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>

    <div class="header">
        <!-- Logo Placeholder using absolute path -->
        <img src="{{ public_path('assets/img/favicon/logo.jfif') }}" alt="Logo">

        <div class="header-content">
            <h3>PEMERINTAHAN PROVINSI SUMATRA BARAT</h3>
            <h2>DINAS TENAGA KERJA DAN TRANSMIGRASI</h2>
            <p>Jl. Ujung Gurun No.7 Telp. (0751) 27417 Fax. (0751) 27341 PADANG 25114</p>
            <p>Website: http://nakertrans.sumbarprov.go.id Email: disnakertrans@sumbarprov.go.id</p>
        </div>
    </div>

    <div class="title">SURAT PEMBERITAHUAN KENAIKAN GAJI BERKALA</div>
    <div class="number">Nomor : {{ $nomor_surat }}</div>

    <div class="recipient">
        Kepada<br>
        Yth. Kepala Badan Keuangan Daerah Provinsi Sumatera Barat<br>
        di<br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Padang
    </div>

    <div class="content">
        <p style="margin-bottom: 5px;">Dengan ini diberitahukan, bahwa berhubung dengan telah dipenuhinya masa kerja dan
            syarat-syarat lainnya kepada :</p>

        <table class="table-data">
            <tr>
                <td style="width: 20px;">1.</td>
                <td class="label">Nama</td>
                <td class="separator">:</td>
                <td>{{ $gajiPegawai->pegawai->nama }}</td>
            </tr>
            <tr>
                <td>2.</td>
                <td class="label">Tempat dan Tanggal Lahir<br>Nomor Induk Pegawai (NIP)</td>
                <td class="separator">:<br>:</td>
                <td>
                    {{ $gajiPegawai->pegawai->tempat_lahir }},
                    {{ \Carbon\Carbon::parse($gajiPegawai->pegawai->tanggal_lahir)->translatedFormat('d F Y') }}<br>
                    {{ $gajiPegawai->pegawai->nip }}
                </td>
            </tr>
            <tr>
                <td>3.</td>
                <td class="label">Pangkat / Jabatan</td>
                <td class="separator">:</td>
                <td>{{ $gajiPegawai->pegawai->pangkat }} / {{ $gajiPegawai->pegawai->jabatan }}</td>
            </tr>
            <tr>
                <td>4.</td>
                <td class="label">Kantor</td>
                <td class="separator">:</td>
                <td>Dinas Tenaga Kerja dan Transmigrasi Provinsi Sumatra Barat</td>
            </tr>
            <tr>
                <td>5.</td>
                <td class="label">Gaji Pokok Lama</td>
                <td class="separator">:</td>
                <td>Rp. {{ number_format($gajiPegawai->gaji_sekarang, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td></td>
                <td class="label">Surat Keputusan</td>
                <td class="separator">:</td>
                <td>
                    Kepala Dinas Tenaga Kerja dan Transmigrasi Provinsi Sumatra Barat<br>
                    No. {{ $nomor_sk }} Tanggal
                    {{ $tanggal_sk ? \Carbon\Carbon::parse($tanggal_sk)->translatedFormat('d F Y') : '...' }}
                </td>
            </tr>
        </table>

        <p style="margin: 5px 0;">Diberikan Kenaikan gaji berkala hingga memperoleh :</p>

        <p style="margin: 5px 0;">Diharapkan agar sesuai dengan {{ $dasar_peraturan }} kepada Pegawai tersebut dapat
            dibayarkan penghasilan berdasarkan gaji pokok yang baru.</p>

        <table class="table-data">
            <tr>
                <td style="width: 20px;">6.</td>
                <td class="label">Gaji Pokok Baru</td>
                <td class="separator">:</td>
                <td><b>Rp.
                        {{ number_format($gajiPegawai->gaji_sekarang + ($gajiPegawai->jumlah_kenaikan ?? 0), 0, ',', '.') }}</b>
                </td>
            </tr>
            <tr>
                <td>7.</td>
                <td class="label">Berdasarkan Masa Kerja</td>
                <td class="separator">:</td>
                <td>{{ $masa_kerja_tahun }} Tahun</td>
            </tr>
            <tr>
                <td>8.</td>
                <td class="label">Dalam Pangkat / Golongan</td>
                <td class="separator">:</td>
                <td>{{ $gajiPegawai->pegawai->pangkat }} / {{ $gajiPegawai->pegawai->golongan }}</td>
            </tr>
            <tr>
                <td>9.</td>
                <td class="label">Mulai Tanggal</td>
                <td class="separator">:</td>
                <td>{{ \Carbon\Carbon::parse($gajiPegawai->tanggal_kenaikan_gaji)->translatedFormat('d F Y') }}</td>
            </tr>
        </table>

    </div>

    <div class="footer">
        <div class="keterangan-section">
            <table style="width: 100%;">
                <tr>
                    <td style="vertical-align: top; width: 80px;">Keterangan :</td>
                    <td style="vertical-align: top; width: 20px;">a.</td>
                    <td>Yang bersangkutan adalah PNSD Provinsi Sumatra Barat</td>
                </tr>
                <tr>
                    <td></td>
                    <td style="vertical-align: top;">b.</td>
                    <td>Kenaikan gaji yang akan datang pada tanggal
                        {{ $tanggal_gaji_baru ? \Carbon\Carbon::parse($tanggal_gaji_baru)->translatedFormat('d F Y') : '... / ... / ....' }}
                    </td>
                </tr>
            </table>
        </div>

        <div class="signature-section">
            <p>Padang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p><b>KEPALA DINAS</b></p>
            <br><br><br>
            <p style="text-decoration: underline; font-weight: bold;">FIRDAUS FIRMAN, S.IP, ME</p>
            <p>Pembina TK.I</p>
            <p>NIP 19810105 200604 1 009</p>
        </div>

        <div class="clear"></div>

        <div class="tembusan">
            Tembusan :
            <ol style="margin-top: 0;">
                <li>Bendaharawan Pembuat Daftar Gaji ybs</li>
                <li>Bagian Dokumentasi BKD Provinsi Sumatra Barat</li>
                <li>Untuk PNS yang Bersangkutan</li>
            </ol>
        </div>
    </div>

</body>

</html>

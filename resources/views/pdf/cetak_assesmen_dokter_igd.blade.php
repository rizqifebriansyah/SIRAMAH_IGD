<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Assesmen Dokter IGD</title>
    <style>
        @page {
            margin: 15px 20px;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
            color: #000;
        }

        .page-break {
            page-break-after: always;
        }

        .form-code {
            text-align: right;
            font-weight: bold;
            font-size: 9pt;
            margin-bottom: 2px;
        }

        .main-container {
            border: 1.5px solid #000;
            width: 100%;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            vertical-align: top;
            padding: 3px 5px;
        }

        .bordered td,
        .bordered th {
            border: 1px solid #000;
        }

        .header-table td {
            border: 1px solid #000;
        }

        .hospital-name {
            font-size: 11pt;
            font-weight: bold;
        }

        .hospital-addr {
            font-size: 8.5pt;
        }

        .form-title {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            background-color: #f9f9f9;
        }

        .cb {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #000;
            text-align: center;
            line-height: 9px;
            font-size: 9px;
            font-weight: bold;
            margin-right: 3px;
            font-family: DejaVu Sans, sans-serif;
            /* Mendukung simbol centang */
        }

        .text-bold {
            font-weight: bold;
        }

        .text-underline {
            text-decoration: underline;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .small-text {
            font-size: 8.5pt;
        }

        .xs-text {
            font-size: 7.5pt;
        }

        /* Warna ATS */
        .ats-1 {
            background-color: #ff0000;
            color: #000;
            font-weight: bold;
        }

        .ats-2 {
            background-color: #ff7f00;
            color: #000;
            font-weight: bold;
        }

        .ats-3 {
            background-color: #ffff00;
            color: #000;
            font-weight: bold;
        }

        .ats-4 {
            background-color: #006400;
            color: #fff;
            font-weight: bold;
        }

        .ats-5 {
            background-color: #00008b;
            color: #fff;
            font-weight: bold;
        }

        .cap-kritis {
            border: 2px solid #ff0000;
            color: #ff0000;
            font-family: Arial, sans-serif;
            font-weight: bold;
            font-size: 11pt;
            padding: 3px 8px;
            display: inline-block;
            float: right;
        }
    </style>
</head>

<body>

    @php
        // Helper fungsi checkbox menggunakan simbol centang DejaVu Sans
        function cb($checked)
        {
            return '<span class="cb">' . ($checked ? '✔' : '&nbsp;') . '</span>';
        }
    @endphp

    <!-- ===================================================================== -->
    <!-- HALAMAN 1 : SKRINING PASIEN DI IGD (RM.01.01-IGD/REV.02/19)           -->
    <!-- ===================================================================== -->
    <div class="form-code">RM.01.01-IGD/REV.02/19</div>
    <div class="main-container">
        <table class="header-table">
            <tr>
                <td style="width: 52%;">
                    <table>
                        <tr>
                            <td style="width: 55px; border:none; text-align:center;">
                                @if ($logoBase64)
                                    <img src="{{ $logoBase64 }}" style="width: 45px; height: auto;">
                                @endif
                            </td>
                            <td style="border:none; text-align:center;">
                                <div class="hospital-name">PEMERINTAH KABUPATEN CIREBON</div>
                                <div class="hospital-name">RUMAH SAKIT UMUM DAERAH WALED</div>
                                <div class="hospital-addr">Jl. Prabu Kiansantang No. 4</div>
                                <div class="hospital-addr">Telp. 0231 - 661126 Fax. 0231 - 664091 Cirebon</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td rowspan="2" style="width: 48%; vertical-align: middle;">
                    <table style="font-size: 9.5pt;">
                        <tr>
                            <td style="border:none; width: 65px;">Nama</td>
                            <td style="border:none; width: 10px;">:</td>
                            <td style="border:none;">{{ $pasien->nama_px ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">Tgl. Lahir</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $tgllahir }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">No. RM</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $pasien->no_rm ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">NIK</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $pasien->nik_bpjs ?? '' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td class="form-title">SKRINING PASIEN DI IGD</td>
            </tr>
        </table>

        <div style="padding: 8px;">
            <div>Tanggal : {{ $tgltriase }}</div>
            <div style="margin-bottom: 6px;">Jam &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $jamtriase }}
                WIB</div>

            @if ($triase)
                <div class="text-bold text-underline">Penilaian Awal</div>
                <div style="margin-top: 3px; margin-bottom: 4px;">1. Primary Survey</div>

                <table class="bordered small-text">
                    <tr>
                        <td style="width: 30px; text-align:center;">A.</td>
                        <td rowspan="5" style="vertical-align: top;">{!! nl2br(e($assesdok->primary_survey ?? '')) !!}</td>
                    </tr>
                    <tr>
                        <td style="text-align:center;">B.</td>
                    </tr>
                    <tr>
                        <td style="text-align:center;">C.</td>
                    </tr>
                    <tr>
                        <td style="text-align:center; height: 25px;">D.</td>
                    </tr>
                    <tr>
                        <td style="text-align:center;">E.</td>
                    </tr>
                </table>

                <div class="small-text" style="margin-top: 4px; margin-bottom: 8px;">
                    Keterangan :<br>
                    A (Airways), B (Breathing), C (Circulation), D (Disability), E (Exposure)
                </div>

                <div style="margin-bottom: 4px;">2. Secondary Survey (Pemeriksaan Head to Toe, Tanda-tanda Vital,
                    Riwayat)</div>
                <table class="bordered">
                    <tr>
                        <td>Pemeriksaan Fisik : {{ str_replace("\n", ' ', $assesdok->secondary_survey ?? '') }}</td>
                    </tr>
                    <tr>
                        <td>
                            Tanda - tanda Vital<br>
                            TD : {{ $ttv->tekanan_darah ?? '' }} mmHg &nbsp;&nbsp;&nbsp;
                            Nadi : {{ $ttv->frekuensi_nadi ?? '' }} x/menit &nbsp;&nbsp;&nbsp;
                            Frekuensi Pernafasan : {{ $ttv->frekuensi_nafas ?? '' }} x/menit &nbsp;&nbsp;&nbsp;
                            Suhu : {{ $ttv->suhu ?? '' }} &deg;C &nbsp;&nbsp;&nbsp;
                            SpO2 : {{ $ttv->SPO2 ?? '' }} %
                        </td>
                    </tr>
                    <tr>
                        <td>Saturasi Oksigen : {{ $ttv->SPO2 ?? '' }} %</td>
                    </tr>
                    <tr>
                        <td>Riwayat Penyakit / Pengobatan Sebelumnya : {{ $riwayatpenyakit }}</td>
                    </tr>
                </table>

                <div style="margin-top: 6px;">Klasifikasi Pasien : IGD</div>
                <div style="margin-top: 4px;">Triase (ATS : Australian Triage Scale) :
                    {{ $triase->pemeriksaan_triase ?? '' }}</div>
                <div style="margin-top: 4px;">
                    Pemeriksaan Penunjang : &nbsp;&nbsp;
                    {!! cb(!empty($assesper->kolaborasi_2)) !!} LAB &nbsp;&nbsp;&nbsp;
                    {!! cb(!empty($assesper->kolaborasi_3)) !!} EKG &nbsp;&nbsp;&nbsp;
                    {!! cb(!empty($riwayatorderrad)) !!} Radiologi
                </div>
                <div style="margin-top: 4px;">Tindak Lanjut : {{ $triase->tindak_lanjut ?? '' }}</div>
                <div style="margin-top: 4px;">Sumber Informasi : {{ $triase->sumber_informasi ?? '' }}</div>

                <table style="margin-top: 25px;">
                    <tr>
                        <td style="width: 60%;"></td>
                        <td style="width: 40%; text-align: center;">
                            <div>Waled, {{ $tgltriase }}</div>
                            <div>Petugas Skrining</div>
                            <div style="height: 55px; margin: 5px 0;">
                                @if ($qrBase64)
                                    <img src="{{ $qrBase64 }}" style="width: 50px; height: 50px;">
                                @endif
                            </div>
                            @php
                                $paramedis = collect([
                                    $assesdok->nama_paramedis ?? null,
                                    $assesdok->nama_paramedis2 ?? null,
                                ])
                                    ->map(fn($v) => trim((string) $v))
                                    ->filter()
                                    ->first();
                            @endphp

                            @if ($paramedis)
                                <div>({{ $paramedis }})</div>
                            @endif
                        </td>
                    </tr>
                </table>
            @endif
        </div>
    </div>

    <div class="page-break"></div>

    <!-- ===================================================================== -->
    <!-- HALAMAN 2 : REKAM MEDIS GAWAT DARURAT TRIASE (RM.02.01-IGD/REV.02/19) -->
    <!-- ===================================================================== -->
    <div class="form-code">RM.02.01-IGD/REV.02/19</div>
    <div class="main-container">
        <table class="header-table">
            <tr>
                <td style="width: 52%;">
                    <table>
                        <tr>
                            <td style="width: 55px; border:none; text-align:center;">
                                @if ($logoBase64)
                                    <img src="{{ $logoBase64 }}" style="width: 45px;">
                                @endif
                            </td>
                            <td style="border:none; text-align:center;">
                                <div class="hospital-name">PEMERINTAH KABUPATEN CIREBON</div>
                                <div class="hospital-name">RUMAH SAKIT UMUM DAERAH WALED</div>
                                <div class="hospital-addr">Jl. Prabu Kiansantang No. 4</div>
                                <div class="hospital-addr">Telp. 0231 - 661126 Fax. 0231 - 664091 Cirebon</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td rowspan="2" style="width: 48%; vertical-align: middle;">
                    <table style="font-size: 9.5pt;">
                        <tr>
                            <td style="border:none; width: 65px;">Nama</td>
                            <td style="border:none; width: 10px;">:</td>
                            <td style="border:none;">{{ $pasien->nama_px ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">Tgl. Lahir</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $tgllahir }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">No. RM</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $pasien->no_rm ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">NIK</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $pasien->nik_bpjs ?? '' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td class="form-title">REKAM MEDIS GAWAT DARURAT TRIASE</td>
            </tr>
        </table>

        @if ($triase)
            <table class="bordered small-text">
                <tr>
                    <td colspan="6">
                        <span class="text-bold">KATEGORI TRIASE :</span> &nbsp;&nbsp;
                        {!! cb($triase->kategori_triase == 'Medikal') !!} Medikal &nbsp;&nbsp;&nbsp;
                        {!! cb($triase->kategori_triase == 'Bedah') !!} Bedah &nbsp;&nbsp;&nbsp;
                        {!! cb($triase->kategori_triase == 'Obgyn') !!} Obgyn &nbsp;&nbsp;&nbsp;
                        {!! cb($triase->kategori_triase == 'Anak') !!} Anak
                    </td>
                </tr>
                <tr>
                    <td colspan="6">
                        Tanggal Pemeriksaan : {{ $tgltriase }} &nbsp;&nbsp;&nbsp;&nbsp; Jam : {{ $jamtriase }}
                        WIB
                    </td>
                </tr>
                <tr>
                    <td colspan="6" class="text-center text-bold">
                        KATEGORI PASIEN {{ strtoupper($triase->jenis_triase ?? 'DEWASA') }}
                    </td>
                </tr>
                <tr>
                    <td rowspan="2" style="width: 15%; vertical-align: middle;" class="text-bold">PEMERIKSAAN</td>
                    <td colspan="5" class="text-center">ATS : Australian Triage Scale</td>
                </tr>
                <tr>
                    <td style="width: 17%;" class="ats-1">{!! cb($triase->pemeriksaan_triase == 'ATS1 Resusitasi') !!} ATS1 Resusitasi</td>
                    <td style="width: 17%;" class="ats-2">{!! cb($triase->pemeriksaan_triase == 'ATS2 Emergency') !!} ATS2 Emergency</td>
                    <td style="width: 17%;" class="ats-3">{!! cb($triase->pemeriksaan_triase == 'ATS3 Urgent') !!} ATS3 Urgent</td>
                    <td style="width: 17%;" class="ats-4">{!! cb($triase->pemeriksaan_triase == 'ATS4 Non Urgent') !!} ATS4 Non Urgent</td>
                    <td style="width: 17%;" class="ats-5">{!! cb($triase->pemeriksaan_triase == 'ATS5 False Emergency') !!} ATS5 False Emergency</td>
                </tr>
                <tr>
                    <td class="text-bold">Respon</td>
                    <td>Segera</td>
                    <td>{{ $triase->jenis_triase == 'anak' ? '15 Menit' : '10 Menit' }}</td>
                    <td>30 Menit</td>
                    <td>60 Menit</td>
                    <td>120 Menit</td>
                </tr>

                <!-- KONDISI 1: TRIASE DEWASA -->
                @if ($triase->jenis_triase == 'dewasa')
                    <tr class="xs-text">
                        <td class="text-bold">KESADARAN</td>
                        <td>
                            {!! cb(!empty($triase->kesadaran1)) !!} GCS &lt; 9<br>
                            {!! cb(!empty($triase->kesadaran6)) !!} Kejang<br>
                            {!! cb(!empty($triase->kesadaran10)) !!} Tidak ada Respon
                        </td>
                        <td>
                            {!! cb(!empty($triase->kesadaran2)) !!} GCS 9 - 12<br>
                            {!! cb(!empty($triase->kesadaran7)) !!} Letargis
                        </td>
                        <td>
                            {!! cb(!empty($triase->kesadaran3)) !!} GCS &gt; 12<br>
                            {!! cb(!empty($triase->kesadaran8)) !!} Trauma Kepala riwayat pingsan<br>
                            {!! cb(!empty($triase->kesadaran11)) !!} Somnolen<br>
                            {!! cb(!empty($triase->kesadaran12)) !!} Paska Kejang
                        </td>
                        <td>
                            {!! cb(!empty($triase->kesadaran4)) !!} GCS 15<br>
                            {!! cb(!empty($triase->kesadaran9)) !!} Trauma Kepala pingsan (-)
                        </td>
                        <td>
                            {!! cb(!empty($triase->kesadaran5)) !!} GCS 15
                        </td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">JALAN NAFAS</td>
                        <td>{!! cb(!empty($triase->jalan_nafas1)) !!} Sumbatan total</td>
                        <td>{!! cb(!empty($triase->jalan_nafas2)) !!} Sumbatan parsial</td>
                        <td>{!! cb(!empty($triase->jalan_nafas3)) !!} Bebas</td>
                        <td>{!! cb(!empty($triase->jalan_nafas4)) !!} Bebas</td>
                        <td>{!! cb(!empty($triase->jalan_nafas5)) !!} Bebas</td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">PERNAFASAN</td>
                        <td>
                            {!! cb(!empty($triase->upaya1)) !!} Henti Nafas<br>
                            {!! cb(!empty($triase->upaya6)) !!} RR &lt; 10x/mnt<br>
                            {!! cb(!empty($triase->upaya8)) !!} Sianosis
                        </td>
                        <td>{!! cb(!empty($triase->upaya2)) !!} Distres Pernafasan</td>
                        <td>
                            {!! cb(!empty($triase->upaya3)) !!} Sesak Nafas<br>
                            {!! cb(!empty($triase->upaya3)) !!} SaO2 90-95%
                        </td>
                        <td>{!! cb(!empty($triase->upaya4)) !!} Frek Nafas Normal</td>
                        <td>{!! cb(!empty($triase->upaya5)) !!} Frek Nafas Normal</td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">SIRKULASI</td>
                        <td>
                            {!! cb(!empty($triase->sirkulasi1)) !!} Henti Jantung<br>
                            {!! cb(!empty($triase->sirkulasi6)) !!} Nadi tidak teraba<br>
                            {!! cb(!empty($triase->sirkulasi11)) !!} Akral Dingin
                        </td>
                        <td>
                            {!! cb(!empty($triase->sirkulasi2)) !!} Nadi teraba lemah<br>
                            {!! cb(!empty($triase->sirkulasi7)) !!} HR &lt; 50x/mnt<br>
                            {!! cb(!empty($triase->sirkulasi12)) !!} HR &gt; 150x/mnt<br>
                            {!! cb(!empty($triase->sirkulasi16)) !!} Pucat<br>
                            {!! cb(!empty($triase->sirkulasi20)) !!} Akral dingin<br>
                            {!! cb(!empty($triase->sirkulasi23)) !!} CRT &gt; 2 detik<br>
                            {!! cb(!empty($triase->sirkulasi24)) !!} Diastolik &lt;80<br>
                            {!! cb(!empty($triase->sirkulasi25)) !!} Pendarahan Hebat
                        </td>
                        <td>
                            {!! cb(!empty($triase->sirkulasi3)) !!} Muntah persisten<br>
                            {!! cb(!empty($triase->sirkulasi8)) !!} Takikardia<br>
                            {!! cb(!empty($triase->sirkulasi13)) !!} TDS &gt; 180<br>
                            {!! cb(!empty($triase->sirkulasi17)) !!} TDS &gt; 120<br>
                            {!! cb(!empty($triase->sirkulasi21)) !!} Pendarahan<br>
                            {!! cb(!empty($triase->sirkulasi26)) !!} Dehidrasi
                        </td>
                        <td>
                            {!! cb(!empty($triase->sirkulasi4)) !!} Nadi Kuat<br>
                            {!! cb(!empty($triase->sirkulasi9)) !!} Frek Nadi Normal<br>
                            {!! cb(!empty($triase->sirkulasi14)) !!} TDS 100 -120<br>
                            {!! cb(!empty($triase->sirkulasi18)) !!} TDS 70 - 90<br>
                            {!! cb(!empty($triase->sirkulasi22)) !!} Muntah atau diare tanpa dehidrasi
                        </td>
                        <td>
                            {!! cb(!empty($triase->sirkulasi5)) !!} Nadi Kuat<br>
                            {!! cb(!empty($triase->sirkulasi10)) !!} Frek Nadi normal<br>
                            {!! cb(!empty($triase->sirkulasi15)) !!} TDS 100 - 120<br>
                            {!! cb(!empty($triase->sirkulasi19)) !!} TDD 70 - 90
                        </td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">GEJALA SPESIFIK</td>
                        <td></td>
                        <td>
                            {!! cb(!empty($triase->gejala_respirasi1)) !!} Nyeri dada<br>
                            {!! cb(!empty($triase->gejala_respirasi5)) !!} Sepsis<br>
                            {!! cb(!empty($triase->gejala_respirasi9)) !!} Nyeri Hebat<br>
                            {!! cb(!empty($triase->gejala_respirasi13)) !!} Multiple Trauma<br>
                            {!! cb(!empty($triase->gejala_respirasi17)) !!} Trauma Lokal Parah<br>
                            {!! cb(!empty($triase->gejala_respirasi21)) !!} Racun / bisa / obat resiko tinggi<br>
                            {!! cb(!empty($triase->gejala_respirasi24)) !!} Pasien Psikiatri ngamuk<br>
                            {!! cb(!empty($triase->gejala_respirasi27)) !!} Defisit Neurologi hiper akut (&lt;3 hari)<br>
                            {!! cb(!empty($triase->gejala_respirasi28)) !!} Riwayat Kejang bertambah sering &ge; 5x sehari<br>
                            {!! cb(!empty($triase->gejala_respirasi29)) !!} Nyeri kepala hebat mendadak (VAS &ge; 8)
                        </td>
                        <td>
                            {!! cb(!empty($triase->gejala_respirasi2)) !!} Demam, pasien imunosupresi<br>
                            {!! cb(!empty($triase->gejala_respirasi6)) !!} Nyeri sedang - berat<br>
                            {!! cb(!empty($triase->gejala_respirasi14)) !!} Trauma tungkai - deformitas laserasi parah, crush<br>
                            {!! cb(!empty($triase->gejala_respirasi18)) !!} Gangguan sensasi, nadi pada tungkai<br>
                            {!! cb(!empty($triase->gejala_respirasi22)) !!} Gelisah psikosis<br>
                            {!! cb(!empty($triase->gejala_respirasi25)) !!} Defisit neurologis akut dan sub akut (&lt; 7 hari s/d 3 minggu)
                        </td>
                        <td>
                            {!! cb(!empty($triase->gejala_respirasi3)) !!} Aspirasi, tanpa sesak<br>
                            {!! cb(!empty($triase->gejala_respirasi7)) !!} Trauma dada/nyeri tanpa sesak<br>
                            {!! cb(!empty($triase->gejala_respirasi11)) !!} Trauma dada/nyeri tanpa sesak<br>
                            {!! cb(!empty($triase->gejala_respirasi15)) !!} Nyeri sedang<br>
                            {!! cb(!empty($triase->gejala_respirasi19)) !!} Trauma tungkai ringan<br>
                            {!! cb(!empty($triase->gejala_respirasi23)) !!} Peradangan sendi<br>
                            {!! cb(!empty($triase->gejala_respirasi26)) !!} Reaksi Konversi
                        </td>
                        <td>
                            {!! cb(!empty($triase->gejala_respirasi4)) !!} Nyeri ringan<br>
                            {!! cb(!empty($triase->gejala_respirasi8)) !!} Luka Kecil<br>
                            {!! cb(!empty($triase->gejala_respirasi12)) !!} Pasien Kontrol<br>
                            {!! cb(!empty($triase->gejala_respirasi16)) !!} Imunisasi<br>
                            {!! cb(!empty($triase->gejala_respirasi20)) !!} Pasien Psikiatri Kronis
                        </td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">TANDA DAN GEJALA SESUAI PEDOMAN PRAKTIK KLINIS (PPK) SMF</td>
                        <td>{!! cb(!empty($triase->ats1lain)) !!} {{ $triase->ats1lain ?? '...............' }}</td>
                        <td>{!! cb(!empty($triase->ats2lain)) !!} {{ $triase->ats2lain ?? '...............' }}</td>
                        <td>{!! cb(!empty($triase->ats3lain)) !!} {{ $triase->ats3lain ?? '...............' }}</td>
                        <td>{!! cb(!empty($triase->ats4lain)) !!} {{ $triase->ats4lain ?? '...............' }}</td>
                        <td>{!! cb(!empty($triase->ats5lain)) !!} {{ $triase->ats5lain ?? '...............' }}</td>
                    </tr>

                    <!-- KONDISI 2: TRIASE ANAK -->
                @elseif($triase->jenis_triase == 'anak')
                    <tr class="xs-text">
                        <td class="text-bold">KESADARAN</td>
                        <td>{!! cb(!empty($triase->kesadaran1)) !!} Tidak ada</td>
                        <td>
                            {!! cb(!empty($triase->kesadaran2)) !!} Penurunan Kesadaran<br>
                            {!! cb(!empty($triase->kesadaran6)) !!} Letargis
                        </td>
                        <td>
                            {!! cb(!empty($triase->kesadaran3)) !!} Unconsable<br>
                            {!! cb(!empty($triase->kesadaran7)) !!} Atypical Behaviour<br>
                            {!! cb(!empty($triase->kesadaran9)) !!} Tidak mau menetek
                        </td>
                        <td>
                            {!! cb(!empty($triase->kesadaran4)) !!} Consable<br>
                            {!! cb(!empty($triase->kesadaran8)) !!} Atypical Behaviour<br>
                            {!! cb(!empty($triase->kesadaran10)) !!} Tidak ada riwayat
                        </td>
                        <td>{!! cb(!empty($triase->kesadaran5)) !!} Tidak ada perubahan perilaku atau tanda vital</td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">UPAYA NAFAS</td>
                        <td>{!! cb(!empty($triase->upaya1)) !!} Gagal Nafas</td>
                        <td>
                            {!! cb(!empty($triase->upaya2)) !!} RR &lt; normal +/- 2 SD<br>
                            {!! cb(!empty($triase->upaya6)) !!} RR &gt; normal +/- 2 SD<br>
                            {!! cb(!empty($triase->upaya8)) !!} Stridor Jelas<br>
                            {!! cb(!empty($triase->upaya10)) !!} Distress Nafas
                        </td>
                        <td>
                            {!! cb(!empty($triase->upaya3)) !!} RR &lt; normal +/- 1 SD<br>
                            {!! cb(!empty($triase->upaya7)) !!} RR &gt; normal +/- 1 SD<br>
                            {!! cb(!empty($triase->upaya9)) !!} Stridor<br>
                            {!! cb(!empty($triase->upaya11)) !!} Distress nafas ringan
                        </td>
                        <td>{!! cb(!empty($triase->upaya4)) !!} Laju nafas Normal Sesuai Usia</td>
                        <td>{!! cb(!empty($triase->upaya5)) !!} Laju nafas normal sesuai usia</td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">SIRKULASI</td>
                        <td>
                            {!! cb(!empty($triase->sirkulasi1)) !!} Henti jantung<br>
                            {!! cb(!empty($triase->sirkulasi6)) !!} Syok<br>
                            {!! cb(!empty($triase->sirkulasi9)) !!} Sianosis
                        </td>
                        <td>
                            {!! cb(!empty($triase->sirkulasi2)) !!} RR &lt; normal +/- 2 SD<br>
                            {!! cb(!empty($triase->sirkulasi7)) !!} RR &gt; normal +/- 2 SD<br>
                            {!! cb(!empty($triase->sirkulasi10)) !!} Waktu pengisian kapiler &gt; 4 detik
                        </td>
                        <td>
                            {!! cb(!empty($triase->sirkulasi3)) !!} RR &lt; normal +/- 1 SD<br>
                            {!! cb(!empty($triase->sirkulasi8)) !!} RR &gt; normal +/- 1 SD<br>
                            {!! cb(!empty($triase->sirkulasi11)) !!} Waktu pengisian kapiler &gt; 2 detik
                        </td>
                        <td>{!! cb(!empty($triase->sirkulasi4)) !!} Laju nadi normal sesuai usia</td>
                        <td>{!! cb(!empty($triase->sirkulasi5)) !!} Laju nadi normal sesuai nadi</td>
                    </tr>
                    <tr>
                        <td colspan="6" style="padding: 0;">
                            <div class="text-center text-bold xs-text" style="padding: 2px;">
                                Tabel Respiratory Rate (RR) dan Heart Rate (HR) Pada Anak Sesuai Usia<br>
                                (Lingkari RR dan HR sesuai dengan Kategori usia)
                            </div>
                            <table class="bordered xs-text text-center">
                                <tr>
                                    <th rowspan="2">Usia</th>
                                    <th colspan="3">Respiratory Rate (RR)</th>
                                    <th colspan="3">Heart Rate (HR)</th>
                                </tr>
                                <tr>
                                    <th>+/-2 SD</th>
                                    <th>+/-1 SD</th>
                                    <th>Batas Normal</th>
                                    <th>+/-2 SD</th>
                                    <th>+/-1 SD</th>
                                    <th>Batas Normal</th>
                                </tr>
                                <tr>
                                    <td>Lahir - 3 Bulan</td>
                                    <td>10 - 80</td>
                                    <td>20 - 70</td>
                                    <td>30 - 60</td>
                                    <td>40 - 230</td>
                                    <td>65 - 205</td>
                                    <td>90 - 180</td>
                                </tr>
                                <tr>
                                    <td>2 Bulan - 6 Bulan</td>
                                    <td>10 - 80</td>
                                    <td>20 - 70</td>
                                    <td>30 - 60</td>
                                    <td>40 - 210</td>
                                    <td>63 - 180</td>
                                    <td>80 - 160</td>
                                </tr>
                                <tr>
                                    <td>6 Bulan - 1 tahun</td>
                                    <td>10 - 60</td>
                                    <td>17 - 55</td>
                                    <td>25 - 45</td>
                                    <td>40 - 180</td>
                                    <td>60 - 160</td>
                                    <td>80 - 140</td>
                                </tr>
                                <tr>
                                    <td>1 Tahun - 3 Tahun</td>
                                    <td>10 - 40</td>
                                    <td>15 - 35</td>
                                    <td>20 - 30</td>
                                    <td>40 - 165</td>
                                    <td>58 - 145</td>
                                    <td>75 - 130</td>
                                </tr>
                                <tr>
                                    <td>6 Tahun</td>
                                    <td>10 - 80</td>
                                    <td>20 - 70</td>
                                    <td>30 - 60</td>
                                    <td>40 - 210</td>
                                    <td>63 - 180</td>
                                    <td>80 - 160</td>
                                </tr>
                                <tr>
                                    <td>10 Tahun</td>
                                    <td>8 - 26</td>
                                    <td>10 - 24</td>
                                    <td>14 - 20</td>
                                    <td>30 - 120</td>
                                    <td>45 - 105</td>
                                    <td>60 - 90</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">SYSTEM RESPIRASI</td>
                        <td>
                            {!! cb(!empty($triase->gejala_respirasi1)) !!} Gangguan Saluran nafas<br>
                            {!! cb(!empty($triase->gejala_respirasi5)) !!} Gagal nafas<br>
                            {!! cb(!empty($triase->gejala_respirasi9)) !!} T thorax disertai distress nafas
                        </td>
                        <td>
                            {!! cb(!empty($triase->gejala_respirasi2)) !!} Stridor Jelas<br>
                            {!! cb(!empty($triase->gejala_respirasi6)) !!} Distress Nafas<br>
                            {!! cb(!empty($triase->gejala_respirasi10)) !!} Asma Berat<br>
                            {!! cb(!empty($triase->gejala_respirasi13)) !!} Aspirasi benda asing dengan distress nafas<br>
                            {!! cb(!empty($triase->gejala_respirasi15)) !!} Trauma inhaled / keracunan
                        </td>
                        <td>
                            {!! cb(!empty($triase->gejala_respirasi3)) !!} Stridor<br>
                            {!! cb(!empty($triase->gejala_respirasi7)) !!} Distress nafas ringan<br>
                            {!! cb(!empty($triase->gejala_respirasi11)) !!} Serangan Asma sedang<br>
                            {!! cb(!empty($triase->gejala_respirasi14)) !!} Aspirasi Benda asing<br>
                            {!! cb(!empty($triase->gejala_respirasi16)) !!} Batuk berulang dengan distress nafas
                        </td>
                        <td>
                            {!! cb(!empty($triase->gejala_respirasi4)) !!} Serangan asma ringan<br>
                            {!! cb(!empty($triase->gejala_respirasi8)) !!} Laju nadi normal sesuai usia<br>
                            {!! cb(!empty($triase->gejala_respirasi12)) !!} Kemungkinan aspirasi benda asing tanpa distress nafas<br>
                            {!! cb(!empty($triase->gejala_respirasi12)) !!} Trauma thorax minor tanpa distress nafas
                        </td>
                        <td></td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">SYSTEM KARDIOVASKULAR</td>
                        <td>
                            {!! cb(!empty($triase->kardio1)) !!} Hipotensi<br>
                            {!! cb(!empty($triase->kardio6)) !!} Pendarahan yang memerlukan kontrol bedah
                        </td>
                        <td>
                            {!! cb(!empty($triase->kardio2)) !!} Takikardia ++<br>
                            {!! cb(!empty($triase->kardio7)) !!} Bradikardia<br>
                            {!! cb(!empty($triase->kardio9)) !!} Dehidrasi Berat<br>
                            {!! cb(!empty($triase->kardio11)) !!} Pendarahan Masif Tidak Terkontrol
                        </td>
                        <td>
                            {!! cb(!empty($triase->kardio3)) !!} Takikardia<br>
                            {!! cb(!empty($triase->kardio8)) !!} Dehidrasi<br>
                            {!! cb(!empty($triase->kardio10)) !!} Pendarahan ringan tidak terkontrol
                        </td>
                        <td>{!! cb(!empty($triase->kardio4)) !!} Nyeri Dada</td>
                        <td>{!! cb(!empty($triase->kardio5)) !!} Tidak ada Dehidrasi</td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">SYSTEM PERSARAFAN</td>
                        <td>
                            {!! cb(!empty($triase->pernafasan1)) !!} Trauma Kepala Berat<br>
                            {!! cb(!empty($triase->pernafasan5)) !!} GCS &lt; 10<br>
                            {!! cb(!empty($triase->pernafasan9)) !!} Kejang Berulang<br>
                            {!! cb(!empty($triase->pernafasan12)) !!} Tidak Sadar
                        </td>
                        <td>
                            {!! cb(!empty($triase->pernafasan2)) !!} Trauma kepala sedang<br>
                            {!! cb(!empty($triase->pernafasan6)) !!} GCS &lt; 13<br>
                            {!! cb(!empty($triase->pernafasan10)) !!} Penurunan kesadaran<br>
                            {!! cb(!empty($triase->pernafasan10)) !!} Sakit kepala berat mendadak<br>
                            {!! cb(!empty($triase->pernafasan10)) !!} Disfungsi Shunt
                        </td>
                        <td>
                            {!! cb(!empty($triase->pernafasan3)) !!} Trauma Kepala Sedang<br>
                            {!! cb(!empty($triase->pernafasan7)) !!} GCS &lt; 15<br>
                            {!! cb(!empty($triase->pernafasan7)) !!} Riwayat penurunan kesadaran<br>
                            {!! cb(!empty($triase->pernafasan11)) !!} Sakit kepala kronis<br>
                            {!! cb(!empty($triase->pernafasan14)) !!} Kemungkinan Disfungsi Shunt<br>
                            {!! cb(!empty($triase->pernafasan19)) !!} Kejang
                        </td>
                        <td>
                            {!! cb(!empty($triase->pernafasan4)) !!} Trauma Kepala ringan tanpa muntah dan penurunan kesadaran<br>
                            {!! cb(!empty($triase->pernafasan8)) !!} Sakit kepala kronis
                        </td>
                        <td></td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">CHILD ABUSE</td>
                        <td>{!! cb(!empty($triase->abuse1)) !!} Daerah Konflik</td>
                        <td>{!! cb(!empty($triase->abuse2)) !!} Memiliki risiko child abuse</td>
                        <td>{!! cb(!empty($triase->abuse3)) !!} Mengalami kekerasan fisik atau kekerasan seksual &lt; 48 jam</td>
                        <td>{!! cb(!empty($triase->abuse4)) !!} Riwayat adanya kekerasan dalam keluarga</td>
                        <td></td>
                    </tr>
                    <tr class="xs-text">
                        <td class="text-bold">LAIN - LAIN</td>
                        <td>
                            {!! cb(!empty($triase->lain1)) !!} Anafilaksis<br>
                            {!! cb(!empty($triase->lain1)) !!} DM dengan penurunan kesadaran
                        </td>
                        <td>
                            {!! cb(!empty($triase->lain2)) !!} Tampak letargis<br>
                            {!! cb(!empty($triase->lain6)) !!} Bayi &lt; 7 hari<br>
                            {!! cb(!empty($triase->lain9)) !!} Bayi 3-36 hari dengan suhu 38 dan tampak toksik<br>
                            {!! cb(!empty($triase->lain12)) !!} Gangguan Pendarahan<br>
                            {!! cb(!empty($triase->lain15)) !!} KAD
                        </td>
                        <td>
                            {!! cb(!empty($triase->lain3)) !!} Unconsolable infant<br>
                            {!! cb(!empty($triase->lain7)) !!} Bayi 3 - 36 bulan dengan suhu &gt; 38.5 &deg;C<br>
                            {!! cb(!empty($triase->lain10)) !!} Reaksi alergi sedang<br>
                            {!! cb(!empty($triase->lain13)) !!} Kesulitan makan pada bayi
                        </td>
                        <td>
                            {!! cb(!empty($triase->lain4)) !!} Bayi Rewel<br>
                            {!! cb(!empty($triase->lain8)) !!} Bayi &gt; 36 bulan dengan suhu &gt; 38 &deg;C dan tidak tampak
                            toksik<br>
                            {!! cb(!empty($triase->lain11)) !!} Reaksi alergi lokal<br>
                            {!! cb(!empty($triase->lain11)) !!} Perilaku Atipikal
                        </td>
                        <td></td>
                    </tr>
                    <tr class="xs-text">
                        <td></td>
                        <td>{{ $triase->ats1lain ?? '' }}</td>
                        <td>{{ $triase->ats2lain ?? '' }}</td>
                        <td>{{ $triase->ats3lain ?? '' }}</td>
                        <td>{{ $triase->ats4lain ?? '' }}</td>
                        <td>{{ $triase->ats5lain ?? '' }}</td>
                    </tr>
                @endif
            </table>
        @endif
    </div>

    <div class="page-break"></div>

    <!-- ===================================================================== -->
    <!-- HALAMAN 3 : REKAM MEDIS GAWAT DARURAT TRIASE 2 (RM.02.03-IGD/REV.02/19)-->
    <!-- ===================================================================== -->
    <div class="form-code">RM.02.03-IGD/REV.02/19</div>
    <div class="main-container">
        <table class="header-table">
            <tr>
                <td style="width: 52%;">
                    <table>
                        <tr>
                            <td style="width: 55px; border:none; text-align:center;">
                                @if ($logoBase64)
                                    <img src="{{ $logoBase64 }}" style="width: 45px;">
                                @endif
                            </td>
                            <td style="border:none; text-align:center;">
                                <div class="hospital-name">PEMERINTAH KABUPATEN CIREBON</div>
                                <div class="hospital-name">RUMAH SAKIT UMUM DAERAH WALED</div>
                                <div class="hospital-addr">Jl. Prabu Kiansantang No. 4</div>
                                <div class="hospital-addr">Telp. 0231 - 661126 Fax. 0231 - 664091 Cirebon</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td rowspan="2" style="width: 48%; vertical-align: middle;">
                    <table style="font-size: 9.5pt;">
                        <tr>
                            <td style="border:none; width: 65px;">Nama</td>
                            <td style="border:none; width: 10px;">:</td>
                            <td style="border:none;">{{ $pasien->nama_px ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">Tgl. Lahir</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $tgllahir }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">No. RM</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $pasien->no_rm ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">NIK</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $pasien->nik_bpjs ?? '' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td class="form-title">REKAM MEDIS GAWAT DARURAT TRIASE</td>
            </tr>
        </table>

        <div style="padding: 5px; border-bottom: 1px solid #000;" class="small-text">
            <span class="text-bold">Tanda Vital :</span> &nbsp;
            TD : {{ $ttv->tekanan_darah ?? '' }} mmHg &nbsp;&nbsp;
            Nadi : {{ $ttv->frekuensi_nadi ?? '' }} x/menit &nbsp;&nbsp;
            Frekuensi Pernafasan : {{ $ttv->frekuensi_nafas ?? '' }} x/menit &nbsp;&nbsp;
            Suhu : {{ $ttv->suhu ?? '' }} &deg;C &nbsp;&nbsp;
            SPO2 : {{ $ttv->SPO2 ?? '' }} %
        </div>

        @if ($triase)
            <table class="bordered">
                <tr>
                    <td style="width: 50%;">
                        <div class="small-text">Pastikan tanda pada gambar sesuai ketentuan yang ditetapkan</div>
                        <div style="text-align: center; margin: 8px 0;">
                            @if ($gambarTriase)
                                <img src="{{ $gambarTriase }}"
                                    style="max-width: 100%; height: 150px; object-fit: contain;">
                            @endif
                        </div>
                        <div class="small-text" style="line-height: 1.4;">
                            <b>V</b> di area yang LEBAM / OEDEMA<br>
                            <b>O</b> di area yang terdapat SAYATAN<br>
                            <b>X</b> di area yang terdapat LUKA<br>
                            <b>+</b> di area yang terdapat BENJOLAN
                        </div>
                    </td>
                    <td style="width: 50%; line-height: 1.6;" class="small-text">
                        <div class="text-bold">Kesadaran :</div>
                        <div>
                            {!! cb(!empty($triase->kesadaran_1)) !!} Compos Mentis &nbsp;&nbsp;
                            {!! cb(!empty($triase->kesadaran_2)) !!} Letargik &nbsp;&nbsp;
                            {!! cb(!empty($triase->kesadaran_3)) !!} {{ $triase->kesadaran_3 ?? '....................' }}
                        </div>

                        <div class="text-bold" style="margin-top: 10px;">Status Psikologis :</div>
                        <div>
                            {!! cb(!empty($triase->status_psikologis)) !!} {{ $triase->status_psikologis ?? 'Marah' }} &nbsp;&nbsp;
                            {!! cb(!empty($triase->status_psikologis1)) !!} {{ $triase->status_psikologis1 ?? 'Depresi' }} &nbsp;&nbsp;
                            {!! cb(!empty($triase->status_psikologis2)) !!} {{ $triase->status_psikologis2 ?? 'Takut' }}
                        </div>
                        <div>
                            {!! cb(!empty($triase->status_psikologis3)) !!} {{ $triase->status_psikologis3 ?? 'Gelisah' }} &nbsp;&nbsp;
                            {!! cb(!empty($triase->status_psikologis4)) !!} {{ $triase->status_psikologis4 ?? 'Psikotik' }} &nbsp;&nbsp;
                            {!! cb(!empty($triase->status_psikologis5)) !!} {{ $triase->status_psikologis5 ?? 'Cemas' }}
                        </div>
                        <div>
                            {!! cb(!empty($triase->status_psikologis6)) !!} Kecenderungan Bunuh diri
                        </div>
                        <div>
                            {!! cb(!empty($triase->status_psikologis7)) !!} {{ $triase->status_psikologis7 ?? 'Tidak Ada Masalah' }}
                        </div>
                        <div>
                            {!! cb(!empty($triase->status_psikologis9)) !!}
                            {{ !empty($triase->status_psikologis9) ? 'Lain-lain sebutkan ' . $triase->status_psikologis9 : 'Lain-lain, sebutkan.............' }}
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">Keluhan Utama : {{ $triase->keluhan_utama ?? '' }}</td>
                </tr>
                <tr>
                    <td colspan="2">Pemeriksaan fisik (temuan signifikan) :
                        {{ str_replace("\n", ' ', $assesdok->secondary_survey ?? '') }}</td>
                </tr>
                <tr>
                    <td colspan="2">Diagnosa Triase : {{ $triase->diagnosa_triase ?? '' }}</td>
                </tr>
                <tr>
                    <td colspan="2">Tata Laksana : {{ $triase->tata_laksana ?? '' }}</td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div class="text-bold">Tindak Lanjut</div>
                        <div>Dikirim Ke Ruang Tindak : {{ $triase->tindak_lanjut ?? '' }}</div>
                    </td>
                </tr>
                <tr>
                    <td>Cara Keluar dari Instalasi Gawat Darurat : {{ $assesdok->cara_pulang ?? '' }}</td>
                    <td>Keadaan pada saat keluar : {{ $assesdok->keadaan_pulang ?? '' }}</td>
                </tr>
            </table>

            <table style="margin-top: 15px; margin-bottom: 10px;">
                <tr>
                    <td style="width: 60%; vertical-align: top;">
                        Pasien keluar dari triage, tanggal {{ $tglklrtriase }} Jam : {{ $jamklrtriase }} WIB
                    </td>
                    <td style="width: 40%; text-align: center;">
                        <div>Dokter Triage</div>
                        <div style="height: 55px; margin: 5px 0;">
                            @if ($qrBase64)
                                <img src="{{ $qrBase64 }}" style="width: 50px; height: 50px;">
                            @endif
                        </div>
                        @php
                            $paramedis = collect([
                                $assesdok->nama_paramedis ?? null,
                                $assesdok->nama_paramedis2 ?? null,
                            ])
                                ->map(fn($v) => trim((string) $v))
                                ->filter()
                                ->first();
                        @endphp

                        @if ($paramedis)
                            <div>({{ $paramedis }})</div>
                        @endif
                    </td>
                </tr>
            </table>
        @else
            <table class="bordered">
                <tr>
                    <td style="height: 30px;">Keluhan Utama :</td>
                </tr>
                <tr>
                    <td style="height: 30px;">Pemeriksaan fisik (temuan signifikan) :</td>
                </tr>
                <tr>
                    <td style="height: 30px;">Diagnosa Triase :</td>
                </tr>
                <tr>
                    <td style="height: 45px;">Tata Laksana :</td>
                </tr>
            </table>
        @endif
    </div>

    <div class="page-break"></div>

    <!-- ===================================================================== -->
    <!-- HALAMAN 4 : ASESMEN MEDIS IGD (RM.03.01-IGD/REV.02/19)                -->
    <!-- ===================================================================== -->
    <div class="form-code">RM.03.01-IGD/REV.02/19</div>
    <div class="main-container">
        <table class="header-table">
            <tr>
                <td style="width: 52%;">
                    <table>
                        <tr>
                            <td style="width: 55px; border:none; text-align:center;">
                                @if ($logoBase64)
                                    <img src="{{ $logoBase64 }}" style="width: 45px;">
                                @endif
                            </td>
                            <td style="border:none; text-align:center;">
                                <div class="hospital-name">PEMERINTAH KABUPATEN CIREBON</div>
                                <div class="hospital-name">RUMAH SAKIT UMUM DAERAH WALED</div>
                                <div class="hospital-addr">Jl. Prabu Kiansantang No. 4</div>
                                <div class="hospital-addr">Telp. 0231 - 661126 Fax. 0231 - 664091 Cirebon</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td rowspan="2" style="width: 48%; vertical-align: middle;">
                    <table style="font-size: 9.5pt;">
                        <tr>
                            <td style="border:none; width: 65px;">Nama</td>
                            <td style="border:none; width: 10px;">:</td>
                            <td style="border:none;">{{ $pasien->nama_px ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">Tgl. Lahir</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $tgllahir }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">No. RM</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $pasien->no_rm ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="border:none;">NIK</td>
                            <td style="border:none;">:</td>
                            <td style="border:none;">{{ $pasien->nik_bpjs ?? '' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td class="form-title" style="font-size: 9.5pt;">ASESMEN MEDIS INSTALASI GAWAT DARURAT (IGD)</td>
            </tr>
        </table>

        <!-- Informasi Kunjungan -->
        <table class="small-text" style="border-bottom: 1px solid #000;">
            <tr>
                <td style="width: 50%;">
                    <table>
                        <tr>
                            <td style="width: 110px; padding:1px;">Tanggal Kunjungan</td>
                            <td style="padding:1px;">: {{ $tglmasuk }} &nbsp; jam : {{ $jammasuk }} WIB</td>
                        </tr>
                        <tr>
                            <td style="padding:1px;">Sumber Data</td>
                            <td style="padding:1px;">: {{ $triase->sumber_informasi ?? '' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:1px;">Macam Kasus</td>
                            <td style="padding:1px;">: {{ $assesdok->macam_kasus ?? '' }}</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 50%;">
                    <table>
                        <tr>
                            <td style="width: 110px; padding:1px;">Tanggal Assesmen</td>
                            <td style="padding:1px;">: {{ $tglass }} &nbsp; jam : {{ $jamass }} WIB</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        @if ($triase)
            <!-- Kotak TTV -->
            <table class="small-text" style="border-bottom: 1px solid #000;">
                <tr>
                    <td style="width: 50%;">
                        <table>
                            <tr>
                                <td style="width: 110px; padding:1px;">Keadaan Umum</td>
                                <td style="padding:1px;">: {{ $ttv->keadaan_umum ?? '' }}</td>
                            </tr>
                            <tr>
                                <td style="padding:1px;">Berat Badan</td>
                                <td style="padding:1px;">: {{ $ttv->berat_badan ?? '' }} KG</td>
                            </tr>
                            <tr>
                                <td style="padding:1px;">Tekanan Darah</td>
                                <td style="padding:1px;">: {{ $ttv->tekanan_darah ?? '' }} mm Hg</td>
                            </tr>
                            <tr>
                                <td style="padding:1px;">Frekuensi Nafas</td>
                                <td style="padding:1px;">: {{ $ttv->frekuensi_nafas ?? '' }} x / menit</td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 50%;">
                        <table>
                            <tr>
                                <td style="width: 110px; padding:1px;">Kesadaran</td>
                                <td style="padding:1px;">: {{ $ttv->kesadaran ?? '' }}</td>
                            </tr>
                            <tr>
                                <td style="padding:1px;">Tinggi Badan</td>
                                <td style="padding:1px;">: {{ $ttv->tinggi_badan ?? '' }} cm</td>
                            </tr>
                            <tr>
                                <td style="padding:1px;">Frekuensi Nadi</td>
                                <td style="padding:1px;">: {{ $ttv->frekuensi_nadi ?? '' }} x / menit</td>
                            </tr>
                            <tr>
                                <td style="padding:1px;">Suhu</td>
                                <td style="padding:1px;">: {{ $ttv->suhu ?? '' }} &deg;C</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- Anamnesis -->
            <div style="padding: 5px; line-height: 1.4;">
                <div><span class="text-bold">Keluhan Utama :</span> {{ $assesdok->keluhan_utama ?? '' }}</div>
                <div><span class="text-bold">Anamnesis :</span> {{ $assesdok->anamnesa ?? '' }}</div>
                <div><span class="text-bold">Riwayat Alergi :</span> {{ $riwayatpenyakit }}</div>
            </div>

            <!-- Rekonsiliasi Obat -->
            <table class="bordered small-text">
                <tr>
                    <th colspan="3" class="text-center">Rekonsiliasi Obat dan Data Obat Pasien Yang di Gunakan Saat
                        Masuk Rumah Sakit</th>
                </tr>
                <tr>
                    <td style="width: 45%;">Nama Obat yang di gunakan saat akan masuk rumah sakit</td>
                    <td style="width: 35%;">Aturan pakai dosis dan rute pemberian</td>
                    <td style="width: 20%;">dilanjutkan</td>
                </tr>
                @if (!empty($riwayatrekonobat))
                    @foreach ($riwayatrekonobat as $d)
                        <tr>
                            <td>{{ $d->nama_obat }}</td>
                            <td>{{ $d->aturan_pakai }}</td>
                            <td>{{ $d->lanjut }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                @else
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                @endif
            </table>

            <!-- Pemeriksaan Fisik -->
            <div style="padding: 5px; border-bottom: 1px solid #000;">
                <div class="text-bold" style="margin-bottom: 4px;">Pemeriksaan Fisik :</div>
                <table>
                    <tr>
                        <td style="width: 48%; padding: 0;">
                            <span class="text-bold">Primary Survey :</span><br>
                            {!! nl2br(e($assesdok->primary_survey ?? '')) !!}
                        </td>
                        <td style="width: 52%; padding: 0;">
                            <span class="text-bold">Secondary Survey :</span><br>
                            {!! nl2br(e($assesdok->secondary_survey ?? '')) !!}
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Diagnosa Kerja -->
            <div style="padding: 4px 5px; border-bottom: 1px solid #000;">
                <span class="text-bold">Diagnosa Kerja :</span> {{ $assesdok->diagnosa_kerja ?? '' }}
            </div>

            <!-- Nilai Kritis Lab -->
            @if (!empty($kritislab))
                <div style="padding: 5px; border-bottom: 1px solid #000; overflow: hidden;">
                    <div class="cap-kritis">KRITIS Lab</div>
                    @foreach ($kritislab as $l)
                        <div class="small-text" style="margin-bottom: 4px;">
                            {{ $l->LisTanggalKirim }} - {{ $l->LisNama }} {{ $l->LisHasil }} {{ $l->LisSatuan }}
                            | Validator : {{ $l->Validasi1 }}<br>
                            {{ $l->HisTanggalTerima }} - Dokter Penanggung Jawab : {{ $l->DokterValidatorKode }}
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Nilai Kritis Radiologi -->
            @if (!empty($kritisrad))
                <div style="padding: 5px; border-bottom: 1px solid #000; overflow: hidden;">
                    <div class="cap-kritis">KRITIS RAD</div>
                    @foreach ($kritisrad as $r)
                        <div class="small-text" style="margin-bottom: 4px;">
                            {{ $r->nama_dpjp }} : {{ $r->kritis_radiologi }}
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Tata Laksana GP -->
            <div style="padding: 5px; border-bottom: 1px solid #000;">
                <span class="text-bold">Tata Laksana GP :</span> {{ $assesdok->tata_laksana ?? '' }}
            </div>

            <!-- TBAK -->
            <div class="text-center text-bold" style="padding: 3px; border-bottom: 1px solid #000;">TBAK</div>
            @foreach ($dpjp as $d)
                @php $penanda = ($d->status_raber == 1) ? 'RABER' : 'DPJP'; @endphp
                <div style="padding: 5px; border-bottom: 1px solid #000;">
                    <div><span class="text-bold">Advis :</span> {{ $d->tindakan_kedokteran }}</div>
                    <div class="text-right text-bold" style="margin-top: 3px;">Verifikasi {{ $penanda }}</div>

                    @if (empty($tindakan->user))
                        <div style="margin-top: 10px;">{{ $assesdok->nama_paramedis ?? '' }}</div>
                    @else
                        <table style="margin-top: 5px;">
                            <tr>
                                <td style="width: 50%; padding: 0;">
                                    @if ($qrBase64)
                                        <img src="{{ $qrBase64 }}" style="width: 35px; height: 35px;"><br>
                                    @endif
                                    {{ $tindakan->user }}
                                </td>
                                <td style="width: 50%; text-align: right; vertical-align: bottom; padding: 0;">
                                    {{ $d->nama_dpjp }}
                                </td>
                            </tr>
                        </table>
                    @endif
                </div>
            @endforeach

            <!-- Evaluasi 30 Menit -->
            <div style="padding: 4px 5px; border-bottom: 1px solid #000;">
                <span class="text-bold">Evaluasi (30 Menit Pertama) :</span> {{ $assesdok->tiga_pertama ?? '' }}
            </div>
            <div style="padding: 4px 5px; border-bottom: 1px solid #000;">
                <span class="text-bold">Evaluasi (30 Menit Kedua) :</span> {{ $assesdok->tiga_kedua ?? '' }}
            </div>

            <!-- Tindak Lanjut & Cara Keluar -->
            <table class="bordered small-text">
                <tr>
                    <td colspan="2" class="text-bold">Tindak Lanjut</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 4px;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="border:none; width: 50%; padding: 1px;">Keputusan Ke ruang
                                    {{ $pindahke }} Jam {{ $jampindah }} WIB</td>
                                <td style="border:none; width: 50%; padding: 1px;">Dikirim Ke ruang perawatan jam
                                    {{ $assesdok->kirim_ruang ?? '' }} WIB</td>
                            </tr>
                            <tr>
                                <td style="border:none; padding: 1px;">Keputusan Operasi</td>
                                <td style="border:none; padding: 1px;">Dikirim Ke ruang perawatan jam
                                    {{ $assesdok->jam_ro ?? '' }} WIB</td>
                            </tr>
                            <tr>
                                <td style="border:none; padding: 1px;">Keputusan ke kamar jenazah</td>
                                <td style="border:none; padding: 1px;">Dikirim Ke ruang perawatan jam
                                    {{ $assesdok->jam_km ?? '' }} WIB</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">Cara Keluar Dari Instalasi Gawat Darurat : {{ $assesdok->cara_pulang ?? '' }}
                    </td>
                </tr>
                <tr>
                    <td colspan="2">Keadaan Keluar : {{ $assesdok->keadaan_pulang ?? '' }}</td>
                </tr>
                <tr>
                    <td colspan="2">Pasien Keluar dari Instalasi Gawat Darurat, Tanggal : {{ $tglplg }}
                        &nbsp;&nbsp;&nbsp;&nbsp; Jam : {{ $jamplg }} WIB</td>
                </tr>
            </table>

            <!-- Tanda Tangan Dokter -->
            <div class="text-center text-bold" style="padding: 4px;">Yang Melakukan Assesmen</div>
            <table class="bordered text-center small-text">
                <tr>
                    <th style="width: 34%;">Tanggal dan Jam selesai Assesmen</th>
                    <th style="width: 33%;">Nama Dokter</th>
                    <th style="width: 33%;">Tanda Tangan</th>
                </tr>
                <tr>
                    <td style="height: 55px; vertical-align: middle;">Tanggal : {{ $tglasssls }} &nbsp; Jam :
                        {{ $jamasssls }}</td>
                    <td style="vertical-align: middle;">
                        {{ ($assesdok->nama_paramedis ?? '') . ($assesdok->nama_paramedis2 ?? '') }}</td>
                    <td style="vertical-align: middle;">
                        @if ($qrBase64)
                            <img src="{{ $qrBase64 }}" style="width: 45px; height: 45px;">
                        @endif
                    </td>
                </tr>
            </table>
        @endif
    </div>

</body>

</html>

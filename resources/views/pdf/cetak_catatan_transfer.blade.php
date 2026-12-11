<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catatan Transfer Pasien</title>
    <style>
        @page {
            margin: 12px 18px;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9.5pt;
            margin: 0;
            padding: 0;
            color: #000;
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
        td, th {
            vertical-align: top;
            padding: 2.5px 5px;
        }
        .bordered td, .bordered th {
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
            width: 9px;
            height: 9px;
            border: 1px solid #000;
            text-align: center;
            line-height: 8.5px;
            font-size: 8px;
            font-weight: bold;
            margin-right: 2px;
            font-family: DejaVu Sans, sans-serif;
        }
        .text-bold { font-weight: bold; }
        .text-center { text-align: center; }
        .small-text { font-size: 8.5pt; }
        .xs-text { font-size: 8pt; }
        .section-block {
            border-bottom: 1px solid #000;
            padding: 3px 5px;
        }
    </style>
</head>
<body>

@php
    function cb($checked) {
        return '<span class="cb">' . ($checked ? '✔' : '&nbsp;') . '</span>';
    }
@endphp

<div class="form-code">RM.01.01-RI/REV.03/22</div>
<div class="main-container">
    <!-- HEADER KERTAS -->
    <table class="header-table">
        <tr>
            <td style="width: 52%;">
                <table>
                    <tr>
                        <td style="width: 52px; border:none; text-align:center;">
                            @if($logoBase64)
                                <img src="{{ $logoBase64 }}" style="width: 42px; height: auto;">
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
                    <tr><td style="border:none; width: 65px; padding:1px 3px;">Nama</td><td style="border:none; width: 10px; padding:1px 3px;">:</td><td style="border:none; padding:1px 3px;">{{ $pasien->nama_px ?? '' }}</td></tr>
                    <tr><td style="border:none; padding:1px 3px;">Tgl. Lahir</td><td style="border:none; padding:1px 3px;">:</td><td style="border:none; padding:1px 3px;">{{ $tgllahir }}</td></tr>
                    <tr><td style="border:none; padding:1px 3px;">No. RM</td><td style="border:none; padding:1px 3px;">:</td><td style="border:none; padding:1px 3px;">{{ $pasien->no_rm ?? '' }}</td></tr>
                    <tr><td style="border:none; padding:1px 3px;">NIK</td><td style="border:none; padding:1px 3px;">:</td><td style="border:none; padding:1px 3px;">{{ $pasien->nik_bpjs ?? '' }}</td></tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="form-title">CATATAN TRANSFER PASIEN</td>
        </tr>
    </table>

    @if($tf)
        <!-- INFORMASI TRANSFER -->
        <table class="bordered small-text" style="border-top: none;">
            <tr><td>Ruang Asal : {{ $tf->ruangan_asal ?? '' }}</td></tr>
            <tr><td>Pindah ke : {{ $tf->pindah_ke ?? '' }} &nbsp;&nbsp; Tanggal : {{ $tglpindah }} &nbsp; Jam : {{ $jampindah }}</td></tr>
            <tr><td>Dokter yang merawat : {{ $tf->dokter_yang_merawat ?? '' }}</td></tr>
            <tr><td>Alasan Dirawat : {{ $tf->alasan_dirawat ?? '' }}</td></tr>
            <tr><td>Alasan Pindah : {{ $tf->alasan_pindah ?? '' }}</td></tr>
        </table>

        <!-- S (SITUATION) -->
        <div class="section-block">
            <div class="text-bold">S (Situation)</div>
            <div>Keluhan pasien terkini : {{ $tf->keluhan_pasien_terkini ?? '' }}</div>
        </div>

        <!-- B (BACKGROUND) -->
        <div class="section-block">
            <div class="text-bold" style="margin-bottom: 2px;">B (Background)</div>
            <div style="margin-bottom: 3px;">
                Kondisi Pasien Saat Pindah : Kesadaran : &nbsp;
                {!! cb(($tf->kondisi_kesadaran ?? '') == 'Compos Mentis') !!} Compos mentis &nbsp;&nbsp;
                {!! cb(($tf->kondisi_kesadaran ?? '') == 'Apatis') !!} Apatis &nbsp;&nbsp;
                {!! cb(($tf->kondisi_kesadaran ?? '') == 'Delirium') !!} Delirium &nbsp;&nbsp;
                {!! cb(($tf->kondisi_kesadaran ?? '') == 'Sopor') !!} Sopor &nbsp;&nbsp;
                {!! cb(($tf->kondisi_kesadaran ?? '') == 'gcs') !!} GCS : &nbsp;
                E: {{ $tf->gcs_e ?? '' }} &nbsp;&nbsp;
                M: {{ $tf->gcs_m ?? '' }} &nbsp;&nbsp;
                V: {{ $tf->gcs_v ?? '' }}
            </div>
        </div>

        <table class="bordered small-text" style="border-top: none;">
            <tr>
                <td>
                    Tekanan Darah : {{ $tf->tekanan_darah ?? '' }} mm Hg, &nbsp;
                    Nadi : {{ $tf->nadi ?? '' }} x/menit &nbsp;&nbsp;
                    Pernafasan : {{ $tf->pernafasan ?? '' }} x/menit, &nbsp;&nbsp;
                    Suhu : {{ $tf->suhu ?? '' }} &deg;C
                </td>
            </tr>
            <tr>
                <td>
                    Penggunaan Oksigen : {{ $tf->penggunaan_oksigen ?? '' }} L/menit, &nbsp;
                    Cairan Parenteral : {{ $tf->cairan_perenteral ?? '' }} ml/24jam &nbsp;&nbsp;
                    Transfusi : {{ $tf->transfusi ?? '' }} ml,
                </td>
            </tr>
            <tr>
                <td>
                    Penggunaan Cateter : {{ $tf->penggunaan_cateter ?? '' }} &nbsp;
                    Pemakaian Ke : {{ $tf->tgl_pemakaian ?? '' }}
                </td>
            </tr>
        </table>

        <div class="section-block small-text">
            <div style="margin-bottom: 2px;">Hasil Pemeriksaan Selama dirawat (Pemeriksaan Fisik &amp; Penunjang yang mendukung diagnosis)</div>
            <div>{{ $tf->hasil_pemeriksaan_selama_dirawat ?? '' }}</div>
            <div class="text-bold" style="margin-top: 4px;">Prosedur / Tindakan yang sudah di lakukan</div>
            <div>{{ $tf->tindakan_yang_sudah_dilakukan ?? '' }}</div>
        </div>

        <!-- A (ASSESSMENT) -->
        <div class="section-block small-text">
            <div class="text-bold">A (Assessment) :</div>
            <div>Diagnosa Medis : {{ $tf->diagnosa_medis ?? '' }}</div>
            <div>Diagnosa Keperawatan : {{ $tf->diagnosa_keperawatan ?? '' }}</div>
        </div>

        <!-- R (RECOMMENDATION) -->
        <div class="section-block small-text">
            <div class="text-bold">R (Recommendation) :</div>
            <div>Prosedur / Tindakan yang belum dilakukan / saran untuk mengatasi masalah Pasien :</div>
            <div>{{ $tf->tindakan_belum_dilakukan ?? '' }}</div>
        </div>

        <table class="bordered small-text" style="border-top: none;">
            <tr><td>Diet : {{ $tf->diet ?? '' }}</td></tr>
            <tr><td>Mobilisasi : {{ $tf->mobilisasi ?? '' }}</td></tr>
            <tr><td>Edukasi : {{ $tf->edukasi ?? '' }}</td></tr>
        </table>

        <!-- TABEL OBAT -->
        <table class="bordered small-text" style="border-top: none;">
            <thead>
                <tr class="text-bold text-center">
                    <th style="width: 5%;">NO</th>
                    <th style="width: 25%;">Nama Obat</th>
                    <th style="width: 13%;">Jumlah / Dosis</th>
                    <th style="width: 20%;">Aturan Pakai</th>
                    <th style="width: 37%;">Instruksi Khusus</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($obatplg))
                    @php $no = 1; @endphp
                    @foreach($obatplg as $k)
                        <tr class="text-center">
                            <td>{{ $no++ }}</td>
                            <td>{{ $k->nama_obat }}</td>
                            <td>{{ $k->dosis }}</td>
                            <td>{{ $k->jam_pemberian }}</td>
                            <td>{{ $k->instruksi_khusus }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                    <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                @endif
            </tbody>
        </table>

        <table class="bordered small-text" style="border-top: none;">
            <tr><td>Keterangan : Obat - obatan yang tidak di lanjutkan di retur ke instalasi farmasi</td></tr>
            <tr><td>Riwayat Alergi : {{ $tf->riwayat_alergi ?? '' }}</td></tr>
            <tr><td>Riwayat Nyeri : {{ $tf->program_nyeri ?? '' }}</td></tr>
        </table>

        <!-- RIWAYAT HAMBATAN & TINGKAT KEMAMPUAN FUNGSI -->
        <table class="bordered xs-text" style="border-top: none;">
            <tr class="text-center text-bold">
                <td colspan="3" style="width: 50%;">Riwayat Hambatan</td>
                <td colspan="4" style="width: 50%;">Tingkat Kemampuan Fungsi</td>
            </tr>
            <tr class="text-center">
                <td style="width: 16.6%;">Penglihatan</td>
                <td style="width: 16.7%;">Pendengaran</td>
                <td style="width: 16.7%;">Komunikasi</td>
                <td style="width: 27.5%;"></td>
                <td style="width: 7.5%;">M</td>
                <td style="width: 7.5%;">PP</td>
                <td style="width: 7.5%;">TM</td>
            </tr>
            <tr>
                <td>{!! cb(($tf->penglihatan ?? '') == 'Adekuat') !!} Adekuat</td>
                <td>{!! cb(($tf->pendengaran ?? '') == 'Earing Aid S/D') !!} Earing Aid S/D</td>
                <td>{!! cb(($tf->komunikasi ?? '') == 'Bicara Normal') !!} Bicara normal</td>
                <td>{!! cb(($tf->kf ?? '') == 'Bed Activity') !!} Bed Activity</td>
                <td class="text-center">{!! cb(!empty($tf->m_bed_activity)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->pp_bed_activity)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->tm_bed_activity)) !!}</td>
            </tr>
            <tr>
                <td>{!! cb(($tf->penglihatan ?? '') == 'Kacamata') !!} Kacamata</td>
                <td>{!! cb(($tf->pendengaran ?? '') == 'Tuli Sebagian') !!} Tuli Sebagian</td>
                <td>{!! cb(($tf->komunikasi ?? '') == 'Non Verbal') !!} Non Verbal</td>
                <td>{!! cb(($tf->kf ?? '') == 'Personal Hygiene') !!} Personal Hygiene</td>
                <td class="text-center">{!! cb(!empty($tf->m_personal_hygiene)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->pp_personal_hygiene)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->tm_personal_hygiene)) !!}</td>
            </tr>
            <tr>
                <td>{!! cb(($tf->penglihatan ?? '') == 'Buta') !!} Buta</td>
                <td>{!! cb(($tf->pendengaran ?? '') == 'Tuli Total') !!} Tuli Total</td>
                <td>{!! cb(($tf->komunikasi ?? '') == 'Afasia') !!} Afasia</td>
                <td>{!! cb(($tf->kf ?? '') == 'Dressing') !!} Dressing</td>
                <td class="text-center">{!! cb(!empty($tf->m_dressing)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->pp_dressing)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->tm_dressing)) !!}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td></td>
                <td>{!! cb(($tf->kf ?? '') == 'Eating') !!} Eating</td>
                <td class="text-center">{!! cb(!empty($tf->m_eating)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->pp_eating)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->tm_eating)) !!}</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td></td>
                <td>{!! cb(($tf->kf ?? '') == 'Transfer') !!} Transfer</td>
                <td class="text-center">{!! cb(!empty($tf->m_transfer)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->pp_transfer)) !!}</td>
                <td class="text-center">{!! cb(!empty($tf->tm_transfer)) !!}</td>
            </tr>
        </table>

        <!-- BARANG YANG DISERAHKAN & CATATAN KHUSUS -->
        <div class="section-block small-text">
            Barang - barang yang diserahkan : &nbsp;
            {!! cb(!empty($tf->barang_diserahkan_1)) !!} Rekam Medis Lengkap &nbsp;&nbsp;
            {!! cb(!empty($tf->barang_diserahkan_2)) !!} Thorax Foto &nbsp;&nbsp;
            {!! cb(!empty($tf->barang_diserahkan_3)) !!} USG &nbsp;&nbsp;
            {!! cb(!empty($tf->barang_diserahkan_4)) !!} CT Scan &nbsp;&nbsp;
            {!! cb(!empty($tf->barang_diserahkan_5)) !!} Echo &nbsp;&nbsp;
            {!! cb(!empty($tf->barang_diserahkan_6)) !!} EKG &nbsp;&nbsp;
            {!! cb(!empty($tf->barang_diserahkan_7)) !!} LAB
        </div>

        <div class="section-block small-text">
            Catatan Khusus :
        </div>

        <!-- KRITERIA INTENSIF (JIKA status_intensif == 1) -->
        @if(($tf->status_intensif ?? 0) == 1)
            <div class="section-block xs-text" style="line-height: 1.45;">
                <div class="text-bold">Kriteria Masuk ICU :</div>
                <div>
                    {!! cb(($tf->kriteria_masuk_icu ?? '') == 'Prioritas 1') !!} Prioritas 1 &nbsp;&nbsp;
                    {!! cb(($tf->kriteria_masuk_icu ?? '') == 'Prioritas 2') !!} Prioritas 2 &nbsp;&nbsp;
                    {!! cb(($tf->kriteria_masuk_icu ?? '') == 'Prioritas 3') !!} Prioritas 3 &nbsp;&nbsp;
                    {!! cb(($tf->kriteria_masuk_icu ?? '') == 'Pengecualian') !!} Pengecualian
                </div>

                <div class="text-bold" style="margin-top: 3px;">Kriteria Keluar ICU :</div>
                <div>
                    {!! cb(($tf->kriteria_keluar_icu ?? '') == 'Prioritas 1') !!} Prioritas 1 &nbsp;&nbsp;
                    {!! cb(($tf->kriteria_keluar_icu ?? '') == 'Prioritas 2') !!} Prioritas 2 &nbsp;&nbsp;
                    {!! cb(($tf->kriteria_keluar_icu ?? '') == 'Prioritas 3') !!} Prioritas 3 &nbsp;&nbsp;
                    {!! cb(($tf->kriteria_keluar_icu ?? '') == 'Pengecualian') !!} Pengecualian
                </div>

                <div class="text-bold" style="margin-top: 3px;">Kriteria Masuk PICU :</div>
                <div>{!! cb(($tf->kriteria_masuk_picu ?? '') == 'Pasien dengan penyakit akut (life threatening)') !!} Pasien dengan penyakit akut (life threatening)</div>
                <div>{!! cb(($tf->kriteria_masuk_picu ?? '') == 'Environmental injury. Pasien perlu pemantauan khusus') !!} Environmental injury. Pasien perlu pemantauan khusus</div>
                <div>{!! cb(($tf->kriteria_masuk_picu ?? '') == 'Pasien perlu pemantauan khusus/penggunaan mesin') !!} Pasien perlu pemantauan khusus/penggunaan mesin</div>
                <div>{!! cb(($tf->kriteria_masuk_picu ?? '') == 'Pasien yang membutuhkkan ventilasi mekanik') !!} Pasien yang membutuhkkan ventilasi mekanik</div>
                <div>{!! cb(($tf->kriteria_masuk_picu ?? '') == 'Pasien yang berpotensi mengalami gagal nafas') !!} Pasien yang berpotensi mengalami gagal nafas</div>

                <div class="text-bold" style="margin-top: 3px;">Kriteria Keluar PICU :</div>
                <div>{!! cb(($tf->kriteria_keluar_picu ?? '') == 'Keadaan umum paien sudah stabil (hemodinamik, respirasi, & neurologis) dalam 24 jam') !!} Keadaan umum pasien sudah stabil (hemodinamik, respirasi, &amp; neurologis) dalam 24 jam</div>
                <div>{!! cb(($tf->kriteria_keluar_picu ?? '') == 'Tidak memerlukan pemantaun khusus') !!} Tidak memerlukan pemantauan khusus</div>
                <div>{!! cb(($tf->kriteria_keluar_picu ?? '') == 'Tidak ada manfaat melanjutkan perawatan di PICU (Pertimbangan keluarga pasien dan tim PICU)') !!} Tidak ada manfaat melanjutkan perawatan di PICU (Pertimbangan keluarga pasien dan tim PICU)</div>

                <div class="text-bold" style="margin-top: 3px;">Kriteria Masuk NICU :</div>
                <div>{!! cb(($tf->kriteria_masuk_nicu ?? '') == 'Pasien neonatus dengan usia kehamilan, 32 minggu & / BB lahir, 1250 gram') !!} Pasien neonatus dengan usia kehamilan, 32 minggu &amp; / BB lahir, 1250 gram</div>
                <div>{!! cb(($tf->kriteria_masuk_nicu ?? '') == 'Pasien neonatus dengan gagal nafas akut & . perluassisted ventilator') !!} Pasien neonatus dengan gagal nafas akut &amp; perlu assisted ventilator</div>
                <div>{!! cb(($tf->kriteria_masuk_nicu ?? '') == 'Hemodinamik tidak stabil') !!} Hemodinamik tidak stabil</div>
                <div>{!! cb(($tf->kriteria_masuk_nicu ?? '') == 'Pasien yang menjalani operasi besar') !!} Pasien yang menjalani operasi besar</div>

                <div class="text-bold" style="margin-top: 3px;">Kriteria Keluar NICU :</div>
                <div>{!! cb(($tf->kriteria_keluar_nicu ?? '') == 'Pasien neonatus dengan BB>1250 gram & tidak memerlukan bantuan support ventilator') !!} Pasien neonatus dengan BB&gt;1250 gram &amp; tidak memerlukan bantuan support ventilator</div>
                <div>{!! cb(($tf->kriteria_keluar_nicu ?? '') == 'Hemodinamik stabil, ditandai dengan RR 40-60x/menit, suhu 36-37,5 derajat celsius, frekuensi jantung 120-16x/menit, tekanan darah normal sesuai usia, nilai analisa gas darah normal') !!} Hemodinamik stabil, ditandai dengan RR 40-60x/menit, suhu 36-37,5 derajat celsius, frekuensi jantung 120-16x/menit, tekanan darah normal sesuai usia, nilai analisa gas darah normal</div>
            </div>
        @endif

        <!-- KRITERIA TRANSFER -->
        <div class="section-block small-text" style="line-height: 1.45;">
            <div class="text-bold">Kriteria Transfer :</div>
            <div>{!! cb(($tf->kriteria_transfer ?? '') == 'Derajat 0,') !!} Derajat 0, Pendamping : Portir</div>
            <div>{!! cb(($tf->kriteria_transfer ?? '') == 'Derajat 1') !!} Derajat 1, Pendamping : Portir dan Perawat</div>
            <div>{!! cb(($tf->kriteria_transfer ?? '') == 'Derajat 2') !!} Derajat 2, Pendamping : Portir dan Perawat</div>
            <div>{!! cb(($tf->kriteria_transfer ?? '') == 'Derajat 3') !!} Derajat 3, Pendamping : Portir, Perawat, dan Dokter</div>
        </div>

        <!-- KOTAK TTD -->
        <table class="bordered small-text text-center" style="border: none;">
            <tr>
                <td style="width: 33.3%; height: 115px; border-top: none; border-left: none; border-bottom: none;">
                    <div>&nbsp;</div>
                    <div>Yang membuat,</div>
                    <div>DPJP</div>
                    <div style="height: 45px; margin: 4px 0;">
                        @if($qrDokterBase64)
                            <img src="{{ $qrDokterBase64 }}" style="width: 42px; height: 42px;">
                        @endif
                    </div>
                    <div class="text-bold">{{ $tf->dokter_yang_merawat ?? '' }}</div>
                    <div>Tanda tangan dan Nama Jelas</div>
                </td>
                <td style="width: 33.3%; border-top: none; border-bottom: none;">
                    <div>Diterima</div>
                    <div>Tanggal............. Jam...........</div>
                    <div>Yang Menerima,</div>
                    <div style="height: 45px; margin: 4px 0;">&nbsp;</div>
                    <div class="text-bold">&nbsp;</div>
                    <div>Tanda tangan dan Nama Jelas</div>
                </td>
                <td style="width: 33.4%; border-top: none; border-right: none; border-bottom: none;">
                    <div>Diantar</div>
                    <div>Tanggal {{ $tglkaji }} Jam {{ $jamkaji }}</div>
                    <div>Yang Menyerahkan,</div>
                    <div style="height: 45px; margin: 4px 0;">
                        @if($qrPerawatBase64)
                            <img src="{{ $qrPerawatBase64 }}" style="width: 42px; height: 42px;">
                        @endif
                    </div>
                    <div class="text-bold">{{ $tf->nama_pembuat ?? '' }}</div>
                    <div>Tanda tangan dan Nama Jelas</div>
                </td>
            </tr>
        </table>
    @else
        <div style="padding: 8px; border-top: 1px solid #000;">belum di isi</div>
    @endif
</div>

</body>
</html>
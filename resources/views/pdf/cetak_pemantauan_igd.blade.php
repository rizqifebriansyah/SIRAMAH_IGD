<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemantauan Tanda Vital Pasien di IGD</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            vertical-align: top;
            padding: 3px 5px;
        }
        .bordered td, .bordered th {
            border: 1px solid #000;
        }
        .header-table {
            border-bottom: 3px double #000;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }
        .title-row {
            margin-bottom: 4px;
        }
        .doc-title {
            font-size: 13pt;
            font-weight: bold;
        }
        .doc-code {
            font-size: 9.5pt;
            font-weight: bold;
            text-align: right;
            vertical-align: bottom;
        }
        .text-bold { font-weight: bold; }
        .text-center { text-align: center; }
        .small-text { font-size: 9pt; }
        .xs-text { font-size: 8pt; }

        /* Styling tabel observasi TTV */
        .obs-table th {
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            background-color: #f4f4f4;
            padding: 4px 2px;
        }
        .obs-table td {
            font-size: 8.5pt;
            text-align: center;
            padding: 4px 3px;
            height: 16px;
        }
        .obs-table td.text-left {
            text-align: left;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <table class="header-table">
        <tr>
            <td style="width: 12%; text-align: left; vertical-align: middle;">
                @if($logoKabBase64)
                    <img src="{{ $logoKabBase64 }}" style="width: 55px; height: auto;">
                @endif
            </td>
            <td style="width: 76%; text-align: center; vertical-align: middle;">
                <div style="font-size: 12pt; font-weight: bold;">PEMERINTAH KABUPATEN CIREBON</div>
                <div style="font-size: 15pt; font-weight: bold;">RUMAH SAKIT UMUM DAERAH WALED</div>
                <div style="font-size: 9.5pt;">Jl. Prabu Kiansantang No. 4 Telp. 0231 - 661126 Fax. 0231 - 664091 Cirebon</div>
            </td>
            <td style="width: 12%; text-align: right; vertical-align: middle;">
                @if($logoRsBase64)
                    <img src="{{ $logoRsBase64 }}" style="width: 55px; height: auto;">
                @endif
            </td>
        </tr>
    </table>

    <!-- JUDUL & KODE RM -->
    <table class="title-row">
        <tr>
            <td style="padding: 2px 0;" class="doc-title">PEMANTAUAN TANDA VITAL PASIEN DI IGD</td>
            <td style="padding: 2px 0;" class="doc-code">RM.05-IGD/Rev.02/23</td>
        </tr>
    </table>

    <!-- KOTAK IDENTITAS PASIEN -->
    <table style="border: 1px solid #000; margin-bottom: -1px;">
        <tr>
            <td style="width: 55%; padding: 5px;">
                <table>
                    <tr>
                        <td style="width: 90px; padding: 2px;">Nama Pasien</td>
                        <td style="width: 10px; padding: 2px;">:</td>
                        <td style="padding: 2px;">{{ $pasien->nama_px ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px;">Penjamin</td>
                        <td style="padding: 2px;">:</td>
                        <td style="padding: 2px;">{{ $kunjungan->penjamin ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px;">Umur</td>
                        <td style="padding: 2px;">:</td>
                        <td style="padding: 2px;">{{ !empty($pasien->umur) ? $pasien->umur . ' th' : '' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px;">ALAMAT</td>
                        <td style="padding: 2px;">:</td>
                        <td style="padding: 2px; font-size: 9pt;">{{ $pasien->alamat ?? '' }}</td>
                    </tr>
                </table>
            </td>
            <td style="width: 45%; padding: 5px;">
                <table>
                    <tr>
                        <td style="width: 75px; padding: 2px;">NO. RM</td>
                        <td style="width: 10px; padding: 2px;">:</td>
                        <td style="padding: 2px;">{{ $pasien->no_rm ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px;">Tgl. Lahir</td>
                        <td style="padding: 2px;">:</td>
                        <td style="padding: 2px; font-weight: bold;">{{ $tgllahir }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px;">Dokter</td>
                        <td style="padding: 2px;">:</td>
                        <td style="padding: 2px;">
                            {{ ($assesdok->nama_paramedis ?? '') . ($assesdok->nama_paramedis2 ?? ($kunjungan->dokter ?? '')) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 2px;">Diagnosis</td>
                        <td style="padding: 2px;">:</td>
                        <td style="padding: 2px; font-weight: bold; font-size: 9pt;">{{ $kunjungan->diagnosa ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px;">SPO2</td>
                        <td style="padding: 2px;">:</td>
                        <td style="padding: 2px; font-weight: bold; font-size: 9pt;">
                            {{ !empty($spo2->SPO2) ? $spo2->SPO2 . ' %' : 'Belum Diisi' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- BARIS TANGGAL PEMERIKSAAN & JAGA DOKTER / PERAWAT -->
    <table class="bordered small-text">
        <tr>
            <td colspan="4">
                <table style="width: 100%;">
                    <tr>
                        <td style="border:none; padding: 0; width: 65%;">
                            Tanggal Pemeriksaan : {{ $tglmasuk }} &nbsp;&nbsp; Jam Pemeriksaan : {{ $jammasuk }} WIB
                        </td>
                        <td style="border:none; padding: 0; width: 35%;">
                            Kategori Pasien : {{ $firstHasil->kategori_pasien ?? '' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="width: 14%; height: 28px;">Dokter Jaga</td>
            <td style="width: 28%;">
                Pagi : {{ ($firstHasil && $firstHasil->waktu_jaga_dokter_pagi == 'Pagi') ? $firstHasil->dokter_jaga : '' }}
            </td>
            <td style="width: 29%;">
                Siang : {{ ($firstHasil && $firstHasil->waktu_jaga_dokter_siang == 'Siang') ? $firstHasil->dokter_jaga : '' }}
            </td>
            <td style="width: 29%;">
                Malam : {{ ($firstHasil && $firstHasil->waktu_jaga_dokter_malam == 'Malam') ? $firstHasil->dokter_jaga : '' }}
            </td>
        </tr>
        <tr>
            <td style="height: 28px;">Perawat Jaga</td>
            <td>
                Pagi : {{ ($firstHasil && $firstHasil->waktu_jaga_perawat_pagi == 'Pagi') ? $firstHasil->perawat_jaga : '' }}
            </td>
            <td>
                Siang : {{ ($firstHasil && $firstHasil->waktu_jaga_perawat_siang == 'Siang') ? $firstHasil->perawat_jaga : '' }}
            </td>
            <td>
                Malam : {{ ($firstHasil && $firstHasil->waktu_jaga_perawat_malam == 'Malam') ? $firstHasil->perawat_jaga : '' }}
            </td>
        </tr>
        <tr>
            <td style="height: 25px;">Diagnosa Kerja:<br>(Assessmen)</td>
            <td colspan="3">{{ $firstHasil->diagnosa_kerja ?? '' }}</td>
        </tr>
    </table>

    <!-- TABEL PEMANTAUAN OBSERVASI TTV -->
    <table class="bordered obs-table" style="margin-top: -1px;">
        <thead>
            <tr>
                <th style="width: 9%;">Tgl</th>
                <th style="width: 6%;">Jam</th>
                <th style="width: 8%;">TD<br>(mmHg)</th>
                <th style="width: 7%;">Nadi<br>X/menit</th>
                <th style="width: 7%;">RR<br>X/menit</th>
                <th style="width: 7%;">Suhu<br>(&deg;C)</th>
                <th style="width: 6%;">GCS</th>
                <th style="width: 7%;">PUPIL</th>
                <th style="width: 6%;">Urine</th>
                <th style="width: 11%;">Nyeri</th>
                <th style="width: 15%;">Keterangan</th>
                <th style="width: 11%;">Nama &amp; Paraf</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hasilp as $k)
                <tr>
                    <td>{{ $k->tgl_obs }}</td>
                    <td>{{ $k->jam_obs }}</td>
                    <td>{{ $k->td }}</td>
                    <td>{{ $k->nadi }}</td>
                    <td>{{ $k->rr }}</td>
                    <td>{{ $k->suhu }}</td>
                    <td>{{ $k->gcs }}</td>
                    <td>{{ $k->pupil }}</td>
                    <td>{{ $k->urine }}</td>
                    <td>{{ $k->nyeri }}</td>
                    <td class="text-left">{{ $k->keterangan }}</td>
                    <td>{{ $k->perawat_jaga }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="padding: 15px; color: #555;">Belum ada data pemantauan tanda vital.</td>
                </tr>
            @endforelse

            {{-- Tambahkan baris kosong tambahan agar form tetap berbentuk lembar observasi penuh jika data sedikit --}}
            @php $sisaBaris = max(0, 18 - count($hasilp)); @endphp
            @for($i = 0; $i < $sisaBaris; $i++)
                <tr>
                    <td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
            @endfor
        </tbody>
    </table>

</body>
</html>
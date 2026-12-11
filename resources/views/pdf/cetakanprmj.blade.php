<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Profil Ringkas Medis Pasien Rawat Jalan</title>
    <style>
        @page {
            margin: 20px 25px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            background-color: #fff;
        }

        .container {
            width: 100%;
            margin: 0 auto;
        }

        /* Styling Kop Surat & Identitas */
        table.header-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
        }

        table.header-table td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: middle;
        }

        .logo {
            width: 55px;
            height: auto;
            display: block;
            margin: 0 auto 5px auto;
        }

        .instansi2 {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            line-height: 1.2;
        }

        .instansi3 {
            font-size: 10px;
            text-align: center;
            font-weight: normal;
            line-height: 1.3;
        }

        /* Styling Tabel Konten / Riwayat */
        table.content-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table.content-table th,
        table.content-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
            font-size: 10.5px;
            line-height: 1.3;
        }

        table.content-table th {
            text-align: center;
            background-color: #f2f2f2;
            font-size: 10.5px;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .bg-secondary {
            background-color: #e2e2e2;
        }

        /* Sembunyikan elemen saat dicetak jika diperlukan */
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="container">
        <!-- Tabel Kop Surat & Identitas Pasien -->
        <table class="header-table">
            <tr>
                <td
                    style="width: 15%; vertical-align: middle; text-align: center; border: none !important; padding-right: 10px;">
                    <img src="{{ public_path('../public/img/logo_rs.png') }}"
                        style="width: 55px; height: auto; display: block; margin: 0 auto;">
                </td>
                <!-- Kolom Teks Instansi di Kanan -->
                <td style="width: 85%; vertical-align: middle; text-align: left; border: none !important;">
                    <div style="font-size: 14px; font-weight: bold; line-height: 1.2;">
                        PEMERINTAH KABUPATEN CIREBON
                    </div>
                    <div style="font-size: 14px; font-weight: bold; line-height: 1.2; margin-bottom: 1px;">
                        RUMAH SAKIT UMUM DAERAH WALED
                    </div>
                    <div style="font-size: 10px; font-weight: normal; line-height: 1.3;">
                        Jl. Prabu Kian Santang No. 4 Waled<br>
                        Telp. (0231) 661126 | Email: brsud.waled@gmail.com
                    </div>
                </td>
                <td style="width: 95%; vertical-align: top;">
                    {{-- <table style="width: 100%; font-size: 12px; border-collapse: collapse;">
                        <tr>
                            <td style="padding: 3px 0;">Nama Pasien</td>
                            <td>:</td>
                            <td style="padding: 3px 0; font-weight: bold;">{{ $mt_pasien[0]->nama_px ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">Tanggal Lahir</td>
                            <td>:</td>
                            <td style="padding: 3px 0;">{{ $mt_pasien[0]->tgl_lahirs ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%; padding: 3px 0;">Nomor RM</td>
                            <td style="width: 3%; padding: 3px 0;">:</td>
                            <td style="width: 67%; padding: 3px 0; font-weight: bold;">{{ $mt_pasien[0]->no_rm ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0;">NIK</td>
                            <td>:</td>
                            <td style="padding: 3px 0;">{{ $mt_pasien[0]->nik_bpjs ?? '-' }}</td>
                        </tr>
                    </table> --}}
                    <table class="patient-info-table" style="height: 1px">
                        <tr style="height: 2px">
                            <td class="info-label">Nama Pasien</td>
                            <td class="info-separator">:</td>
                            <td class="info-value font-weight-bold">{{ $mt_pasien[0]->nama_px ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Tanggal Lahir</td>
                            <td class="info-separator">:</td>
                            <td class="info-value">
                                {{ \Carbon\Carbon::parse($mt_pasien[0]->tgl_lahirs)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">Nomor RM</td>
                            <td class="info-separator">:</td>
                            <td class="info-value font-weight-bold">{{ $mt_pasien[0]->no_rm ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="info-label">NIK</td>
                            <td class="info-separator">:</td>
                            <td class="info-value">{{ $mt_pasien[0]->nik_bpjs ?? '-' }}</td>
                        </tr>
                    </table>
                    <style>
                        .patient-info-table {
                            font-size: 12px;
                            width: 100%;
                            border-collapse: collapse;
                            border: none !important;
                            /* Memastikan tabel tanpa border */
                        }

                        .patient-info-table tr,
                        .patient-info-table td {
                            border: none !important;
                            /* Menghilangkan border pada setiap baris dan kolom */
                            padding: 3px 0;
                            vertical-align: top;
                        }

                        .info-label {
                            width: 30%;
                        }

                        .info-separator {
                            width: 3%;
                            text-align: center;
                        }

                        .info-value {
                            width: 67%;
                        }

                        .font-weight-bold {
                            font-weight: bold;
                        }
                    </style>
                </td>
            </tr>
            <tr>
                <td colspan="3" class="text-center text-bold bg-secondary"
                    style="padding: 6px; font-size: 13px; letter-spacing: 0.5px;">
                    PROFIL RINGKAS MEDIS PASIEN RAWAT JALAN (PRMRJ)
                </td>
            </tr>
        </table>

        <!-- Tabel Konten Rekam Medis -->
        <table class="content-table" style="width: 100%; border-collapse: collapse; border: none !important;">
            <thead>
                <th>Tanggal / Jam</th>
                <th>DPJP</th>
                <th>Diagnosa Penting</th>
                <th>Uraian Klinis Penting</th>
                <th>Rencana Penting</th>
                <th>Remarks / Catatan Penting</th>
            </thead>
            <tbody>
                @forelse($assesmenMedis as $r)
                    <tr>
                        <td>{{ $r->tgl_entry }}</td>
                        <td>{{ $r->nama_dokter }}</td>
                        <td>{{ $r->diagnosakerja }} <br><br>
                            {{-- @foreach ($riwayat2 as $rr)
                                @if ($rr->kode_kunjungan == $r->id_kunjungan)
                                    Koding diagnosa Utama : {{ $rr->diag_utama }} <br>
                                    Koding diagnosa Sekunder : {{ $rr->diag_sekunder_01 }},
                                    {{ $rr->diag_sekunder_02 }},
                                    {{ $rr->diag_sekunder_03 }}, {{ $rr->diag_sekunder_04 }},
                                    {{ $rr->diag_sekunder_05 }}
                                @endif
                            @endforeach --}}
                        </td>
                        <td>{{ $r->keluhan_pasien }} <br>
                            {{ $r->keterangan_alergi }} <br>
                            {{ $r->riwyat_penyakit_sekarang }}
                        </td>
                        <td>{{ $r->tindakanmedis }} <br>
                            {{ $r->rencanakerja }} <br>
                            {{ $r->tindak_lanjut }} <br>
                            {{ $r->catatan_operasi }} <br>
                        </td>
                        <td></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 15px;">Tidak ada data rekam medis yang
                            tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>

</html>

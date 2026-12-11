<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan RSI & RFS - RSUD Waled</title>
    <!-- Bootstrap 4 CSS untuk styling tabel & grid -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #000;
            background: #fff;
        }

        .header-rs {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header-rs h5,
        .header-rs h6 {
            margin: 0;
            font-weight: bold;
        }

        .table-print th,
        .table-print td {
            padding: 4px 6px !important;
            vertical-align: middle !important;
            font-size: 11.5px;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000 !important;
        }

        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }

            body {
                padding: 0;
                margin: 0;
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .container {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
            }
        }
    </style>
</head>

<body>

    <div class="container my-4">
        <!-- TOMBOL CETAK (Hilang saat diprint) -->
        <div class="text-right mb-3 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fas fa-print"></i> Cetak / Print
            </button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <div class="card p-3">
            <!-- KOP SURAT RSUD WALED -->
            <div class="row header-rs align-items-center">
                <div class="col-2 text-center">
                    <div
                        style="width: 60px; height: 60px; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 10px;">
                        <img src="{{ asset('public/img/logo_rs.png') }}" alt="Logo RSUD"
                            style="width: 55px; height: auto; display: block; margin: 0 auto;">
                    </div>
                </div>
                <div class="col-10 text-center">
                    <h6 class="mb-1">PEMERINTAH KABUPATEN CIREBON</h6>
                    <h5 class="mb-1">RUMAH SAKIT UMUM DAERAH WALED</h5>
                    <p class="small mb-0">
                        Jl. Prabu Kiansantang No. 4 Telp. 0231-661126 Fax. 0231-664091 Cirebon<br>
                        e-mail: rsud.waled@gmail.com
                    </p>
                </div>
            </div>

            <!-- JUDUL LAPORAN -->
            <div class="text-center mb-3">
                <h5 class="font-weight-bold mb-0" style="text-decoration: underline; font-size: 15px;">REFLUX SYMPTOM
                    INDEX (RSI) & REFLUX FINDING SCORE (RFS)</h5>
            </div>

            <!-- IDENTITAS PASIEN -->
            <table class="table table-sm table-borderless mb-3" style="font-size: 12px;">
                <tr>
                    <td style="width: 18%;">Nama Pasien</td>
                    <td style="width: 2%;">:</td>
                    <td style="width: 30%;" class="border-bottom">{{ $pasien->nama_px ?? '-' }}</td>
                    <td style="width: 18%;">No. Rekam Medis</td>
                    <td style="width: 2%;">:</td>
                    <td style="width: 30%;" class="border-bottom">{{ $pasien->no_rm ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Lahir / Umur</td>
                    <td>:</td>
                    <td class="border-bottom">{{ $pasien->tgl_lahir ?? '-' }}</td>
                    <td>Tanggal Pemeriksaan</td>
                    <td>: {{ $get_data->tgl_pemeriksaan ?? date('d-m-Y') }}</td>
                    <td class="border-bottom font-weight-bold"></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin (L/P)</td>
                    <td>:</td>
                    <td class="border-bottom">{{ $pasien->jenis_kelamin ?? '-' }}</td>
                    <td>Dokter Pemeriksa</td>
                    <td>:</td>
                    <td class="border-bottom">{{ $dokter ?? (auth()->user()->name ?? '-') }}</td>
                </tr>
            </table>

            <!-- BAGIAN I: RSI -->
            <div class="mb-3">
                <h6 class="font-weight-bold" style="font-size: 13px;">I. REFLUX SYMPTOM INDEX (RSI)</h6>
                <p class="small text-muted mb-1" style="font-size: 11px;">Dalam 1 bulan terakhir bagaimana gejala-gejala
                    ini mempengaruhi anda? (Keterangan: 0 = tidak mengganggu s.d. 5 = sangat mengganggu)</p>

                <table class="table table-bordered table-print mb-1">
                    <thead class="text-center bg-light">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 75%;">Gejala Klinis</th>
                            <th style="width: 20%;">Skor (0 - 5)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $rsi_desc = [
                                1 => 'Suara serak dan masalah dengan suara',
                                2 => 'Berdehem (mengeluarkan dahak di tenggorokan)',
                                3 => 'Banyak lendir di tenggorokan dan Post Nasal Drip',
                                4 => 'Sulit menelan makanan, minuman, obat (pil)',
                                5 => 'Batuk-batuk setelah makan atau berbaring',
                                6 => 'Sulit bernafas atau episode seperti tercekik',
                                7 => 'Masalah dengan batuk atau batuk yang mengganggu',
                                8 => 'Rasa mengganjal atau banyak lendir di tenggorokan',
                                9 => 'Heartburn, nyeri dada, asam lambung naik',
                            ];
                        @endphp
                        @foreach ($rsi_desc as $i => $gejala)
                            <tr>
                                <td class="text-center">{{ $i }}</td>
                                <td>{{ $gejala }}</td>
                                <td class="text-center font-weight-bold">{{ $get_data->{"rsi_$i"} ?? 0 }}</td>
                            </tr>
                        @endforeach
                        <tr class="font-weight-bold bg-light">
                            <td colspan="2" class="text-right">TOTAL SKOR RSI:</td>
                            <td class="text-center">{{ $get_data->total_rsi ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="small text-danger font-italic" style="font-size: 11px;">
                    * Skor total RSI > 13 menunjukkan kecurigaan terhadap LPR (Laryngopharyngeal Reflux).
                </div>
            </div>

            <!-- BAGIAN II: RFS -->
            <div class="mb-3">
                <h6 class="font-weight-bold" style="font-size: 13px;">II. REFLUX FINDING SCORE (RFS)</h6>
                <table class="table table-bordered table-print mb-1">
                    <thead class="text-center bg-light">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 55%;">Keadaan Patologis Sekarang</th>
                            <th style="width: 40%;">Skor Terpilih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $rfs_items = [
                                1 => ['Edema subglotik', [0 => '0 = Tidak ada', 2 => '2 = Ada']],
                                2 => [
                                    'Obliterasi ventrikular',
                                    [0 => '0 = Tidak ada', 2 => '2 = Parsial', 4 => '4 = Komplet'],
                                ],
                                3 => [
                                    'Eritema / hiperemi',
                                    [0 => '0 = Tidak ada', 2 => '2 = Hanya aritenoid', 4 => '4 = Difus'],
                                ],
                                4 => [
                                    'Edema pita suara',
                                    [
                                        0 => '0 = Tidak ada',
                                        1 => '1 = Ringan',
                                        2 => '2 = Sedang',
                                        3 => '3 = Berat',
                                        4 => '4 = Polipoid',
                                    ],
                                ],
                                5 => [
                                    'Edema laring difus',
                                    [
                                        0 => '0 = Tidak ada',
                                        1 => '1 = Ringan',
                                        2 => '2 = Sedang',
                                        3 => '3 = Berat',
                                        4 => '4 = Obstruksi',
                                    ],
                                ],
                                6 => [
                                    'Hipertrofi komisura posterior',
                                    [
                                        0 => '0 = Tidak ada',
                                        1 => '1 = Ringan',
                                        2 => '2 = Sedang',
                                        3 => '3 = Berat',
                                        4 => '4 = Obstruksi',
                                    ],
                                ],
                                7 => ['Granuloma / jaringan granulasi', [0 => '0 = Tidak ada', 2 => '2 = Ada']],
                                8 => ['Mukus kental endolaring', [0 => '0 = Tidak ada', 2 => '2 = Ada']],
                                9 => [
                                    'Tonsila lingualis',
                                    [
                                        0 => '0 = Normal / Tidak ada',
                                        1 => 'Hipertrofi grade I',
                                        2 => 'Hipertrofi grade II',
                                        3 => 'Hipertrofi grade III',
                                    ],
                                ],
                            ];
                        @endphp
                        @foreach ($rfs_items as $i => $rfs)
                            @php
                                $val = $get_data->{"rfs_$i"} ?? 0;
                                $keteranganSkor = $rfs[1][$val] ?? $val;
                            @endphp
                            <tr>
                                <td class="text-center">{{ $i }}</td>
                                <td>{{ $rfs[0] }}</td>
                                <td class="text-center font-weight-bold">{{ $keteranganSkor }}</td>
                            </tr>
                        @endforeach
                        <tr class="font-weight-bold bg-light">
                            <td colspan="2" class="text-right">TOTAL SKOR RFS:</td>
                            <td class="text-center">{{ $get_data->total_rfs ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="small text-danger font-italic" style="font-size: 11px;">
                    * Skor total RFS > 7 mencurigakan adanya LPR (Laryngopharyngeal Reflux).
                </div>
            </div>

            <!-- TANDA TANGAN & QR TTE -->
            <div class="row mt-4">
                <div class="col-7"></div>
                <div class="col-5 text-center">
                    <p class="mb-1">Cirebon, {{ date('d F Y') }}</p>
                    <p class="mb-2">Dokter Penanggung Jawab,</p>

                    <div style="width: 80px; height: 80px; margin: 0 auto; text-align: center;" class="mb-2">
                        <img src="data:image/svg+xml;base64,{{ $qrtte }}"
                            style="width: 80px; height: 80px; display: block;" alt="QR Code TTE">
                    </div>

                    <p class="font-weight-bold mb-0 border-bottom d-inline-block px-3" style="min-width: 180px;">
                        {{ $dokter ?? (auth()->user()->name ?? '(..........................................)') }}
                    </p>
                </div>
            </div>

        </div>
    </div>

</body>

</html>

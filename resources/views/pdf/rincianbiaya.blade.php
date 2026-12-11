<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rincian Biaya Pasien</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 12mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            color: #000000;
            margin: 0;
            padding: 0;
            line-height: 1.35;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .kop-table {
            border-bottom: 2px solid #000000;
            margin-bottom: 8px;
        }

        .kop-table td {
            padding-bottom: 6px;
            vertical-align: middle;
        }

        .kop-title-1 {
            font-size: 10pt;
            font-weight: bold;
        }

        .kop-title-2 {
            font-size: 11.5pt;
            font-weight: bold;
        }

        .kop-sub {
            font-size: 8.5pt;
        }

        .print-title {
            text-align: center;
            font-weight: bold;
            font-size: 11pt;
            text-decoration: underline;
            margin: 6px 0 8px 0;
        }

        .patient-box-table {
            border: 1px solid #000000;
            margin-bottom: 8px;
        }

        .patient-box-table>tbody>tr>td {
            vertical-align: top;
            padding: 5px 6px;
        }

        .patient-col-left {
            width: 50%;
            border-right: 1px solid #000000;
        }

        .patient-col-right {
            width: 50%;
        }

        .patient-inner-table td {
            padding: 1.5px 2px;
            vertical-align: top;
            font-size: 8.5pt;
        }

        .patient-label {
            width: 34%;
        }

        .patient-colon {
            width: 4%;
            text-align: center;
        }

        .patient-val {
            width: 62%;
        }

        .billing-table {
            margin-bottom: 10px;
        }

        .billing-table thead {
            display: table-header-group;
        }

        .billing-table th {
            border-top: 1px solid #000000;
            border-bottom: 1px solid #000000;
            padding: 4px 5px;
            font-size: 8.5pt;
            font-weight: bold;
        }

        .billing-table td {
            padding: 2px 5px;
            font-size: 8.5pt;
            vertical-align: top;
        }

        .row-kel-tarif td {
            font-weight: bold;
            padding-top: 6px;
        }

        .row-unit td {
            padding-left: 12px;
        }

        .row-header-trx td {
            padding-left: 24px;
            font-weight: bold;
        }

        .row-item td {
            padding-left: 54px;
        }

        .dokter-sub {
            padding-left: 14px;
            font-size: 8pt;
        }

        .vclaim-box-table {
            border: 1px solid #000000;
            margin-bottom: 12px;
            page-break-inside: avoid;
        }

        .vclaim-box-table>tbody>tr>td {
            vertical-align: top;
            padding: 5px 8px;
        }

        .vclaim-col-left {
            width: 50%;
            border-right: 1px solid #000000;
            padding-right: 8px;
        }

        .vclaim-col-right {
            width: 50%;
            padding-left: 8px;
        }

        .vclaim-inner-table td {
            padding: 1px 2px;
            font-size: 8.2pt;
        }

        .vclaim-label {
            width: 58%;
        }

        .vclaim-colon {
            width: 6%;
            font-weight: bold;
            text-align: center;
        }

        .vclaim-val {
            width: 36%;
            font-weight: bold;
            text-align: right;
        }

        .vclaim-total-row td {
            border-top: 1px solid #000000;
            font-weight: bold;
            padding-top: 3px;
        }

        .signature-table {
            margin-top: 8px;
            page-break-inside: avoid;
        }

        .signature-box {
            width: 220px;
            margin-left: auto;
            text-align: center;
            font-size: 8.5pt;
        }

        .signature-space {
            height: 48px;
        }
    </style>
</head>

<body>
    <div id="printArea">
        <table class="kop-table">
            <tr>
                <td style="width: 78px; text-align: center; vertical-align: middle;">
                    <img src="{{ public_path('../public/img/logo_rs.png') }}" alt="Logo RSUD Waled"
                        style="width: 84px; height: auto;">
                </td>
                <td style="text-align: center; vertical-align: middle;">
                    <div class="kop-title-1">PEMERINTAH KABUPATEN CIREBON</div>
                    <div class="kop-title-2">RUMAH SAKIT UMUM DAERAH WALED KAB. CIREBON</div>
                    <div class="kop-sub">Jln. Prabu Kiansantang No. 4 Waled Kab. Cirebon</div>
                    <div class="kop-sub">Tlp. (0231) 661126 Fax. (0231) 664091</div>
                </td>
                <td style="width: 78px;"></td>
            </tr>
        </table>

        <div class="print-title">RINCIAN BIAYA PASIEN</div>

        <!-- Kotak Identitas Pasien -->
        <table class="patient-box-table">
            <tbody>
                <tr>
                    <td class="patient-col-left">
                        <table class="patient-inner-table">
                            <tr>
                                <td class="patient-label">No. RM</td>
                                <td class="patient-colon">:</td>
                                <td class="patient-val" id="prtNormKonter">{{ $first['NORM'] ?? '-' }}
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; / &nbsp; {{ $first['KONTER'] ?? '-' }}
                                </td>
                            </tr>
                            <tr>
                                <td class="patient-label">Nama Pasien</td>
                                <td class="patient-colon">:</td>
                                <td class="patient-val" id="prtNama">{{ $first['NAMA_PX'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="patient-label">Jenis Kelamin</td>
                                <td class="patient-colon">:</td>
                                <td class="patient-val" id="prtJk">{{ $first['JK'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="patient-label">Alamat</td>
                                <td class="patient-colon">:</td>
                                <td class="patient-val" id="prtAlamat">{{ $first['ALAMAT'] ?? '-' }}</td>
                            </tr>
                        </table>
                    </td>
                    <td class="patient-col-right">
                        <table class="patient-inner-table">
                            <tr>
                                <td class="patient-label">Penjamin</td>
                                <td class="patient-colon">:</td>
                                <td class="patient-val" id="prtPenjamin">{{ $first['NAMA_PENJAMIN'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="patient-label">Nomor SEP</td>
                                <td class="patient-colon">:</td>
                                <td class="patient-val" id="prtSep">{{ $first['SEP'] ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="patient-label">Tanggal Masuk</td>
                                <td class="patient-colon">:</td>
                                <td class="patient-val" id="prtTglMasuk">{{ $tglMasukClean }}</td>
                            </tr>
                            <tr>
                                <td class="patient-label">Tanggal Pulang</td>
                                <td class="patient-colon">:</td>
                                <td class="patient-val" id="prtTglKeluar">{{ $tglKeluarClean }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Tabel Rincian Biaya Cetak -->
        <table class="billing-table">
            <thead>
                <tr>
                    <th style="text-align: center; width: 64%;">Uraian ( Unit / Nama Layanan / Qty )</th>
                    <th style="text-align: center; width: 6%;">Qty</th>
                    <th style="text-align: right; width: 15%;">{{ $labelTagihan }}</th>
                    <th style="text-align: right; width: 15%;">Sub Total</th>
                </tr>
            </thead>
            <tbody id="prtTableBody">
                @foreach ($groups as $kelName => $kelObj)
                    @php
                        $kelUpper = strtoupper((string) $kelName);
                        $isLab = str_contains($kelUpper, 'LABORATORIUM');
                        $isLabOrRad = $isLab || str_contains($kelUpper, 'RADIOLOGI');
                    @endphp
                    <tr class="row-kel-tarif">
                        <td colspan="3">{{ $kelName }}</td>
                        <td style="text-align: right;">
                            {{ number_format((float) ($kelObj['subtotal'] ?? 0), 2, ',', '.') }}
                        </td>
                    </tr>

                    @foreach ($kelObj['units'] as $unitName => $unitObj)
                        @php
                            $hasExplicitHeader = collect(array_keys($unitObj['headers'] ?? []))->contains(
                                fn($k) => (string) $k !== '',
                            );
                        @endphp
                        <tr class="row-unit">
                            <td colspan="3">- &nbsp;&nbsp;&nbsp; {{ $unitName }}</td>
                            <td style="text-align: right;">
                                {{ !$hasExplicitHeader ? number_format((float) ($unitObj['subtotal'] ?? 0), 2, ',', '.') : '' }}
                            </td>
                        </tr>

                        @foreach ($unitObj['headers'] as $headerCode => $hdrObj)
                            @if ((string) $headerCode !== '')
                                <tr class="row-header-trx">
                                    <td colspan="3">{{ $headerCode }}</td>
                                    <td style="text-align: right;">
                                        {{ number_format((float) ($hdrObj['subtotal'] ?? 0), 2, ',', '.') }}
                                    </td>
                                </tr>
                            @endif

                            @foreach ($hdrObj['items'] ?? [] as $idx => $item)
                                @php
                                    $displayNomor = $isLabOrRad ? '' : $idx + 1 . ' &nbsp;';
                                    $dokterClean = trim((string) ($item['dokterCetak'] ?? ''));
                                    $showQtyAndNominal = !(
                                        $isLab &&
                                        count($hdrObj['items'] ?? []) === 1 &&
                                        (string) $headerCode !== ''
                                    );
                                    $qtyVal = $item['qtyCetak'] ?? 1;
                                @endphp
                                <tr class="row-item">
                                    <td>
                                        {!! $displayNomor !!}{{ $item['namaLayananCetak'] ?? '-' }}
                                        @if ($dokterClean !== '' && $dokterClean !== '-')
                                            <div class="dokter-sub">{{ $dokterClean }}</div>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">{{ $showQtyAndNominal ? $qtyVal : '' }}</td>
                                    <td style="text-align: right;">
                                        {{ $showQtyAndNominal ? number_format((float) ($item['nilaiCetak'] ?? 0), 2, ',', '.') : '' }}
                                    </td>
                                    <td></td>
                                </tr>
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            </tbody>
        </table>


        <!-- Kotak Rekapitulasi VClaim -->
        <table class="vclaim-box-table">
            <tbody>
                <tr>
                    <td class="vclaim-col-left" id="prtVclaimLeft">
                        <table class="vclaim-inner-table">
                            @foreach ($leftItems as $item)
                                <tr>
                                    <td class="vclaim-label">{{ $item['label'] }}</td>
                                    <td class="vclaim-colon">:</td>
                                    <td class="vclaim-val">
                                        {{ number_format((float) ($item['val'] ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                    <td class="vclaim-col-right" id="prtVclaimRight">
                        <table class="vclaim-inner-table">
                            @foreach ($rightItems as $item)
                                <tr>
                                    <td class="vclaim-label">{{ $item['label'] }}</td>
                                    <td class="vclaim-colon">:</td>
                                    <td class="vclaim-val">
                                        {{ number_format((float) ($item['val'] ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="vclaim-total-row">
                                <td class="vclaim-label">Total</td>
                                <td class="vclaim-colon">:</td>
                                <td class="vclaim-val">{{ number_format($grandTotalSum, 2, ',', '.') }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Tanda Tangan Petugas Verifikasi -->
        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-box">
                        <div id="prtTanggalCetak">{{ $tanggalCetak }}</div>
                        <div>Petugas Verifikasi</div>
                        <div class="signature-space"></div>
                        <div>( ........................................ )</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>

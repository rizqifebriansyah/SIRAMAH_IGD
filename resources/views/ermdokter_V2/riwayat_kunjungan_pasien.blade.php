<div class="card">
    <div class="card-header bg-info">Riwayat Kunjungan Pasien</div>
    <div class="card-body">
        <div class="accordion" id="accordionKunjungan">
            @foreach ($datakunjungan as $dd)
                <div class="card mb-2">
                    <div class="card-header bg-info" id="heading_{{ $dd->kode_kunjungan }}">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left text-bold text-light  collapsed" type="button"
                                data-toggle="collapse" data-target="#collapse_{{ $dd->kode_kunjungan }}"
                                aria-expanded="false" aria-controls="collapse_{{ $dd->kode_kunjungan }}">
                                {{ \Carbon\Carbon::parse($dd->tgl_masuk)->locale('id')->translatedFormat('d F Y') }} | {{ $dd->nama_unit }} | {{ $dd->nama_dokter ?? '-' }}
                            </button>
                        </h2>
                    </div>
                    <div id="collapse_{{ $dd->kode_kunjungan }}" class="collapse"
                        aria-labelledby="heading_{{ $dd->kode_kunjungan }}" data-parent="#accordionKunjungan">
                        <div class="card-body">
                            @if ($dd->kode_unit == '1002')
                                <div class="d-flex flex-wrap mb-3" style="gap: 6px;">
                                    <button type="button" class="btn btn-sm btn-primary"
                                        onclick="tampilkanLaporan('{{ $dd->kode_kunjungan }}', 'assdok')">
                                        <i class="bi bi-eye-fill mr-1"></i> Tampilkan Asesmen Dokter
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning"
                                        onclick="cetakassdok('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Cetak Asesmen Dokter
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning"
                                        onclick="cetakasskep('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Asesmen Keperawatan
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning"
                                        onclick="cetak_pemantauan_igd('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Tanda Tanda Vital
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning"
                                        onclick="cetakcatatantransfer('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Catatan Transfer
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning"
                                        onclick="cetakrencanapulang('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Rencana Pemulangan Pasien
                                    </button>
                                    <button disabled type="button" class="btn btn-sm btn-secondary">
                                        <i class="bi bi-printer-fill mr-1"></i> Surat Rujuk Internal
                                    </button>
                                    <button disabled type="button" class="btn btn-sm btn-secondary" data-toggle="modal"
                                        data-target="#exampleModal">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Upload Dokumen
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#modalradiologi"
                                        onclick="ambilhasilradiologi('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Radiologi
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#modallab" onclick="ambilhasillab('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Laboratorium Spesial Order
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#modallab" onclick="ambilhasillab2('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Laboratorium
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#modallabpa"
                                        onclick="ambilhasillabpa('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Laboratorium PA
                                    </button>
                                </div>
                            @elseif ((int) $dd->kode_unit > 1002)
                                <div class="d-flex flex-wrap mb-3" style="gap: 6px;">
                                    <button type="button" class="btn btn-sm btn-primary"
                                        onclick="cetakasskeprajal('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer mr-1"></i> Asesmen Keperawatan
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary cetakresumetanpattd"
                                        rm="" counter="" unit="" kodekunjungan=""
                                        onclick="cetakresumetanpattd('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer mr-1"></i> Asesmen Medis
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#modalradiologi"
                                        onclick="ambilhasilradiologi('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Radiologi
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#modallab" onclick="ambilhasillab('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Laboratorium Spesial Order
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#modallab"
                                        onclick="ambilhasillab2('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Laboratorium
                                    </button>
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal"
                                        data-target="#modallabpa"
                                        onclick="ambilhasillabpa('{{ $dd->kode_kunjungan }}')">
                                        <i class="bi bi-printer-fill mr-1"></i> Riwayat Laboratorium PA
                                    </button>
                                    {{-- @if ($dd->kode_unit == 1019 || $dd->kode_unit == 1045)
                                        <button type="button"
                                            class="btn btn-sm btn-secondary laporanendoskopitelinga" rm=""
                                            counter="" unit="" kodekunjungan="" data-toggle="modal"
                                            data-target="#modalendoskopitelingan">
                                            <i class="bi bi-printer mr-1"></i> Pemeriksaan Mikroskopik Endoskopi
                                            Telinga
                                        </button>
                                        <button type="button" class="btn btn-sm btn-secondary laporanendoskopihidung"
                                            rm="" counter="" unit="" kodekunjungan=""
                                            data-toggle="modal" data-target="#modalendoskopihidung">
                                            <i class="bi bi-printer mr-1"></i> Pemeriksaan Nasoendoskopi / Endoskopi
                                            Hidung
                                        </button>
                                        <button type="button" class="btn btn-sm btn-secondary laporanendoskopitht"
                                            rm="" counter="" unit="" kodekunjungan=""
                                            data-toggle="modal" data-target="#modalendoskopitht">
                                            <i class="bi bi-printer mr-1"></i> Pemeriksaan Endoskopi THT - KL
                                        </button>
                                        <button type="button" class="btn btn-sm btn-secondary lihat_RSI2"
                                            nomorrm="" counter="" unit="" kodekunjungan=""
                                            data-toggle="modal" data-target="#modalRSI">
                                            <i class="bi bi-printer mr-1"></i> Laporan Tindakan RSI & RFS
                                        </button>
                                    @endif
                                    @if ($dd->kode_unit == 1014)
                                        <button type="button" class="btn btn-sm btn-secondary laporanoperasikatarak"
                                            rm="" counter="" unit="" kodekunjungan="">
                                            <i class="bi bi-printer mr-1"></i> Laporan Operasi Katarak
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-secondary laporanoperasikatarakgl" rm=""
                                            counter="" unit="" kodekunjungan="">
                                            <i class="bi bi-printer mr-1"></i> Laporan Operasi Katarak & Glaukoma
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-secondary laporanoperasikataraktrab" rm=""
                                            counter="" unit="" kodekunjungan="">
                                            <i class="bi bi-printer mr-1"></i> Laporan Operasi Trabeculektomi
                                        </button>
                                        <button type="button" class="btn btn-sm btn-secondary laporanoperasiptery"
                                            rm="" counter="" unit="" kodekunjungan="">
                                            <i class="bi bi-printer mr-1"></i> Laporan Operasi Pterygium
                                        </button>
                                        <button type="button" class="btn btn-sm btn-secondary laporanoperasiint"
                                            rm="" counter="" unit="" kodekunjungan="">
                                            <i class="bi bi-printer mr-1"></i> Laporan Injeksi Intra Vitreal
                                        </button>
                                        <button type="button" class="btn btn-sm btn-secondary ambildataberkasscan"
                                            rm="" counter="" unit="" kodekunjungan=""
                                            data-toggle="modal" data-target="#modalberkasyangdiscan">
                                            <i class="bi bi-printer mr-1"></i> Berkas yang Discan
                                        </button>
                                    @endif
                                    <button type="button"
                                        class="btn btn-sm btn-secondary formulirlayananfisikrehabmedis" rm=""
                                        counter="" unit="" kodekunjungan="">
                                        <i class="bi bi-printer mr-1"></i> Formulir Layanan Fisik Rehab Medis
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary formulirrehabmedis"
                                        rm="" counter="" unit="" kodekunjungan="">
                                        <i class="bi bi-printer mr-1"></i> Formulir Program Rehab Medis
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary laporantindakanrehabmedis"
                                        rm="" counter="" unit="" kodekunjungan="">
                                        <i class="bi bi-printer mr-1"></i> Laporan Tindakan Uji Fungsi Rehab Medis
                                    </button> --}}
                                </div>
                            @endif
                            {{-- Area tampil hasil per kunjungan --}}
                            <div id="v_report_{{ $dd->kode_kunjungan }}" class="v_report mt-3"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card-footer"></div>
</div>

<script>
    function getNorm() {
        return $('#norm').val();
    }

    // Menampilkan hasil ke .v_report pada kunjungan tertentu via AJAX

    function ambilhasilradiologi(kodeKunjungan = '') {
        const norm = getNorm();
        const spinner = $('#loader2');
        spinner.show();
        $.ajax({
            type: "POST",
            url: "{{ route('ambilhasilradiologi') }}",
            data: {
                _token: "{{ csrf_token() }}",
                norm: norm,
                kode_kunjungan: kodeKunjungan
            },
            success: function(response) {
                spinner.hide();
                $('.v_report').html(response);
            },
            error: function(xhr) {
                spinner.hide();
                alert('Gagal mengambil data radiologi (' + xhr.status + ')');
            }
        });
    }

    function ambilhasillab(kodeKunjungan = '') {
        const norm = getNorm();
        const spinner = $('#loader2');
        spinner.show();
        $.ajax({
            type: "POST",
            url: "{{ route('ambilhasillaborat') }}",
            data: {
                _token: "{{ csrf_token() }}",
                norm: norm,
                kode_kunjungan: kodeKunjungan
            },
            success: function(response) {
                spinner.hide();
                $('.v_report').html(response);
            },
            error: function(xhr) {
                spinner.hide();
                alert('Gagal mengambil data lab (' + xhr.status + ')');
            }
        });
    }

    function ambilhasillab2(kodeKunjungan = '') {
        const norm = getNorm();
        const spinner = $('#loader2');
        spinner.show();
        $.ajax({
            type: "POST",
            url: "{{ route('lihathasilpenunjang_lab') }}",
            data: {
                _token: "{{ csrf_token() }}",
                norm: norm,
                kode_kunjungan: kodeKunjungan
            },
            success: function(response) {
                spinner.hide();
                $('.v_report').html(response);
            },
            error: function(xhr) {
                spinner.hide();
                alert('Gagal mengambil data lab (' + xhr.status + ')');
            }
        });
    }

    function ambilhasillabpa(kodeKunjungan = '') {
        const norm = getNorm();
        const spinner = $('#loader2');
        spinner.show();
        $.ajax({
            type: "POST",
            url: "{{ route('lihathasilpenunjang_lab_PA') }}",
            data: {
                _token: "{{ csrf_token() }}",
                norm: norm,
                kode_kunjungan: kodeKunjungan
            },
            success: function(response) {
                spinner.hide();
                $('.v_report').html(response);
            },
            error: function(xhr) {
                spinner.hide();
                alert('Gagal mengambil data lab PA (' + xhr.status + ')');
            }
        });
    }

    function bukaCetak(path, kodeKunjungan) {
        const norm = getNorm();
        const baseUrl = "{{ url('/') }}";
        const cleanPath = String(path).replace(/^\/+|\/+$/g, '');
        const url = `${baseUrl}/${cleanPath}/${encodeURIComponent(kodeKunjungan)}/${encodeURIComponent(norm)}`;

        $('#v_report_' + kodeKunjungan).html(
            `<iframe src="${url}" style="width:100%; height:600px; border:1px solid #ddd;"></iframe>`
        );
    }

    function cetakasskep(kodeKunjungan) {
        bukaCetak('cetakaskepigd', kodeKunjungan);
    }

    function cetakassdok(kodeKunjungan) {
        bukaCetak('cetakasdokigd', kodeKunjungan);
    }

    function cetak_pemantauan_igd(kodeKunjungan) {
        bukaCetak('cetak_pemantauan_igd', kodeKunjungan);
    }

    function cetakcatatantransfer(kodeKunjungan) {
        bukaCetak('cetakcatatantransfer2', kodeKunjungan);
    }

    function cetakrencanapulang(kodeKunjungan) {
        bukaCetak('cetakrencanapulang', kodeKunjungan);
    }


    function bukaCetakRajal(path, kodeKunjungan) {
        const cleanPath = String(path || 'cetakresumeblank_perawat').replace(/^\/+|\/+$/g, '');
        const url = `https://192.168.2.45/simrs/${cleanPath}/${encodeURIComponent(kodeKunjungan)}`;

        $('#v_report_' + kodeKunjungan).html(
            `<iframe src="${url}" style="width:100%; height:600px; border:1px solid #ddd;"></iframe>`
        );
    }

    function cetakasskeprajal(kodeKunjungan) {
        bukaCetakRajal('cetakresumeblank_perawat', kodeKunjungan);
    }

    function cetakresumetanpattd(kodeKunjungan) {
        bukaCetakRajal('cetakresumeblank', kodeKunjungan);
    }

    function cetakresumettd(kodeKunjungan) {
        bukaCetakRajal('cetakresumettd', kodeKunjungan);
    }

    function cetakresumemedis2(kodeKunjungan) {
        bukaCetakRajal('cetakresumedmedisttebsre', kodeKunjungan);
    }

    $('#v_report_' + kodeKunjungan).html(
        '<iframe src="' + url + '" style="width:100%; height:600px; border:1px solid #ddd;"></iframe>'
    );
</script>

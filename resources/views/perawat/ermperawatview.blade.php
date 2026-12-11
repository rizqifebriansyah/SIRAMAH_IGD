<section class="content">
    <div class="container-fluid">
        <button class="btn btn-danger mb-2" onclick="location.reload()">Kembali</button>
        <div class="row ermperawatview1">
            <div class="col-md-2">
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <div class="text-center">
                            @if ($jk == 'L')
                                <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('public/adminlte/dist/img/avatar.png') }}" alt="User profile picture">
                            @else
                                <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('public/adminlte/dist/img/avatar3.png') }}"
                                    alt="User profile picture">
                            @endif
                        </div>
                        <h4 class=" text-center">{{ $namapx }}</h4>
                        <h3 class="text-center">{{ $norm }}</h3>
                        <input type="text" name="norm" id="norm" value="{{ $norm }}" hidden>
                        <input type="text" name="kj" id="kj" value="{{ $kj }}" hidden>
                        <input type="text" name="tglmasuk" id="tglmasuk" value="{{ $tglmasuk }}" hidden>
                        <style>
                            .ttv-grid {
                                display: grid;
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                                /* Selalu 2 kolom menyamping per baris */
                                gap: 10px;
                            }

                            .ttv-item {
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                padding: 8px 12px;
                                border: 1px solid #dee2e6;
                                border-radius: 6px;
                                background-color: #fff;
                                font-size: 13px;
                            }

                            .ttv-label {
                                font-weight: 600;
                                color: #495057;
                                margin-right: 8px;
                            }

                            .ttv-value {
                                font-weight: 500;
                                color: #212529;
                                text-align: right;
                                white-space: nowrap;
                            }

                            @media (max-width: 480px) {
                                .ttv-grid {
                                    grid-template-columns: 1fr;
                                }
                            }
                        </style>
                        @php
                            $dataTtv = null;
                            $labelBaris6 = 'Usia';
                            $nilaiBaris6 = '';
                            $satuanBaris6 = 'Th';
                            $nilaiGcs = '';
                            $nilaiSpo2 = '';

                            if ($unit == '1002') {
                                if (!empty($ttv) && isset($ttv[0])) {
                                    $dataTtv = $ttv[0];
                                    $nilaiBaris6 = $dataTtv->umur ?? '';
                                    $nilaiGcs = $dataTtv->GCS ?? '';
                                    $nilaiSpo2 = $dataTtv->spo2 ?? '';
                                }
                            } else {
                                if (!empty($ttvb) && isset($ttvb[0])) {
                                    $dataTtv = $ttvb[0];
                                    $labelBaris6 = 'Tinggi Badan';
                                    $nilaiBaris6 = $dataTtv->tinggi_badan ?? '';
                                    $satuanBaris6 = 'cm';
                                    $nilaiGcs = $dataTtv->GCS ?? '';
                                    $nilaiSpo2 = $dataTtv->SPO2 ?? '';
                                } elseif (!empty($ttvc) && isset($ttvc[0])) {
                                    $dataTtv = $ttvc[0];
                                    $nilaiBaris6 = $dataTtv->umur ?? '';
                                    $nilaiGcs = $dataTtv->gcs ?? '';
                                    $nilaiSpo2 = $dataTtv->spo2 ?? '';
                                }
                            }

                            $itemsTtv = [
                                ['label' => 'TD', 'value' => $dataTtv->tekanan_darah ?? '', 'unit' => 'mmhg'],
                                ['label' => 'Nadi', 'value' => $dataTtv->frekuensi_nadi ?? '', 'unit' => 'x/menit'],
                                [
                                    'label' => 'Frekuensi Pernafasan',
                                    'value' => $dataTtv->frekuensi_nafas ?? '',
                                    'unit' => 'x/menit',
                                ],
                                ['label' => 'Suhu', 'value' => $dataTtv->suhu ?? '', 'unit' => '°C'],
                                ['label' => 'Berat badan', 'value' => $dataTtv->berat_badan ?? '', 'unit' => 'Kg'],
                                ['label' => $labelBaris6, 'value' => $nilaiBaris6, 'unit' => $satuanBaris6],
                                ['label' => 'Keadaan Umum', 'value' => $dataTtv->keadaan_umum ?? '', 'unit' => ''],
                                ['label' => 'Kesadaran', 'value' => $dataTtv->kesadaran ?? '', 'unit' => ''],
                                ['label' => 'GCS', 'value' => $nilaiGcs, 'unit' => ''],
                                ['label' => 'SPO2', 'value' => $nilaiSpo2, 'unit' => ''],
                            ];
                        @endphp
                        <p class="text-muted text-center mb-2">PASIEN INSTALASI GAWAT DARURAT</p>
                        <div class="ttv-grid mb-3">
                            @foreach ($itemsTtv as $item)
                                <div class="ttv-item">
                                    <span class="ttv-label">{{ $item['label'] }}</span>
                                    <span class="ttv-value">
                                        {{ $item['value'] }}
                                        @if ($item['unit'] !== '')
                                            <small class="text-muted">{{ $item['unit'] }}</small>
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        <a href="#" class="btn btn-primary btn-block riwayatcpptperawat"><b>Catatan
                                Medis</b></a>
                    </div>

                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pemeriksaan Pasien</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link cpptperawat">
                                    <i class="fas fa-male mr-2"></i>Asesmen Awal Perawat
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link pemantauan">
                                    <i class="fas fa-male mr-2"></i>Pemantauan Tanda Vital Pasien
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link transferpasien">
                                    <i class="fas fa-book mr-2"></i>Catatan Transfer Pasien
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link rencanaplg">
                                    <i class="fas fa-filter mr-2"></i>Rencana Pemulangan Pasien
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link sri">
                                    <i class="fas fa-filter mr-2"></i>Surat Rujukan Intern
                                </a>
                            </li>
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link upload">
                                    <i class="fas fa-filter mr-2"></i>Upload Dokumen
                                </a>
                            </li>
                            @if ($unit == '1023')
                                <li class="nav-item" id="pemeriksaan">
                                    <a href="#" class="nav-link orderlabkebidanan">
                                        <i class="fas fa-filter mr-2"></i>ORDER LAB (PROGRESS)
                                    </a>
                                </li>
                            @else
                            @endif
                            <li class="nav-item" id="pemeriksaan">
                                <a href="#" class="nav-link resumecpptdokter">
                                    <i class="fas fa-filter mr-2"></i>Resume
                                </a>
                            </li>

                        </ul>
                    </div>
                    <!-- /.card-body -->
                </div>


            </div>
            <div class="col-md-10">
                <div class="scroll">
                    <div class="card">
                        <div class="card card-info formermperawat">

                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<script>
    $("[data-widget='collapse']").click(function() {
        //Find the box parent
        var box = $(this).parents(".box").first();
        //Find the body and the footer
        var bf = box.find(".box-body, .box-footer");
        if (!box.hasClass("collapsed-box")) {
            box.addClass("collapsed-box");
            bf.slideUp();
        } else {
            box.removeClass("collapsed-box");
            bf.slideDown();
        }
    });
    $(document).ready(function() {
        getcppt()
    });
    $(".orderlabkebidanan").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()
        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('orderlabkebidanan') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".pemantauan").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('pemantauan') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".transferpasien").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj
            },
            url: '<?= route('transferpasien') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });

    function getcppt() {
        const spinner = $('#loader2');
        const norm = $('#norm').val();
        const csrfToken = $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}";
        spinner.show();
        $.ajax({
            type: "POST",
            url: "{{ route('riwayatcppt') }}",
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                _token: csrfToken,
                norm: norm
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);
            },
            error: function(xhr) {
                spinner.hide();
                console.error('AJAX Error:', xhr.status, xhr.responseText);
                alert('Gagal memuat data CPPT (Status: ' + xhr.status + ')');
            }
        });
    }
    $(".riwayatcpptperawat").click(function() {
        spinner = $('#loader2');
        spinner.show();
        norm = $('#norm').val()
        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm

            },
            url: '<?= route('riwayatcppt') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".riwayatcpptperawat2").click(function() {
        spinner = $('#loader2');
        spinner.show();
        norm = $('#norm').val()
        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm

            },
            url: '<?= route('riwayatcpptperawat') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".cpptperawat").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('formermperawat') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".rencanaplg").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('rencanaplg') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".sri").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('sri') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".upload").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                norm,
                kj

            },
            url: '<?= route('upload') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });
    $(".resumecpptdokter").click(function() {
        spinner = $('#loader2');
        spinner.show();
        kj = $('#kj').val()
        norm = $('#norm').val()


        $.ajax({
            type: "post",
            data: {
                _token: "{{ csrf_token() }}",
                kj,
                norm

            },
            url: '<?= route('resumecpptdokter') ?>',
            error: function(data) {
                spinner.hide();
                alert('oke!!')
            },
            success: function(response) {
                spinner.hide();
                $('.formermperawat').html(response);

            }
        });
    });

    var modal = document.getElementById("hasillab");

    // Get the button that opens the modal
    var btn = document.getElementById("hasillabo");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }


    //hasil radiologi
    // Get the modal
    var modall = document.getElementById("hasilradioo");

    // Get the button that opens the modal
    var btn = document.getElementById("hasilradio");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("closee")[0];

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modall.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modall.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modall) {
            modall.style.display = "none";
        }
    }

    //hasil lab pa
    // Get the modal
    var modalll = document.getElementById("hasillabpa");

    // Get the button that opens the modal
    var btn = document.getElementById("hasilpa");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("closeee")[0];

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modalll.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modalll.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modalll) {
            modalll.style.display = "none";
        }
    }
</script>

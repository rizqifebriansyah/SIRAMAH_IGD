<?php

namespace App\Http\Controllers;

use App\Models\model_prmj;
use App\Models\ts_kunjungan;
use App\Models\ts_sep;
use App\Models\VclaimModel;
use Barryvdh\DomPDF\Facade\Pdf; // If you added the facade alias
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\ModelBSRE;

class PdfController extends Controller
{
    public function get_date()
    {
        $dt = Carbon::now()->timezone('Asia/Jakarta');
        $date = $dt->toDateString();
        $now = $date;
        return $now;
    }
   
    public function cetakaskepigd($kj, $norm)
    {
        // dd('ok');
        $pasien = DB::select('SELECT 
        a.nama_px,
        a.no_rm,
        fc_alamat(a.no_rm) AS alamat,
        a.jenis_kelamin AS jk,
        fc_umur(a.no_rm) AS umur,
        a.nik_bpjs,
        a.tgl_lahir
        FROM mt_pasien a
        WHERE no_rm = ?', [$norm]);

        $tgllahir = !empty($pasien[0]->tgl_lahir) ? Carbon::parse($pasien[0]->tgl_lahir)->format('d-m-Y') : '-';

        $kunjungan = DB::select('SELECT
        fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS dokter,
        fc_NAMA_PENJAMIN(a.no_rm) AS penjamin,
        b.diag_00 AS diagnosa,
        a.tgl_masuk,
        a.tgl_keluar
        FROM ts_kunjungan a
        LEFT JOIN di_pasien_diagnosa_frunit b
            ON b.kode_kunjungan = a.kode_kunjungan
        WHERE a.no_rm = ?
        AND a.kode_kunjungan = ?', [$norm, $kj]);

        $tglmasuk = !empty($kunjungan[0]->tgl_masuk) ? Carbon::parse($kunjungan[0]->tgl_masuk)->format('d-m-Y') : '-';
        $jammasuk = !empty($kunjungan[0]->tgl_masuk) ? Carbon::parse($kunjungan[0]->tgl_masuk)->format('H:i:s') : '-';

        $assesper = DB::select('SELECT * FROM erm_cppt_perawat WHERE no_rm = ? AND kode_kunjungan = ? AND status = 1', [$norm, $kj]);
        $tglassp = !empty($assesper[0]->tgl_input) ? Carbon::parse($assesper[0]->tgl_input)->format('d-M-Y') : '-';
        $jamassp = !empty($assesper[0]->tgl_input) ? Carbon::parse($assesper[0]->tgl_input)->format('H:i:s') : '-';

        // Generate QR Code dalam format Base64 agar mudah dibaca DomPDF tanpa simpan file sementara
        $linkTte = $assesper[0]->link_tte ?? null;
        $qrCodeBase64 = null;
        if (!empty($linkTte)) {
            $qrCodeBase64 = base64_encode(QrCode::format('svg')->size(150)->generate($linkTte));
        }

        $ttv = DB::select('SELECT tekanan_darah, tinggi_badan, sumber_data, SPO2, frekuensi_nafas, keadaan_umum, kesadaran, frekuensi_nadi, suhu, berat_badan, umur FROM erm_cppt_perawat WHERE no_rm = ? AND kode_kunjungan = ? AND status = 1', [$norm, $kj]);

        $tindakanp = DB::select('SELECT a.*, DATE_FORMAT(a.tgl_input, "%Y-%m-%d") AS tgl_plan 
        FROM erm_tindakan_keperawatan a 
        WHERE a.no_rm = ? AND a.kode_kunjungan = ? AND a.status = 1 
        ORDER BY DATE(a.tgl_input) ASC, a.waktu_tindakan ASC', [$norm, $kj]);

        // Data yang akan dikirim ke View
        $data = [
            'pasien'       => $pasien[0] ?? null,
            'tgllahir'     => $tgllahir,
            'tglmasuk'     => $tglmasuk,
            'jammasuk'     => $jammasuk,
            'assesper'     => $assesper[0] ?? null,
            'tglassp'      => $tglassp,
            'jamassp'      => $jamassp,
            'ttv'          => $ttv[0] ?? null,
            'tindakanp'    => $tindakanp,
            'qrCodeBase64' => $qrCodeBase64,
        ];

        // Load View dan atur ukuran kertas (F4 / 210mm x 330mm dalam satuan point: 595.28 x 935.43)
        $pdf = Pdf::loadView('pdf.cetakan_asskep_igd', $data)
            ->setPaper([0, 0, 595.28, 935.43], 'portrait');
            // ->setOptions([
            //     // 'isHtml5ParserEnabled' => true,
            //     // 'isRemoteEnabled'      => true,
            //     'defaultFont'          => 'Times New Roman'
            // ]);

        return $pdf->stream('Asesmen_Keperawatan_IGD_' . $norm . '.pdf');
    }
    public function cetakassesmendokterigd($kj, $norm)
    {
        $nowwww = Carbon::now()->format('d M Y');
        $noww   = Carbon::now();
        $unit   = '1002';
        $now    = Carbon::now()->format('Y-m-d H:i:s');

        $pasien = DB::select('SELECT 
            a.nama_px, a.no_rm, fc_alamat(a.no_rm) AS alamat,
            a.jenis_kelamin AS jk, fc_umur(a.no_rm) AS umur,
            a.nik_bpjs, a.tgl_lahir
            FROM mt_pasien a WHERE no_rm = ?', [$norm]);

        $dpjp = DB::select('SELECT 
            fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dpjp,
            a.id, a.tindakan_kedokteran, a.status_raber
            FROM erm_tindakan_kedokteran a
            WHERE a.kode_kunjungan = ? AND a.status = 1 AND a.tindakan_kedokteran IS NOT NULL', [$kj]);

        $kritisrad = DB::select('SELECT 
            fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dpjp,
            a.id, a.kritis_radiologi, a.status_raber
            FROM erm_tindakan_kedokteran a
            WHERE a.kode_kunjungan = ? AND a.status_kritis_radiologi = 1 AND a.status = 1 AND a.kritis_radiologi IS NOT NULL', [$kj]);

        $dpjp30p = DB::select('SELECT 
            fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dpjp, a.id, a.tiga_pertama
            FROM erm_tindakan_kedokteran a
            WHERE a.kode_kunjungan = ? AND a.status = 1 AND a.tiga_pertama IS NOT NULL', [$kj]);

        $dpjp30k = DB::select('SELECT 
            fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dpjp, a.id, a.tiga_kedua
            FROM erm_tindakan_kedokteran a
            WHERE a.kode_kunjungan = ? AND a.status = 1 AND a.tiga_kedua IS NOT NULL', [$kj]);

        $tgllahir = !empty($pasien[0]->tgl_lahir) ? Carbon::parse($pasien[0]->tgl_lahir)->format('d-m-Y') : '';

        $kunjungan = DB::select('SELECT
            fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS dokter,
            fc_NAMA_PENJAMIN(a.no_rm) AS penjamin,
            b.diag_00 AS diagnosa, a.tgl_masuk, a.tgl_keluar
            FROM ts_kunjungan a
            LEFT JOIN di_pasien_diagnosa_frunit b ON b.kode_kunjungan = a.kode_kunjungan
            WHERE a.no_rm = ? AND a.kode_kunjungan = ?', [$norm, $kj]);

        $tglmasuk = !empty($kunjungan[0]->tgl_masuk) ? Carbon::parse($kunjungan[0]->tgl_masuk)->format('d-m-Y') : '';
        $jammasuk = !empty($kunjungan[0]->tgl_masuk) ? Carbon::parse($kunjungan[0]->tgl_masuk)->format('H:i:s') : '';
        $tglklr   = !empty($kunjungan[0]->tgl_keluar) ? Carbon::parse($kunjungan[0]->tgl_keluar)->format('d-M-Y') : '';
        $jamklr   = !empty($kunjungan[0]->tgl_keluar) ? Carbon::parse($kunjungan[0]->tgl_keluar)->format('H:i:s') : '';

        $triase = DB::select('SELECT * FROM ts_triase WHERE no_rm = ? AND kode_kunjungan = ? AND STATUS = 1', [$norm, $kj]);

        $riwayatorderrad = DB::select('SELECT
            a.no_rm, a.kode_layanan_header, a.id, b.total_tarif,
            fc_nama_tindakan(LEFT(b.kode_tarif_detail,6)) as nama_tindakan
            FROM ts_layanan_header_igd a
            INNER JOIN ts_layanan_detail_igd b ON b.row_id_header = a.id
            WHERE a.kode_unit = ? AND a.kode_kunjungan = ? AND a.status_order = "1"', ['3003', $kj]);

        $riwayatorderlab = DB::select('SELECT
            a.no_rm, a.kode_layanan_header, a.id, b.total_tarif,
            fc_nama_tindakan(LEFT(b.kode_tarif_detail,6)) as nama_tindakan
            FROM ts_layanan_header_igd a
            INNER JOIN ts_layanan_detail_igd b ON b.row_id_header = a.id
            WHERE a.kode_unit = ? AND a.kode_kunjungan = ? AND a.status_order = "1"', ['3002', $kj]);

        $riwayatorderlabb = DB::select('SELECT
            a.kode_layanan_header, a.id, b.total_tarif,
            fc_nama_tindakan(LEFT(b.kode_tarif_detail,6)) as nama_tindakan
            FROM ts_layanan_header a
            INNER JOIN ts_layanan_detail b ON b.row_id_header = a.id
            WHERE a.kode_unit = ? AND a.kode_kunjungan = ?', ['3002', $kj]);

        $kode_lab = (!empty($riwayatorderlabb) && !empty($riwayatorderlabb[0]->kode_layanan_header)) 
                    ? $riwayatorderlabb[0]->kode_layanan_header : '';

        $kritislab = DB::connection('mysql5')->select('SELECT
            a.`HisNoReg`, b.`LisNama`, b.`LisHasil`, b.`LisSatuan`,
            a.`DokterValidatorKode`, a.`DokterPenanggungJawab`, a.`Validasi1`,
            a.`HisTanggalTerima`, a.`LisTanggalKirim`
            FROM `listohisheader` a
            INNER JOIN `listohisdetail` b ON b.`LisToHisHeaderID` = a.`RowId`
            WHERE b.`LabFlagCritical` = "Y" AND b.Status = "A" AND a.`HisNoReg` = ?', [$kode_lab]);

        $riwayatobat = DB::select('SELECT
            a.kode_layanan_header, a.id, a.kode_kunjungan, b.total_tarif,
            b.kode_barang, b.aturan_pakai, b.jumlah_layanan, c.nama_barang
            FROM ts_layanan_header a
            INNER JOIN ts_layanan_detail b ON b.row_id_header = a.id
            INNER JOIN mt_barang c ON c.kode_barang = b.kode_barang
            WHERE a.kode_layanan_header LIKE "%DP%" AND b.kode_tarif_detail NOT LIKE "%tx%" AND a.kode_kunjungan = ?', [$kj]);

        $ttv = DB::select('SELECT tekanan_darah, tinggi_badan, sumber_data, SPO2, frekuensi_nafas, keadaan_umum, kesadaran, frekuensi_nadi, suhu, berat_badan, umur FROM erm_cppt_perawat WHERE no_rm = ? AND kode_kunjungan = ? AND status = 1', [$norm, $kj]);
        
        $riwayatrekonobat = DB::select('SELECT * FROM rekonsiliasi_obat WHERE kode_kunjungan = ?', [$kj]);
        $tindakan         = DB::select('SELECT * FROM erm_tindakan_kedokteran WHERE no_rm = ? AND kode_kunjungan = ? and status = 1', [$norm, $kj]);
        $assesper         = DB::select('SELECT * FROM erm_cppt_perawat WHERE no_rm = ? AND kode_kunjungan = ? AND status = 1 ORDER BY id DESC', [$norm, $kj]);
        $assesdok         = DB::select('SELECT * FROM erm_cppt_dokter WHERE no_rm = ? AND kode_kunjungan = ? AND status = 1 ORDER BY id DESC', [$norm, $kj]);

        $riwayatpenyakit = !empty($assesdok[0]->riwayat_penyakit) ? $assesdok[0]->riwayat_penyakit : 'Tidak Ada';

        $tglass    = !empty($assesdok[0]->tgl_asses) ? Carbon::parse($assesdok[0]->tgl_asses)->format('d-M-Y') : '';
        $jamass    = !empty($assesdok[0]->tgl_asses) ? Carbon::parse($assesdok[0]->tgl_asses)->format('H:i:s') : '';
        $tglasssls = !empty($assesdok[0]->tgl_selesai_asses) ? Carbon::parse($assesdok[0]->tgl_selesai_asses)->format('d-M-Y') : '';
        $jamasssls = !empty($assesdok[0]->tgl_selesai_asses) ? Carbon::parse($assesdok[0]->tgl_selesai_asses)->format('H:i:s') : '';
        $tglplg    = !empty($assesdok[0]->tgl_plg) ? Carbon::parse($assesdok[0]->tgl_plg)->format('d-m-Y') : '';
        $jamplg    = !empty($assesdok[0]->tgl_plg) ? Carbon::parse($assesdok[0]->tgl_plg)->format('H:i:s') : '';

        $tgltriase    = (!empty($triase) && !empty($triase[0]->tgl_masuk_triase)) ? Carbon::parse($triase[0]->tgl_masuk_triase)->format('d-m-Y') : '';
        $jamtriase    = (!empty($triase) && !empty($triase[0]->tgl_masuk_triase)) ? Carbon::parse($triase[0]->tgl_masuk_triase)->format('H:i:s') : '';
        $tglklrtriase = (!empty($triase) && !empty($triase[0]->tgl_selesai_triase)) ? Carbon::parse($triase[0]->tgl_selesai_triase)->format('d-m-Y') : '';
        $jamklrtriase = (!empty($triase) && !empty($triase[0]->tgl_selesai_triase)) ? Carbon::parse($triase[0]->tgl_selesai_triase)->format('H:i:s') : '';

        $tf = DB::connection('mysql4')->select('SELECT tgl_pindah, pindah_ke FROM catatan_transfer_pasien WHERE kode_kunjungan = ? AND status = 1', [$kj]);
        if (!empty($tf) && !empty($tf[0]->tgl_pindah)) {
            $tglpindah = Carbon::parse($tf[0]->tgl_pindah)->format('d-m-Y');
            $jampindah = Carbon::parse($tf[0]->tgl_pindah)->format('H:i:s');
            $pindahke  = $tf[0]->pindah_ke;
        } else {
            $tglpindah = '';
            $jampindah = '';
            $pindahke  = '';
        }

        // Convert Logo RS ke Base64 agar aman di DomPDF
        $logoPath = public_path('img/rsss.png');
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';

        // Convert Gambar Nyeri / Penandaan Gambar Triase ke Base64
        if (!empty($triase) && !empty($triase[0]->penandaan_gambar)) {
            $gambarTriase = $triase[0]->penandaan_gambar; // Sudah berbentuk data:image/png;base64,...
        } else {
            $nyeriPath = public_path('img/nyeri.png');
            $gambarTriase = file_exists($nyeriPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($nyeriPath)) : '';
        }

        // Generate QR Code TTE langsung ke Base64 (tanpa perlu simpan file sementara)
        $linkTte = $assesdok[0]->link_tte ?? null;
        $qrBase64 = null;
        if (!empty($linkTte)) {
            $qrBase64 = 'data:image/png;base64,' . base64_encode(QrCode::size(150)->format('svg')->generate($linkTte));
        }

        // Siapkan data untuk dikirim ke View
        $data = [
            'pasien'          => $pasien[0] ?? null,
            'tgllahir'        => $tgllahir,
            'kunjungan'       => $kunjungan[0] ?? null,
            'tglmasuk'        => $tglmasuk,
            'jammasuk'        => $jammasuk,
            'triase'          => $triase[0] ?? null,
            'tgltriase'       => $tgltriase,
            'jamtriase'       => $jamtriase,
            'tglklrtriase'    => $tglklrtriase,
            'jamklrtriase'    => $jamklrtriase,
            'ttv'             => $ttv[0] ?? null,
            'assesper'        => $assesper[0] ?? null,
            'assesdok'        => $assesdok[0] ?? null,
            'riwayatpenyakit' => $riwayatpenyakit,
            'tglass'          => $tglass,
            'jamass'          => $jamass,
            'tglasssls'       => $tglasssls,
            'jamasssls'       => $jamasssls,
            'tglplg'          => $tglplg,
            'jamplg'          => $jamplg,
            'riwayatorderrad' => $riwayatorderrad,
            'riwayatrekonobat'=> $riwayatrekonobat,
            'kritislab'       => $kritislab,
            'kritisrad'       => $kritisrad,
            'dpjp'            => $dpjp,
            'tindakan'        => $tindakan[0] ?? null,
            'tglpindah'       => $tglpindah,
            'jampindah'       => $jampindah,
            'pindahke'        => $pindahke,
            'logoBase64'      => $logoBase64,
            'gambarTriase'    => $gambarTriase,
            'qrBase64'        => $qrBase64,
        ];

        // Load View dan Set Kertas F4 (210mm x 330mm) dalam satuan points (1mm = 2.83465pt)
        $pdf = Pdf::loadView('pdf.cetak_assesmen_dokter_igd', $data)
                  ->setPaper([0, 0, 595.28, 935.43], 'portrait');

        return $pdf->stream('Assesmen_Dokter_IGD_' . $norm . '.pdf');
    }
    public function cetakttvigd($kj,$norm)
    {
        $now  = Carbon::now()->format('Y-m-d H:i:s');
        $unit = '1002';

        $pasien = DB::select('SELECT 
            a.nama_px,
            a.no_rm,
            fc_alamat(a.no_rm) AS alamat,
            a.jenis_kelamin AS jk,
            fc_umur(a.no_rm) AS umur,
            a.tgl_lahir
            FROM mt_pasien a
            WHERE no_rm = ?', [$norm]);

        $dpjp = DB::select('SELECT fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dpjp, a.kode_paramedis, a.tindakan_kedokteran FROM erm_tindakan_kedokteran a WHERE kode_kunjungan = ?', [$kj]);
        
        $tgllahir = !empty($pasien[0]->tgl_lahir) ? Carbon::parse($pasien[0]->tgl_lahir)->format('d-M-Y') : '';

        $kunjungan = DB::select('SELECT
            fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS dokter,
            fc_NAMA_PENJAMIN(a.no_rm) AS penjamin,
            b.diag_00 AS diagnosa,
            a.tgl_masuk,
            a.tgl_keluar
            FROM ts_kunjungan a
            LEFT JOIN di_pasien_diagnosa_frunit b
                ON b.kode_kunjungan = a.kode_kunjungan
            WHERE a.no_rm = ?
            AND a.kode_kunjungan = ?', [$norm, $kj]);

        $tglmasuk = !empty($kunjungan[0]->tgl_masuk) ? Carbon::parse($kunjungan[0]->tgl_masuk)->format('d-M-Y') : '';
        $jammasuk = !empty($kunjungan[0]->tgl_masuk) ? Carbon::parse($kunjungan[0]->tgl_masuk)->format('H:i:s') : '';

        // Tambahan query $assesdok karena dipanggil di bagian nama Dokter
        $assesdok = DB::select('SELECT * FROM erm_cppt_dokter WHERE no_rm = ? AND kode_kunjungan = ? AND status = 1', [$norm, $kj]);

        $spo2 = DB::select('SELECT a.SPO2 FROM erm_cppt_perawat a WHERE a.kode_kunjungan = ?', [$kj]);

        $hasilp = DB::select('SELECT 
            DATE_FORMAT(a.tgl_input, "%Y-%m-%d") tgl_obs,
            DATE_FORMAT(a.tgl_input, "%H:%i") jam_obs,
            a.diagnosa_kerja,
            a.dokter_jaga,
            a.gcs,
            a.kategori_pasien,
            a.nadi,
            a.nyeri,
            a.keterangan,
            a.perawat_jaga,
            a.urine,
            a.spo2,
            a.pupil,
            a.rr,
            a.suhu,
            a.td,
            a.waktu_jaga_dokter_pagi,
            a.waktu_jaga_dokter_siang,
            a.waktu_jaga_dokter_malam,
            a.waktu_jaga_perawat_pagi,
            a.waktu_jaga_perawat_siang,
            a.waktu_jaga_perawat_malam
            FROM pemantauan_ttv a WHERE kj = ? AND norm = ?', [$kj, $norm]);

        // Konversi Logo Pemkab Cirebon & RSUD Waled ke Base64 agar aman di DomPDF
        $logoKabPath   = public_path('img/kab_cirebonn.png');
        $logoRsPath    = public_path('img/rsss.png');
        $logoKabBase64 = file_exists($logoKabPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoKabPath)) : '';
        $logoRsBase64  = file_exists($logoRsPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoRsPath)) : '';

        $data = [
            'pasien'        => $pasien[0] ?? null,
            'tgllahir'      => $tgllahir,
            'kunjungan'     => $kunjungan[0] ?? null,
            'tglmasuk'      => $tglmasuk,
            'jammasuk'      => $jammasuk,
            'assesdok'      => $assesdok[0] ?? null,
            'spo2'          => $spo2[0] ?? null,
            'hasilp'        => $hasilp,
            'firstHasil'    => $hasilp[0] ?? null,
            'logoKabBase64' => $logoKabBase64,
            'logoRsBase64'  => $logoRsBase64,
        ];

        // Menggunakan kertas Letter Portrait sesuai AddPage('P', 'letter') pada kode asli
        $pdf = Pdf::loadView('pdf.cetak_pemantauan_igd', $data)
                  ->setPaper('letter', 'portrait');

        return $pdf->stream('Pemantauan_TTV_IGD_' . $norm . '.pdf');
    }
    public function cetakcatatantransfer($kj, $norm)
    {
        $nowwww = Carbon::now()->format('d M Y');
        $noww   = Carbon::now();
        $unit   = '1002';
        $now    = Carbon::now()->format('Y-m-d H:i:s');

        $pasien = DB::select('SELECT 
            a.nama_px,
            a.no_rm,
            fc_alamat(a.no_rm) AS alamat,
            a.jenis_kelamin AS jk,
            fc_umur(a.no_rm) AS umur,
            a.nik_bpjs,
            a.tgl_lahir
            FROM mt_pasien a
            WHERE no_rm = ?', [$norm]);

        $dpjp = DB::select('SELECT fc_NAMA_PARAMEDIS1(a.kode_paramedis) AS nama_dpjp, a.kode_paramedis, a.tindakan_kedokteran FROM erm_tindakan_kedokteran a WHERE kode_kunjungan = ?', [$kj]);

        $tgllahir = !empty($pasien[0]->tgl_lahir) ? Carbon::parse($pasien[0]->tgl_lahir)->format('d-m-Y') : '';

        $tf = DB::connection('mysql4')->select('SELECT * FROM catatan_transfer_pasien WHERE kode_kunjungan = ? AND status = 1', [$kj]);

        $tglkaji   = (!empty($tf) && !empty($tf[0]->tgl_pengkajian_transfer)) ? Carbon::parse($tf[0]->tgl_pengkajian_transfer)->format('d-m-Y') : '';
        $jamkaji   = (!empty($tf) && !empty($tf[0]->tgl_pengkajian_transfer)) ? Carbon::parse($tf[0]->tgl_pengkajian_transfer)->format('H:i:s') : '';
        $tglpindah = (!empty($tf) && !empty($tf[0]->tgl_pindah)) ? Carbon::parse($tf[0]->tgl_pindah)->format('d-m-Y') : '';
        $jampindah = (!empty($tf) && !empty($tf[0]->tgl_pindah)) ? Carbon::parse($tf[0]->tgl_pindah)->format('H:i:s') : '';

        $tte = DB::select('SELECT
            d.kode_kunjungan,
            d.no_rm,
            d.link_tte AS link_tte_dokter,
            p.link_tte AS link_tte_perawat
            FROM erm_cppt_dokter d
            LEFT JOIN erm_cppt_perawat p
                ON d.kode_kunjungan = p.kode_kunjungan
                AND d.no_rm = p.no_rm
                AND p.`status` = "1"
            WHERE d.`status` = "1"
                AND d.kode_kunjungan = ?', [$kj]);

        $ttedokter  = $tte[0]->link_tte_dokter ?? null;
        $tteperawat = (!empty($tf) && !empty($tf[0]->link_tte)) ? $tf[0]->link_tte : ($tte[0]->link_tte_perawat ?? null);

        // Generate QR Code Dokter & Perawat terpisah dalam bentuk Base64
        $qrDokterBase64 = null;
        if (!empty($ttedokter)) {
            $qrDokterBase64 = 'data:image/png;base64,' . base64_encode(
                QrCode::size(150)->format('svg')->generate($ttedokter)
            );
        }

        $qrPerawatBase64 = null;
        if (!empty($tteperawat)) {
            $qrPerawatBase64 = 'data:image/png;base64,' . base64_encode(
                QrCode::size(150)->format('svg')->generate($tteperawat)
            );
        }

        // Convert Logo RS ke Base64 agar aman di DomPDF
        $logoPath   = public_path('img/rsss.png');
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';

        $obatplg = DB::select('SELECT * FROM erm_obat_pulang_igd WHERE no_rm = ? AND kode_kunjungan = ? AND status = 4', [$norm, $kj]);

        $data = [
            'pasien'           => $pasien[0] ?? null,
            'tgllahir'         => $tgllahir,
            'dpjp'             => $dpjp,
            'tf'               => $tf[0] ?? null,
            'tglkaji'          => $tglkaji,
            'jamkaji'          => $jamkaji,
            'tglpindah'        => $tglpindah,
            'jampindah'        => $jampindah,
            'obatplg'          => $obatplg,
            'logoBase64'       => $logoBase64,
            'qrDokterBase64'   => $qrDokterBase64,
            'qrPerawatBase64'  => $qrPerawatBase64,
        ];

        // Ukuran kertas F4 (210mm x 330mm) sesuai array(210, 330) pada kode asli
        $pdf = Pdf::loadView('pdf.cetak_catatan_transfer', $data)
                  ->setPaper([0, 0, 595.28, 935.43], 'portrait');

        return $pdf->stream('Catatan_Transfer_Pasien_' . $norm . '.pdf');
    }
    public function get_now()
    {
        $dt = Carbon::now()->timezone('Asia/Jakarta');
        $date = $dt->toDateString();
        $time = $dt->toTimeString();
        $now = $date . ' ' . $time;
        return $now;
    }
    public function cetakexpa($id)
    {
        $data = DB::table('ts_layanan_header as a')
            ->join('ts_hasil_expertisi_pa as b', 'a.id', '=', 'b.id_header')
            ->join('ts_kunjungan as e', 'a.kode_kunjungan', '=', 'e.kode_kunjungan')
            ->select(
                'a.id as id_header',
                'a.kode_kunjungan',
                'e.no_rm',
                DB::raw('fc_nama_px(e.no_rm) AS nama_pasien'),
                DB::raw('fc_NAMA_PENJAMIN2(e.kode_penjamin) AS nama_penjamin'),
                DB::raw('fc_NAMA_PARAMEDIS1(a.dok_kirim) AS dokter_pengirim'),
                DB::raw('fc_NAMA_PARAMEDIS1(b.kode_dokter) AS dokter_pemeriksa'),
                DB::raw('fc_NAMA_UNIT1(e.kode_unit) AS nama_ruangan'),
                'b.no_periksa',
                'b.tipe as jenis_sampel',
                'b.hasil',
                'b.tgl_baca',
                'b.tgl_input_layanan',
                'b.diagnostik_klinik',
                'b.diagnostik_pasca_bedah'
            )
            ->where('a.id', $id)
            ->where('b.validasi', 2)
            ->first();

        if (!$data) {
            abort(404, 'Data Expertisi tidak ditemukan.');
        }
        $mt_pasien = db::select('select *,fc_alamat(no_rm) as alamat_pasien from mt_pasien where no_rm = ?', [$data->no_rm]);
        // Safety check jika data tidak ditemukan

        // Parsing field hasil (Makroskopis | Mikroskopis | Kesimpulan)
        $hasil_split = isset($data->hasil) ? array_map('trim', explode('|', $data->hasil)) : [];

        // $hasil_split = isset($data->hasil) ? explode('|', $data->hasil) : [];
        $hasil_split = array_pad($hasil_split, 3, '');
        $data->makroskopis     = $hasil_split[0];
        $data->mikroskopis     = $hasil_split[1];
        $data->kesimpulan = $hasil_split[2];

        // $data->makroskopis = $hasil_split[0] ?? '-';
        // $data->mikroskopis = $hasil_split[1] ?? '-';
        // $data->kesimpulan  = $hasil_split[2] ?? '-';
        // Render PDF menggunakan Dompdf
        $kodekunjungan = $data->kode_kunjungan;
        $cek_tte_lokal = db::select('select * from log_ttd_elektronik where kode_kunjungan = ? and jenis_dokumen = ?', [$kodekunjungan, 'EXPERTISI PA']);
        $cetakanke = 0;
        if (count($cek_tte_lokal) > 0) {
            $t = count($cek_tte_lokal) + 1;
            $nama = 'Expertisi_PA' . $t;
            $cetakanke = $t;
        } else {
            $savee = [
                'kode_kunjungan' => $kodekunjungan,
                'status_code' => '200',
                'tgl_kirim' => $this->get_now(),
                'jenis_dokumen' => 'EXPERTISI PA',
            ];
            db::table('log_ttd_elektronik')->insert($savee);
            $nama = 'Expertisi_PA' . '1';
            $cetakanke = 1;
        }
        $sendttelokal = [
            'id_dokumen' => $nama . $kodekunjungan,
            'nama_user' => $data->dokter_pemeriksa,
            'tanggal_verifikasi' => $data->tgl_baca,
            'jabatan' => "Dokter",
        ];
        $v = new ModelBSRE();
        $DD = $v->sendpdftosiramah($sendttelokal);
        $url1 = "https://siramah.rsudwaled.com/filetandatangan?id=" . $nama . $kodekunjungan;
        $qrtte = base64_encode(QrCode::format('svg')->size(90)->margin(1)->generate($url1));

        $pdf = Pdf::loadView('pdf.cetak_expertisi_PA', compact('data', 'mt_pasien', 'qrtte', 'cetakanke'))
            ->setPaper('a4', 'portrait');

        // Stream langsung di browser (tab baru)
        return $pdf->stream('Expertisi_PA_' . ($data->no_periksa ?? $id) . '.pdf');
    }
}

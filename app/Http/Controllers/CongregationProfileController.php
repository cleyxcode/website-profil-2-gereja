<?php

namespace App\Http\Controllers;

use App\Models\CongregationProfile;
use Illuminate\Http\Request;

class CongregationProfileController extends Controller
{
    // Halaman Sejarah
    public function sejarah()
    {
        $sejarah = CongregationProfile::active()
            ->ofType('sejarah')
            ->ordered()
            ->get();

        return view('congregation.sejarah', compact('sejarah'));
    }

    // Halaman Visi & Misi
    public function visiMisi()
    {
        $visiMisi = CongregationProfile::active()
            ->ofType('visi_misi')
            ->ordered()
            ->get();

        return view('congregation.visi-misi', compact('visiMisi'));
    }

    // Halaman Info Lahai Roi
    public function infoLahaiRoi()
    {
        $infoLahaiRoi = CongregationProfile::active()
            ->ofType('info_gereja_lahai_roi')
            ->ordered()
            ->get();

        return view('congregation.info-lahai-roi', compact('infoLahaiRoi'));
    }

    // Halaman Info Irene
    public function infoIrene()
    {
        $infoIrene = CongregationProfile::active()
            ->ofType('info_gereja_irene')
            ->ordered()
            ->get();

        return view('congregation.info-irene', compact('infoIrene'));
    }

    // Halaman Struktur Majelis
    public function strukturMajelis()
    {
        $strukturMajelis = CongregationProfile::active()
            ->ofType('struktur_majelis')
            ->ordered()
            ->get();

        return view('congregation.struktur-majelis', compact('strukturMajelis'));
    }

    // Halaman Tentang Jemaat (jika diperlukan)
    public function tentangJemaat()
    {
        $tentangJemaat = CongregationProfile::active()
            ->ofType('tentang_jemaat')
            ->ordered()
            ->get();

        return view('congregation.tentang-jemaat', compact('tentangJemaat'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Devotion;
use App\Models\Gallery;
use App\Models\Bulletin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // Ambil artikel terbaru yang published
            $latestArticles = Article::where('status', 'published')
                ->whereNotNull('published_at')
                ->orderBy('published_at', 'desc')
                ->take(6)
                ->get();

            // Ambil renungan hari ini
            $todayDevotion = Devotion::where('devotion_date', Carbon::today())
                ->where('status', 'published')
                ->first();

            // Ambil galeri terbaru dengan pengecekan images field
            $latestGalleries = Gallery::where('status', 'published')
                ->whereNotNull('images')
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get()
                ->filter(function ($gallery) {
                    // Filter hanya gallery yang memiliki images
                    return !empty($gallery->images);
                });

            // Ambil warta/bulletin terbaru
            $latestBulletins = Bulletin::where('status', 'published')
                ->whereNotNull('file_path')
                ->orderBy('bulletin_date', 'desc')
                ->take(3)
                ->get();

            return view('home', compact(
                'latestArticles',
                'todayDevotion',
                'latestGalleries',
                'latestBulletins'
            ));

        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Error in HomeController@index: ' . $e->getMessage());

            // Return view dengan data kosong jika terjadi error
            return view('home', [
                'latestArticles' => collect(),
                'todayDevotion' => null,
                'latestGalleries' => collect(),
                'latestBulletins' => collect()
            ]);
        }
    }
}

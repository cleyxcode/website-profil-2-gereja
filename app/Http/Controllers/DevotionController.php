<?php

namespace App\Http\Controllers;

use App\Models\Devotion;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DevotionController extends Controller
{
    /**
     * Display a listing of devotions.
     */
    public function index()
    {
        $devotions = Devotion::published()
            ->orderBy('devotion_date', 'desc')
            ->paginate(10);

        // Renungan hari ini
        $todayDevotion = Devotion::today();

        // Renungan bulan ini
        $monthlyDevotions = Devotion::published()
            ->currentMonth()
            ->orderBy('devotion_date', 'desc')
            ->get();

        return view('devotions.index', compact('devotions', 'todayDevotion', 'monthlyDevotions'));
    }

    /**
     * Display the specified devotion.
     */
    public function show($id)
    {
        $devotion = Devotion::published()->findOrFail($id);

        // Renungan sebelumnya
        $previousDevotion = Devotion::published()
            ->where('devotion_date', '<', $devotion->devotion_date)
            ->orderBy('devotion_date', 'desc')
            ->first();

        // Renungan selanjutnya
        $nextDevotion = Devotion::published()
            ->where('devotion_date', '>', $devotion->devotion_date)
            ->orderBy('devotion_date', 'asc')
            ->first();

        // Renungan terkait (bulan yang sama)
        $relatedDevotions = Devotion::published()
            ->where('id', '!=', $devotion->id)
            ->whereMonth('devotion_date', $devotion->devotion_date->month)
            ->whereYear('devotion_date', $devotion->devotion_date->year)
            ->orderBy('devotion_date', 'desc')
            ->limit(3)
            ->get();

        return view('devotions.show', compact('devotion', 'previousDevotion', 'nextDevotion', 'relatedDevotions'));
    }

    /**
     * Show devotion by date.
     */
    public function showByDate($date)
    {
        try {
            $devotionDate = Carbon::createFromFormat('Y-m-d', $date);
            $devotion = Devotion::published()
                ->forDate($devotionDate->toDateString())
                ->firstOrFail();

            return redirect()->route('devotions.show', $devotion->id);
        } catch (\Exception $e) {
            abort(404, 'Renungan tidak ditemukan untuk tanggal tersebut.');
        }
    }

    /**
     * Show today's devotion.
     */
    public function today()
    {
        $devotion = Devotion::today();

        if (!$devotion) {
            return redirect()->route('devotions.index')
                ->with('info', 'Renungan hari ini belum tersedia.');
        }

        return redirect()->route('devotions.show', $devotion->id);
    }

    /**
     * Show devotions by month.
     */
    public function byMonth($year, $month)
    {
        try {
            $date = Carbon::createFromDate($year, $month, 1);

            $devotions = Devotion::published()
                ->whereMonth('devotion_date', $month)
                ->whereYear('devotion_date', $year)
                ->orderBy('devotion_date', 'desc')
                ->paginate(10);

            $monthName = $date->format('F Y');

            return view('devotions.monthly', compact('devotions', 'monthName', 'year', 'month'));
        } catch (\Exception $e) {
            abort(404, 'Bulan tidak valid.');
        }
    }
}

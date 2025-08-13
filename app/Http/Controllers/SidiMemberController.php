<?php

namespace App\Http\Controllers;

use App\Models\SidiMember;
use Illuminate\Http\Request;

class SidiMemberController extends Controller
{
    /**
     * Menampilkan daftar anggota sidi dengan filter opsional.
     */
    public function index(Request $request)
    {
        $query = SidiMember::query();

        // Filter berdasarkan tahun sidi
        if ($request->filled('sidi_year')) {
            $query->bySidiYear($request->sidi_year);
        }

        // Filter berdasarkan jenis kelamin
        if ($request->filled('gender')) {
            $query->byGender($request->gender);
        }

        // Ambil data dengan paginasi
        $sidiMembers = $query->orderBy('sidi_date', 'desc')->paginate(12);

        // Ambil daftar tahun sidi untuk filter
        $sidiYears = SidiMember::select('sidi_year')
            ->distinct()
            ->orderBy('sidi_year', 'desc')
            ->pluck('sidi_year');

        return view('sidimembers.index', compact('sidiMembers', 'sidiYears'));
    }

    /**
     * Menampilkan detail anggota sidi tertentu.
     */
    public function show($id)
    {
        $sidiMember = SidiMember::findOrFail($id);
        return view('sidimembers.show', compact('sidiMember'));
    }
}

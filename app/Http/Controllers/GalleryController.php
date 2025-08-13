<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Gallery::published();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->get('search'));
        }

        // Category filter
        if ($request->filled('category')) {
            $query->byCategory($request->get('category'));
        }

        // Get galleries with pagination
        $galleries = $query->orderBy('event_date', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->paginate(9);

        // Categories for filter dropdown
        $categories = [
            'lahai_roi' => 'Lahai Roi',
            'irene' => 'Irene',
            'gabungan' => 'Gabungan'
        ];

        return view('galleries.index', compact('galleries', 'categories'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        // Check if gallery is published
        if ($gallery->status !== 'published') {
            abort(404);
        }

        // Get related galleries (same category, excluding current)
        $relatedGalleries = Gallery::published()
                                  ->byCategory($gallery->category)
                                  ->where('id', '!=', $gallery->id)
                                  ->orderBy('event_date', 'desc')
                                  ->orderBy('created_at', 'desc')
                                  ->limit(3)
                                  ->get();

        return view('galleries.show', compact('gallery', 'relatedGalleries'));
    }

}

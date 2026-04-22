<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorya;
use App\Models\Department;
use App\Models\Video;
use App\Models\WatchHistory;
use Illuminate\Support\Facades\Auth;
use App\Models\VRating;
use App\Models\Subscription;

class PrimeVideoController extends Controller
{
   public function index($categorya = 'home')
{
    
    $categories = Categorya::all();
    $departments = Department::all();

    $search = request('search');

    $query = Video::query();

    // -------------------------
    // CATEGORY FILTER (MAIN FIX)
    // -------------------------
    if ($categorya == 'movies') {
        $query->where('categorya_id', 2); // Movies
    }

    elseif ($categorya == 'sports') {
        $query->where('categorya_id', 4); // Sports
    }

    elseif ($categorya == 'tv-shows') {
        $query->where('categorya_id', 3); // TV Shows (adjust if needed)
    }

    // HOME = all videos

    // -------------------------
    // SEARCH
    // -------------------------
    if ($search) {
        $query->where('title', 'like', '%' . $search . '%');
    }

    $videos = $query->get();

    // -------------------------
    // POPULAR
    // -------------------------
    $popular = Video::withCount('watches')
        ->orderBy('watches_count', 'desc')
        ->take(10)
        ->get();

    // -------------------------
    // DEPARTMENT SECTIONS (KEEP THIS)
    // -------------------------
    $sportsMovies = Video::where('department_id', 1)->get();
    $sportsDocs = Video::where('department_id', 2)->get();

    // -------------------------
// SUBSCRIPTION CHECK (ADD THIS)
// -------------------------
    $userId = auth()->id();

$hasSubscription = false;

if ($userId) {
    $hasSubscription = Subscription::where('user_id', $userId)
        ->where('status', 'active')
        ->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        })
        ->exists();
}

    return view('prime.video', compact(
        'categories',
        'departments',
        'videos',
        'popular',
        'sportsMovies',
        'sportsDocs','hasSubscription'
        
    ));
}
   public function rate(Request $request, $id)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5'
    ]);

    VRating::updateOrCreate(
        [
            'user_id' => auth()->id(),
            'video_id' => $id
        ],
        [
           'vrating' => $request->input('rating')
        ]
    );

    return back()->with('success', 'Rating submitted!');
}

    // -------------------------
    // WATCH VIDEO (AUTH ONLY)
    // -------------------------
    public function watch($id)
    {
        $video = Video::findOrFail($id);
        

        WatchHistory::firstOrCreate([
            'user_id' => Auth::id(),
            'video_id' => $video->id
        ]);

        return view('watch', compact('video'));
    }
}
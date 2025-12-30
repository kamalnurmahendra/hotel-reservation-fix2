<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Blog;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index()
    {
        $rooms = Room::where('is_available', true)
            ->take(6)
            ->get();

        $blogs = Blog::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('hotel.index', compact('rooms', 'blogs'));
    }

    public function rooms(Request $request)
    {
        $query = Room::where('is_available', true);

        // Apply search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('room_type', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('room_number', 'like', '%' . $search . '%');
            });
        }

        // Apply filters
        if ($request->has('type') && $request->type) {
            $query->where('room_type', 'like', '%' . $request->type . '%');
        }

        if ($request->has('price') && $request->price) {
            if ($request->price == '0-500000') {
                $query->whereBetween('price_per_night', [0, 500000]);
            } elseif ($request->price == '500000-1000000') {
                $query->whereBetween('price_per_night', [500000, 1000000]);
            } elseif ($request->price == '1000000-2000000') {
                $query->whereBetween('price_per_night', [1000000, 2000000]);
            } elseif ($request->price == '2000000+') {
                $query->where('price_per_night', '>', 2000000);
            }
        }

        if ($request->has('capacity') && $request->capacity) {
            $query->where('capacity', '>=', $request->capacity);
        }

        $rooms = $query->orderBy('price_per_night')
            ->paginate(9);

        return view('hotel.rooms', compact('rooms'));
    }

    public function roomDetail($id)
    {
        $room = Room::findOrFail($id);

        if (!is_array($room->amenities)) {
            // Amenities are already decoded by the model cast
        }

        $relatedRooms = Room::where('room_type', $room->room_type)
            ->where('id', '!=', $room->id)
            ->where('is_available', true)
            ->take(3)
            ->get();

        return view('hotel.room-detail', compact('room', 'relatedRooms'));
    }

    public function about()
    {
        return view('hotel.about');
    }

    public function contact()
    {
        return view('hotel.contact');
    }

    public function blog(Request $request)
    {
        $query = Blog::published();

        // Apply category filter
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        // Apply search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('excerpt', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        $blogs = $query->latest('published_at')->paginate(9);

        // Get categories for filter
        $categories = Blog::published()
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->sort();

        return view('hotel.blog', compact('blogs', 'categories'));
    }

    public function blogDetail($slug)
    {
        $blog = Blog::where('slug', $slug)->published()->firstOrFail();

        // Increment views
        $blog->increment('views');

        // Get related blogs
        $relatedBlogs = Blog::published()
            ->where('category', $blog->category)
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('hotel.blog-detail', compact('blog', 'relatedBlogs'));
    }
}
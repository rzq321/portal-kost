<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;

class PortalController extends Controller
{
    public function index(Request $request): View
    {
        $query = Kost::query()
            ->where('is_active', true)
            ->with(['coverImage', 'images', 'rooms'])
            ->withCount(['rooms as available_rooms_count' => fn ($q) => $q->where('status', 'tersedia')]);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($city = $request->input('city')) {
            $query->where('city', $city);
        }

        if ($maxPrice = $request->integer('max_price')) {
            $query->whereHas('rooms', fn ($q) => $q->where('price_per_month', '<=', $maxPrice));
        }

        if ($request->boolean('available_only')) {
            $query->whereHas('rooms', fn ($q) => $q->where('status', 'tersedia'));
        }

        $kosts = $query->latest('id')->paginate(9)->withQueryString();
        $cities = Kost::where('is_active', true)->distinct()->orderBy('city')->pluck('city');

        $featured = Kost::where('is_active', true)
            ->with(['coverImage', 'images'])
            ->withCount(['rooms as available_rooms_count' => fn ($q) => $q->where('status', 'tersedia')])
            ->whereHas('rooms', fn ($q) => $q->where('status', 'tersedia'))
            ->first();

        return view('portal.index', compact('kosts', 'cities', 'featured'));
    }

    public function show(Kost $kost): View
    {
        if (! $kost->is_active && (! auth()->check() || ! auth()->user()->isAdmin())) {
            abort(404);
        }

        $kost->load(['images', 'rooms.images']);

        return view('portal.show', compact('kost'));
    }

    public function roomShow(Kost $kost, Room $room): View
    {
        if ($room->kost_id !== $kost->getKey()) {
            abort(404);
        }

        if (! $kost->is_active && (! auth()->check() || ! auth()->user()->isAdmin())) {
            abort(404);
        }

        $room->load(['images', 'kost.images']);

        return view('portal.room.show', compact('kost', 'room'));
    }

    public function sitemap(): Response
    {
        $kosts = Kost::where('is_active', true)->latest('id')->get();
        $baseUrl = config('app.url', 'http://127.0.0.1:8000');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        $xml .= '<url>';
        $xml .= '<loc>' . e($baseUrl) . '</loc>';
        $xml .= '<changefreq>daily</changefreq>';
        $xml .= '<priority>1.0</priority>';
        $xml .= '</url>';

        $xml .= '<url>';
        $xml .= '<loc>' . e($baseUrl . '/login') . '</loc>';
        $xml .= '<changefreq>monthly</changefreq>';
        $xml .= '<priority>0.5</priority>';
        $xml .= '</url>';

        $xml .= '<url>';
        $xml .= '<loc>' . e($baseUrl . '/register') . '</loc>';
        $xml .= '<changefreq>monthly</changefreq>';
        $xml .= '<priority>0.5</priority>';
        $xml .= '</url>';

        foreach ($kosts as $kost) {
            $xml .= '<url>';
            $xml .= '<loc>' . e(route('portal.show', $kost)) . '</loc>';
            $xml .= '<lastmod>' . e($kost->updated_at->toISOString()) . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}

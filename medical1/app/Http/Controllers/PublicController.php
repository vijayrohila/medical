<?php

namespace App\Http\Controllers;

use App\Models\StockItem;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function home(Request $request)
    {
        $store = Store::with('licences')->first();
        if (! $store) {
            return view('setup');
        }

        $q = trim((string) $request->string('q'));
        $items = StockItem::query()
            ->where('quantity', '>', 0)
            ->where(fn ($w) => $w->whereNull('expiry')->orWhere('expiry', '>=', today()->toDateString()))
            ->when($q !== '', fn ($w) => $w->where('name', 'like', "%$q%"))
            ->orderBy('name')
            ->paginate(50)
            ->withQueryString();

        $total = StockItem::where('quantity', '>', 0)
            ->where(fn ($w) => $w->whereNull('expiry')->orWhere('expiry', '>=', today()->toDateString()))
            ->count();

        return view('home', compact('store', 'items', 'q', 'total'));
    }

    public function photo()
    {
        $store = Store::first();
        abort_unless($store?->photo_consent && $store->pharmacist_photo, 404);

        return Storage::response($store->pharmacist_photo);
    }
}

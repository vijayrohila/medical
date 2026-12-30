<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class PosterController extends Controller
{
    public function __invoke()
    {
        $store = Store::first();
        if (! $store) {
            return redirect()->route('admin.store')->with('status', 'Save the store details first.');
        }

        $url = $store->publicUrl();
        $svg = (new Writer(new ImageRenderer(new RendererStyle(480, 4), new SvgImageBackEnd)))->writeString($url);
        $svg = substr($svg, strpos($svg, '<svg')); // drop the XML declaration for inline use

        // A QR code pointing at this computer or the shop LAN will not open on a customer's phone.
        $host = (string) parse_url($url, PHP_URL_HOST);
        $local = $host === 'localhost' || ! str_contains($host, '.')
            || (filter_var($host, FILTER_VALIDATE_IP)
                && ! filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE));

        return view('admin.poster', compact('store', 'url', 'svg', 'local'));
    }
}

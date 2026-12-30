<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockItem;
use App\Models\Store;
use App\Services\StockCsv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        return view('admin.stock', ['store' => Store::first(), 'count' => StockItem::count()]);
    }

    public function upload(Request $request, StockCsv $csv)
    {
        $store = Store::first();
        if (! $store) {
            return redirect()->route('admin.store')->with('status', 'Save the store details first.');
        }

        $request->validate(['file' => 'required|file|extensions:csv,txt|max:5120']);
        $rows = $csv->parse($request->file('file')->getRealPath());

        DB::transaction(function () use ($rows, $store) {
            StockItem::query()->delete();
            foreach (array_chunk($rows, 500) as $chunk) {
                StockItem::insert($chunk);
            }
            $store->update(['stock_updated_at' => now()]);
        });

        return redirect()->route('admin.stock')->with('status', count($rows).' stock items published.');
    }

    public function template()
    {
        $csv = implode(',', StockCsv::COLUMNS)."\n"
            ."Paracetamol 500 mg tablet,Example Pharma,AB123,08/2027,120,,\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="stock-template.csv"',
        ]);
    }
}

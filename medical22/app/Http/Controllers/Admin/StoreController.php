<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Services\OpeningHours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    public function edit()
    {
        $store = Store::with('licences')->first() ?? new Store(['type' => 'retail']);

        return view('admin.store', compact('store'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:retail,hospital',
            'owner_name' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'district' => 'required|string|max:100',
            'pincode' => 'nullable|digits:6',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'open_time' => 'nullable|required_with:close_time|date_format:H:i',
            'close_time' => 'nullable|required_with:open_time|date_format:H:i',
            'pharmacist_name' => 'required|string|max:255',
            'pharmacist_reg_no' => 'required|string|max:100',
            'public_url' => 'nullable|url:http,https|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'licences' => 'required|array',
            'licences.*.form' => 'nullable|string|max:50',
            'licences.*.number' => 'nullable|required_with:licences.*.form|string|max:100',
            'licences.*.valid_until' => 'nullable|date',
        ]);

        $licences = collect($data['licences'])
            ->filter(fn ($l) => ! empty($l['form']) && ! empty($l['number']));
        if ($licences->isEmpty()) {
            return back()->withErrors(['licences' => 'Add at least one drug licence.'])->withInput();
        }

        $store = Store::first() ?? new Store;
        $fields = collect($data)->except(['licences', 'photo', 'open_time', 'close_time'])->all();
        // Left empty, the saved hours stay as they are.
        if (! empty($data['open_time'])) {
            $fields['hours'] = OpeningHours::format($data['open_time'], $data['close_time']);
        }
        $fields['photo_consent'] = $request->boolean('photo_consent');

        if ($request->hasFile('photo') || $request->boolean('remove_photo')) {
            if ($store->pharmacist_photo) {
                Storage::delete($store->pharmacist_photo);
            }
            $fields['pharmacist_photo'] = $request->file('photo')?->store('pharmacist');
        }

        DB::transaction(function () use ($store, $fields, $licences) {
            $store->fill($fields)->save();
            $store->licences()->delete();
            $store->licences()->createMany($licences->values()->all());
        });

        return redirect()->route('admin.store')->with('status', 'Store details saved.');
    }
}

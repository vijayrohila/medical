@extends('layouts.app')
@section('title', 'Store details')
@section('content')
    <x-page-head icon="pin" title="Store details">Everything here appears on your public page.</x-page-head>

    @if (str_contains((string) $store->public_url, '/admin'))
        <p class="warn">The QR web address points to an admin page, so customers would only see a sign-in screen. Clear it or enter your public address below.</p>
    @endif

    <form method="post" action="{{ route('admin.store') }}" enctype="multipart/form-data" class="bare">
        @csrf @method('PUT')

        <section class="card">
            <h2><x-icon name="pill"/> Shop</h2>
            <div class="fieldgrid">
                <label>Store name <input name="name" maxlength="255" value="{{ old('name', $store->name) }}" required></label>
                <label>Type
                    <select name="type">
                        <option value="retail" @selected(old('type', $store->type) === 'retail')>Retail medical store</option>
                        <option value="hospital" @selected(old('type', $store->type) === 'hospital')>Hospital pharmacy (also shows PTR and PTC)</option>
                    </select>
                </label>
                <label>Proprietor name <input name="owner_name" maxlength="255" value="{{ old('owner_name', $store->owner_name) }}"></label>
                @php($time = \App\Services\OpeningHours::parse($store->hours))
                <label>Opens at <input type="time" name="open_time" value="{{ old('open_time', $time['open']) }}"></label>
                <label>Closes at <input type="time" name="close_time" value="{{ old('close_time', $time['close']) }}"></label>
                <p class="muted wide">Shown to customers: {{ $store->hours ?: 'nothing yet' }}. Same opening and closing time means 24 hours.</p>
            </div>
        </section>

        <section class="card">
            <h2><x-icon name="phone"/> Address and contact</h2>
            <div class="fieldgrid">
                <label class="wide">Address <input name="address" maxlength="500" value="{{ old('address', $store->address) }}" required></label>
                <label>District <input name="district" maxlength="100" value="{{ old('district', $store->district) }}" required></label>
                <label>PIN code <input name="pincode" maxlength="6" value="{{ old('pincode', $store->pincode) }}" inputmode="numeric"></label>
                <label>Phone <input type="tel" name="phone" maxlength="20" value="{{ old('phone', $store->phone) }}"></label>
                <label>Email <input type="email" name="email" maxlength="255" value="{{ old('email', $store->email) }}"></label>
            </div>
        </section>

        <section class="card">
            <h2><x-icon name="person"/> Pharmacist</h2>
            <div class="fieldgrid">
                <label>Pharmacist name <input name="pharmacist_name" maxlength="255" value="{{ old('pharmacist_name', $store->pharmacist_name) }}" required></label>
                <label>Registration number <input name="pharmacist_reg_no" maxlength="100" value="{{ old('pharmacist_reg_no', $store->pharmacist_reg_no) }}" required></label>
                <label class="wide">Photo (optional) <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
            </div>
            <label class="check"><input type="checkbox" name="photo_consent" value="1" @checked($store->photo_consent)> The pharmacist has given written consent to publish this photo</label>
            @if ($store->pharmacist_photo)
                <label class="check"><input type="checkbox" name="remove_photo" value="1"> Remove the current photo</label>
            @endif
        </section>

        <section class="card">
            <h2><x-icon name="licence"/> Drug licences</h2>
            @php($rows = array_values(old('licences', $store->licences->map(fn ($l) => ['form' => $l->form, 'number' => $l->number, 'valid_until' => $l->valid_until?->format('Y-m-d')])->all())))
            @for ($i = 0; $i < max(4, count($rows) + 1); $i++)
                <div class="row">
                    <label><span>Form</span> <input name="licences[{{ $i }}][form]" maxlength="50" value="{{ $rows[$i]['form'] ?? '' }}" placeholder="e.g. 20"></label>
                    <label><span>Licence number</span> <input name="licences[{{ $i }}][number]" maxlength="100" value="{{ $rows[$i]['number'] ?? '' }}" placeholder="Licence number"></label>
                    <label><span>Valid till</span> <input type="date" name="licences[{{ $i }}][valid_until]" value="{{ $rows[$i]['valid_until'] ?? '' }}"></label>
                </div>
            @endfor
        </section>

        <section class="card">
            <h2><x-icon name="search"/> QR code address</h2>
            <label>Public web address
                <input type="url" name="public_url" maxlength="255" value="{{ old('public_url', $store->public_url) }}" placeholder="https://yourstore.in">
            </label>
            <p class="muted">Leave empty to use this site's home page.</p>
        </section>

        <div class="savebar"><span>Changes appear on the public page as soon as you save.</span><button>Save details</button></div>
    </form>
@endsection

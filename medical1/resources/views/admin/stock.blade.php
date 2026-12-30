@extends('layouts.app')
@section('title', 'Stock')
@section('content')
    <x-page-head icon="pill" title="Weekly stock">Upload a new list every week. It replaces the old one.</x-page-head>

    @if ($store?->stockIsStale())
        <p class="warn">The published stock is missing or more than 7 days old. Upload a new file.</p>
    @endif

    <div class="stats">
        <div class="stat"><x-icon name="pill"/><p><strong>{{ $count }} items published</strong><span>on your public page</span></p></div>
        <div class="stat"><x-icon name="clock"/><p><strong>{{ $store?->stock_updated_at?->format('d M Y, h:i A') ?? 'Never' }}</strong><span>last updated</span></p></div>
        <div @class(['stat', 'bad' => $store?->stockIsStale()])><x-icon name="licence"/><p><strong>{{ $store?->stockIsStale() ? 'Update due' : 'Up to date' }}</strong><span>weekly upload</span></p></div>
    </div>

    <form method="post" action="{{ route('admin.stock') }}" enctype="multipart/form-data">
        @csrf
        <ol class="howto">
            <li><a href="{{ route('admin.stock.template') }}">Download the CSV template</a></li>
            <li>Fill it from your billing software or Excel sheet</li>
            <li>Upload it below</li>
        </ol>
        <label class="drop">CSV file (replaces the whole list)
            <input type="file" name="file" accept=".csv,.txt" required>
        </label>
        <button>Upload and publish</button>
    </form>
@endsection

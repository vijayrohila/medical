@extends('layouts.app')
@section('title', 'Counter QR poster')
@section('content')
    <div class="no-print">
        <x-page-head icon="search" title="Counter QR poster">Print it and keep it at the billing counter.</x-page-head>
    </div>
    @if ($local)
        <p class="warn no-print">This QR code points to {{ $url }}, which customers' phones cannot open. Put the site online and set the public web address under Store details before printing.</p>
    @endif
    <p class="no-print"><button type="button" onclick="window.print()">Print poster</button></p>
    <div class="poster">
        <h1>{{ $store->name }}</h1>
        <p lang="hi">लाइसेंस, फार्मासिस्ट और स्टॉक देखने के लिए स्कैन करें</p>
        <p>Scan to see our licence, pharmacist and stock</p>
        {!! $svg !!}
        <p class="url">{{ $url }}</p>
    </div>
@endsection

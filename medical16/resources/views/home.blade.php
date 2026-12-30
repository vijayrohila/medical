@extends('layouts.app')
@section('title', $store->name.', '.$store->district)

@php($maps = 'https://www.google.com/maps/search/?api=1&query='.urlencode($store->name.', '.$store->address.', '.$store->district.', Uttar Pradesh'))
@php($kind = $store->isHospital() ? 'Hospital pharmacy' : 'Retail medical store')
@php($labels = ['tablet' => 'Tablet', 'capsule' => 'Capsule', 'syrup' => 'Syrup', 'inhaler' => 'Inhaler', 'tube' => 'Ointment', 'sachet' => 'Sachet'])

@section('hero')
    <header class="nav">
        <div class="wrap">
            <a class="brand" href="{{ route('home') }}"><span class="mark" aria-hidden="true">✚</span> {{ $store->name }}</a>
            <nav class="links" aria-label="Page sections">
                <a href="#stock">Medicines</a>
                <a href="#licences">Licences</a>
                <a href="#visit">Visit us</a>
            </nav>
            @if ($store->phone) <a class="btn call" href="tel:{{ $store->phone }}"><x-icon name="phone"/> Call</a> @endif
        </div>
    </header>
    <section class="hero">
        <div class="decor" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <x-site-floaters/>
        <div class="wrap">
            <div class="intro">
                <p class="eyebrow">{{ $kind }} · {{ $store->district }}</p>
                <h1>{{ $store->name }}</h1>
                <p class="hi" lang="hi">दवा की उपलब्धता, लाइसेंस और फार्मासिस्ट की जानकारी एक जगह</p>
                <p class="en">Check which medicines are listed, and see our licence and pharmacist details, before you visit.</p>
            </div>
            <form method="get" action="{{ route('home') }}#stock" class="search" role="search">
                <x-icon name="search"/>
                <input type="search" name="q" value="{{ $q }}" placeholder="Search for a medicine" aria-label="Search for a medicine">
                <button class="btn">Search</button>
            </form>
            @if ($q === '' && $items->isNotEmpty())
                <p class="quick">
                    <span>Quick search:</span>
                    @foreach ($items->take(3) as $item)
                        <a href="{{ route('home', ['q' => $item->name]) }}#stock">{{ Str::limit($item->name, 24) }}</a>
                    @endforeach
                </p>
            @endif
            <div class="actions">
                @if ($store->phone) <a class="btn" href="tel:{{ $store->phone }}"><x-icon name="phone"/> {{ $store->phone }}</a> @endif
                <a class="btn alt" target="_blank" rel="noopener" href="{{ $maps }}"><x-icon name="pin"/> Get directions</a>
            </div>
            <div class="art"><x-site-art/></div>
            <dl class="facts">
                <div><dt><x-icon name="pill"/> medicines listed</dt><dd data-count="{{ $total }}">{{ $total }}</dd></div>
                @if ($store->stock_updated_at) <div><dt><x-icon name="clock"/> stock last updated</dt><dd>{{ $store->stock_updated_at->format('d M Y') }}</dd></div> @endif
                <div><dt><x-icon name="person"/> registered pharmacist</dt><dd>{{ $store->pharmacist_name }}</dd></div>
                <div><dt><x-icon name="licence"/> drug {{ Str::plural('licence', $store->licences->count()) }}, shown below</dt><dd>{{ $store->licences->count() }}</dd></div>
            </dl>
        </div>
    </section>
    <div class="strip" aria-hidden="true"><x-site-strip/></div>
@endsection

@section('content')
    <section class="stock" id="stock">
        <header class="sec reveal">
            <h2><x-icon name="pill"/> Medicines in stock <small lang="hi">उपलब्ध दवाइयाँ</small></h2>
            <p>
                @if ($store->stock_updated_at)
                    Last updated {{ $store->stock_updated_at->format('d M Y, h:i A') }}. Stock may have changed since then.
                @else
                    The stock list has not been published yet.
                @endif
            </p>
        </header>
        @if ($q !== '')
            <p class="results">{{ $items->total() }} found for <strong>{{ $q }}</strong> · <a href="{{ route('home') }}#stock">Show all medicines</a></p>
        @endif
        {{-- Filtering happens in the browser, so it is offered only when the whole list is on this page. --}}
        @php($counts = $items->getCollection()->countBy(fn ($item) => $item->form()))
        @if (! $items->hasPages() && $counts->count() > 1)
            <div class="filters" role="group" aria-label="Filter by type" hidden>
                <button type="button" data-filter="all" aria-pressed="true">सभी <b>{{ $items->count() }}</b></button>
                @foreach ($labels as $type => $label)
                    @if ($counts->has($type))
                        <button type="button" data-filter="{{ $type }}" aria-pressed="false">{{ $label }} <b>{{ $counts[$type] }}</b></button>
                    @endif
                @endforeach
            </div>
        @endif
        <ul class="meds">
            @forelse ($items as $item)
                @php($type = $item->form())
                <li class="med reveal type-{{ $type }}" data-type="{{ $type }}">
                    <div class="cover"><x-medicine-art :type="$type"/><span class="kind">{{ $labels[$type] }}</span></div>
                    <div class="name">
                        <h3>{{ $item->name }}</h3>
                        <p>{{ $item->manufacturer }}</p>
                    </div>
                    <span class="live">उपलब्ध</span>
                    <dl class="nums">
                        <div class="qty"><dt>Stock</dt><dd>{{ $item->quantity }}</dd></div>
                        <div><dt>Expiry</dt><dd>{{ $item->expiry?->format('m/Y') ?? '—' }}</dd></div>
                        <div><dt>Batch</dt><dd>{{ $item->batch ?? '—' }}</dd></div>
                        @if ($store->isHospital())
                            <div class="ptc"><dt>PTC (₹)</dt><dd>{{ $item->ptc ?? '—' }}</dd></div>
                            <div><dt>PTR (₹)</dt><dd>{{ $item->ptr ?? '—' }}</dd></div>
                        @endif
                    </dl>
                </li>
            @empty
                <li class="empty">{{ $q !== '' ? 'No medicine matches your search.' : 'No stock listed.' }}</li>
            @endforelse
        </ul>
        @if ($items->hasPages())
            <p class="pager">
                @if ($items->previousPageUrl()) <a href="{{ $items->previousPageUrl() }}#stock">← Previous</a> @endif
                <span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
                @if ($items->nextPageUrl()) <a href="{{ $items->nextPageUrl() }}#stock">Next →</a> @endif
            </p>
        @endif
    </section>

    <div class="info">
        <section class="licences reveal" id="licences">
            <h2><x-icon name="licence"/> Drug licences <small lang="hi">औषधि लाइसेंस</small></h2>
            <ul>
                @foreach ($store->licences as $licence)
                    @php($expired = $licence->valid_until?->lt(today()))
                    <li @class(['expired' => $expired])>
                        <span class="form">Form <b>{{ $licence->form }}</b></span>
                        <strong>{{ $licence->number }}</strong>
                        @if ($licence->valid_until)
                            <span class="until">{{ $expired ? 'Expired' : 'Valid until' }} {{ $licence->valid_until->format('d M Y') }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
        <section class="pharmacist reveal">
            <h2><x-icon name="person"/> Registered pharmacist <small lang="hi">फार्मासिस्ट</small></h2>
            @if ($store->photo_consent && $store->pharmacist_photo)
                <img class="face" src="{{ route('photo') }}" alt="Photo of {{ $store->pharmacist_name }}">
            @else
                <span class="face" aria-hidden="true">{{ mb_strtoupper(mb_substr($store->pharmacist_name, 0, 1)) }}</span>
            @endif
            <p class="who">{{ $store->pharmacist_name }}</p>
            <p class="reg">Registration no. <b>{{ $store->pharmacist_reg_no }}</b></p>
        </section>
        <section class="visit reveal" id="visit">
            <h2><x-icon name="pin"/> Visit us <small lang="hi">हमारा पता</small></h2>
            <dl>
                <div class="wide"><dt><x-icon name="pin"/> Address</dt><dd>{{ $store->address }}, {{ $store->district }}, Uttar Pradesh {{ $store->pincode }}</dd></div>
                @if ($store->hours) <div><dt><x-icon name="clock"/> Opening hours</dt><dd>{{ $store->hours }}</dd></div> @endif
                @if ($store->phone) <div><dt><x-icon name="phone"/> Phone</dt><dd><a href="tel:{{ $store->phone }}">{{ $store->phone }}</a></dd></div> @endif
                @if ($store->email) <div><dt><x-icon name="mail"/> Email</dt><dd><a href="mailto:{{ $store->email }}">{{ $store->email }}</a></dd></div> @endif
                @if ($store->owner_name) <div><dt><x-icon name="person"/> Proprietor</dt><dd>{{ $store->owner_name }}</dd></div> @endif
            </dl>
            <p class="go"><a class="btn" target="_blank" rel="noopener" href="{{ $maps }}"><x-icon name="pin"/> Open in Google Maps</a></p>
            <div class="scene"><x-shop-art/></div>
        </section>
    </div>
@endsection

@section('footer')
    <footer class="foot">
        <x-site-floaters/>
        <div class="wrap">
            <p class="fname">{{ $store->name }}</p>
            <p class="slogan" lang="hi">आपकी सेहत, हमारी प्राथमिकता।</p>
            <nav aria-label="Footer"><a href="#stock">Medicines</a> <a href="#licences">Licences</a> <a href="#visit">Visit us</a> <a href="#">Back to top</a></nav>
            <p class="rx">Prescription medicines are sold only against a valid prescription. Please call to confirm availability.</p>
            <p class="copy">© {{ now()->year }} {{ $store->name }}, {{ $store->district }}, Uttar Pradesh</p>
        </div>
    </footer>
@endsection

@extends('layouts.app')
@section('title', $store->name.', '.$store->district)

@section('hero')
    @php($maps = 'https://www.google.com/maps/search/?api=1&query='.urlencode($store->name.', '.$store->address.', '.$store->district.', Uttar Pradesh'))
    <div class="topbar">
        <div class="wrap">
            <a class="mark" href="{{ route('home') }}"><span aria-hidden="true">✚</span> {{ $store->name }}</a>
            <div class="links">
                <a href="#stock">Medicines</a>
                <a href="#licences">Licences</a>
                <a href="#visit">Visit us</a>
            </div>
            @if ($store->phone) <a class="btn small" href="tel:{{ $store->phone }}"><x-icon name="phone"/> Call</a> @endif
        </div>
    </div>
    <header class="hero">
        <div class="bubbles" aria-hidden="true"><i>✚</i><i></i><i>✚</i><i></i><i>✚</i><i></i></div>
        <div class="wrap">
            <div>
                <p class="eyebrow pill">{{ $store->isHospital() ? 'Hospital pharmacy' : 'Retail medical store' }} · {{ $store->district }}</p>
                <h1 class="shine">{{ $store->name }}</h1>
                <p class="lead" lang="hi">दवा की उपलब्धता, लाइसेंस और फार्मासिस्ट की जानकारी एक जगह</p>
                <p class="lead-en">Check which medicines are listed, and see our licence and pharmacist details, before you visit.</p>
                <form method="get" action="{{ route('home') }}#stock" class="hero-search" role="search">
                    <x-icon name="search"/>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Search for a medicine" aria-label="Search for a medicine">
                    <button>Search</button>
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
                    @if ($store->phone) <a class="btn light" href="tel:{{ $store->phone }}"><x-icon name="phone"/> {{ $store->phone }}</a> @endif
                    <a class="btn ghost" target="_blank" rel="noopener" href="{{ $maps }}"><x-icon name="pin"/> Get directions</a>
                </div>
            </div>
            <aside class="showcase">
                <x-hero-art/>
                <div class="chipcard c1"><x-icon name="pill"/><p><strong data-count="{{ $total }}">{{ $total }}</strong><span>medicines listed</span></p></div>
                @if ($store->stock_updated_at)
                    <div class="chipcard c2"><x-icon name="clock"/><p><strong>{{ $store->stock_updated_at->format('d M Y') }}</strong><span>stock last updated</span></p></div>
                @endif
                <div class="chipcard c3"><x-icon name="person"/><p><strong>{{ $store->pharmacist_name }}</strong><span>registered pharmacist</span></p></div>
                <div class="chipcard c4"><x-icon name="licence"/><p><strong>{{ $store->licences->count() }} drug {{ Str::plural('licence', $store->licences->count()) }}</strong><span>numbers shown below</span></p></div>
            </aside>
        </div>
    </header>
@endsection

@section('content')
    <section class="card" id="stock">
        <div class="head">
            <div>
                <h2><x-icon name="pill"/> Medicines in stock <small lang="hi">उपलब्ध दवाइयाँ</small></h2>
                <p class="muted">
                    @if ($store->stock_updated_at)
                        Last updated {{ $store->stock_updated_at->format('d M Y, h:i A') }}. Stock may have changed since then.
                    @else
                        The stock list has not been published yet.
                    @endif
                </p>
            </div>
            <span class="badge">{{ $items->total() }} {{ $q !== '' ? 'found' : 'medicines' }}</span>
        </div>
        @if ($q !== '')
            <p>Showing results for <strong>{{ $q }}</strong> · <a href="{{ route('home') }}#stock">Show all medicines</a></p>
        @endif
        @php($labels = ['tablet' => 'Tablet', 'capsule' => 'Capsule', 'syrup' => 'Syrup', 'inhaler' => 'Inhaler', 'tube' => 'Ointment', 'sachet' => 'Sachet'])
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
                    <div class="cover">
                        <span class="kind">{{ $labels[$type] }}</span>
                        <span class="live">उपलब्ध</span>
                        <x-medicine-art :type="$type"/>
                    </div>
                    <div class="info">
                        <h3>{{ $item->name }}</h3>
                        <p class="maker">{{ $item->manufacturer }}</p>
                        <p class="tags">
                            <span><small>Stock</small> {{ $item->quantity }}</span>
                            <span><small>Exp</small> {{ $item->expiry?->format('m/Y') ?? '—' }}</span>
                            <span><small>Batch</small> {{ $item->batch ?? '—' }}</span>
                        </p>
                        @if ($store->isHospital())
                            <div class="price">
                                <p><small>PTC (₹)</small><strong>{{ $item->ptc ?? '—' }}</strong></p>
                                <p class="ptr"><small>PTR (₹)</small>{{ $item->ptr ?? '—' }}</p>
                            </div>
                        @endif
                    </div>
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

    <div class="grid reveal" id="licences">
        <section class="card">
            <h2><x-icon name="licence"/> Drug licences <small lang="hi">औषधि लाइसेंस</small></h2>
            <ul class="certs">
                @foreach ($store->licences as $licence)
                    @php($expired = $licence->valid_until?->lt(today()))
                    <li @class(['expired' => $expired])>
                        <span class="seal"><small>Form</small><b>{{ $licence->form }}</b></span>
                        <div>
                            <span class="label">Licence number</span>
                            <strong>{{ $licence->number }}</strong>
                            @if ($licence->valid_until)
                                <span class="until">{{ $expired ? 'Expired' : 'Valid until' }} {{ $licence->valid_until->format('d M Y') }}</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="card idcard">
            <h2><x-icon name="person"/> Registered pharmacist <small lang="hi">फार्मासिस्ट</small></h2>
            <div class="band"></div>
            @if ($store->photo_consent && $store->pharmacist_photo)
                <img class="face" src="{{ route('photo') }}" alt="Photo of {{ $store->pharmacist_name }}">
            @else
                <span class="face avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($store->pharmacist_name, 0, 1)) }}</span>
            @endif
            <p class="who">{{ $store->pharmacist_name }}</p>
            <p class="reg"><span>Registration no.</span> {{ $store->pharmacist_reg_no }}</p>
        </section>
    </div>

    <section class="visit reveal" id="visit">
        <div class="panel">
            <h2><x-icon name="pin"/> Visit us <small lang="hi">हमारा पता</small></h2>
            <div class="details">
                <div class="wide"><x-icon name="pin"/><p><strong>Address</strong>{{ $store->address }}, {{ $store->district }}, Uttar Pradesh {{ $store->pincode }}</p></div>
                @if ($store->hours) <div><x-icon name="clock"/><p><strong>Opening hours</strong>{{ $store->hours }}</p></div> @endif
                @if ($store->phone) <div><x-icon name="phone"/><p><strong>Phone</strong><a href="tel:{{ $store->phone }}">{{ $store->phone }}</a></p></div> @endif
                @if ($store->email) <div><x-icon name="mail"/><p><strong>Email</strong><a href="mailto:{{ $store->email }}">{{ $store->email }}</a></p></div> @endif
                @if ($store->owner_name) <div><x-icon name="person"/><p><strong>Proprietor</strong>{{ $store->owner_name }}</p></div> @endif
            </div>
            <div class="actions">
                <a class="btn light" target="_blank" rel="noopener" href="{{ $maps }}"><x-icon name="pin"/> Open in Google Maps</a>
                @if ($store->phone) <a class="btn ghost" href="tel:{{ $store->phone }}"><x-icon name="phone"/> Call now</a> @endif
            </div>
        </div>
        <div class="scene"><x-shop-art/></div>
    </section>
@endsection

@section('footer')
    <footer class="site">
        <svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 45C240 90 480 0 720 30s480 60 720 10v50H0z" opacity=".35"/>
            <path d="M0 65C300 20 540 90 840 60s420-30 600 0v30H0z"/>
        </svg>
        <div class="body">
            <div class="wrap cols">
                <div>
                    <a class="mark" href="{{ route('home') }}"><span aria-hidden="true">✚</span> {{ $store->name }}</a>
                    <p>{{ $store->isHospital() ? 'Hospital pharmacy' : 'Retail medical store' }} · {{ $store->district }}, Uttar Pradesh</p>
                    <p lang="hi">आपकी सेहत, हमारी प्राथमिकता।</p>
                </div>
                <div>
                    <h3>Quick links</h3>
                    <ul>
                        <li><a href="#stock">Medicines</a></li>
                        <li><a href="#licences">Licences and pharmacist</a></li>
                        <li><a href="#visit">Visit us</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Contact</h3>
                    <ul>
                        @if ($store->phone) <li><x-icon name="phone"/> <a href="tel:{{ $store->phone }}">{{ $store->phone }}</a></li> @endif
                        @if ($store->email) <li><x-icon name="mail"/> <a href="mailto:{{ $store->email }}">{{ $store->email }}</a></li> @endif
                        <li><x-icon name="pin"/> <span>{{ $store->address }}, {{ $store->pincode }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="wrap note"><b>℞</b> Prescription medicines are sold only against a valid prescription. Please call to confirm availability.</div>
            <div class="wrap bottom">
                <span>© {{ now()->year }} {{ $store->name }}</span>
                <a href="#" class="up">↑ Back to top</a>
            </div>
        </div>
    </footer>
@endsection

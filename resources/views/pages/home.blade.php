@extends('layouts.app')

@section('title', 'Lockspan Canal Tours')
@section('meta_description', 'Albany canal weeks with lock boards, vessel windows, and towpath holds on one chart - not a brochure that loses the next lockage slot.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lockspan<br>Canal Tours</h1>
        <p>Albany canal weeks with lock boards, vessel windows, and towpath holds on one chart - not a brochure that loses the next lockage slot.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a canal tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse canal services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lockspan provides lock briefs, vessel-match desks, towpath stacks, kit routing, transfer logistics, and trip-week support across Erie Canal corridors.</p>
        <div class="grid-3">
            @foreach([
                ['lock-brief','Lock Brief','Lockages and dates first.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80'],
                ['vessel-match-desk','Vessel Match Desk','Berth notes before tickets.','https://images.unsplash.com/photo-1516483638261-f4dbaf036cab?auto=format&fit=crop&w=1600&q=80'],
                ['towpath-stack','Towpath Stack','Days through last towpath evening.','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Albany travelers choose Lockspan</h2>
        <p class="lede">A canal-boat tour operator that treats lock briefs, vessel desks, and towpath logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lock boards that stick</h3>
                <p>Lockage notes and vessel holds live with the tour.</p>
            </div>
            <div class="panel">
                <h3>Vessel windows that do not drift</h3>
                <p>Berth holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run canal ops</h3>
                <p>Tours, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lockspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Canal tours in pipeline</div>
                    <div class="metric"><strong>$390k</strong> Booking pipeline</div>
                    <div class="metric"><strong>11</strong> Open brief slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

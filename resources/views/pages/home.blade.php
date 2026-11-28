@extends('layouts.app')

@section('title', 'Lotmark Estate Sales')
@section('meta_description', 'Central Ohio estate sales with tagged lots, preview hours, and ERP-tracked payouts — so heirs and attorneys see where every category went.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lotmark<br>Estate Sales</h1>
        <p>Central Ohio estate sales with tagged lots, preview hours, and ERP-tracked payouts — so heirs and attorneys see where every category went.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a sale consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View estate services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lotmark runs full-home estate sales, partial liquidations, and post-sale cleanouts across Columbus and Central Ohio with documented payouts.</p>
        <div class="grid-3">
            @foreach([
                ['full-home-estate-sale','Full-Home Estate Sale','Preview, pricing, staffing, and payout report.','https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1600&q=80'],
                ['pricing-staging','Pricing & Staging','Tagged lots shoppers can trust.','https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80'],
                ['post-sale-cleanout','Post-Sale Cleanout','Broom-clean for the listing agent.','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Ohio books Lotmark</h2>
        <p class="lede">Sale teams who treat staging, pricing, and residual cleanout as one accountable process.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Catalog before doors open</h3>
                <p>Lots are tagged and photographed so preview shoppers and heirs see the same inventory.</p>
            </div>
            <div class="panel">
                <h3>Transparent commission math</h3>
                <p>Sale reports break down categories, discounts, and residuals.</p>
            </div>
            <div class="panel">
                <h3>Cleanout included</h3>
                <p>Post-sale hauling and donation partners close the house for listing.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lotmark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Active sales</div>
                    <div class="metric"><strong>$128k</strong> Gross pipeline</div>
                    <div class="metric"><strong>9</strong> Cleanouts</div>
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

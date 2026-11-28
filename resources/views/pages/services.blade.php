@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lotmark runs full-home estate sales, partial liquidations, and post-sale cleanouts across Columbus and Central Ohio with documented payouts.</p>
        <div class="grid-3">
            @foreach([
                ['sale-walkthrough','Sale Walkthrough','https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1600&q=80'],
                ['full-home-estate-sale','Full-Home Estate Sale','https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80'],
                ['partial-liquidation','Partial Liquidation','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
                ['pricing-staging','Pricing & Staging','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80'],
                ['sale-weekend-staffing','Sale Weekend Staffing','https://images.unsplash.com/photo-1567016432949-d2e0f06cd63e?auto=format&fit=crop&w=1600&q=80'],
                ['post-sale-cleanout','Post-Sale Cleanout','https://images.unsplash.com/photo-1615874959474-d609969a20ed?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

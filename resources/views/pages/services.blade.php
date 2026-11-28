@extends('layouts.app')
@section('title', 'Mold Remediation Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">SporeShield handles moisture inspection &amp; IR scanning, containment &amp; negative air, black mold remediation, attic/crawlspace mold, HVAC mold cleaning, and clearance testing coordination across Atlanta, GA.</p>
        <div class="grid-3">
            @foreach([
                ['moisture-inspection-ir','Moisture Inspection & IR','https://images.unsplash.com/photo-1621905252507-b35492ccde53?auto=format&fit=crop&w=1200&q=80'],
                ['containment-negative-air','Containment & Negative Air','https://images.unsplash.com/photo-1581578017093-cd30efabea45?auto=format&fit=crop&w=1200&q=80'],
                ['black-mold-remediation','Black Mold Remediation','https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1200&q=80'],
                ['attic-crawlspace-mold','Attic / Crawlspace Mold','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=80'],
                ['hvac-mold-cleaning','HVAC Mold Cleaning','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80'],
                ['clearance-testing','Clearance Testing Coordination','https://images.unsplash.com/photo-1600047509807-ba8f99d2cdbc?auto=format&fit=crop&w=1200&q=80'],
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

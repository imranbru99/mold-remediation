@extends('layouts.app')

@section('title', 'SporeShield Remediation')
@section('meta_description', 'Atlanta mold remediation — moisture inspection & IR scanning, containment, black mold removal, attic/crawlspace, HVAC cleaning, and clearance testing by SporeShield Remediation.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>SporeShield<br>Remediation</h1>
        <p>Containment-first mold inspection and remediation for Atlanta homes — moisture mapping, HEPA, antimicrobial treatment, and clearance-ready documentation.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a moisture inspection</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View mold services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Mold remediation services</h2>
        <p class="lede">Purpose-built response for moisture intrusion, black mold, and HVAC contamination — documented remediation, not surface wipe-downs.</p>
        <div class="grid-3">
            @foreach([
                ['moisture-inspection-ir','Moisture Inspection & IR','Pinpoint hidden dampness with meters and thermal imaging before growth spreads.','https://images.unsplash.com/photo-1621905252507-b35492ccde53?auto=format&fit=crop&w=1200&q=80'],
                ['containment-negative-air','Containment & Negative Air','Isolate work zones so spores do not migrate into clean living spaces.','https://images.unsplash.com/photo-1581578017093-cd30efabea45?auto=format&fit=crop&w=1200&q=80'],
                ['black-mold-remediation','Black Mold Remediation','HEPA removal and antimicrobial treatment for Stachybotrys and related growth.','https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why SporeShield</h2>
        <p class="lede">Atlanta crews who treat moisture sources and containment as seriously as the cleanup — because clearance and healthy re-occupancy depend on it.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Moisture-first diagnostics</h3>
                <p>IR scanning and meter readings find the wet building materials that feed growth before we open walls or crawlspaces.</p>
            </div>
            <div class="panel">
                <h3>Containment discipline</h3>
                <p>Negative air and sealed work zones keep spores from migrating into clean rooms, HVAC returns, and living spaces.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Inspections, equipment, invoices, and clearance appointments live in one ops stack so homeowners get clear status.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the SporeShield ERP used to schedule inspections, track HEPA units, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active mold jobs</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>7</strong> Scrubbers out</div>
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
                    <li>Mold jobs & scheduling</li>
                    <li>HEPA & dehumidifier inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the field</h2>
        <p class="lede">Guides for Atlanta homeowners and property managers dealing with moisture and mold.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection

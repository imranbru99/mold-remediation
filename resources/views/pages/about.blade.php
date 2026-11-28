@extends('layouts.app')
@section('title', 'About SporeShield')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Remediation with discipline</h2>
            <p class="lede">SporeShield Remediation is an Atlanta SME focused on moisture inspection, containment, black mold remediation, attic and crawlspace work, HVAC mold cleaning, and clearance testing coordination. We refuse “spray and pray” — every job gets moisture mapping, equipment logs, and clear handoffs to rebuild or re-occupancy.</p>
            <p class="lede">Field teams inspect, contain, remove, and treat. The office runs dispatch, inventory, and invoicing in a unified ERP so homeowners, property managers, and indoor air consultants get honest timelines and clean paperwork.</p>
        </div>
        <div>
            <img src="{{ config('brand.images.about') }}" alt="Professional cleaning and mold remediation work" style="width:100%;height:360px;object-fit:cover;">
        </div>
    </div>
</section>
@endsection

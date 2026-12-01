@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Craftspan offers Skills Center Intake, Competency Module Tracks, Hands-On Skills Labs, Employer Skills Desk, Classroom & Registrar, and Continuing Skills Boosters pathways across Charlotte, Concord, Gastonia, Huntersville & Greater Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['skills-center-intake','Skills Center Intake','https://images.unsplash.com/photo-1517245386807-bb43fc2e71f0?auto=format&fit=crop&w=1600&q=80'],
                ['competency-module-tracks','Competency Module Tracks','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['hands-on-skills-labs','Hands-On Skills Labs','https://images.unsplash.com/photo-1583847268969-b962dc3beca1?auto=format&fit=crop&w=1600&q=80'],
                ['employer-skills-desk','Employer Skills Desk','https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1600&q=80'],
                ['classroom-registrar','Classroom & Registrar','https://images.unsplash.com/photo-1486718440542-33cf1954ed1c?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-skills-boosters','Continuing Skills Boosters','https://images.unsplash.com/photo-1511818965426-df641848d794?auto=format&fit=crop&w=1600&q=80'],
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

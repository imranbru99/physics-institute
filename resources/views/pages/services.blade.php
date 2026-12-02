@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Physinstcrest offers Physics Aptitude Diagnostic, Calculus-Based Physics Coaching, Theory Primer Literacy Block, Einstein Drive Lab, Physics Research Cohort, and Faculty Mentor Progress Review across Princeton, West Windsor, Lawrenceville, Trenton & Central NJ.</p>
        <div class="grid-3">
            @foreach([
                ['physics-aptitude-diagnostic','Physics Aptitude Diagnostic','https://images.unsplash.com/photo-1635070047018-9bf66ecb2243?auto=format&fit=crop&w=1600&q=80'],
                ['calculus-based-physics-coaching','Calculus-Based Physics Coaching','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1600&q=80'],
                ['theory-primer-literacy-block','Theory Primer Literacy Block','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['einstein-drive-lab','Einstein Drive Lab','https://images.unsplash.com/photo-1576086218324-48aa69402f6a?auto=format&fit=crop&w=1600&q=80'],
                ['physics-research-cohort','Physics Research Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-mentor-progress-review','Faculty Mentor Progress Review','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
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

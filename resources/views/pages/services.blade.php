@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Twinbrook offers two-year admissions, liberal arts and sciences programs, CSU and UC transfer preparation, athletics and student life, counseling and wellness desks, and summer bridge intensives across Sacramento, Elk Grove, Roseville, Folsom & the Capital Region.</p>
        <div class="grid-3">
            @foreach([
                ['two-year-admissions','Two-Year Admissions','https://images.unsplash.com/photo-1434030214721-072634204663?auto=format&fit=crop&w=1600&q=80'],
                ['liberal-arts-sciences','Liberal Arts & Sciences','https://images.unsplash.com/photo-1524174226616-22c86f2dfbd6?auto=format&fit=crop&w=1600&q=80'],
                ['transfer-preparation','Transfer Preparation','https://images.unsplash.com/photo-1541332197863-1bdb4c7e7a02?auto=format&fit=crop&w=1600&q=80'],
                ['athletics-life','Athletics & Student Life','https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1600&q=80'],
                ['counseling-wellness','Counseling & Wellness','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['summer-bridge','Summer Bridge Intensives','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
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

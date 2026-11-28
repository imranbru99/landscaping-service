@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Terraline provides landscape design consults, planting installs, hardscape builds, irrigation tweaks, seasonal maintenance, and drainage corrections across metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['landscape-design-consult','Landscape Design Consult','https://images.unsplash.com/photo-1558904541-efa843a96f01?auto=format&fit=crop&w=1600&q=80'],
                ['planting-install','Planting Install','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
                ['hardscape-build','Hardscape Build','https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1600&q=80'],
                ['irrigation-tune','Irrigation Tune','https://images.unsplash.com/photo-1466692476866-aef53df3f1f7?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-maintenance','Seasonal Maintenance','https://images.unsplash.com/photo-1598902108854-10e335adac99?auto=format&fit=crop&w=1600&q=80'],
                ['drainage-correction','Drainage Correction','https://images.unsplash.com/photo-1557429287-b2e26467fc2b?auto=format&fit=crop&w=1600&q=80'],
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

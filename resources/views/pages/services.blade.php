@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bitforge rents power saws, drills, specialty demo tools, flooring kits, landscaping gear, and weekend DIY packages across Portland’s inner eastside.</p>
        <div class="grid-3">
            @foreach([
                ['power-tool-rental','Power Tool Rental','https://images.unsplash.com/photo-1572981779307-38b8cabb2407?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-tool-rental','Specialty Tool Rental','https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=1600&q=80'],
                ['flooring-kit','Flooring Kit','https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=1600&q=80'],
                ['landscape-tool-package','Landscape Tool Package','https://images.unsplash.com/photo-1581783898377-1c85bf937427?auto=format&fit=crop&w=1600&q=80'],
                ['weekend-diy-package','Weekend DIY Package','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80'],
                ['blade-sharpen-swap','Blade Sharpen / Swap','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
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

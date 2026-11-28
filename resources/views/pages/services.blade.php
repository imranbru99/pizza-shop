@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brickember serves whole pies, slice windows, Sicilian sheets, catering party trays, lunch specials, and gluten-conscious crust options across north Brooklyn.</p>
        <div class="grid-3">
            @foreach([
                ['whole-pies','Whole Pies','https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1600&q=80'],
                ['slice-window','Slice Window','https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=1600&q=80'],
                ['sicilian-sheets','Sicilian Sheets','https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1600&q=80'],
                ['catering-trays','Catering Party Trays','https://images.unsplash.com/photo-1593560708920-61dd98c46a4e?auto=format&fit=crop&w=1600&q=80'],
                ['lunch-specials','Lunch Specials','https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?auto=format&fit=crop&w=1600&q=80'],
                ['gluten-conscious','Gluten-Conscious Crust','https://images.unsplash.com/photo-1534308983496-4fabb3a6873d?auto=format&fit=crop&w=1600&q=80'],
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

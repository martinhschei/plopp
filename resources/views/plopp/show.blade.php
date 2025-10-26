@extends('layouts.main')

@section('content')
    <div class="space-y-1">
        <h2 class="text-xl font-semibold">{{ $plopp->name }}</h2>
        <p class="flex text-gray-600">
            {{ $plopp->lat }} // {{ $plopp->lng }}
        </p>
        <p class="text-gray-600">{{ $plopp->description }}</p>
        
        @include('partials.map', [
            'lat' => $plopp->lat,
            'lng' => $plopp->lng,
            'title' => $plopp->name,
            'id' => 'plopp_map',
            'height' => '400px',
            'zoom' => 13
        ])

        <section>
            
        </section>

    </div>
@endsection
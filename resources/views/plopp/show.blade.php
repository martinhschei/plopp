@extends('layouts.main')

@section('content')
    <div class="space-y-1">
        <h2 class="text-xl font-semibold">{{ $plopp->name }}</h2>
        <section>
            <p class="flex text-gray-600">
                {{ $plopp->lat }} // {{ $plopp->lng }}
            </p>
        </section>
        <section>
            <p class="text-gray-600">{{ $plopp->description }}</p>
            @include('partials.map', [
                'lat' => $plopp->lat,
                'lng' => $plopp->lng,
                'title' => $plopp->name,
                'id' => 'plopp_map',
                'height' => '400px',
                'zoom' => 13
            ])
        </section>

        <footer class="mt-6 bg-gray-50 p-4 rounded-md text-center">
            <a href="{{ route('plopp.index') }}" class="text-blue-600 hover:underline">Back to list</a>
        </footer>

    </div>
@endsection

@extends('layouts.main')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Plopps</h1>
    <div class="space-y-4">
        @if ($plops->isEmpty())
            <p class="text-gray-600 bg-gray-100 p-4 shadow-sm">No plopps available.</p>
        @endif
        @foreach ($plops as $plop)
            <a href="{{ route('plopp.show', $plop) }}" class="block">
                <div class="p-4 border rounded-lg shadow-sm cursor-pointer hover:shadow-md transition">
                    <h2 class="text-xl font-semibold">{{ $plop->name }}</h2>
                    <p class="flex text-gray-600 text-xs">
                        {{ $plop->lat }} // {{ $plop->lng }}
                    </p>
                    <div class="flex text-xs text-gray-600">
                        <p class="text-gray-600">Opprettet {{ $plop->created_at->format('d-m-Y H:i') }}</p>
                    </div>
                    @if ($plop->description)
                        <div class="flex text-md text-gray-600 mt-2">
                            <p class="text-gray-600">{{ $plop->shortDescription() }}</p>
                        </div>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
    <footer class="mt-6 bg-gray-100 p-4 rounded-md text-center">
        <a href="{{ route('plopp.create') }}" class="text-blue-600 hover:underline">Create a plopp</a>
    </footer>
@endsection

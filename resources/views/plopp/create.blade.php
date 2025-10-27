@extends('layouts.main')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Describe your new plopp</h1>

    <div class="space-y-4">
        <form action="{{ route('plopp.store') }}" method="POST" id="plop-form" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" name="name" id="name" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                <select name="type" id="type" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    <option value="card">Card</option>
                    <option value="image">Image</option>
                    <option value="video">Video</option>
                    <option value="file">File / document (txt, json, pdf, doc, xls, ppt, ...)</option>
                </select>
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description (not required)</label>
                <textarea name="description" id="description" rows="6" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"></textarea>
            </div>
            <div class="flex gap-4">
                <div>
                    <label for="lat" class="block text-sm font-medium text-gray-700">Latitude</label>
                    <input type="number" step="0.0000001" name="lat" id="lat" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                    <label for="lng" class="block text-sm font-medium text-gray-700">Longitude</label>
                    <input type="number" step="0.0000001" name="lng" id="lng" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div class="flex items-end gap-2">
                    <a href="#" id="use-location" class="self-end text-sm text-blue-600 hover:underline">Use my location</a>
                    <span id="loc-msg" class="text-sm text-gray-600"></span>
                </div>

                <script>
                (function(){
                    const btn = document.getElementById('use-location');
                    const msg = document.getElementById('loc-msg');
                    if (!btn) return;

                    btn.addEventListener('click', function(e){
                        e.preventDefault();

                        if (!navigator.geolocation) {
                            msg.textContent = 'Geolocation not supported by your browser.';
                            return;
                        }

                        btn.textContent = 'Locating…';
                        btn.classList.add('opacity-70');
                        btn.setAttribute('aria-busy', 'true');
                        msg.textContent = '';

                        navigator.geolocation.getCurrentPosition(function(position){
                            const latEl = document.getElementById('lat');
                            const lngEl = document.getElementById('lng');
                            if (latEl) latEl.value = position.coords.latitude;
                            if (lngEl) lngEl.value = position.coords.longitude;
                            btn.textContent = 'Use my location';
                            btn.classList.remove('opacity-70');
                            btn.removeAttribute('aria-busy');
                        }, function(error){
                            alert(error.message)
                            // msg.textContent = error.message || 'Unable to retrieve location';
                            btn.textContent = 'Use my location';
                            btn.classList.remove('opacity-70');
                            btn.removeAttribute('aria-busy');
                        }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
                    });
                })();
                </script>
            </div>
            <div>
                <label for="meta" class="block text-sm font-medium text-gray-700">Meta (JSON)</label>
                <textarea name="meta" id="meta" rows="6" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"></textarea>
            </div>
            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Save plopp</button>
            </div>
        </form>
        <footer class="mt-6 bg-gray-50 p-4 rounded-md text-center">
            <a href="{{ route('plopp.index') }}" class="text-blue-600 hover:underline">Back to plopp list</a>
        </footer>
    </div>
@endsection

@extends('layouts.main')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Describe your new plopp</h1>

    <div class="space-y-4">
        <form id="plop-form" method="POST" action="{{ route('plopp.store') }}" enctype="multipart/form-data" x-data="ploppForm()"  @submit="prepareFiles">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input x-model="name" type="text" name="name" id="name" required class="block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
             <label for="text" class="block text-sm font-medium text-gray-700">Files</label>
                <div
                    x-ref="dropzone"
                    @dragover.prevent="dragover = true"
                    @dragleave.prevent="dragover = false"
                    @drop.prevent="handleDrop($event)"
                    @click="$refs.fileInput.click()"
                    :class="dragover ? 'border-blue-400 bg-blue-50' : 'border-gray-300 bg-gray-50'"
                    class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed rounded-lg cursor-pointer transition"
                >
                    <template x-if="files.length === 0">
                    <p class="text-gray-500">⬆️ Drop files here or click to upload</p>
                    </template>

                    <template x-if="files.length > 0">
                        <div class="flex flex-wrap justify-center gap-3 p-2">
                            <template x-for="(file, index) in files" :key="index">
                            <div
                                class="w-28 bg-gray-50 border rounded-lg shadow-sm p-2 flex flex-col items-center text-center group relative"
                                title=""
                                :title="file.name"
                            >
                            <input type="hidden" :name="'files[' + index + ']'" :value="file">
                                <!-- Image preview -->
                                <template x-if="file.type.startsWith('image/')">
                                <img
                                    :src="URL.createObjectURL(file)"
                                    class="w-24 h-24 object-cover rounded-md border"
                                />
                                </template>

                                <!-- Non-image file placeholder -->
                                <template x-if="!file.type.startsWith('image/')">
                                <div
                                    class="w-24 h-24 bg-gray-200 flex items-center justify-center text-gray-600 rounded-md text-sm"
                                >
                                    <span x-text="file.name.split('.').pop().toUpperCase()"></span>
                                </div>
                                </template>

                                <!-- Filename (truncated) -->
                                <div class="mt-2 w-full text-xs text-gray-700 truncate max-w-[6rem]" x-text="file.name"></div>

                                <!-- Remove button (appears on hover) -->
                                <button
                                    class="absolute top-1 right-1 text-red-500 opacity-0 group-hover:opacity-100 transition text-xs"
                                    @click.stop="removeFile(index)"
                                >
                                ✕
                                </button>
                            </div>
                            </template>
                        </div>
                    </template>

                    <input
                        type="file"
                        class="hidden"
                        x-ref="fileInput"
                        multiple
                        name="files[]"
                        @change="handleFileInput"
                    />
                </div>
            <div>
                <label for="text" class="block text-sm font-medium text-gray-700">Text content</label>
                <textarea x-model="text" name="text" id="text" rows="6" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"></textarea>
            </div>
            <div class="flex gap-4">
                <div>
                    <label for="lat" class="block text-sm font-medium text-gray-700">Latitude</label>
                    <input x-model="lat" disabled type="number" step="0.00000000000001" name="lat" id="lat" required class="mt-1 block w-full rounded-md shadow-sm p-2">
                </div>
                <div>
                    <label for="lng" class="block text-sm font-medium text-gray-700">Longitude</label>
                    <input x-model="lng" disabled type="number" step="0.00000000000001" name="lng" id="lng" required class="mt-1 block w-full rounded-md shadow-sm p-2">
                </div>
                <div class="flex items-end gap-2">
                    <a href="#" id="use-location" class="self-end text-sm text-blue-600 hover:underline">Use my location</a>
                    <span id="loc-msg" class="text-sm text-gray-600"></span>
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Select location on map</label>
                <div id="map"></div>
            </div>
            <div>
                <button type="submit" x-bind:disabled="!name || !lat || !lng" x-bind:class="{ 'opacity-50 cursor-not-allowed': !name || !lat || !lng }" class="px-4 py-2 bg-green-600 text-white rounded-md">Save plopp</button>
            </div>
        </form>
        <footer class="mt-6 bg-gray-50 p-4 rounded-md text-center">
            <a href="{{ route('plopp.index') }}" class="text-blue-600 hover:underline">Back to plopp list</a>
        </footer>
    </div>
@endsection

@push('scripts')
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
            // add map marker
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const event = new Event('locationfound');
            event.lat = lat;
            event.lng = lng;
            document.dispatchEvent(event);
        }, function(error){
            alert(error.message)
            // msg.textContent = error.message || 'Unable to retrieve location';
            btn.textContent = 'Use my location';
            btn.classList.remove('opacity-70');
            btn.removeAttribute('aria-busy');
        }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
    });
})();

document.addEventListener("alpine:init", () => {
    Alpine.data("ploppForm", () => ({
        lat: '',
        lng: '',
        text: '',
        name: '',
        files: [],
        dragover: false,

        handleDrop(event) {
            this.dragover = false;
            const dropped = Array.from(event.dataTransfer.files);
            this.files.push(...dropped);
        },
        removeFile(index) {
            this.files.splice(index, 1);
        },
        prepareFiles(event) {
            const dt = new DataTransfer();
            this.files.forEach(file => dt.items.add(file));
            this.$refs.fileInput.files = dt.files;
        },

        init() {
            // Initialize the map
            const map = L.map('map').setView([51.505, -0.09], 13); // Default view (London)

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Marker for selected point
            let marker;

            // If user clicks on the map, place/update marker
            map.on('click', (e) => {
                const { lat, lng } = e.latlng;
                this.lat = lat.toFixed(6);
                this.lng = lng.toFixed(6);

                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng).addTo(map);
                }
            });

            // Listen for locationfound event to set marker from geolocation
            document.addEventListener('locationfound', (e) => {
                const lat = e.lat;
                const lng = e.lng;
                this.lat = lat.toFixed(6);
                this.lng = lng.toFixed(6);
                const pos = [lat, lng];
                map.setView(pos, 15);
                if (marker) marker.setLatLng(pos);
                else marker = L.marker(pos).addTo(map);
            });

            // If geolocation button fills coords, move map
            const btn = document.getElementById('use-location');
            btn?.addEventListener('click', () => {
                setTimeout(() => {
                    if (this.lat && this.lng) {
                        const pos = [parseFloat(this.lat), parseFloat(this.lng)];
                        map.setView(pos, 15);
                        if (marker) marker.setLatLng(pos);
                        else marker = L.marker(pos).addTo(map);
                    }
                }, 1000);
            });
        }
    }));
});
</script>
@endpush

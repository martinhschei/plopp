<div id="map-{{ $id ?? 'default' }}" style="height: {{ $height ?? '400px' }};"></div>

@once
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    @endpush
@endonce

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const map{{ $id ?? 'Default' }} = L.map('map-{{ $id ?? 'default' }}')
            .setView([{{ $lat ?? 0 }}, {{ $lng ?? 0 }}], {{ $zoom ?? 13 }});

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map{{ $id ?? 'Default' }});

        @if (!empty($lat) && !empty($lng))
            L.marker([{{ $lat }}, {{ $lng }}])
                .addTo(map{{ $id ?? 'Default' }})
                .bindPopup("{{ $title ?? 'Location' }}")
                .openPopup();
        @endif
    });
</script>
@endpush

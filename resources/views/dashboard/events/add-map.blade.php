<x-home.layout>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container pb-10 mx-auto">
        <div class="mx-auto w-[90%]">
            <h1 class="mt-20 font-alatsi text-[29px] font-[500] mdd:text-[35px] lgg:text-[48px] xll:text-[48px]">
                WHICH OF WHERE’S YOUR EVENT LOCATED?
            </h1>
        </div>
        
        <!-- Div untuk peta dengan z-index yang lebih rendah agar peta tidak menutupi elemen lainnya -->
        <!-- Tombol untuk melihat marker -->
        <button id="viewMarkerBtn" class="ml-10 pl-5 pr-4 py-1.5 mt-4 text-white bg-green-500 hover:bg-green-600 rounded">View Marker</button>
        <div id="map" class="relative z-0 border-2 my-5 h-[300px] md:h-[500px] lg:h-[700px] mb-10 mx-5 md:mx-8 border-gray-700 shadow-lg">
            
        </div>
        <!-- Form untuk menyimpan lokasi -->
        <form id="locationForm" action="{{ route('dashboard-event-add-map.post') }}" method="POST">
            @csrf
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">
            
            <div class="pl-5 text-lg">
                @error('latitude')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
                @error('longitude')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
            </div>
    
            <div class="flex justify-center w-full">
                <button type="submit" class="px-4 py-1.5 mt-4 text-white bg-pink-500 hover:bg-pink-600 rounded">Save Location</button>
            </div>
        </form>
        

    
        <script>
            // Inisialisasi peta
            var map = L.map('map').setView([3.1390, 101.6869], 10); // Koordinat Kuala Lumpur, Malaysia
        
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
        
            var marker;
        
            // Event saat peta diklik
            map.on('click', function(e) {
                // Dapatkan koordinat
                var lat = e.latlng.lat;
                var lng = e.latlng.lng;
        
                // Tambahkan atau pindahkan marker
                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng).addTo(map);
                }
        
                // Set nilai input hidden
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
            });
        
            // Event saat tombol "Lihat Marker" diklik
            document.getElementById('viewMarkerBtn').addEventListener('click', function() {
                if (marker) {
                    // Mengarahkan peta kembali ke marker
                    map.setView(marker.getLatLng(), 14); // Zoom level 14, sesuaikan sesuai kebutuhan
                } else {
                    alert('Marker belum dipilih.');
                }
            });
        </script>
    </section>
    

</x-home.layout>

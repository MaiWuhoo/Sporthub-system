<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container pb-10 mx-auto">
        <div class="mx-auto w-[90%] mb-5">
            <h1 class="mt-20 font-alatsi text-[29px] font-[500] mdd:text-[35px] lgg:text-[48px] xll:text-[48px]">
                WHERE’S YOUR EVENT LOCATED?
            </h1>
        </div>
        <!-- Form untuk menyimpan lokasi -->
        <form id="locationForm" action="{{ route('dashboard-event-add-map.post') }}" method="POST">
            @csrf
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">
            <div class="flex flex-col justify-start w-[90%] mx-auto lg:ml-8 lg:w-1/2">
                <label for="locationAddress">Address</label>
                <input type="text" id="locationAddress" name="address" class="w-full p-3 border rounded-md border-darkblue" placeholder="Location address will appear here">
            </div>
            <div class="mt-5 text-lg pl-7">
                @error('address')
<<<<<<< HEAD
                <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
                @error('latitude')
                <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
                @error('longitude')
                <x-error-validation>{{ $message }}</x-error-validation>
=======
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
                @error('latitude')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
                @error('longitude')
                    <x-error-validation>{{ $message }}</x-error-validation>
>>>>>>> dev
                @enderror
            </div>
            <div id="map" class="relative z-0 border-2 my-5 h-[300px] md:h-[500px] lg:h-[700px] mb-10 mx-5 md:mx-8 border-gray-700 shadow-lg"></div>

            <div class="flex items-center justify-end w-full gap-5 pr-8">
                <!-- Tombol untuk melihat marker -->
                <button id="viewMarkerBtn" class="px-4 py-1.5 text-white bg-blue-500 hover:bg-blue-600 rounded">View Marker</button>
                <button type="submit" class="px-4 py-1.5 text-white bg-pink-500 hover:bg-pink-600 rounded">Save Location</button>
            </div>
<<<<<<< HEAD

        </form>

        {{-- map --}}
        <script>
            // Inisialisasi peta
            var map = L.map('map').setView([3.1390, 101.6869], 10); // Coordinat Kuala Lumpur, Malaysia

=======
            
        </form>

        {{-- map --}}   
        <script>
            // Inisialisasi peta
            var map = L.map('map').setView([3.1390, 101.6869], 10); // Coordinat Kuala Lumpur, Malaysia
        
>>>>>>> dev
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
<<<<<<< HEAD

            // Menambahkan kontrol ZoomBar ke peta
            L.control.zoomBar({
                position: 'topleft'
            }).addTo(map);

            var marker;

=======
        
            // Menambahkan kontrol ZoomBar ke peta
            L.control.zoomBar({position: 'topleft'}).addTo(map);
        
            var marker;
        
>>>>>>> dev
            // Event saat peta diklik
            map.on('click', function(e) {
                var lat = e.latlng.lat;
                var lng = e.latlng.lng;
<<<<<<< HEAD

=======
        
>>>>>>> dev
                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng).addTo(map);
                }
<<<<<<< HEAD

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;

                // Call reverse geocoding to get the address
                getAddressFromCoordinates(lat, lng);
            });

            // Function to get the address from latitude and longitude
            function getAddressFromCoordinates(lat, lng) {
                var apiUrl = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`;

=======
        
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
        
                // Call reverse geocoding to get the address
                getAddressFromCoordinates(lat, lng);
            });
        
            // Function to get the address from latitude and longitude
            function getAddressFromCoordinates(lat, lng) {
                var apiUrl = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`;
        
>>>>>>> dev
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        // If address is found, set the value in the input field
                        if (data && data.address) {
                            var address = data.address.road || data.address.hamlet || data.address.suburb || data.address.city || 'Unknown address';
                            document.getElementById('locationAddress').value = address;
                        } else {
                            document.getElementById('locationAddress').value = 'Address not found';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        document.getElementById('locationAddress').value = 'Error fetching address';
                    });
            }
<<<<<<< HEAD

=======
        
>>>>>>> dev
            // Event saat tombol "Lihat Marker" diklik
            document.getElementById('viewMarkerBtn').addEventListener('click', function() {
                if (marker) {
                    map.setView(marker.getLatLng(), 14);
                } else {
<<<<<<< HEAD
                    alert('Set the marker.');
                }
            });

=======
                    alert('Marker belum dipilih.');
                }
            });
        
>>>>>>> dev
            // Tambahkan tombol EasyButton untuk melihat marker
            L.easyButton('fa-eye', function() {
                if (marker) {
                    map.setView(marker.getLatLng(), 14); // Fokuskan peta ke marker dengan zoom level 14
                } else {
<<<<<<< HEAD
                    alert('Set the marker.');
                }
            }).addTo(map);
        </script>


    </section>
</x-home.layout>
=======
                    alert('Marker belum dipilih.');
                }
            }).addTo(map);
        </script>
        

    </section>
</x-home.layout>
>>>>>>> dev

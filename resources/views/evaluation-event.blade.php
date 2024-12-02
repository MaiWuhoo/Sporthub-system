<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
     {{-- menu user after login --}}
     <x-layout.menu-user />
        <section class="container mx-auto">
            <x-layout.box-temp title="EVENTS">
            @include('sweetalert::alert')
            <div class="flex flex-col items-center justify-center py-20">
                <img class="w-44 h-44 md:w-56 md:h-56 lg:w-72 lg:h-72" src="{{ asset('assets/img/waiting.png') }}" alt="photo">
                <h2 class="p-5 mb-5 text-lg font-bold lg:mb-8 md:text-2xl">We’re evaluating your event...</h2>
                <p class="w-3/4 mb-10 text-center text-gray-600 lg:w-1/2">
                    Thank you for your interest in joining our team! Your application is pending approval, and we're excited to have you on board. Please be patient as we review your submission. We'll reach out to you soon with further details. Thank you for your understanding!
                </p>
            </div>
        </section>
    </x-layout.box-temp>
    <script>
        function checkEventStatus() {
            fetch("{{ route('check-event-status') }}")
                .then(response => response.json())
                .then(data => {
                    if (data.verified) {
                        window.location.href = "{{ route('view-event') }}";
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    
        // Cek status verifikasi setiap 5 detik
        setInterval(checkEventStatus, 5000);
    </script>
    
</x-home.layout>
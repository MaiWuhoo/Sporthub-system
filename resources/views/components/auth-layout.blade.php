<x-auth-head><x-slot:title>{{ $title }}</x-slot:title></x-auth-head>
<body class="flex items-center justify-center h-screen bg-blue-950">
    <div class="w-full max-w-lg">
        <div class="p-8 bg-gray-100 shadow-xl rounded-xl">
            <div class="flex justify-center mb-6">
                <!-- Logo Placeholder -->
                <div class="w-16 h-16 bg-gray-400 rounded-full"></div>
            </div>
            <h2 class="mb-6 text-2xl font-bold text-center text-black">{{ $title }}</h2>
            <x-auth-error></x-auth-error>{{-- Error Message --}}
            {{-- form start --}}
                {{ $slot }}
            {{-- form end --}}
        </div>
    </div>
</body>
</html>

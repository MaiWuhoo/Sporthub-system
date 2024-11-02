<x-auth-layout>
    <div class="z-10">
        @include('sweetalert::alert')
    </div>
    <x-slot:title>{{ $title }}</x-slot:title>
    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="mb-4">
            <input type="email" id="email" name="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900" value="{{ old('email') }}">
            @error('email')
            <x-error-validation>{{ $message }}</x-error-validation>
            @enderror
        </div>
        <div class="mb-6">
            <input type="password" id="password" name="password" placeholder="Password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900" value="{{ old('password') }}">
            @error('password')
            <x-error-validation>{{ $message }}</x-error-validation>
            @enderror
        </div>

        <button type="submit" class="w-full py-2 text-white transition rounded-lg bg-slate-950 hover:bg-blue-950">Login</button>

        <a href="{{ route('register') }}" class="text-slate-900 group">
            <p class="mt-4 text-center text-gray-600">
                Don't have any account?
                <span class="underline group-hover:text-blue-500">Register</span>
            </p>
        </a>
    </form>
</x-auth-layout>
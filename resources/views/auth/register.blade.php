<x-auth-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="mb-4">
            <input type="email" id="email" name="email" placeholder="Email"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900"
                value="{{ old('email') }}">
            @error('email')
                <x-error-validation>{{ $message }}</x-error-validation>
            @enderror
        </div>
        <div class="flex flex-col justify-between md:flex-row md:gap-2">
            <div class="mb-4">
                <input type="text" id="first_name" name="first_name" placeholder="First Name"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900"
                    value="{{ old('first_name') }}">
                @error('first_name')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
            </div>
            <div class="mb-4">
                <input type="text" id="last_name" name="last_name" placeholder="Last Name"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900"
                    value="{{ old('last_name') }}">
                @error('last_name')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
            </div>
        </div>

        <div class="flex flex-col justify-between md:flex-row md:gap-2">
            <div class="mb-4">
                <input type="password" id="password" name="password" placeholder="Password"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900">
                @error('password')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
            </div>

            <div class="mb-6">
                <input type="password" id="password_confirmation" name="password_confirmation"
                    placeholder="Confirm Password"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900">
                @error('password_confirmation')
                    <x-error-validation>{{ $message }}</x-error-validation>
                @enderror
            </div>
        </div>
        <button type="submit"
            class="w-full py-2 text-white transition rounded-lg bg-slate-950 hover:bg-blue-950">Register</button>

        <a href="{{ route('login') }}" class="text-slate-900 group">
            <p class="mt-4 text-center text-gray-600">
                Already have any account?
                <span class="underline group-hover:text-blue-500">Login</span>
            </p>
        </a>
    </form>
</x-auth-layout>

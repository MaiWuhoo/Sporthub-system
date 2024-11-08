<x-home.layout>
    <section class="container mx-auto">
        <h2 class="text-xl font-bold">Awaiting Verification...</h2>
        @if ($user && $user->verify === 'N')
            <p>Your account is currently under review. Please wait for admin verification.</p>
        @elseif ($user && $user->verify === 'R')
            <p>Your registration has been rejected. Please contact support for more details.</p>
        @endif
    </section>
</x-home.layout>
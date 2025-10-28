<div class="container mx-auto border border-t-0 border-gray-300 shadow-[0px_4px_10px_rgba(0,0,0,0.2)] mb-5">
    <section class="flex p-3 bg-gray-100 font-bold md:p-5 text-[11px] md:text-[16px] text-[#373870]">
        @if (auth()->user()->isSportOrganizer())
            <a class="mr-5  hover:text-slate-600" href="{{ route('view-event') }}">EVENT</a>
        @else
            <a class="mr-5  hover:text-slate-600" href="{{ route('dashboard-game') }}">GAMES</a>
        @endif
        <a class="mr-5 hover:text-slate-600" href="{{ route('dashboard-user-myprofile') }}">MY PROFILE</a>
        <a class="mr-5 hover:text-slate-600" href="{{ route('dashboard-user-edit-password') }}">UPDATE PASSWORD</a>
    </section>
</div>

<x-layout>
    <x-slot:title>{{ $user->role === 'sport_enthusiast' ? $userDetail->fullname : $userDetail->company_name }}</x-slot:title>
    <x-slot:username>{{ $username }}</x-slot:username>
    
    <main class="flex-grow w-full p-6">
        <div class="flex flex-col items-start w-full h-screen gap-2 p-5 lg:flex-row">
            <!-- Profile Image Section -->
            <div class="w-full h-auto mb-4 bg-zinc-200 lg:w-2/5 lg:h-4/5 lg:mb-0">
                <div class="mb-2 mt-7">
                    @if ($enthusiast)
                        <img class="w-1/3 mx-auto rounded-full lg:w-2/6 h-1/3 lg:h-2/6" src="{{ asset('assets/img/user.png') }}" alt="Profile Image">
                    @endif
                    @if ($organizer)
                        @if ($organizer->user->avatar != null)
                            <img class="w-1/3 mx-auto rounded-full lg:w-2/6 h-1/3 lg:h-2/6" src="{{ asset('storage/' . $organizer->user->avatar) }}" alt="Profile Image">
                        @else
                            <img class="w-1/3 mx-auto rounded-full lg:w-2/6 h-1/3 lg:h-2/6" src="{{ asset('assets/img/user.png') }}" alt="Profile Image">
                        @endif
                    @endif
                </div>
                <h1 class="px-3 mb-4 text-xl font-semibold text-center lg:text-lg">
                    {{ $user->role === 'sport_enthusiast' ? $userDetail->fullname : $userDetail->company_name }}
                </h1>
                <p class="h-40 px-5 overflow-auto text-center lg:h-60 mb-7 text-md text-zinc-700">
                The user has a keen interest in sports, appreciating the energy, strategy, and excitement they bring. Whether watching, discussing, or participating, sports play an integral role in their interests outside of work and studies.
                </p>
                
            </div>
        
            <!-- Details Section -->
            <div class="w-full h-auto pb-5 mb-10 bg-zinc-200 lg:w-3/5 lg:h-1/2 lg:pb-0 lg:mb-3">
                <form action="{{ route('update-verification-status', $user->id) }}" method="POST">
                    @csrf
                    <ul class="px-5 pt-5 pb-1 lg:space-y-3 lg:p-10">
                        <li class="flex flex-col justify-between lg:flex-row">
                            @if ($enthusiast)
                                <span>Name: {{ $user->role === 'sport_enthusiast' ? $userDetail->fullname : $userDetail->company_name }}</span>
                                <span class="lg:mr-24">Gender: {{ ucfirst($userDetail->gender) }}</span>
                            @endif
                            @if ($organizer)
                                <span>Company Name: {{ $user->role === 'sport_organizer' ? $userDetail->company_name : $userDetail->fullname }}</span>
                            @endif

                        </li>
                        @if ($enthusiast)
                            <li>Age: {{ \Carbon\Carbon::parse($userDetail->date_birth)->age }}</li>
                            <li>Contact Number: {{ $user->role === 'sport_enthusiast' ? $userDetail->phone : $userDetail->company_phone }}</li>
                            <li>Email: {{ $user->email }}</li>
                            <li>Expertise : {{ ucwords($userDetail->preferred_sport ?? 'General') }}</li>
                        @endif
                        @if ($organizer)
                            <li>Company SSM: {{ $userDetail->company_ssm }}</li>
                            <li>Company Number: {{ $user->role === 'sport_enthusiast' ? $userDetail->phone : $userDetail->company_phone }}</li>
                            <li>Company Email: {{ $user->email }}</li>
                        @endif
                        <li class="flex justify-end gap-3 pt-4">
                            <button class="px-5 py-2 text-sm font-semibold lg:text-base bg-slate-400 hover:text-white hover:bg-red-600 active:scale-105" name="reject" type="submit">Reject</button>
                            <button class="px-5 py-2 text-sm font-semibold text-white bg-blue-600 lg:text-base hover:bg-blue-700 active:scale-105" name="approve" type="submit">Approve</button>
                        </li>
                    </ul>
                </form>
            </div>
        </div>
    </main>
</x-layout>

<x-home.layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    {{-- main content start --}}

    {{-- menu user after login --}}
    <x-layout.menu-user />

    {{-- box wrapper for content --}}
    <section class="container mx-auto">
        <div class="mx-auto w-[98%]">
            <div class="w-full">
                <h1 class="font-alatsi font-[400] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]">EVENT INFORMATION
                </h1>
                <p class="mt-4 w-full font-dmsans font-[400] leading-[31px] mdd:w-[65%] lgg:w-[55%] xll:w-[50%]">Please
                    enter information about your event
                    below.
                    Include
                    details such as the event name, description, amenities, and any other relevant information.</p>
            </div>

            <form action="{{ route('dashboard-event-edit.post', ['id' => $event->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div
                    class="xll::w-[85%] mb-[100px] mt-10 grid w-full grid-cols-1 gap-y-10 font-alatsi font-[400] sm:w-[95%] mdd:w-[90%] lgg:w-[85%]">
                    <div class="flex flex-col w-full">
                        <label for="eventhost" class="text-[20px] leading-[25px]">EVENT HOST</label>
                        <input id="eventhost"
                            class="mt-3 mb-4 h-[97px] bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]" name="event_host"
                            type="text" value="{{ $event->event_host }}">
                        @error('event_host')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex flex-col w-full">
                        <label for="eventname" class="text-[20px] leading-[25px]">EVENT NAME</label>
                        <input id="eventname"
                            class="mt-3 h-[97px] mb-4 bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]" name="event_name"
                            type="text" value="{{ $event->event_name }}">
                        @error('event_name')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex w-full flex-col mdd:w-[65%] lgg:w-[60%] xll:w-[50%]">
                        <label for="" class="text-[20px] leading-[25px]">DATE OF EVENT</label>
                        <div class="grid grid-cols-3 justify-start gap-x-5 font-dmsans text-[18px] font-[400]">

                            <!-- DAY SELECT -->
                            <div class="flex flex-col">
                                <select name="day" id="day" class="form-select mb-3 mt-3 h-[60px] pl-2">
                                    <option value="">Select Day</option>
                                    @for ($i = 1; $i <= 31; $i++)
                                        <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}"
                                        {{ old('day', $event->day) == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                        {{ $i }}
                                        </option>
                                        @endfor
                                </select>
                                @error('day')
                                <x-error-validation>{{ $message }}</x-error-validation>
                                @enderror
                            </div>

                            <!-- MONTH SELECT -->
                            <div class="flex flex-col">
                                <select name="month" id="month" class="form-select mb-3 mt-3 h-[60px] pl-2">
                                    <option value="">Select Month</option>
                                    @foreach (['01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April', '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'] as $monthNum => $monthName)
                                    <option value="{{ $monthNum }}"
                                        {{ old('month', $event->month) == $monthNum ? 'selected' : '' }}>
                                        {{ $monthName }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('month')
                                <x-error-validation>{{ $message }}</x-error-validation>
                                @enderror
                            </div>

                            <!-- YEAR SELECT -->
                            <div class="flex flex-col">
                                <select name="year" id="year" class="form-select mb-3 mt-3 h-[60px] pl-2">
                                    <option value="">Select Year</option>
                                    @php
                                    $currentYear = date('Y');
                                    $endYear = $currentYear + 10;
                                    @endphp
                                    @for ($year = $currentYear; $year <= $endYear; $year++)
                                        <option value="{{ $year }}"
                                        {{ old('year', $event->year) == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                        </option>
                                        @endfor
                                </select>
                                @error('year')
                                <x-error-validation>{{ $message }}</x-error-validation>
                                @enderror
                            </div>
                        </div>
                    </div>



                    <h3 class="text-[20px] leading-[25px]">DATE OF TIME</h3>
                    <div class="flex w-full gap-5">
                        <div class="inline-flex flex-col">
                            <label for="start_time" class="text-[18px] leading-[25px]">Start Time</label>
                            <input id="start_time" name="start_time"
                                class="mt-3 h-[97px] mb-4 bg-[#EAEAEA] pl-2 text-[18px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                                type="time" value="{{ $event->start_time}}">
                            @error('start_time')
                            <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                        <div class="inline-flex flex-col">
                            <label for="end_time" class="text-[18px] leading-[25px]">End Time</label>
                            <input id="end_time" name="end_time"
                                class="mt-3 h-[97px] mb-4 bg-[#EAEAEA] pl-2 text-[18px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                                type="time" value="{{ $event->end_time }}">
                            @error('end_time')
                            <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                    </div>


                    <div class="flex flex-col w-full">
                        <label for="eventname" class="text-[20px] leading-[25px]">NUMBER OF PARTICIPANTS</label>
                        <input id="eventname" name="max_participants"
                            class="mt-3 h-[97px] mb-4 bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                            type="number" value="{{ $event->max_participants  }}">
                        @error('max_participants')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>

                    <div class="flex flex-col w-full">
                        <label for="eventhost" class="text-[20px] leading-[25px]">FEE</label>
                        <input id="eventhost" name="fee" step="0.01"

                            class="mt-3 h-[97px] mb-4 bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                            type="number" value="{{ $event->fee }}">
                        @error('fee')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="flex flex-col w-full">
                        <label for="eventname" class="text-[20px] leading-[25px]">DESCRIPTION</label>
                        <input id="eventname" name="description" class="mt-3 h-[97px] mb-4 bg-[#EAEAEA] pl-2 text-[20px]" name="description" type="text" value="{{ $event->description  }}">
                        @error('description')
                        <x-error-validation>{{ $message }}</x-error-validation>
                        @enderror
                    </div>
                    <div class="w-full">
                        <label class="block mb-4 text-xl font-bold">ADD SOME PHOTO OF YOUR EVENT</label>

                        <!-- Input file photos -->
                        <input type="file" class="hidden" name="event_photo" id="event_photo" accept="image/*" onchange="handleFileUpload(event)">

                        <!-- Preview photos -->
                        <img id="preview-image"
                            src="{{ $event->event_photo ? asset('storage/' . $event->event_photo) : asset('assets/img/soccer.png') }}"
                            class="mx-auto h-[300px] w-full object-contain {{ $event->event_photo ? '' : 'hidden' }}"
                            alt="Uploaded Image">

                        <!-- Area Drag and Drop -->
                        <div id="drop-area"
                            class="flex h-[307px] w-full flex-col items-center justify-center bg-[#EAEAEA] {{ $event->event_photo ? 'hidden' : '' }}"
                            onclick="document.getElementById('event_photo').click()"
                            ondragover="event.preventDefault()"
                            ondrop="handleDrop(event)">

                            <div class="flex flex-col items-center">
                                <img src="{{ asset('assets/img/soccer.png') }}" class="object-contain mx-auto" alt="Default Image">
                                <p id="drop-text" class="mt-4 text-lg font-semibold">DRAG YOUR PHOTO HERE</p>
                            </div>
                            <p class="mt-4 cursor-pointer font-dmsans font-[400] underline">Upload new photo</p>
                        </div>

                        <!-- Additional text for "Upload from your device" under preview -->
                        <p id="drop-area2"
                            class="mx-auto mt-4 {{ $event->event_photo ? '' : 'hidden' }} cursor-pointer text-center mb-4 font-dmsans font-[400] underline"
                            onclick="document.getElementById('event_photo').click()"
                            ondragover="event.preventDefault()"
                            ondrop="handleDrop(event)">
                            Upload new photo
                        </p>

                        <!-- Remind error if popped up -->
                        <div class="mt-3">
                            @error('event_photo')
                            <x-error-validation>{{ $message }}</x-error-validation>
                            @enderror
                        </div>
                    </div>


                    <div class="flex justify-end w-full">
                        <button type="submit" class="px-10 py-2.5 mt-4 text-2xl text-white bg-pink-500 rounded-full hover:bg-pink-600">Update</button>
                    </div>

                    {{-- drag photo function --}}
                    <script>
                        function handleFileUpload(event) {
                            const file = event.target.files[0];
                            if (file) {
                                displayImage(file);
                            }
                        }

                        function handleDrop(event) {
                            event.preventDefault();
                            const file = event.dataTransfer.files[0];
                            if (file) {
                                document.getElementById('event_photo').files = event.dataTransfer.files; // Update the input field
                                displayImage(file);
                            }
                        }

                        function displayImage(file) {
                            const previewImage = document.getElementById('preview-image');
                            const dropArea = document.getElementById('drop-area');
                            const dropArea2 = document.getElementById("drop-area2")

                            const reader = new FileReader();
                            reader.onload = function(e) {

                                previewImage.src = e.target.result;
                                previewImage.classList.remove('hidden');
                                dropArea.classList.add('hidden');
                                dropArea2.classList.remove("hidden")
                            };

                            reader.readAsDataURL(file);
                        }
                    </script>


                </div>
            </form>
            {{-- convert to format Y-m-d
            <script>
                // Function to combine date, months and year
                function formatDate() {
                    const day = document.getElementById('day').value;
                    const month = document.getElementById('month').value;
                    const year = document.getElementById('year').value;
            
                    // Make sure all the values are valid before combined
                    if (day && month && year) {
                        // Format become Y-m-d
                        const formattedDate = `${year}-${month}-${day}`;
            
                        // Set the hidden values with the date that have being formatted
                        document.getElementById('date_of_event').value = formattedDate;
                    }
                }
            
                // Event listener  to encounter any changes at select day, month, dan year
                document.getElementById('day').addEventListener('change', formatDate);
                document.getElementById('month').addEventListener('change', formatDate);
                document.getElementById('year').addEventListener('change', formatDate);
            </script> --}}

        </div>
    </section>

</x-home.layout>
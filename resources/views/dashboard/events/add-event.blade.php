<x-home.layout>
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
            <div
                class="xll::w-[85%] mb-[100px] mt-10 grid w-full grid-cols-1 gap-y-10 font-alatsi font-[400] sm:w-[95%] mdd:w-[90%] lgg:w-[85%]">
                <div class="flex w-full flex-col">
                    <label for="eventhost" class="text-[20px] leading-[25px]">EVENT HOST</label>
                    <input id="eventhost"
                        class="mt-3 h-[97px] bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                        type="text">
                </div>
                <div class="flex w-full flex-col">
                    <label for="eventname" class="text-[20px] leading-[25px]">EVENT NAME</label>
                    <input id="eventname"
                        class="mt-3 h-[97px] bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                        type="text">
                </div>
                <div class="flex w-full flex-col mdd:w-[65%] lgg:w-[60%] xll:w-[50%]">
                    <label for="" class="text-[20px] leading-[25px]">DATE OF EVENT</label>
                    <div class="grid grid-cols-3 justify-start gap-x-5 font-dmsans text-[14px] font-[400]">
                        <select name="" id="" class="mt-3 h-[60px] pl-2">
                            <option value="">day</option>
                        </select>
                        <select name="" id="" class="mt-3 h-[60px] pl-2">
                            <option value="">month</option>
                        </select>
                        <select name="" id="" class="mt-3 h-[60px] pl-2">
                            <option value="">year</option>
                        </select>
                    </div>
                </div>
                <div class="flex w-full flex-col">
                    <label for="eventhost" class="text-[20px] leading-[25px]">TIME OF EVENT</label>
                    <input id="eventhost"
                        class="mt-3 h-[97px] bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                        type="text">
                </div>
                <div class="flex w-full flex-col">
                    <label for="eventname" class="text-[20px] leading-[25px]">NUMBER OF PARTICIPANTS</label>
                    <input id="eventname"
                        class="mt-3 h-[97px] bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                        type="text">
                </div>
                <div class="flex w-full flex-col">
                    <label for="eventhost" class="text-[20px] leading-[25px]">FEE</label>
                    <input id="eventhost"
                        class="mt-3 h-[97px] bg-[#EAEAEA] pl-2 text-[20px] mdd:text-[35px] lgg:text-[40px] xll:text-[48px]"
                        type="text">
                </div>

                <div class="flex w-full flex-col">
                    <label for="eventname" class="text-[20px] leading-[25px]">DESCRIPTION</label>
                    <input id="eventname" class="mt-3 h-[97px] bg-[#EAEAEA] pl-2 text-[20px]" type="text">
                </div>
                <div class="w-full">
                    <label class="mb-4 block text-xl font-bold">ADD SOME PHOTO OF YOUR EVENT</label>
                    <input type="file" class="hidden" name="event_photo" id="event_photo" accept="image/*"
                        onchange="handleFileUpload(event)">
                    <img id="preview-image" src="{{ asset('assets/img/soccer.png') }}"
                        class="mx-auto hidden h-[300px] w-full object-contain" alt="Uploaded Image ">
                    <div id="drop-area" class="flex h-[307px] w-full flex-col items-center justify-center bg-[#EAEAEA]"
                        onclick="document.getElementById('event_photo').click()" ondragover="event.preventDefault()"
                        ondrop="handleDrop(event)">
                        <div class="flex flex-col items-center">
                            <img src="{{ asset('assets/img/soccer.png') }}" class="mx-auto object-contain"
                                alt="Uploaded Image">
                            <p id="drop-text" class="mt-4 text-lg font-semibold">DRAG YOUR PHOTO HERE</p>
                        </div>
                        <p class="mt-4 cursor-pointer font-dmsans font-[400] underline">Upload from your device</p>
                    </div>
                    <p onclick="document.getElementById('event_photo').click()" ondragover="event.preventDefault()"
                        ondrop="handleDrop(event)" id="drop-area2"
                        class="mx-auto mt-4 hidden cursor-pointer text-center font-dmsans font-[400] underline">Upload
                        from your
                        device</p>

                </div>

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
        </div>
    </section>

</x-home.layout>

<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <x-slot:username>{{ $username }}</x-slot:username>
    @include('sweetalert::alert')

    <main class="flex-grow w-full p-8 bg-gray-50">
        <h1 class="pb-6 text-3xl font-bold text-gray-800">{{ $title }}</h1>
        <div class="grid gap-6 xl:justify-start grid-rows-2 md:grid-cols-2 xl:grid-cols-2 xl:flex xl:gap-10">
            <a href="{{ route('user') }}" class="flex items-center w-full border rounded-lg lg:w-max justify-evenly xl:w-96 h-44 border-slate-300 hover:bg-slate-200 bg-white shadow-md hover:shadow-lg transition-all duration-300">
                <i class="text-[4.5rem] lg:text-[5rem] p-2 text-gray-500 fa-solid fa-circle-user"></i>
                <div class="flex flex-col p-3">
                    <h4 class="text-[3.5rem] lg:text-[4.5rem] font-semibold text-blue-800">{{ $user_no_verify }}</h4>
                    <p class="relative text-sm bottom-4 -right-3 md:text-lg lg:text-xl text-gray-600 ">User to approve</p>
                </div>
            </a>
            <a href="{{ route('event-verify-view') }}" class="flex items-center w-full border rounded-lg lg:w-max justify-evenly xl:w-96 h-44 border-slate-300 hover:bg-slate-200 bg-white shadow-md hover:shadow-lg transition-all duration-300">
                <i class="text-[4.5rem] lg:text-[5rem] p-2 text-gray-500 fa-solid fa-clipboard-check"></i>
                <div class="flex flex-col p-3">
                    <h4 class="text-[3.5rem] lg:text-[4.5rem] font-semibold text-blue-800">{{ $event_no_verify }}</h4>
                    <p class="relative text-sm bottom-4 -right-3 md:text-lg lg:text-xl text-gray-600">Event to approve</p>
                </div>
            </a>
            <a href="#" class="flex flex-col items-start w-full border rounded-lg lg:w-max justify-start xl:w-96 h-44 border-slate-300 bg-gradient-to-r from-blue-500 to-teal-400 shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="flex flex-col p-4 w-full relative">
                    <div class="flex justify-between items-center w-full mb-4">
                        <h4 class="text-[1.75rem] lg:text-[2.25rem] font-semibold text-white">{{ ucfirst($highestIncreaseSport) }}</h4>
                        <p class="text-white text-sm font-bold">Trending Sport</p>
                    </div>
                    <p class="text-sm text-white/90 mb-2">Increase: <span class="font-bold">{{ $highestIncreasePercentage }}%</span></p>
                    <p class="text-sm text-white/90 mb-2">Last Month: <span class="font-bold">{{ $previousMonthParticipation }} participants</span></p>
                    <div class="flex justify-between w-full">
                        <p class="text-sm text-white/90 mb-2">Two Months Ago: <span class="font-bold">{{ $monthBeforePreviousParticipation }} participants</span></p>
                        <p class="text-xs text-white/70">{{ $trendMonth }}</p>
                    </div>
                </div>
            </a>
            
        </div>
        

        <div class="flex flex-col gap-8 my-10">
            <div class="chart-container bg-white shadow-lg rounded-lg p-6 my-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold text-gray-800">Event Data</h2>
                    <div class="flex gap-6">
                        <select id="monthFilter" class="border border-gray-300 rounded-md p-3 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="all">All Months</option>
                            <option value="1">January</option>
                            <option value="2">February</option>
                            <option value="3">March</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>

                        <select id="yearFilter" class="border border-gray-300 rounded-md p-3 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="all">All Years</option>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026">2026</option>
                            <option value="2027">2027</option>
                            <option value="2028">2028</option>
                            <option value="2029">2029</option>
                            <option value="2030">2030</option>
                        </select>
                    </div>
                </div>
                <div class="relative">
                    <canvas id="myChart" class="w-full" height="200"></canvas>
                </div>
            </div>

            <div class="flex flex-wrap gap-8 justify-center">
                <div class="chart-container bg-white shadow-lg rounded-lg p-6 flex-1 max-w-[65%]">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-800">Participation Data</h2>
                    </div>
                    <div class="relative">
                        <canvas id="participationChart" class="w-full" height="200"></canvas>
                    </div>
                </div>

                <div class="chart-container bg-white shadow-lg rounded-lg p-6 flex-1 max-w-[30%]">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-800">Group of Age Data</h2>
                    </div>
                    <div class="relative">
                        <canvas id="doughnutChart" width="100" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="chart-container bg-white shadow-lg rounded-lg p-6 my-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-gray-800">Supply vs Demand</h2>
            </div>
            <div class="relative">
                <canvas id="supplyVsDemandChart" class="w-full" height="200"></canvas>
            </div>
        </div>
        
        <script id="chartLabels" type="application/json">@json($chartLabels)</script>
        <script id="chartCounts" type="application/json">@json($chartCounts)</script>
        <script id="participationChartLabels" type="application/json">@json($participationChartLabels)</script>
        <script id="maleData" type="application/json">@json($maleData)</script>
        <script id="femaleData" type="application/json">@json($femaleData)</script>
        <script id="doughnutLabels" type="application/json">@json($doughnutLabels)</script>
        <script id="doughnutCounts" type="application/json">@json($doughnutCounts)</script>
        <script id="demandChartCounts" type="application/json">@json($demandChartCounts)</script>

        <script>
            var chartLabels = @json($chartLabels);
            var chartCounts = @json($chartCounts);
            var participationChartLabels = @json($participationChartLabels);
            var maleData = @json($maleData);
            var femaleData = @json($femaleData);
            var doughnutLabels = @json($doughnutLabels);
            var doughnutCounts = @json($doughnutCounts);
            var demandChartCounts = @json($demandChartCounts);

            console.log('Chart Labels:', chartLabels);
            console.log('Chart Counts:', chartCounts);
        </script>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        @vite('resources/js/app.js')
    </main>
</x-layout>

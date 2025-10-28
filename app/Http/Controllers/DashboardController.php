<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\CommunityManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Import the DB facade

class DashboardController extends Controller
{
    public function index()
    {
        $userLog = Auth::user();
        $userNoVerify = User::where('verify', 'N')->count();
        $manager = CommunityManager::where('user_id', $userLog->id)->first();
        $eventNoVerify = Event::where('event_verify', 'N')->count();
    
        $allSports = [
            'football', 'basketball', 'tennis', 'badminton', 'martial_arts',
            'squash', 'futsal', 'rugby', 'baseball', 'volleyball',
            'swimming', 'running'
        ];
    
        $allSportsLower = array_map('strtolower', $allSports);
    
        $chartData = DB::table('events')
            ->select(DB::raw('LOWER(sport_type) as sport_type'), DB::raw('COUNT(*) as count'))
            ->where('event_verify', 'V')
            ->groupBy(DB::raw('LOWER(sport_type)'))
            ->get();
    
        $chartDataArray = [];
        foreach ($allSports as $sport) {
            $chartDataArray[$sport] = 0;
        }
    
        foreach ($chartData as $event) {
            $sportKey = strtolower($event->sport_type);
        
            if (in_array($sportKey, $allSports)) {
                $chartDataArray[$sportKey] = $event->count;
            }
        }
    
        $chartLabels = array_keys($chartDataArray);
        $chartCounts = array_values($chartDataArray);

        $demandData = DB::table('sport_enthusiasts')
            ->select(DB::raw('LOWER(preferred_sport) as preferred_sport'), DB::raw('COUNT(*) as count'))
            ->groupBy(DB::raw('LOWER(preferred_sport)'))
            ->get();

        $demandCounts = [];
        foreach ($allSports as $sport) {
            $demandCounts[$sport] = 0;
        }
    
        foreach ($demandData as $data) {
            $sportKey = strtolower($data->preferred_sport);
            if (in_array($sportKey, $allSports)) {
                $demandCounts[$sportKey] = $data->count;
            }
        }
    
        $demandChartCounts = array_values($demandCounts); 

        $participationData = DB::table('event_participants')
            ->join('events', 'event_participants.event_id', '=', 'events.id')
            ->join('sport_enthusiasts', 'event_participants.sport_enthusiast_id', '=', 'sport_enthusiasts.id')
            ->select(DB::raw('events.sport_type, sport_enthusiasts.gender, COUNT(*) as count'))
            ->where('events.event_verify', 'V')
            ->groupBy('events.sport_type', 'sport_enthusiasts.gender')
            ->get();
    
        $participationCounts = [];
        foreach ($allSports as $sport) {
            $participationCounts[$sport] = [
                'Male' => 0,
                'Female' => 0, 
            ];
        }
    
        foreach ($participationData as $data) {
            $sportKey = strtolower($data->sport_type); 
            if (array_key_exists($sportKey, $participationCounts)) {
                if ($data->gender == 'male') {
                    $participationCounts[$sportKey]['Male'] += $data->count;
                } elseif ($data->gender == 'female') {
                    $participationCounts[$sportKey]['Female'] += $data->count;
                }
            }
        }
    
        $participationChartLabels = array_keys($participationCounts);
        $maleData = array_map(function ($sport) {
            return $sport['Male'];
        }, $participationCounts);
    
        $femaleData = array_map(function ($sport) {
            return $sport['Female'];
        }, $participationCounts);

        $currentYear = Carbon::now()->year;
    
        $ageGroups = [
            'Below 12' => 0,
            '12-17' => 0,
            '18-34' => 0,
            '35-54' => 0,
            '55 and above' => 0,
        ];
    
        $participants = DB::table('event_participants')
            ->join('sport_enthusiasts', 'event_participants.sport_enthusiast_id', '=', 'sport_enthusiasts.id')
            ->join('events', 'event_participants.event_id', '=', 'events.id')
            ->select('sport_enthusiasts.date_birth')
            ->where('events.event_verify', 'V')
            ->get();
    
        foreach ($participants as $participant) {
            if (!$participant->date_birth) {
                continue;
            }
    
            $birthYear = date('Y', strtotime($participant->date_birth));
            $age = $currentYear - $birthYear;
    
            if ($age < 12) {
                $ageGroups['Below 12']++;
            } elseif ($age >= 12 && $age <= 17) {
                $ageGroups['12-17']++;
            } elseif ($age >= 18 && $age <= 34) {
                $ageGroups['18-34']++;
            } elseif ($age >= 35 && $age <= 54) {
                $ageGroups['35-54']++;
            } else {
                $ageGroups['55 and above']++;
            }
        }
    
        $doughnutLabels = array_keys($ageGroups);
        $doughnutCounts = array_values($ageGroups);

        $currentDate = Carbon::now();


        $previousMonth = $currentDate->copy()->subMonth(); 
        $monthBeforePrevious = $currentDate->copy()->subMonths(2); 

        $previousMonthData = DB::table('events')
            ->join('event_participants', 'events.id', '=', 'event_participants.event_id')
            ->select(DB::raw('LOWER(events.sport_type) as sport_type'), DB::raw('COUNT(DISTINCT event_participants.sport_enthusiast_id) as count'))
            ->where('events.event_verify', 'V')
            ->whereMonth('events.date_of_event', $previousMonth->month)
            ->whereYear('events.date_of_event', $previousMonth->year)
            ->groupBy(DB::raw('LOWER(events.sport_type)'))
            ->get();

        $monthBeforePreviousData = DB::table('events')
            ->join('event_participants', 'events.id', '=', 'event_participants.event_id') 
            ->select(DB::raw('LOWER(events.sport_type) as sport_type'), DB::raw('COUNT(DISTINCT event_participants.sport_enthusiast_id) as count'))
            ->where('events.event_verify', 'V')
            ->whereMonth('events.date_of_event', $monthBeforePrevious->month)
            ->whereYear('events.date_of_event', $monthBeforePrevious->year)
            ->groupBy(DB::raw('LOWER(events.sport_type)'))
            ->get();

        $previousMonthCounts = [];
        $monthBeforePreviousCounts = [];
        
        foreach ($allSports as $sport) {
            $previousMonthCounts[$sport] = 0;
            $monthBeforePreviousCounts[$sport] = 0;
        }

        foreach ($previousMonthData as $event) {
            $sportKey = strtolower($event->sport_type); 
            if (in_array($sportKey, $allSports)) { 
                $previousMonthCounts[$sportKey] = $event->count; 
            }
        }

        foreach ($monthBeforePreviousData as $event) {
            $sportKey = strtolower($event->sport_type);
            if (in_array($sportKey, $allSports)) {
                $monthBeforePreviousCounts[$sportKey] = $event->count;
            }
        }

        $differences = [];
        $percentages = [];
        
        foreach ($allSports as $sport) {
            $difference = $previousMonthCounts[$sport] - $monthBeforePreviousCounts[$sport];
            $differences[$sport] = $difference;
        
            $baseCount = $monthBeforePreviousCounts[$sport];
            if ($baseCount > 0) {
                $percentages[$sport] = round(($difference / $baseCount) * 100, 2);
            } else {
                $percentages[$sport] = $previousMonthCounts[$sport] > 0 ? 100 : 0;
            }
        }
        

        $highestIncreaseSport = array_keys($differences, max($differences))[0];
        $highestIncreaseValue = $differences[$highestIncreaseSport];
        $highestIncreasePercentage = $percentages[$highestIncreaseSport];

        $data = [
            'title' => 'Dashboard',
            'titlePage' => 'Dashboard',
            'username' => 'Managers',
            'event_no_verify' => $eventNoVerify,
            'user_no_verify' => $userNoVerify,
            'manager' => $manager,
            'chartLabels' => $chartLabels,
            'chartCounts' => $chartCounts,
            'demandChartCounts' => $demandChartCounts,
            'participationChartLabels' => $participationChartLabels,
            'maleData' => $maleData,
            'femaleData' => $femaleData,
            'doughnutLabels' => $doughnutLabels,
            'doughnutCounts' => $doughnutCounts,
            'previousMonthCounts' => $previousMonthCounts,
            'monthBeforePreviousCounts' => $monthBeforePreviousCounts,
            'differences' => $differences,
            'highestIncreaseSport' => $highestIncreaseSport,
            'highestIncreaseValue' => $highestIncreaseValue,
            'highestIncreasePercentage' => $highestIncreasePercentage,
            'trendMonth' => $previousMonth->format('F Y'), 
            'previousMonthParticipation' => $previousMonthCounts[$highestIncreaseSport],
            'monthBeforePreviousParticipation' => $monthBeforePreviousCounts[$highestIncreaseSport],
        ];

        return view('dashboard', $data);
    }
    
    

    public function getChartData(Request $request)
    {
        $month = $request->query('month', 'all');
        $year = $request->query('year', 'all');
        
        $query = DB::table('events')
            ->select(DB::raw('LOWER(sport_type) as sport_type'), DB::raw('COUNT(*) as count'))
            ->where('event_verify', 'V');
        
        if ($month !== 'all') {
            $query->whereMonth('date_of_event', $month);
        }
        if ($year !== 'all') {
            $query->whereYear('date_of_event', $year);
        }
        
        $chartData = $query->groupBy(DB::raw('LOWER(sport_type)'))->get();
        
        $allSports = [
            'Football', 'Basketball', 'Tennis', 'Badminton', 'Martial Arts',
            'Squash', 'Futsal', 'Rugby', 'Baseball', 'Volleyball',
            'Swimming', 'Running'
        ];
        
        $chartDataArray = [];
        foreach ($allSports as $sport) {
            $chartDataArray[$sport] = 0;
        }
        
        foreach ($chartData as $event) {
            $sportKey = ucfirst($event->sport_type);
            if (in_array($sportKey, $allSports)) {
                $chartDataArray[$sportKey] = $event->count;
            }
        }
        
        return response()->json([
            'labels' => array_keys($chartDataArray),
            'counts' => array_values($chartDataArray),
        ]);
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\SportEnthusiast;
use App\Models\SportOrganizer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function index()
    {
        // Ambil pengguna yang belum terverifikasi dengan role "sport_organizer" atau "sport_enthusiast"
        $unverifiedUsers = User::where('verify', 'N')
            ->whereIn('role', ['sport_organizer', 'sport_enthusiast'])
            ->with([
                'sportOrganizer' => function ($query) {
                    $query->select('user_id', 'company_name', 'company_phone', 'company_ssm');
                },
                'sportEnthusiast' => function ($query) {
                    $query->select('user_id', 'fullname', 'phone', 'date_birth');
                }
            ])
            ->get();

        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers',
            'unverifiedUsers' => $unverifiedUsers,
        ];

        return view('dashboard.manager.user', $data);
    }

    public function profile()
    {
        return view('dashboard/users/profile');
    }



    public function verifyUser($user_id)
    {
        // Cari user berdasarkan ID yang diterima dari parameter
        $user = User::findOrFail($user_id);

        // Cek role dan ambil data sesuai tabel terkait
        if ($user->role === 'sport_enthusiast') {
            $userDetail = SportEnthusiast::where('user_id', $user_id)->first();
        } elseif ($user->role === 'sport_organizer') {
            $userDetail = SportOrganizer::where('user_id', $user_id)->first();
        } else {
            return redirect()->back()->with('error', 'Role tidak dikenali.');
        }
        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers',
        ];
        return view('dashboard.manager.verify-user', $data, compact('user', 'userDetail'));
    }


    public function updateVerificationStatus(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        if ($request->has('approve')) {
            $user->verify = 'V';
            Alert::success('Success Title', 'Status verifikasi berhasil diperbarui.');
        } elseif ($request->has('reject')) {
            $user->verify = 'R';
            Alert::error('Rejected', 'Admin menolak verifikasi akun anda');
        }

        $user->save();
        return redirect()->route('user');
    }
}

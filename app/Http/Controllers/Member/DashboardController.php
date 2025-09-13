<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $member = $user->member; // Ambil profil member

        // Ambil data peminjaman yang masih aktif
        $activeLoans = $member->loans()->where('status', 'Dipinjam')->get();

        // Ambil data statistik tambahan
        $totalLoansHistory = $member->loans()->count(); // Total buku yg pernah dipinjam
        $totalFines = $member->loans()->sum('fine_amount'); // Total denda yg pernah didapat

        return view('member.dashboard', [
            'activeLoans' => $activeLoans,
            'totalLoansHistory' => $totalLoansHistory,
            'totalFines' => number_format($totalFines, 0, ',', '.'), // Format denda ke Rupiah
        ]);
    }
}

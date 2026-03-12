<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    // 🔹 Halaman pilih user (opsional tapi disarankan)
    public function indexUsers()
    {
        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function byUser(User $user)
    {
        $pekerjaan = $user->pekerjaan()
            ->latest()
            ->get();

        return view('admin.user.pekerjaan', compact('user', 'pekerjaan'));
    }

    public function pekerjaan(User $user)
    {
        $pekerjaan = $user->pekerjaan()
            ->latest()
            ->get();

        return view('admin.user.pekerjaan', compact('user', 'pekerjaan'));
    }

    public function showPekerjaan(User $user)
    {
        $pekerjaan = $user->pekerjaan()
            ->latest()
            ->get();

        return view('admin.user.pekerjaan', compact('user', 'pekerjaan'));
    }
}

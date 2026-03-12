<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pekerjaan;

class PekerjaanController extends Controller
{
    // Fungsi ini menampilkan pekerjaan per user
    public function userPekerjaan($userId)
    {
        $user = User::findOrFail($userId);

        $pekerjaan = Pekerjaan::where('user_id', $user->id)->get()->map(function ($p) {
            $p->pekerjaan = is_array($p->pekerjaan) ? implode(' ', $p->pekerjaan) : (string) $p->pekerjaan;
            return $p;
        });

        return view('admin.user.pekerjaan', compact('user', 'pekerjaan'));
    }
}

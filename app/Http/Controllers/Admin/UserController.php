<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')
            ->latest()
            ->paginate(10);

        $adminCount = User::where('role', 'admin')->count();

        $activeUsers = User::where('role', 'user')
            ->where('updated_at', '>=', now()->subDays(30))
            ->count();

        $inactiveUsers = User::where('role', 'user')
            ->where('updated_at', '<', now()->subDays(30))
            ->count();

        return view('admin.user.index', compact(
            'users',
            'adminCount',
            'activeUsers',
            'inactiveUsers'
        ));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'id_login' => 'required|unique:users,id_login',
            'password' => 'required|min:3',
            'role' => 'in:user'
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('admin.user.index');
    }

    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Pastikan hanya role user yang bisa diupdate
        if ($user->role !== 'user') {
            abort(403);
        }

        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'id_login'  => 'required|string|max:50|unique:users,id_login,' . $user->id,
            'password'  => 'nullable|string|min:3'
        ]);

        // Kalau password diisi, hash
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); // biar password lama tidak ketimpa null
        }

        $user->update($data);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil diupdate');
    }


    public function destroy(User $user)
    {
        if ($user->role !== 'user') {
            abort(403);
        }

        $user->delete();
        return back();
    }
}

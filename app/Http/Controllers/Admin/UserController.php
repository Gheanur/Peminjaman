<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index() {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

        public function create() {
            return view('admin.users.create-modal');
        }
        public function store(Request $request) {
        $request->validate([
            'name'  => 'required',
            'email'  => 'required|email|unique:users',
            'password'  => 'required|min:6',
            'role'  => 'required|in:petugas,peminjam',

        ]);
        User::create([
           'name'   => $request->name,
           'email'   => $request->email,
           'password'   => bcrypt($request->password),
           'role'   => $request->role,
        ]);

        return redirect()->back()->with('success', 'User Berhasil dibuat');
        }

   public function update(Request $request, User $user)
{
    $request->validate([
        'name'  => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role'  => 'required|in:petugas,peminjam',
    ]);

    $data = $request->only('name', 'email', 'role');

    if ($request->filled('password')) {
        $data['password'] = bcrypt($request->password);
    }

    $user->update($data);

    return redirect()->back()->with('success', 'User Berhasil diupdate');
}

        public function destroy(User $user) {
            $user->delete();
            return redirect()->back()->with('success', 'User Berhasil dihapus');
        }


}

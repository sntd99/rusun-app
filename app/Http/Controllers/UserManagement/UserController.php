<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserManagement\StoreUserRequest;
use App\Http\Requests\UserManagement\UpdateUserRequest;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->roles()->sync([$data['role_id']]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'description' => 'Create User ' . $user->email,
            'properties' => [
                'name' => $user->name,
                'email' => $user->email,
                'role_id' => $data['role_id'],
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $user->load('roles');

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        $before = [
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles->pluck('id')->toArray(),
        ];

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        $user->roles()->sync([$data['role_id']]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'description' => 'Update User ' . $user->email,
            'properties' => [
                'before' => $before,
                'after' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role_id' => $data['role_id'],
                ]
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'Kamu tidak bisa menghapus akun sendiri.');
        }

        $email = $user->email;
        $userId = $user->id;

        $user->roles()->detach();
        $user->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'subject_type' => User::class,
            'subject_id' => $userId,
            'description' => 'Delete User ' . $email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('ward')->where('role', '!=', 'admin')->latest()->paginate(20);

        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('layouts.ajax', ['content' => view('users.index', compact('users'))->render()]);
        }

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $wards = Ward::orderBy('name')->get();
        return view('users.create', compact('wards'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'role'     => ['required', Rule::in(['supervisor', 'reader'])],
            'ward_id'  => ['nullable', 'exists:wards,id'],
        ]);

        if ($data['role'] === 'reader' && empty($data['ward_id'])) {
            return back()->withErrors(['ward_id' => 'A ward is required for meter readers.'])->withInput();
        }

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;
        $data['email_verified_at'] = now();

        $user = User::create($data);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'created_user',
            'description' => "Created user {$user->name} ({$user->email}) with role {$user->role}",
        ]);

        return redirect()->route('users.index')->with('success', 'User created.');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            abort(403, 'Cannot delete admin users.');
        }
        $user->delete();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'deleted_user',
            'description' => "Deleted user {$user->name} ({$user->email})",
        ]);

        return back()->with('success', 'User deleted.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate(['password' => ['required', 'string', 'min:6', 'confirmed']]);
        $user->update(['password' => Hash::make($request->password)]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'reset_password',
            'description' => "Reset password for user {$user->name} ({$user->email})",
        ]);

        return back()->with('success', "Password for {$user->name} has been reset.");
    }

    public function editProfile()
    {
        return view('profile');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:6', 'confirmed'],
        ]);
        $user = auth()->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }
        $user->update(['password' => Hash::make($request->new_password)]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'changed_password',
            'description' => "Changed own password",
        ]);

        return redirect()->route('profile.edit')->with('success', 'Password changed successfully.');
    }

    public function csv()
    {
        $users = User::with('ward')->where('role', '!=', 'admin')->latest()->get();
        $filename = 'users-' . now()->format('Y-m-d') . '.csv';
        return response()->streamDownload(function () use ($users) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Role', 'Ward', 'Status']);
            foreach ($users as $u) {
                fputcsv($handle, [$u->name, $u->email, $u->phone, $u->role, $u->ward?->name, $u->is_active ? 'Active' : 'Inactive']);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
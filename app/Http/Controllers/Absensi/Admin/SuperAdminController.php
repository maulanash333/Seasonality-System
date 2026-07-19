<?php

namespace App\Http\Controllers\Absensi\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_employees' => Employee::count(),
            'total_attendances' => Attendance::count(),
        ];

        // Per-user data counts
        $userData = User::withCount(['employees', 'attendances'])->orderBy('created_at', 'desc')->get();

        return view('super.users.index', compact('users', 'stats', 'userData'));
    }

    public function create()
    {
        return view('super.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,super_admin',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('super.users.index')->with('success', 'User berhasil dibuat.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        // Delete all data owned by this user
        $user->employees()->delete();
        $user->attendances()->delete();
        $user->delete();

        return back()->with('success', 'User dan semua datanya berhasil dihapus.');
    }

    public function impersonate(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa login sebagai diri sendiri.');
        }

        session()->put('super_admin_original_id', auth()->id());
        Auth::login($user);
        return redirect()->route('absensi.admin.dashboard');
    }

    public function stopImpersonate()
    {
        $originalId = session('super_admin_original_id');
        if (!$originalId) {
            return redirect()->route('absensi.admin.dashboard');
        }

        session()->forget('super_admin_original_id');
        Auth::loginUsingId($originalId);
        return redirect()->route('super.users.index')->with('success', 'Kembali ke akun Super Admin.');
    }
}

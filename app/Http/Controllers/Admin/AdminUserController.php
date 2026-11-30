<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Pencarian Nama atau Email
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter Peran
        if ($role = $request->input('role')) {
            if (in_array($role, ['pelanggan', 'admin'])) {
                $query->where('role', $role);
            }
        }

        // Filter Status
        if ($status = $request->input('status')) {
            if (in_array($status, ['aktif', 'tidak_aktif'])) {
                $query->where('status', $status);
            }
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();

        // Mode Tambah atau Ubah Pengguna
        $isCreating = $request->has('create');
        $editingUser = null;

        if (! $isCreating) {
            if ($editId = $request->query('edit')) {
                $editingUser = User::find($editId);
            }

            // Jika tidak ada parameter edit dan tidak sedang create, pilih user pertama dari list jika ada
            if (! $editingUser && $users->isNotEmpty()) {
                $editingUser = $users->first();
            }
        }

        return view('admin.users.index', compact('users', 'editingUser', 'isCreating'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:25',
            'role' => 'required|in:pelanggan,admin',
            'status' => 'required|in:aktif,tidak_aktif',
            'password' => 'required|string|min:8',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return redirect()->route('admin.users.index', ['edit' => $user->id])
            ->with('success', "Pengguna baru {$user->name} berhasil ditambahkan.");
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:25',
            'role' => 'required|in:pelanggan,admin',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index', ['edit' => $user->id])
            ->with('success', "Perubahan data pengguna {$user->name} berhasil disimpan.");
    }

    /**
     * Toggle status active/inactive for user.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $newStatus = $user->status === 'aktif' ? 'tidak_aktif' : 'aktif';
        $user->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 'aktif' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$statusLabel}.");
    }

    /**
     * Generate password reset token and notify user.
     */
    public function sendResetPassword(User $user): RedirectResponse
    {
        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        CustomerNotification::create([
            'user_id' => $user->id,
            'title' => 'Permintaan Reset Kata Sandi',
            'message' => 'Admin telah memproses permintaan reset kata sandi akunmu. Silakan gunakan fitur lupa kata sandi jika ingin menyetel ulang kata sandi baru.',
            'type' => 'password_reset',
            'is_read' => false,
        ]);

        return back()->with('success', "Tautan reset kata sandi untuk {$user->name} berhasil dibuat.");
    }
}

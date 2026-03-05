<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,sdm'
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function profile(User $user)
    {
        return view('users.profile', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,sdm'
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus!');
    }

    public function updatePhoto(Request $request, User $user)
{
    // Validasi bahwa user hanya bisa update foto sendiri (kecuali admin)
    if (auth()->id() !== $user->id && auth()->user()->role !== 'admin') {
        abort(403, 'Unauthorized action.');
    }

    // Jika checkbox hapus foto dicentang
    if ($request->has('remove_photo') && $request->remove_photo == '1') {
        // Hapus foto lama jika ada
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }
        
        $user->update(['profile_photo' => null]);
        
        return redirect()->route('users.profile', $user)
            ->with('success', 'Foto profil berhasil dihapus');
    }

    // Validasi file upload
    $request->validate([
        'profile_photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
    ], [
        'profile_photo.required' => 'Pilih foto terlebih dahulu',
        'profile_photo.image' => 'File harus berupa gambar',
        'profile_photo.mimes' => 'Format foto harus JPG, JPEG, atau PNG',
        'profile_photo.max' => 'Ukuran foto maksimal 2MB',
    ]);

    // Hapus foto lama jika ada
    if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
        Storage::disk('public')->delete($user->profile_photo);
    }

    // Upload foto baru
    $file = $request->file('profile_photo');
    $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
    $path = $file->storeAs('profile_photos', $filename, 'public');

    // Update database
    $user->update([
        'profile_photo' => $path
    ]);

    return redirect()->route('users.profile', $user)
        ->with('success', 'Foto profil berhasil diperbarui');
}
}
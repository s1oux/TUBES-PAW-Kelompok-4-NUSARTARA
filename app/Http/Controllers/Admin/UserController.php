<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    private const ROLE_STAFF = [
        User::ROLE_PEMILIK => 'Pemilik',
        User::ROLE_TIM_CATERING => 'Tim Catering',
    ];

    public function index(Request $request)
    {
        $sort = in_array($request->query('sort'), ['name', 'email', 'role', 'created_at'], true) ? $request->query('sort') : 'name';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $users = User::query()
            ->whereIn('role', array_keys(self::ROLE_STAFF))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(fn ($w) => $w->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('email', 'like', '%' . $request->q . '%'));
            })
            ->when(array_key_exists((string) $request->role, self::ROLE_STAFF), fn ($q) => $q->where('role', $request->role))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(), 'roleOptions' => self::ROLE_STAFF, 'roleTerkunci' => false]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(self::ROLE_STAFF))],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        $user->role = $data['role'];
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        abort_if($user->isPelanggan(), 403, 'Akun pelanggan tidak dapat dikelola oleh pemilik.');

        // Peran tidak bisa diubah untuk akun sendiri
        $terkunci = $user->id === auth()->id();

        return view('admin.users.form', ['user' => $user, 'roleOptions' => self::ROLE_STAFF, 'roleTerkunci' => $terkunci]);
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->isPelanggan(), 403, 'Akun pelanggan tidak dapat dikelola oleh pemilik.');

        $terkunci = $user->id === auth()->id();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => $terkunci ? ['nullable'] : ['required', Rule::in(array_keys(self::ROLE_STAFF))],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        if (! $terkunci) {
            $user->role = $data['role'];
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if($user->isPelanggan(), 403, 'Akun pelanggan tidak dapat dikelola oleh pemilik.');

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun yang sedang dipakai.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}

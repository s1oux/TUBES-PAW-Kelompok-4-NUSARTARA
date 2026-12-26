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
        User::ROLE_TIM_CATERING => 'Tim Catering',
    ];

    public function index(Request $request)
    {
        $sort = in_array($request->query('sort'), ['name', 'email', 'created_at'], true) ? $request->query('sort') : 'name';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $users = User::query()
            ->where('role', User::ROLE_TIM_CATERING)
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(fn ($w) => $w->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('email', 'like', '%' . $request->q . '%'));
            })
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['role' => User::ROLE_TIM_CATERING]), 'roleOptions' => self::ROLE_STAFF, 'roleTerkunci' => true]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        $user->role = User::ROLE_TIM_CATERING;
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Akun tim catering berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        abort_unless($user->isTimCatering(), 403, 'Manajemen pengguna hanya untuk akun tim catering.');

        return view('admin.users.form', ['user' => $user, 'roleOptions' => self::ROLE_STAFF, 'roleTerkunci' => true]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->isTimCatering(), 403, 'Manajemen pengguna hanya untuk akun tim catering.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data akun tim catering berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->isTimCatering(), 403, 'Manajemen pengguna hanya untuk akun tim catering.');

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun tim catering berhasil dihapus.');
    }
}

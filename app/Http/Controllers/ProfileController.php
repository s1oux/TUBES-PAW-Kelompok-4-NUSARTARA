<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', ['user' => $user, 'pelanggan' => $user->pelanggan]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ];

        if ($user->isPelanggan()) {
            $rules['no_hp'] = ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'];
            $rules['alamat'] = ['required', 'string', 'max:500'];
        }

        $data = $request->validate($rules, [
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda + atau -, minimal 8 digit.',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        if ($user->isPelanggan()) {
            $profil = ['nama' => $data['name'], 'no_hp' => $data['no_hp'], 'alamat' => $data['alamat']];

            if ($user->pelanggan) {
                $user->pelanggan->update($profil);
            } else {
                $user->pelanggan()->create($profil);
            }
        }

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}

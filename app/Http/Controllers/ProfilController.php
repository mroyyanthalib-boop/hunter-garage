<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user() ?? auth()->user();
        return response()->view('pembina.profil', compact('user'));
    }

    public function update(Request $request)
    {
        try {
            $user = $request->user() ?? auth()->user();
            if (!$user) {
                return redirect('/login');
            }

            $request->validate([
                'name' => 'required|string|max:120',
                'email' => 'required|email|max:150|unique:users,email,' . $user->id,
                'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'password' => 'nullable|string|min:6',
            ]);

            $cols = Schema::hasTable('users') ? Schema::getColumnListing('users') : [];
            $updateData = [];

            if (in_array('name', $cols)) {
                $updateData['name'] = trim($request->name);
            }
            if (in_array('email', $cols)) {
                $updateData['email'] = trim($request->email);
            }
            if ($request->filled('password') && in_array('password', $cols)) {
                $updateData['password'] = Hash::make($request->password);
            }

            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $fileName = 'profil_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $destDir = public_path('profil');
                if (!is_dir($destDir)) {
                    @mkdir($destDir, 0775, true);
                }
                $file->move($destDir, $fileName);

                foreach (['foto', 'avatar', 'photo', 'profile_photo_path'] as $fotoCol) {
                    if (in_array($fotoCol, $cols)) {
                        $updateData[$fotoCol] = 'profil/' . $fileName;
                        break;
                    }
                }
            }

            if (in_array('updated_at', $cols)) {
                $updateData['updated_at'] = now();
            }

            if (!empty($updateData) && Schema::hasTable('users')) {
                DB::table('users')->where('id', $user->id)->update($updateData);
            }

            return redirect('/pembina/profil')->with('success', 'Profil akun berhasil diperbarui.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect('/pembina/profil')->withErrors($e->validator)->withInput();
        } catch (\Throwable $e) {
            return redirect('/pembina/profil')->with('error', 'Gagal memperbarui profil: ' . $e->getMessage());
        }
    }
}

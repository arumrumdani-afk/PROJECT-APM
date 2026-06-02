<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $dataProfile = Auth::user();

        return view('pages.admin.profile.index', [
            'title' => 'APM | Profile',
            'header' => 'Profile',
            'breadcrumb1' => 'Profile',
            'breadcrumb2' => 'Index',
            'dataProfile' => $dataProfile,
        ]);
    }

    public function edit()
    {
        $dataProfile = Auth::user();

        return view('pages.admin.profile.editprofile', [
            'title' => 'APM | Edit Profile',
            'header' => 'Profile',
            'breadcrumb1' => 'Profile',
            'breadcrumb2' => 'Edit',
            'dataProfile' => $dataProfile,
        ]);
    }

    public function update(Request $request)
    {
        $userLogin = Auth::user();

        $request->validate([
            'textNik' => 'required',
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required|email|unique:users,email,' . $userLogin->id,
            'textPassword' => 'nullable',
            'textNewPassword' => 'nullable|same:textPassword',
        ]);

        $dataUpdate = [
            'nik' => $request->textNik,
            'nama' => $request->textNama,
            'jenis_kelamin' => $request->selectJenisKelamin,
            'no_telepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
        ];

        if ($request->filled('textPassword')) {
            $dataUpdate['password'] = Hash::make($request->textPassword);
        }

        User::where('id', $userLogin->id)->update($dataUpdate);

        return redirect('/profile')->with('success', 'Profile berhasil diperbarui');
    }
}
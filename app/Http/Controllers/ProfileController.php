<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    // Tampilkan profil user yang sedang login
public function profile(Request $request)
{
    return response()->json([
        'success' => true,
        'data' => $request->user()
    ]);
}

    // Update profil user
   public function updateProfile(Request $request)
{
    $user = $request->user();

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'no_hp' => 'required',
        'alamat' => 'required'
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Profil berhasil diperbarui',
        'data' => $user
    ]);
}
}

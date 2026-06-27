<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;

class KontakController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'subjek' => 'required',
            'pesan' => 'required'
        ]);

        $kontak = Kontak::create([
            'user_id' => $request->user()->id,
            'subjek' => $request->subjek,
            'pesan' => $request->pesan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim',
            'data' => $kontak
        ]);
    }

    public function myMessages(Request $request)
    {
        $messages = Kontak::where(
            'user_id',
            $request->user()->id
        )->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }
    
    public function index()
    {
        $messages = Kontak::with('user')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }
}

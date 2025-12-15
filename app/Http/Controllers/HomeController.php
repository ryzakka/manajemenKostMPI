<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data kamar yang statusnya 'available' (Tersedia)
        $rooms = Room::where('status', 'available')->get();
        
        return view('landing', compact('rooms'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $members = Kelompok::all();
        $serverInfo = [
            'ip' => $_SERVER['SERVER_ADDR'] ?? request()->server('SERVER_ADDR') ?? request()->ip(),
            'hostname' => gethostname(),
            'timestamp' => now()->format('Y-m-d H:i:s'),
        ];

        return view('home', compact('members', 'serverInfo'));
    }
}

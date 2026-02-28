<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Denda;

class DendaController extends Controller
{
    public function index()
    {
        $dendas = Denda::orderBy('created_at', 'desc')->get();
        return view('admin.denda.index', compact('dendas'));
    }

    // Method lunas dihapus karena fitur aksi sudah tidak ada
}
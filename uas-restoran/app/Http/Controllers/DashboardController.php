<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totalKategori = Menu::distinct('kategori')->count('kategori');
        $menuTerbaru = Menu::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalMenu', 'totalKategori', 'menuTerbaru'));
    }
}

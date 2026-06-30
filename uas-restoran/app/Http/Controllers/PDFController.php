<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function exportPDF()
    {
        $menus = Menu::all();
        $pdf = Pdf::loadView('admin.menus.pdf', compact('menus'));
        return $pdf->download('laporan-menu-restoran.pdf');
    }
}

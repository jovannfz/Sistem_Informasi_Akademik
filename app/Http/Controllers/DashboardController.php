<?php
namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMahasiswa = Mahasiswa::count();
        $mahasiswaAktif = Mahasiswa::where('status', 'Aktif')->count();
        $mahasiswaCuti = Mahasiswa::where('status', 'Cuti')->count();

        $terbaru = Mahasiswa::with('programStudi')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMahasiswa',
            'mahasiswaAktif',
            'mahasiswaCuti',
            'terbaru'
        ));
    }
}

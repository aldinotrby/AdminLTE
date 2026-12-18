<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;

class CobaController extends Controller
{
    public function laporan()
    {
        $bidangs = Bidang::with(['subbidangs.items'])->get();
        
        $totalKeseluruhan = 0;
        foreach ($bidangs as $bidang) {
            foreach ($bidang->subbidangs as $subbidang) {
                foreach ($subbidang->items as $item) {
                    $totalKeseluruhan += $item->nilai;
                }
            }
        }
        
        return view('laproan', compact('bidangs', 'totalKeseluruhan'));
    }
}

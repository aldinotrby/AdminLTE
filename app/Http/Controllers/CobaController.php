<?php

namespace App\Http\Controllers;

use App\Models\Bidang;

class CobaController extends Controller
{
    public function laporan()
    {
        $bidangs = Bidang::with(['subbidangs' => fn ($query) => $query->orderBy('id_subbidang'), 'subbidangs.items' => fn ($query) => $query->orderBy('id_item')])->orderBy('id_bidang')->get();
        
        $totalKeseluruhan = 0;
        foreach ($bidangs as $bidang) {
            foreach ($bidang->subbidangs as $subbidang) {
                foreach ($subbidang->items as $item) {
                    $totalKeseluruhan += $item->nilai;
                }
            }
        }
        
        return view('laporan', compact('bidangs', 'totalKeseluruhan'));
    }
}

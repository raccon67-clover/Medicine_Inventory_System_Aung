<?php

namespace App\Http\Controllers;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function pdf(){
        $medicines = Medicine::all();

        $pdf = Pdf::loadView('medicine.pdf', compact('medicines'));

        return $pdf->download('medicine.pdf');

    }
}

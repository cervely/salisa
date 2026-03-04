<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use PDF;

class PdfController extends Controller
{
    //
    public function goPdf(){
        $user = User::get();

        $data = [
            'title' => 'Bienvenue sur Salisa',
            'data' => date('m/d/Y'),
            'users' =>$user,
        ];

        $pdf = PDF::loadView('pdf', $data);

        return $pdf->download('norc.pdf');
    }
}

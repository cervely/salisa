<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Langue;
use Illuminate\Support\Facades\Auth;

class LangueController extends Controller
{
    //

    public static function add(){
        $id_user = Auth::user()->id;
        request()->validate([
            'label' => 'required',
            'niveau' => 'required',

        ]);
        $langue = Langue::create([
            'label_langue' =>request('label'),
            'niveau_langue' =>request('niveau'),
            'id' =>$id_user,
            'dateAjout_langue'=> Now(),
        ]);

    }

    // fonction de modification
    public static function update(Request $request, $id, $slug = 'langue')
    {
        $id_user = Auth::user()->id;
        request()->validate([
            'label' => 'required',
            'niveau' => 'required',
        ]);

        // $ci=CI::where('id_ci', '=', $id);

        $nts = Langue::find($id);
        // $ci->label_ci = ;
        // $ci->label_ci = $request->label;
        $nts->label_langue = $request->label;
        $nts->niveau_langue = $request->niveau;
        $nts->id = $id_user;
        $nts->dateAjout_langue = Now();

        // dd($nts);

        $nts->save();

        // return redirect()->back();


    }
    // fonction d'affichage Update
    public static function findlangue($id)
    {
        $nts = Langue::where('id_langue', '=', $id)->get();

        return $nts;
    }


    // fonction d'affichage par utilisateur
    public static function listById()
    {
        $id_user = Auth::user()->id;

        $list = Langue::where('id', '=', $id_user)->get();
        return $list;
    }



    // fonction de suppression d'un profil
    public static function sup($slug = 'langue', $id)
    {

        $nts = Langue::find($id);
        return  $nts->delete();
    }



}

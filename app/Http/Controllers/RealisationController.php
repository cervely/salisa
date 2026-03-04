<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Realisation;
use Illuminate\Support\Facades\Auth;

class RealisationController extends Controller
{
    //fonction d'ajout
    public static function add(){
        // on recupère l'ID de l'utilisateur connecté
        $id_user = Auth::user()->id;

        request()->validate([
            'label' =>'required',
            // mettre une limite de mot sur la description
            'desc' =>'required',
            'lien' =>'required',
        ]);


        $realisation = Realisation::create([
            'label_realisation' => request('label'),
            'desc_realisation' => request('desc'),
            'lien_realisation' => request('lien'),
            'id' => $id_user,
            'dateAjout_realisation' => Now(),
        ]);
    }



    // fonction de modification
    public static function update(Request $request, $id, $slug = 'realisation')
    {
        $id_user = Auth::user()->id;
        request()->validate([
            'label' => 'required',
            // mettre une limite de mot sur la description
            'desc' => 'required',
            'lien' => 'required',
        ]);

        // $ci=CI::where('id_ci', '=', $id);

        $nts = Realisation::find($id);
        // $ci->label_ci = ;
        // $ci->label_ci = $request->label;
        $nts->label_realisation = $request->label;
        $nts->desc_realisation = $request->desc;
        $nts->lien_realisation = $request->lien;
        $nts->id = $id_user;
        $nts->dateAjout_realisation = Now();

        // dd($nts);

        $nts->save();

        // return redirect()->back();


    }
    // fonction d'affichage Update
    public static function findrea($id)
    {
        $nts = Realisation::where('id_realisation', '=', $id)->get();

        return $nts;
    }





    // fonction d'affichage par utilisateur
    public static function listById()
    {
        $id_user = Auth::user()->id;

        $list = Realisation::where('id', '=', $id_user)->get();
        return $list;
    }


    // fonction de suppression d'un profil
    public static function sup($slug = 'realisation', $id)
    {

        $nts = Realisation::find($id);
        return  $nts->delete();
    }




}

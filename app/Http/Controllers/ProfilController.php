<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    // fonction d'ajout d'un profil
    public static function add(){
        // on recupère l'ID de l'utilisateur connecté
        $id_user = Auth::user()->id;

        request()->validate([
            'label' =>'required',
            'metier' =>'required',
            'desc' =>'required',
        ]);

        $profil = Profil::create([
            'label_profil' =>request('label'),
            'metier_profil' =>request('metier'),
            'desc_profil' =>request('desc'),
            'id' => $id_user,
            'dateAjout_profil' =>Now(),
        ]);

    }


    // fonction de modification
    public static function update(Request $request, $id, $slug = 'profil')
    {
        $id_user = Auth::user()->id;
        request()->validate([
            'label' => 'required',
            'metier' => 'required',
            'desc' => 'required',
        ]);

        // $ci=CI::where('id_ci', '=', $id);

        $nts = Profil::find($id);
        // $ci->label_ci = ;
        // $ci->label_ci = $request->label;
        $nts->label_profil =$request->label;
        $nts->metier_profil=$request->metier;
        $nts->desc_profil  =$request->desc;
        $nts->id = $id_user;
        $nts->dateAjout_profil=Now();

        // dd($nts);

        $nts->save();

        // return redirect()->back();


    }



    // fonction d'affichage par utilisateur
    public static function listById(){
        $id_user = Auth::user()->id;

        $list = Profil::where('id','=', $id_user)->get();
        return $list;
    }


    // fonction de suppression d'un profil
    public static function sup($slug = 'profil', $id){

        $nts = Profil::find($id);
        return  $nts->delete();
    }

    // fonction d'affichage Update
    public static function findprofile($id)
    {
        $nts = Profil::where('id_profil', '=', $id)->get();

        return $nts;
    }










}

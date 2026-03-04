<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExperienceController extends Controller
{
    //fonction d'ajout
    public static function add(){
        // on recupère l'ID de l'utilisateur connecté
        $id_user = Auth::user()->id;

        request()->validate([
            'label' =>'required',
            'type' =>'required',
            'dateDebut' =>'required',
            'dateFin' =>'required',
            'ville' =>'required',
            'pays' =>'required',
            'contenu' =>'required',
        ]);

        $exp = Experience::create([
            'label_experience' =>request('label'),
            'type_experience' =>request('type'),
            'dateDebut_experience' =>request('dateDebut'),
            'dateFin_experience' =>request('dateFin'),
            'ville_experience' =>request('ville'),
            'pays_experience' =>request('pays'),
            'contenu_experience' =>request('contenu'),
            'id' => $id_user,
            'dateAjout_experience' => Now(),
        ]);

    }


    // fonction de modification
    public static function update(Request $request, $id, $slug = 'experience')
    {
        $id_user = Auth::user()->id;
        request()->validate(['label' => 'required',
            'type' => 'required',
            'dateDebut' => 'required',
            'dateFin' => 'required',
            'ville' => 'required',
            'pays' => 'required',
            'contenu' => 'required',
        ]);

        // $ci=CI::where('id_ci', '=', $id);

        $nts = Experience::find($id);
        // $ci->label_ci = ;
        // $ci->label_ci = $request->label;
        $nts->label_experience = $request->label;
        $nts->type_experience = $request->type;
        $nts->dateDebut_experience = $request->dateDebut;
        $nts->dateFin_experience = $request->dateFin;
        $nts->ville_experience = $request->ville;
        $nts->pays_experience = $request->pays;
        $nts->contenu_experience = $request->contenu;
        $nts->id =$id_user;
        $nts->dateAjout_experience = Now();

        // dd($nts);

        $nts->save();

        // return redirect()->back();


    }
    // fonction d'affichage Update
    public static function findexp($id)
    {
        $nts = Experience::where('id_experience', '=', $id)->get();

        return $nts;
    }





    // fonction d'affichage par utilisateur
    public static function listById()
    {
        $id_user = Auth::user()->id;

        $list = Experience::where('id', '=', $id_user)->get();
        return $list;
    }


    // fonction de suppression d'un profil

    public static function sup($slug = 'experience', $id)
    {

        $nts = Experience::find($id);
        return  $nts->delete();
    }




}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formation;
use Illuminate\Support\Facades\Auth;

class FormationController extends Controller
{
    //fonction d'ajout d'une formation
    public static function add()
    {
        // on recupère l'ID de l'utilisateur connecté
        $id_user = Auth::user()->id;

        request()->validate([
            'label' => 'required',
            'ecole' => 'required',
            'ville' => 'required',
            'pays' => 'required',
            'dateDebut' => 'required',
            'dateFin' => 'required',
        ]);

        $form = Formation::create([
            'label_formation' => request('label'),
            'ecole_formation' => request('ecole'),
            'ville_formation' => request('ville'),
            'pays_formation' => request('pays'),
            'anneeDebut_formation' => request('dateDebut'),
            'anneeFin_formation' => request('dateFin'),
            'id' => $id_user,
            'dateAjout_formation' => Now(),
        ]);
    }


    // fonction de modification
    public static function update(Request $request, $id, $slug = 'formation')
    {
        $id_user = Auth::user()->id;
        request()->validate(['label' => 'required',
            'label' => 'required',
            'ecole' => 'required',
            'ville' => 'required',
            'pays' => 'required',
            'dateDebut' => 'required',
            'dateFin' => 'required',
        ]);

        // $ci=CI::where('id_ci', '=', $id);

        $nts = Formation::find($id);
        // $ci->label_ci = ;
        // $ci->label_ci = $request->label;
        $nts->label_formation = $request->label;
        $nts->ecole_formation = $request->ecole;
        $nts->ville_formation = $request->ville;
        $nts->pays_formation = $request->pays;
        $nts->anneeDebut_formation = $request->dateDebut;
        $nts->anneeFin_formation = $request->dateFin;
        $nts->id = $id_user;
        $nts->dateAjout_formation = Now();

        // dd($nts);

        $nts->save();

        // return redirect()->back();


    }
    // fonction d'affichage Update
    public static function findform($id)
    {
        $nts = Formation::where('id_formation', '=', $id)->get();

        return $nts;
    }



    // fonction d'affichage par utilisateur
    public static function listById()
    {
        $id_user = Auth::user()->id;

        $list = Formation::where('id', '=', $id_user)->get();
        return $list;
    }



    // fonction de suppression d'un profil
    public static function sup($slug = 'formation', $id)
    {

        $nts = Formation::find($id);
        return  $nts->delete();
    }




}

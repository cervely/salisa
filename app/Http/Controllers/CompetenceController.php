<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Competence;
use Illuminate\Support\Facades\Auth;

class CompetenceController extends Controller
{
    // function d'ajour d'une competence
    public static function add(){

        // on recupère l'ID de l'utilisateur connecté
        $id_user = Auth::user()->id;

        request()->validate([
            'label'=>'required',
            'niveau'=>'required',
        ]);

        $comp = Competence::create([
            'label_competence' =>request('label'),
            'niveau_competence' =>request('niveau'),
            'id' => $id_user,
            'dateAjout_competences' =>Now(),
        ]);
    }

    // fonction de modification
    public static function update(Request $request, $id, $slug = 'competence')
    {
        $id_user = Auth::user()->id;
        request()->validate([
            'label' => 'required',
            'niveau' => 'required',
        ]);

        // $ci=CI::where('id_ci', '=', $id);

        $nts = Competence::find($id);
        // $ci->label_ci = ;
        // $ci->label_ci = $request->label;
        $nts->label_competence = $request->label;
        $nts->niveau_competence = $request->niveau;
        $nts->id = $id_user;
        $nts->dateAjout_competences = Now();

        // dd($nts);

        $nts->save();

        // return redirect()->back();


    }
    // fonction d'affichage Update
    public static function findcomp($id)
    {
        $nts = Competence::where('id_competence', '=', $id)->get();

        return $nts;
    }



    // fonction d'affichage par utilisateur
    public static function listById()
    {
        $id_user = Auth::user()->id;

        $list = Competence::where('id', '=', $id_user)->get();
        return $list;
    }

    // fonction de suppression d'un profil
    public static function sup($slug = 'competence', $id)
    {

        $nts = Competence::find($id);
        return  $nts->delete();
    }



}

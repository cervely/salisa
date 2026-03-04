<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CI;
use Illuminate\Support\Facades\Auth;

class CiController extends Controller
{
    //fonction d'ajout
    public static function add(){
        $id_user = Auth::user()->id;
        request()->validate([
            'label' =>'required',
        ]);

        $ci = CI::create([
            'label_ci'=>request('label'),
            'id'=>$id_user,
            'dateAjout_ci' => Now(),
        ]);

    }

    // fonction de modification
    public static function update(Request $request, $id, $slug = 'ci'){
        $id_user = Auth::user()->id;
       request()->validate([
            'label' => 'required',
        ]);

        // $ci=CI::where('id_ci', '=', $id);

        $ci = CI::find($id);
        // $ci->label_ci = ;
        $ci->label_ci = $request->label;
        // $ci->id = $id_user;
        // $ci->dateAjout_ci = Now();

        // dd($ci);

        $ci->save();

        // return redirect()->back();


    }


    //
    public static function findCi($id){
        $ci = CI::where('id_ci','=',$id)->get();

        return $ci;
    }


    // fonction d'affichage par utilisateur
    public static function listById()
    {
        $id_user = Auth::user()->id;

        $list = CI::where('id', '=', $id_user)->get();
        return $list;
    }


    // fonction de suppression d'un profil
    public static function sup($slug = 'ci', $id)
    {

        $nts = CI::find($id);
        return  $nts->delete();
    }
}

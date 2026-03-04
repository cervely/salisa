<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ExperienceController as exp;
use App\Http\Controllers\FormationController as form;
use App\Http\Controllers\CompetenceController as competence;
use App\Http\Controllers\RealisationController as realisation;
use App\Http\Controllers\LangueController as langue;
use App\Http\Controllers\CiController as ci;
use App\Http\Controllers\HomeController as Home;
use App\Http\Controllers\ProfilController as Profil;
use App\Http\Controllers\UtilisateurController as users;

class RepositoryController extends Controller
{
    /*** Methode de construct qui va verifier si l'utilisateur est bien connecter pour avoir accès à son espace ***/

    public function __construct()
    {

        $this->middleware('auth');

        if (!Auth::user()) {
            return redirect()->route('accueil');
        }
    }


    public function indexCompte(){
        $datas['profil'] = Profil::listById();
        $datas['exp'] = exp::listById();
        $datas['form'] = form::listById();
        $datas['competence'] = competence::listById();
        $datas['realisation'] = realisation::listById();
        $datas['langue'] = langue::listById();
        $datas['ci'] = ci::listById();
        // $url = Home::aleaUrl();
        // dd($datas['exp']);
        return view('admin.index',['data' =>$datas]);
    }






    public function listPages($slug){
        if ($slug == "profil") {
            $profil = Profil::listById();
            return view('admin.liste',['contenu'=>$slug,'list'=>$profil]);

        }elseif ($slug == "experience") {
            $exp = exp::listById();
            return view('admin.liste',['contenu'=>$slug, 'list'=>$exp]);

        }elseif ($slug == "formation") {
            $form = form::listById();
            return view('admin.liste', ['contenu' => $slug, 'list' => $form]);

        }elseif ($slug == "competence") {
            $competence = competence::listById();
            return view('admin.liste', ['contenu' => $slug, 'list' => $competence]);

        }elseif ($slug == "realisation") {
            $rea = realisation::listById();
            return view('admin.liste', ['contenu' => $slug, 'list' => $rea]);

        }elseif ($slug == "langue") {
            $langue = langue::listById();
            return view('admin.liste', ['contenu' => $slug, 'list' => $langue]);

        }elseif ($slug == "ci") {
            $ci = ci::listById();
            return view('admin.liste', ['contenu' => $slug, 'list' => $ci]);

        }
    }


    // fonction get des pages
    public function getPages($slug){
        if ($slug=="admin") {
            return view('admin.index');

        }elseif ($slug == "user") {
            $user = users::listById();
            return view('admin.user', ['contenu' => $slug, 'list' => $user]);

        }elseif ($slug == "activite") {
            $user = users::listById();
            return view('admin.user', ['contenu' => $slug, 'list' => $user]);

        }elseif ($slug == "securite") {
            $user = users::listById();
            return view('admin.user', ['contenu' => $slug, 'list' => $user]);

        }elseif ($slug == "cv") {
            $user = users::listById();
            return view('admin.cv', ['contenu' => $slug, 'list' => $user]);

        }elseif ($slug == "print") {
            $user = users::listById();
            return view('admin.print', ['contenu' => $slug, 'list' => $user]);
        }
    }


    // fonction d'ajout

    /*fonction d'enregistrement d'information */

    public function postPage(Request $request, String $slug)
    {

        switch ($slug) {
            case 'profil':
                Profil::add(); //User::addUser();
                break;


            case 'experience':
                exp::add();
                break;

            case 'formation':
                form::add();
                break;

            case 'competence':
                competence::add();
                break;

            case 'realisation':
                realisation::add();
                break;

            case 'langue':
                langue::add();
                break;

            case 'ci':
                ci::add();
                break;

            default:

                break;
        }

        // return 'ok';

        // if (!$slug) {
        //   return redirect()->back()->with(['erreur' => " Veuillez verifiez vos champs !"]);
        // }

        // return view('compte')->with(['success' => " l'enregistrement a été bien éffectuer"]);
        return redirect()->route('listPages',[$slug])->with(['success' => " l'enregistrement a été bien éffectuer"]);
        // return Redirect::route('home')->with(['indispoIdn' => $indispo, 'reponse' => $nts->DomainInfo->domainName]);

    }


    /******************Fonction de suppression*********************/
    public function getdel(Request $request,string $slug,int $id){
        switch ($slug) {
            case 'profil':
                Profil::sup($slug,$id);
                break;

            case 'experience':
                exp::sup($slug,$id);
                break;

            case 'formation':
                form::sup($slug, $id);
                break;

            case 'competence':
                competence:sup($slug,$id);
                break;

            case 'realisation':
                realisation::sup($slug,$id);
                break;

            case 'langue':
                langue::sup($slug, $id);
                break;

            case 'ci':
                ci::sup($slug, $id);
                break;

            default:
                # code...
                break;
        }
        return redirect()->route('listPages', [$slug])->with(['success' => " la Suppression de .$slug. a été bien éffectuer"]);
    }


    /*
    * fonction d'affichage des pages de modification
    */
    public function getUpdate($slug,$id){
        if ($slug == "profil") {
            $profil = profil::findprofile($id);
            // dd($ci);
            return view('admin.update',['contenu'=>$slug,'list' => $profil]);

        }elseif ($slug == "experience") {
            $exp = exp::findexp($id);
            // dd($ci);
            return view('admin.update', ['contenu' => $slug, 'list' => $exp]);

        }elseif ($slug == "formation") {
            $form = form::findform($id);
            // dd($ci);
            return view('admin.update', ['contenu' => $slug, 'list' => $form]);

        }elseif ($slug == "competence") {
            $competence = competence::findcomp($id);
            // dd($ci);
            return view('admin.update', ['contenu' => $slug, 'list' => $competence]);

        }elseif ($slug == "realisation") {
            $realisation = realisation::findrea($id);
            // dd($ci);
            return view('admin.update', ['contenu' => $slug, 'list' => $realisation]);

        }elseif ($slug == "langue") {
            $langue = langue::findlangue($id);
            // dd($ci);
            return view('admin.update', ['contenu' => $slug, 'list' => $langue]);


        }elseif ($slug == "ci") {
            $ci = ci::findCi($id);
            // dd($ci);
            return view('admin.update', ['contenu' => $slug, 'list' => $ci]);

        }
    }



    /**
     *  fonction de modification des différentes données pour un utilisateur
     * **/

    public function update(Request $request, $slug, $id){
        if($slug == "profil"){
            $profil = new profil();
            $profil->update($request,$id);

        }elseif($slug == "experience") {
            $exp = new exp();
            $exp->update($request, $id);

        }elseif ($slug == "competence") {
            $competence = new competence();
            $competence->update($request, $id);

        }elseif ($slug == "formation") {
            $form = new form();
            $form->update($request, $id);

        }elseif ($slug == "realisation") {
            $realisation = new realisation();
            $realisation->update($request, $id);

        } elseif ($slug == "langue") {
            $langue = new langue();
            $langue->update($request, $id);

        }elseif ($slug == "ci") {
            $ci = new ci();
            $ci->update($request, $id);
        }

        return redirect()->route('listPages',[$slug]);
    }







}

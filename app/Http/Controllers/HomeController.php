<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\UtilisateurController as User;
class HomeController extends Controller
{
    //

    public function index(){
        return view('index');
    }


    /**fonction d'affichage de la page de connexion et d'inscription**/
    public function getConnexion($slug){
        if($slug =="login"){
            return view('login');
        }elseif ($slug =="inscription") {
            return view('inscription');
        }
    }

    /***fonction Post des Pages connexion et inscription ********/
    public function postConnexion($slug){
        if($slug == 'inscription'){
            $user =User::add();
            if ($user) {
                return User::store();
            }

            return redirect()->route('accueil.compte');
        }elseif ($slug == 'connexion') {

           return User::store();
        }
    }





    /* fonction de genération d'un code aliatoire à chaque chargement de la pages */
    public static function aleaUrl($length = 20)
    {
        $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $annee = date("Y");
        $day = date("d");
        $string = '';
        for ($i = 0; $i < $length; $i++) {
            $string .= $chars[rand(0, strlen($chars) - 1)];
        }
        return 'norc' . $day . 'nts' . $string . '' . $annee;
    }






}

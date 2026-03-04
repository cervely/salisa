<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\Types\Self_;

class UtilisateurController extends Controller
{
    //fonction d'ajout d'un utilisateur
    public static function add(){
        request()->validate([
            'civilite' =>'required |',
            'nom' =>'required |',
            'prenom' =>'required |',
            'ddn' =>'required |',
            'tel' => 'required |',
            'nationalite' =>'required |',
            'adr' =>'required |',
            'email' =>'required |email|unique:user,email',
            'password' => 'required | confirmed',
            'password_confirmation' =>'required',
            'token' =>'required',
            'pseudo' => 'required|unique:user,pseudo',
            'role' =>'required',


        ]);

        $img = Self::imgAdd();
        $code = self::aleaCode();

        $user = User::create([

            'image' =>$img,
            'civilite' =>request('civilite'),
            'nom' =>request('nom'),
            'prenom' =>request('prenom'),
            'ddn' =>request('ddn'),
            'tel' =>request('tel'),
            'nationalite' =>request('nationalite'),
            'adr' =>request('adr'),
            'email' =>request('email'),
            'pseudo' =>request('pseudo'),
            'role' => request('role'),
            'cleUnique' =>$code,
            'password' => bcrypt(request('password')),
            'remember_token' =>request('token'),
            'dateAjout' =>Now(),

        ]);

        if($user->email){
            return back()->with(['erreur'=>'Cette Adresse Mail existe déjà veuillez entrer une autre adresse, Merci']);
        }

    }



    // fonction de modification
    public static function update(Request $request, $id, $slug = 'user')
    {
        $id_user = Auth::user()->id;
        request()->validate([
            'image' => 'file | mimes:jpeg,jpg,png ',
            'civilite' => 'required |',
            'nom' => 'required |',
            'prenom' => 'required |',
            'ddn' => 'required |',
            'tel' => 'required |',
            'nationalite' => 'required |',
            'adr' => 'required |',
            'email' => 'required |email|unique:user,email',
            'password' => 'required | confirmed',
            'password_confirmation' => 'required',
            'token' => 'required',
            'pseudo' => 'required|unique:user,pseudo',
        ]);

        $cover = self::moveFile(request(), 'image');

        // $ci=CI::where('id_ci', '=', $id);


          $nts = User::find($id);
        // $ci->label_ci = ;
        // $ci->label_ci = $request->label;
        $nts->image = $request->$cover;
        $nts->civilite = $request->civilite;
        $nts->nom = $request->nom;
        $nts->prenom = $request->prenom;
        $nts->ddn = $request->ddn;
        $nts->tel = $request->tel;
        $nts->nationalite = $request->nationalite;
        $nts->adr = $request->adr;
        $nts->email = $request->email;
        $nts->pseudo = $request->pseudo;
        $nts->password = $request->password;
        $nts->remember_token = $request->token;
        $nts->dateAjout = Now();

        // dd($nts);

        $nts->save();

        // return redirect()->back();


    }
    // fonction d'affichage Update
    public static function finduser($id)
    {
        $nts = User::where('id', '=', $id)->get();

        return $nts;
    }


    // fonction de modification d'un image
    public function editParams(Request $request ,$slug){
        $id_user = Auth::user()->id;
        if ($slug == "user") {


            request()->validate([
                'image' => 'file | mimes:jpeg,jpg,png ',
            ]);

            $cover = self::moveFile(request(), 'image');

            $nts = User::find($id_user);

            $nts->image = $cover;
            $nts->save();
            // dd($nts);
            return redirect()->route('getPages', ['user']);

        }elseif ($slug ==  "edituser") {

            request()->validate([

                'civilite' => 'required |',
                'nom' => 'required |',
                'prenom' => 'required |',
                'ddn' => 'required |',
                'tel' => 'required |',
                'nationalite' => 'required |',
                'adr' => 'required |',
                // 'pseudo' => 'required|unique:user,pseudo',
            ]);



            $nts = User::find($id_user);

            $nts->civilite = $request->civilite;
            $nts->nom = $request->nom;
            $nts->prenom = $request->prenom;
            $nts->ddn = $request->ddn;
            $nts->tel = $request->tel;
            $nts->nationalite = $request->nationalite;
            $nts->adr = $request->adr;
            // $nts->pseudo = $request->pseudo;
            $nts->dateAjout = Now();

            // dd($nts);

            $nts->save();
            // dd($nts);
            return redirect()->route('getPages', ['user']);
        }


    }




    /******fonction de connexion à l'espace admin utilisateur********/
    public static function store(){
        $request = request();
        $request->validate([
            'pseudo' => 'required',
            'password' => 'required|alphaNum|'
        ]);
        if (Auth::attempt(['pseudo' => $request->pseudo, 'password' => $request->password])) {

            // if (self::dm()) {
            // return ' le monde';
            return redirect()->route('accueil.compte');
            // }
            // return redirect()->route('admin');
            // return redirect()->route('account');
        }
        return back()->with('error', 'Veillez verifier vos informations de connection');

    }


    // fonction pour l'ajout de l'image

    public static function imgAdd(){


        if (request('image')) {
            return $cover = self::moveFile(request(), 'images');
        } else {
            return 'images/img.png';
        }

    }


    // fonction d'affichage par utilisateur
    public static function listById()
    {
        $id_user = Auth::user()->id;

        $list = User::where('id', '=', $id_user)->get();
        return $list;
    }







    /**
     * fonction d'ajout d'un image
    */
    public static function moveFile(Request $r, string $fieldName, string $dir = 'images/profil/')
    {

        if (!$r->file($fieldName) || is_null($r->file($fieldName)) || empty($r->file($fieldName))) {
            return;
        }

        $file = $r->file($fieldName);
        $destination = $dir;
        $filename = strtolower(md5(uniqid())) . '.' . $file->getClientOriginalExtension();

        $file->move($destination, $filename);

        return $destination . $filename;
    }



    /* fonction de genération de clé Unique */
    public static function aleaCode($length = 6)
    {
        $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $annee = date("Y");
        $day = date("d");
        $string = '';
        for ($i = 0; $i < $length; $i++) {
            $string .= $chars[rand(0, strlen($chars) - 1)];
        }
        return 'NORC' . $day . '' . $string . '' . $annee;
    }





    //fonction de déconnection
    public function destroy(){
        auth()->logout();
        return redirect()->route('accueil');
    }












}

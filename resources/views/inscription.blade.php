@extends('layouts.connexion')


@section('title')
  Inscription
@endsection


@section('contenu')
  <!-- Start item_brand -->
  <div class="item_brand">
    <div class="container">
      <a href="{{ route('accueil') }}">
        <img src="{{ URL::asset('assets/img/logo1.png') }}" alt="">
      </a>
    </div>
  </div>
  <!-- End. item_brand -->

  <!-- Start form_signup_onek -->
  <section class="form_signup_one">
    <div class="container">
      <div class="row">
        <div class="col-md-8 col-lg-8 ml-auto">
          <div class="item_group">
            <form action="{{ route('postConnexion',['inscription']) }}" class="row" method="POST">
              @csrf

              @if ($errors->any())
                  @foreach ($errors->all() as $error )
                        <div class="bg-lightgreen "> {{ $error }}</div>
                  @endforeach
              @endif


              <div class="col-12">
                <div class="title_sign">
                  <h2>Creer votre compte</h2>
                  <p>vous avez déjà un compte ? <a href="{{ route('getConnexion',['login']) }}">connectez-vous</a></p>
                </div>
                @include('message.erreur')
              </div>
              <input type="hidden" class="form-control" name="token" value="{{ csrf_token() }}">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Civilité</label>
                  <select name="civilite" id="" class="form-control">
                    <option value="Mr">Mr.</option>
                    <option value="Mlle">Mlle.</option>
                    <option value="Mme">Mdme.</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Nom(s)</label>
                  <input type="text" class="form-control" name="nom" placeholder="votre nom(s)">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Prénom(s)</label>
                  <input type="text" class="form-control" name="prenom" placeholder="votre Prénom(s)">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Date de Naissance</label>
                  <input type="date" class="form-control" name="ddn">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Téléphone</label>
                  <input type="text" class="form-control" name="tel" placeholder="ex : +242 06 000 00 00">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Nationalité</label>
                  <input type="text" class="form-control" name="nationalite" placeholder="ex: Congolaise">
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" placeholder="adresse mail">
                  @if ($errors->has('email'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                </div>
              </div>


              <div class="col-md-6">
                <div class="form-group">
                  <label>Adresse</label>
                  <input type="text" class="form-control" name="adr" placeholder="ex: 7 rue norc, brazzaville, Rep du Congo">
                </div>
              </div>


              <div class="col-md-6">
                <div class="form-group">
                  <label>Identifiant</label>
                  <input type="text" class="form-control" name="pseudo" placeholder="ex: Cervely9">
                </div>
                <input type="hidden" class="form-control" name="role" value="client">
              </div>


              <div class="col-md-6">
                <div class="form-group --password" id="show_hide_password">
                  <label>Mot de Passe</label>
                  <div class="input-group">
                    <input type="password" class="form-control" data-toggle="password" name="password" placeholder="saisir votre mot de passe"
                      required="" />
                    <div class="input-group-prepend hide_show">
                      <a href=""><span class="input-group-text tio hidden_outlined"></span></a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group --password" id="show_hide_password">
                  <label>Confirmation de Mot de Passe</label>
                  <div class="input-group">
                    <input type="password" class="form-control" data-toggle="password" name="password_confirmation" placeholder="saisir votre mot de passe"
                      required="" />
                  </div>
                </div>
              </div>
              <div class="col-12">
                <p class="font-s-13 mb-0">
                 En cliquant sur le bouton d'inscription vous acceptez les
                  <a href="#" target="_blank" class="c-orange-red">
                    termes & conditions.
                  </a>
                  de Salisa
                </p>

                <button class="btn w-100 margin-t-3 btn_account bg-lightgreen c-white rounded-8">Inscrivez-vous</button>
              </div>
            </form>
          </div>

        </div>
      </div>

    </div>
  </section>
  <!-- End.form_signup_one -->

  <!-- Start item_brand -->

    <div class="item_footer">
    <div class="container">
      <p>© 2022 <a href="https://salisa.cg" target="_blank">Salisa .</a> Tous droits réservés</p>
    </div>
  </div>
  <!-- End. item_brand -->


  <!-- Back to top with progress indicator-->
  <div class="prgoress_indicator">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
      <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
  </div>

@endsection


  <div class="container">
    <div class="sectionOne" >
      <div class="row">
           <div class="info col-4">
              <div class="img">
                  <img src="{{ URL::asset(Auth::user()->image) }}" alt="" width="100%">
              </div> <br>
              <div class="profil">
                    <h5>Profil</h5>
                    <hr>
                    <aside class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <b><p><em class="icon ni ni-call-fill"></em> {{ Auth::user()->tel }}</p></b>
                        <b><p><em class="icon ni ni-mail-fill"></em> {{ Auth::user()->email }}</p></b>
                        <b><p><em class="icon ni ni-map-pin-fill"></em> {{ Auth::user()->adr }}</p></b>
                        <b><p><em class="icon ni ni-calender-date-fill"></em> {{ Auth::user()->ddn }}</p></b>
                        <b><p><em class="icon ni ni-building-fill"></em> Nationalité: {{ Auth::user()->nationalite }}</p></b>
                        <b><p><em class="icon ni ni-users-fill"></em> Celibataire , sans enfant</p></b>
                        {{-- <p>Permis B</p> --}}
                    </aside>
              </div> <br>
              <div class="competences">
                    <h5>COMPETENCES</h5>
                    <hr>
                    <aside class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      @foreach(\App\Http\Controllers\CompetenceController::listById() as $nts)
                         <p><b>{{ $nts->label_competence }}</b> : {{ $nts->niveau_competence }}</p>
                      @endforeach
                    </aside>
              </div> <br>


              <div class="realisations">
                    <h5>REALISATIONS</h5>
                    <hr>
                    <aside class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      @foreach(\App\Http\Controllers\RealisationController::listById() as $nts)
                         <p><b>{{ $nts->label_realisation }} </b>: {{ $nts->lien_realisation }}</p>
                         <p>{{ $nts->desc_realisation }}</p>
                      @endforeach
                    </aside>
              </div> <br>


              <div class="langues">
                    <h5>LANGUES</h5>
                    <hr>
                    <aside class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      @foreach(\App\Http\Controllers\LangueController::listById() as $nts)
                         <p><b>{{ $nts->label_langue }}</b> : {{ $nts->niveau_langue }}</p>

                      @endforeach
                    </aside>
              </div>

          </div>
          <div class="col-8 detail" style="border:1px solid black;">
            <div class="metier">
              <h2>{{Auth::user()->nom.' '.Auth::user()->prenom}}</h2>
              @foreach(\App\Http\Controllers\ProfilController::listById() as $nts)
               <h6>{{ $nts->metier_profil }}</h6>
              @endforeach

            </div>
            <div class="propos">
              @foreach(\App\Http\Controllers\ProfilController::listById() as $nts)
                <p>{{ $nts->desc_profil }}</p>

              @endforeach
            </div> <br>

            <div class="experience">
                <h4>EXPERIENCES PROFESSIONNELLES</h4>
                <hr>
                <div class="row">

                  @foreach(\App\Http\Controllers\ExperienceController::listById() as $nts)
                    {{-- <div> --}}
                       <div class="col-4">
                        <b> <p class="date">{{ $nts->dateDebut_experience }} - {{ $nts->dateFin_experience }}</p> </b>
                        <p>{{ $nts->ville_experience.' | '. $nts->pays_experience }}</p>
                      </div>
                      <div class="col-8"  style="margin-bottom:2% !important;">
                        <h6>{{ $nts->type_experience }} - {{ $nts->label_experience }}</h6>
                        <p>{{ $nts->contenu_experience }}</p>
                      </div>
                    {{-- </div> --}}
                  @endforeach

                </div>

            </div> <br>

            <div class="formation">
                <h4>DIPLÔMES & FORMATIONS</h4>
                <hr>
                <div class="row">
                    @foreach(\App\Http\Controllers\FormationController::listById() as $nts)

                      <div class="col-4">
                        <p class="date">De {{ $nts->anneeDebut_formation }} à {{ $nts->anneeFin_formation }}</p>
                        <p>{{ $nts->ville_formation.' | '. $nts->pays_formation }}</p>
                      </div>
                      <div class="col-8"  style="margin-bottom:2% !important;">
                        <h6>{{ $nts->label_formation }}</h6>
                        <p>{{ $nts->ecole_formation }}</p>
                      </div>

                    @endforeach
                </div>
            </div> <br>

            <div class="interet">
                    <h5>CENTRES D'interêt</h5>
                    <hr>
                   <aside class="row">
                      @foreach(\App\Http\Controllers\CiController::listById() as $nts)
                         <p style="margin-left:3%;">{{ $nts->label_ci }}</> </p>,
                      @endforeach
                    </aside>
            </div>

          </div>
      </div>

    </div>
  </div>






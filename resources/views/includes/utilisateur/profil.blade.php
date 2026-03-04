<div class="row pcv">
    <div class="col-12">
         <section class="faq_two_inner py-0 mt-0 margin-b-6">
          <div class="container">

            <div class="faq_one_inner py-0 my-0">
              <div class="row justify-content-center">
                <div class="col-lg-12 col-md-12">
                  <!-- block Collapse -->
                  <div class="faq_section faq_demo3 faq_with_icon">
                    <div class="block_faq">
                      <div class="accordion" id="accordionExample2">
                        <div class="card">
                          <div class="card-header active" id="headingFive">
                            <h3 class="mb-0">
                              <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#profile"
                                aria-expanded="true" aria-controls="profile">
                                <i class="tio link"></i>
                                  Profile
                              </button>
                            </h3>
                          </div>

                          <div id="profile" class="collapse show" aria-labelledby="headingFive"
                            data-parent="#accordionExample2">
                            <div class="card-body">
                              <p class="mb-0">
                                @foreach ($data['profil'] as $profil)
                                    {{ $profil->desc_profil }}
                                @endforeach
                              </p>
                                <div class="col-8"  style="margin-top:4%;">
                                  <div class="row">
                                    @if (!$data['profil'])
                                     <a href="#" data-toggle="modal" data-target="#addprofile"  style="margin-right:2%;" class=" margin-b-5 btn btn_sm_primary bg-blue c-white rounded-8"> <i class="tio add_circle_outlined"></i></a>
                                    @endif

                                    <a href="#" style="margin-right:2%;" class=" margin-b-5 btn btn_sm_primary bg-orange c-white rounded-8"><i class="tio pen"></i></a>
                                    <a href="#" class=" margin-b-5 btn btn_sm_primary bg-red c-white rounded-8"> <i class="tio add_to_trash"></i></a>
                                  </div>
                                </div>
                            </div>
                          </div>
                        </div>

                        <div class="card">
                          <div class="card-header" id="headingSix">
                            <h3 class="mb-0">
                              <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#exp"
                                aria-expanded="true" aria-controls="exp">
                                <i class="tio link"></i>
                                  Expériences Professionnelles
                              </button>

                            </h3>
                          </div>

                          <div id="exp" class="collapse" aria-labelledby="headingSix" data-parent="#accordionExample2">
                            <a href="#" data-toggle="modal" data-target="#addexperience"  style="margin-top:2%;" class="text-right margin-b-5 btn btn_sm_primary bg-blue c-white rounded-8"> <i class="tio add_circle_outlined"></i></a>

                            @foreach ($data['exp'] as $exp)
                            <div class="card-body">
                              <p>

                                    <p>Intitulé : {{ $exp->label_experience }}</p>
                                    <p>Poste : {{ $exp->type_experience }}</p>
                                    <p>Du :{{ $exp->dateDebut_experience }} Au : {{ $exp->dateFin_experience }} </p>
                                    <p>Ville :{{ $exp->ville_experience }} | Pays :{{ $exp->pays_experience }} </p>
                                    <p>Description : {{ $exp->contenu_experience }}</p>
                              </p>

                              <div class="col-8"  style="margin-top:4%;">
                                  <div class="row">
                                    <a href="#" style="margin-right:2%;" class=" margin-b-5 btn btn_sm_primary bg-orange c-white rounded-8"><i class="tio pen"></i></a>
                                    <a href="#" class=" margin-b-5 btn btn_sm_primary bg-red c-white rounded-8"> <i class="tio add_to_trash"></i></a>
                                  </div>
                              </div>
                            </div>
                            @endforeach

                          </div>
                        </div>
                        <div class="card">
                          <div class="card-header" id="headingSeven">
                            <h3 class="mb-0">
                              <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#formations"
                                aria-expanded="true" aria-controls="formations">
                                <i class="tio link"></i>
                                Formations
                              </button>
                            </h3>
                          </div>

                          <div id="formations" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionExample2">
                             <a href="#" data-toggle="modal" data-target="#addform"  style="margin-top:2%;" class="text-right margin-b-5 btn btn_sm_primary bg-blue c-white rounded-8"> <i class="tio add_circle_outlined"></i></a>
                            <div class="card-body row">
                              @foreach ($data['form'] as $form)
                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                  <p>

                                        <p>Label : {{ $form->label_formation }}</p>
                                        <p>Ecole : {{ $form->ecole_formation }}</p>
                                        <p>Du :{{ $form->anneeDebut_formation }} Au : {{ $form->anneeFin_formation }} </p>
                                        <p>Ville :{{ $form->ville_formation }} | Pays :{{ $form->pays_formation }} </p>
                                  </p>

                                  <div class="col-8"  style="margin-top:4%;">
                                      <div class="row">
                                        <a href="#" style="margin-right:2%;" class=" margin-b-5 btn btn_sm_primary bg-orange c-white rounded-8"><i class="tio pen"></i></a>
                                        <a href="#" class=" margin-b-5 btn btn_sm_primary bg-red c-white rounded-8"> <i class="tio add_to_trash"></i></a>
                                      </div>
                                  </div>
                                </div>
                              @endforeach

                            </div>
                          </div>
                        </div>

                        <div class="card">
                          <div class="card-header" id="headingSeven">
                            <h3 class="mb-0">
                              <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#competences"
                                aria-expanded="true" aria-controls="competences">
                                <i class="tio link"></i>
                                Comptences
                              </button>
                            </h3>
                          </div>

                          <div id="competences" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionExample2">
                            <div class="card-body">
                              <a href="#" data-toggle="modal" data-target="#addcomp"  style="margin-top:2%;" class="text-right margin-b-5 btn btn_sm_primary bg-blue c-white rounded-8"> <i class="tio add_circle_outlined"></i></a>
                              <div class="card-body row">
                                @foreach ($data['competence'] as $competence)
                                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <p>
                                      <p>Label : {{ $competence->label_competence }}</p>
                                      <p>Niveau : {{ $competence->niveau_competence }}</p>
                                    </p>

                                    <div class=""  style="margin-top:4%;">
                                        <div class="row">
                                          <a href="#" style="margin-right:1%;" class=" margin-b-5 btn btn_sm_primary bg-orange c-white rounded-8"><i class="tio pen"></i></a>
                                          <a href="#" class=" margin-b-5 btn btn_sm_primary bg-red c-white rounded-8"> <i class="tio add_to_trash"></i></a>
                                        </div>
                                    </div>
                                  </div>
                                @endforeach
                              </div>
                          </div>
                        </div>

                        <div class="card">
                          <div class="card-header" id="headingSeven">
                            <h3 class="mb-0">
                              <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#realisations" aria-expanded="true" aria-controls="realisations">
                                <i class="tio link"></i>
                                Réalisations
                              </button>
                            </h3>
                          </div>

                          <div id="realisations" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionExample2">
                            <a href="#" data-toggle="modal" data-target="#addrea"  style="margin-top:2%;" class="text-right margin-b-5 btn btn_sm_primary bg-blue c-white rounded-8"> <i class="tio add_circle_outlined"></i></a>
                            <div class="card-body row">
                              @foreach ($data['realisation'] as $rea)
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                  <p>
                                        <p>Label : {{ $rea->label_realisation }}</p>
                                        <p>Lien : {{ $rea->lien_realisation }}</p>
                                        <p>Description :{{ $rea->desc_realisation }} </p>
                                  </p>

                                  <div class="col-8"  style="margin-top:4%;">
                                      <div class="row">
                                        <a href="#" style="margin-right:1%;" class=" margin-b-5 btn btn_sm_primary bg-orange c-white rounded-8"><i class="tio pen"></i></a>
                                        <a href="#" class=" margin-b-5 btn btn_sm_primary bg-red c-white rounded-8"> <i class="tio add_to_trash"></i></a>
                                      </div>
                                  </div>
                                </div>
                              @endforeach

                            </div>
                          </div>
                        </div>

                        <div class="card">
                          <div class="card-header" id="headingSeven">
                            <h3 class="mb-0">
                              <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#langues" aria-expanded="true" aria-controls="langues">
                                <i class="tio link"></i>
                                Langues
                              </button>
                            </h3>
                          </div>

                          <div id="langues" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionExample2">
                            <a href="#" data-toggle="modal" data-target="#addlangue"  style="margin-top:2%;" class="text-right margin-b-5 btn btn_sm_primary bg-blue c-white rounded-8"> <i class="tio add_circle_outlined"></i></a>
                            <div class="card-body row">
                              @foreach ($data['langue'] as $langue)
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                  <p>
                                        <p>Label : {{ $langue->label_langue }}</p>
                                        <p>Niveau : {{ $langue->niveau_langue }}</p>
                                  </p>

                                  <div class=""  style="margin-top:4%;">
                                      <div class="row">
                                        <a href="#" style="margin-right:1%;" class=" margin-b-5 btn btn_sm_primary bg-orange c-white rounded-8"><i class="tio pen"></i></a>
                                        <a href="#" class=" margin-b-5 btn btn_sm_primary bg-red c-white rounded-8"> <i class="tio add_to_trash"></i></a>
                                      </div>
                                  </div>
                                </div>
                              @endforeach

                            </div>
                          </div>
                        </div>

                        <div class="card">
                          <div class="card-header" id="headingSeven">
                            <h3 class="mb-0">
                              <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#ci"
                                aria-expanded="true" aria-controls="ci">
                                <i class="tio link"></i>
                                Centre D'intérêt
                              </button>
                            </h3>
                          </div>

                          <div id="ci" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionExample2">
                            <a href="#" data-toggle="modal" data-target="#addci"  style="margin-top:2%;" class="text-right margin-b-5 btn btn_sm_primary bg-blue c-white rounded-8"> <i class="tio add_circle_outlined"></i></a>
                            <div class="card-body row">
                              @foreach ($data['ci'] as $ci)
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                  <p>
                                        <p>Label : {{ $ci->label_ci }}</p>
                                  </p>

                                  <div class=""  style="margin-top:4%;">
                                      <div class="row">
                                        <a href="#" style="margin-right:1%;" class=" margin-b-5 btn btn_sm_primary bg-orange c-white rounded-8"><i class="tio pen"></i></a>
                                        <a href="#" class=" margin-b-5 btn btn_sm_primary bg-red c-white rounded-8"> <i class="tio add_to_trash"></i></a>
                                      </div>
                                  </div>
                                </div>
                              @endforeach

                            </div>
                          </div>
                        </div>




                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </section>
    </div>
</div>


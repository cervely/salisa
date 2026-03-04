@extends('layouts.layout')

@section('title')
  Administration
@endsection


@section('contenu')

      <!-- Stat main -->
  <main data-spy="scroll" data-target="#navbar-example2" data-offset="0">
        <section class="pt_banner_inner banner_px_image col-lg-12 col-md-12 col-xs-12 col-sm-12 col-12">
          <div class="parallax_cover">
            <img class="cover-parallax" src="{{ URL::asset('assets/img/inner/banniere.jpg') }}" alt="image">
          </div>
          <div class="container">
            <div class="row">
              <div class="col-md-8 col-lg-6">
                <div class="banner_title_inner">
                  <h1 data-aos="fade-up" data-aos-delay="0">
                    Tableau de Bord
                  </h1>
                  <p data-aos="fade-up" data-aos-delay="100">
                   Bienvenue sur votre espace de gestion
                  </p>
                  <div data-aos="fade-up" data-aos-delay="200">
                    <a href="#" class="btn btn_sm_primary bg-red c-white rounded-8">Deconnexion</a>
                  </div>

                </div>
              </div>

            </div>
          </div>
        </section>

        <div class="row">

          <section class="section__showcase margin-b-6">
            <div class="container">
              <div class="row justify-content-center text-center">
                <div class="col-lg-5">
                  <div class="title_sections_inner margin-b-5">
                    <h2></h2>
                  </div>
                </div>
              </div>
              <div class="row nts_section">

                <div class="col-lg-4 col-md-4 col-xs-12 col-sm-12">
                  <div class="profile">
                      <div class="images">
                        <img src="{{ URL::asset(Auth::user()->image) }}" width="50%" class="img-circle" alt="">
                      </div>
                      <div class="detail">
                        <h2>{{ Auth::user()->nom.' '.Auth::user()->prenom }}</h2>
                        @forelse ($data['profil'] as $profil)
                            <h4>{{ $profil->metier_profil }}</h4>
                        @empty
                          <h4> Aucune Proffession n'a été definie</h4>
                        @endforelse
                        <a href=""  class="btn btn_sm_primary bg-green c-white rounded-8">Télécharger le CV</a>
                      </div>
                  </div>
                </div>

                <div class="col-lg-8 col-md-8 col-xs-12 col-sm-12 block__tab">
                  <ul class="nav nav-pills" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                      <a class="nav-link active" id="pills-budget-tab" data-toggle="pill" href="#pcv" role="tab"
                        aria-controls="pcv" aria-selected="true">
                        <div class="icon c-blue">
                          <i class="tio neutral_face"></i>
                        </div>
                        <h3>Profil CV</h3>
                        <div class="prog"></div>
                      </a>
                    </li>

                    <li class="nav-item" role="presentation">
                      <a class="nav-link" id="pills-view-tab" data-toggle="pill" href="#cv" role="tab"
                        aria-controls="cv" aria-selected="false">
                        <div class="icon">
                         <i class="tio file" ></i>
                        </div>
                        <h3>CV</h3>
                        <div class="prog"></div>
                      </a>
                    </li>

                    <li class="nav-item" role="presentation">
                      <a class="nav-link" id="pills-integ-tab" data-toggle="pill" href="#modele" role="tab"
                        aria-controls="modele" aria-selected="false">
                        <div class="icon">
                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="18" viewBox="0 0 16 18">
                            <g id="Group_6273" data-name="Group 6273" transform="translate(-4 -3)">
                              <path id="Rectangle" d="M6,3H18l2,3.5H4Z" fill="#0b2238" fill-rule="evenodd" opacity="0.3" />
                              <path id="Combined-Shape"
                                d="M6,5H18a2,2,0,0,1,2,2V19a2,2,0,0,1-2,2H6a2,2,0,0,1-2-2V7A2,2,0,0,1,6,5ZM9,9a1,1,0,0,0,0,2h6a1,1,0,0,0,0-2Z"
                                fill="#0b2238" fill-rule="evenodd" />
                            </g>
                          </svg>
                        </div>
                        <h3>Modèles Disponible</h3>
                        <div class="prog"></div>
                      </a>
                    </li>

                    <li class="nav-item" role="presentation">
                      <a class="nav-link" id="pills-create-tab" data-toggle="pill" href="#pills-create" role="tab"
                        aria-controls="pills-create" aria-selected="false">
                        <div class="icon">
                         <i class="tio settings"></i>
                        </div>
                        <h3>Informations Personnels</h3>
                        <div class="prog"></div>
                      </a>
                    </li>


                  </ul>



                  <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12 tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pcv" role="tabpanel"
                      aria-labelledby="pills-budget-tab">
                      <div class="ss_software">
                          @include('includes.utilisateur.profil')
                      </div>
                    </div>

                    <div class="tab-pane fade" id="cv" role="tabpanel" aria-labelledby="pills-view-tab">
                      <div class="ss_software">
                          @include('includes.utilisateur.cv')
                      </div>
                    </div>


                    <div class="tab-pane fade" id="pills-create" role="tabpanel" aria-labelledby="pills-create-tab">
                      <div class="ss_software">
                        @include('includes.utilisateur.information')
                      </div>
                    </div>

                    <div class="tab-pane fade" id="modele" role="tabpanel" aria-labelledby="pills-integ-tab">
                      <div class="ss_software">
                        @include('includes.utilisateur.modele')
                      </div>
                    </div>
                  </div>

                </div>

              </div>


            </div>
          </section>

        </div>


  </main>




@include('modals.addprofile')
@include('modals.addexperience')
@include('modals.addform')
@include('modals.addcomp')
@include('modals.addrea')
@include('modals.addlangue')
@include('modals.addci')


@endsection

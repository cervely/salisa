@extends('layouts/layout')

@section('title')
    Information detaillé
@endsection




@section('contenu')

 @foreach($list as $liste)

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Fiche Complete d'information</h3>
                                            <div class="nk-block-des text-soft">
                                                {{-- <p>You have total 2,595 users.</p> --}}
                                            </div>
                                        </div><!-- .nk-block-head-content -->
                                        <div class="nk-block-head-content">
                                            <div class="toggle-wrap nk-block-tools-toggle">
                                                <a href="#" class="btn btn-icon btn-trigger toggle-expand mr-n1" data-target="pageMenu"><em class="icon ni ni-menu-alt-r"></em></a>
                                                <div class="toggle-expand-content" data-content="pageMenu">
                                                    <ul class="nk-block-tools g-3">
                                                        {{-- <li><a href="#" class="btn btn-white btn-outline-light"><em class="icon ni ni-download-cloud"></em><span>Export</span></a></li> --}}
                                                        <li class="nk-block-tools-opt">
                                                            <div class="drodown">
                                                                <a href="{{ URL::previous() }}" class="btn btn-icon btn-primary"><em class="icon ni ni-arrow-left-round"></em></a>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- .toggle-wrap -->
                                        </div><!-- .nk-block-head-content -->
                                    </div><!-- .nk-block-between -->
                                </div><!-- .nk-block-head -->
                                <div class="nk-block nk-block-lg">
                                         <div class="nk-block-head">
                                            <div class="nk-block-head-content">
                                                {{-- <h4 class="nk-block-title">Data Table with Export</h4> --}}
                                                <div class="nk-block-des">
                                                    {{-- <p>To intialize datatable with export buttons, use <code class="code-class">.datatable-init-export</code> with <code>table</code> element. <br> <strong class="text-dark">Please Note</strong> By default export libraries is not added globally, so please include <code class="code-class">"js/libs/datatable-btns.js"</code> into your page to active export buttons.</p> --}}
                                                </div>
                                            </div>
                                        </div>


                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <div class="nk-block">
                                                    <div class="nk-data data-list">
                                                        <div class="data-head">
                                                            <h6 class="overline-title">Information du venant</h6>
                                                        </div>



                                                        <div class="data-item" data-toggle="modal" data-target="#profile-edit">
                                                             <div class="data-col">
                                                                <span class="data-label">Pièce</span>
                                                                <span class="data-value">
                                                                    <img src="{{URL::asset($liste->img_migrant)}}"
                                                                     width="50%">
                                                                </span>
                                                            </div>
                                                        </div>



                                                        <div class="data-item" data-toggle="modal" data-target="#profile-edit">

                                                            <div class="data-col">
                                                                <span class="data-label">Nom & Prenom</span>
                                                                <span class="data-value">
                                                                    {{$liste->nom_migrant .' '. $liste->prenom_migrant}}</span>
                                                            </div>

                                                        </div>
                                                        <div class="data-item" data-toggle="modal" data-target="#profile-edit">
                                                            <div class="data-col">
                                                                <span class="data-label">N° de dossier</span>
                                                                <span class="data-value">{{$liste->numDossier}}</span>
                                                            </div>

                                                        </div><!-- data-item -->


                                                        <div class="data-item" data-toggle="modal" data-target="#profile-edit">
                                                            <div class="data-col">
                                                                <span class="data-label">Telephone</span>
                                                                <span class="data-value">{{$liste->tel_migrant}}</span>
                                                            </div>
                                                        </div><!-- data-item -->

                                                        <div class="data-item" data-toggle="modal" data-target="#profile-edit">
                                                          <div class="data-col">
                                                                <span class="data-label">N° Pièce</span>
                                                                <span class="data-value">{{$liste->passNum_migrant}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Adresse</span>
                                                                <span class="data-value">{{$liste->adr_migrant}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Nationalité</span>
                                                                <span class="data-value">{{$liste->nationalite_migrant}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Pays & Ville d'habitation</span>
                                                                <span class="data-value">{{$liste->paysHabitation_migrant.' | '. $liste->villeHabitation_migrant}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Pays & Ville d'Arrivée</span>
                                                                <span class="data-value">{{$liste->paysArriver_migrant.' | '. $liste->villeArriver_migrant}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Date Arrivée & Retour </span>
                                                                <span class="data-value">{{$liste->dateArriver_migrant.' | '. $liste->dateRetour_migrant}}</span>
                                                            </div>
                                                        </div>


                                                    </div><!-- data-list -->
                                                    <div class="nk-data data-list">
                                                        <div class="data-head">
                                                            <h6 class="overline-title">Information de l'hébergeur</h6>
                                                        </div>



                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Pièce</span>
                                                                <span class="data-value"><img src="{{URL::asset($liste->Idnt_Hebergeur->img_idnt)}}" width="50%"></span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Visa</span>
                                                                <span class="data-value"><img src="{{URL::asset($liste->Idnt_Hebergeur->visa_idnt)}}" width="50%"></span>
                                                            </div>
                                                        </div>


                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Nom(s) & Prénom(s)</span>
                                                                <span class="data-value">{{$liste->Idnt_Hebergeur->nom_idnt .' '. $liste->Idnt_Hebergeur->prenom_idnt}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Téléphone</span>
                                                                <span class="data-value">{{$liste->Idnt_Hebergeur->tel_idnt}}</span>
                                                            </div>

                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Numeréro Pièce</span>
                                                                <span class="data-value">{{$liste->Idnt_Hebergeur->passNum_idnt}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Adresse</span>
                                                                <span class="data-value">{{$liste->Idnt_Hebergeur->adr_idnt}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Nationalité</span>
                                                                <span class="data-value">{{$liste->Idnt_Hebergeur->nationalite_idnt}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Pays & Ville d'habitation</span>
                                                                <span class="data-value">
                                                                    {{$liste->Idnt_Hebergeur->payshabitation_idnt.' | '.$liste->Idnt_Hebergeur->villehabitation_idnt}}</span>
                                                            </div>
                                                        </div>
                                                    </div><!-- data-list -->

                                                     <div class="nk-data data-list">
                                                        <div class="data-head">
                                                            <h6 class="overline-title">Information de l'enqueteur</h6>
                                                        </div>



                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Nom & Prenom </span>
                                                                <span class="data-value">{{$liste->nomEnqueteur}}</span>
                                                            </div>

                                                        </div>



                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Adresse</span>
                                                                <span class="data-value">{{$liste->numEnqueteur}}</span>
                                                            </div>
                                                        </div>

                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Arrondissement </span>
                                                                <span class="data-value">{{$liste->arr_migrant}}</span>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>
                                            </div>
                                        </div><!-- .card-preview -->
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
@endforeach
                <!-- content @e -->
                <!-- footer @s -->
                @include('includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->



@endsection







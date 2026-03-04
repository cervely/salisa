@extends('admin.layouts.layout')



@if ($contenu == 'profil')
@section('title')
  Profile
@endsection

@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Liste des Profils</h3>
                                            <div class="nk-block-des text-soft">
                                                {{-- <p>You have total 2,595 users.</p> --}}
                                            </div>
                                        </div><!-- .nk-block-head-content -->
                                        <div class="nk-block-head-content">
                                            <div class="toggle-wrap nk-block-tools-toggle">
                                                <div class="toggle-expand-content" data-content="pageMenu">
                                                    <ul class="nk-block-tools g-3">
                                                        {{-- <li><a href="#" class="btn btn-white btn-outline-light"><em class="icon ni ni-download-cloud"></em><span>Export</span></a></li> --}}
                                                        <li class="nk-block-tools-opt">
                                                            {{-- <div class="drodown">
                                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addprofile"><em class="icon ni ni-plus"></em></a>
                                                            </div> --}}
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
                                        @forelse($list as $liste)

                                            <div class="row g-gs">
                                                <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                                    <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="project">
                                                                    <div class="project-head">
                                                                        <a href="#" class="project-title">
                                                                            <div class="project-info">
                                                                                <h6 class="title">{{ $liste->label_profil }}</h6>
                                                                                <span class="sub-text">{{ $liste->metier_profil }}</span>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="project-details">
                                                                        <p>{{ $liste->desc_profil }}</p>
                                                                    </div>

                                                                    <a href="{{ route('getUpdate',['profil',$liste->id_profil]) }}" class="btn btn-md btn-secondary"><em class="icon ni ni-edit"></em></a>
                                                                    <a href="{{ route('getsup',['profil',$liste->id_profil]) }}" class="btn btn-md btn-danger"><em class="icon ni ni-trash"></em></a>

                                                                </div>
                                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                        <div class="drodown">
                                            <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addprofile"><em class="icon ni ni-plus"></em></a>
                                        </div>
                                        <p> Aucune donnée n'a été enregistré</p>

                                        @endforelse
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('admin.modals.addprofile')
@endsection


@elseif ($contenu == 'experience')
@section('title')
  Experience
@endsection

@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Experiences</h3>
                                            <div class="nk-block-des text-soft">
                                                {{-- <p>You have total 2,595 users.</p> --}}
                                            </div>
                                        </div><!-- .nk-block-head-content -->
                                        <div class="nk-block-head-content">
                                            <div class="toggle-wrap nk-block-tools-toggle">
                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addexperience"><em class="icon ni ni-plus"></em></a>
                                                <div class="toggle-expand-content" data-content="pageMenu">
                                                    <ul class="nk-block-tools g-3">
                                                        {{-- <li><a href="#" class="btn btn-white btn-outline-light"><em class="icon ni ni-download-cloud"></em><span>Export</span></a></li> --}}
                                                        <li class="nk-block-tools-opt">
                                                            <div class="drodown">
                                                                {{-- <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addexperience"><em class="icon ni ni-plus"></em></a> --}}
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- .toggle-wrap -->
                                        </div><!-- .nk-block-head-content -->
                                    </div><!-- .nk-block-between -->
                                </div><!-- .nk-block-head -->
                                <div class="nk-block nk-block-lg">
                                        <div class="row g-gs">
                                            @forelse($list as $liste)

                                                <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6 col-xl-6">
                                                    <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="project">
                                                                    <div class="project-head">
                                                                        <a href="#" class="project-title">
                                                                            <div class="project-info">
                                                                                <h6 class="title">{{ $liste->label_experience }}</h6>
                                                                            </div>
                                                                        </a>

                                                                    </div>
                                                                    <div class="project-details">
                                                                        <p>Intitulé :{{ $liste->type_experience }}</p>
                                                                        <p>Du :{{ date("d-m-Y", strtotime($liste->dateDebut_experience))  }}  Au : {{  date("d-m-Y", strtotime($liste->dateFin_experience)) }} </p>
                                                                        <p>Ville :{{ $liste->ville_experience }} | Pays :{{ $liste->pays_experience }} </p>
                                                                        <p>Description : {{ $liste->contenu_experience }}</p>
                                                                    </div>

                                                                </div>
                                                                <a href="{{ route('getUpdate',['experience',$liste->id_experience]) }}" class="btn btn-md btn-secondary"><em class="icon ni ni-edit"></em></a>
                                                                <a href="{{ route('getsup',['experience',$liste->id_experience]) }}" class="btn btn-md btn-danger"><em class="icon ni ni-trash"></em></a>
                                                            </div>
                                                    </div>
                                                </div>
                                            @empty
                                            <p> Aucune donnée n'a été enregistré</p>
                                            @endforelse
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('admin.modals.addexperience')
@endsection


@elseif ($contenu == 'formation')
@section('title')
  Formation
@endsection

@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Formations</h3>
                                            <div class="nk-block-des text-soft">
                                                {{-- <p>You have total 2,595 users.</p> --}}
                                            </div>
                                        </div><!-- .nk-block-head-content -->
                                        <div class="nk-block-head-content">
                                            <div class="toggle-wrap nk-block-tools-toggle">
                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addform"><em class="icon ni ni-plus"></em></a>
                                                <div class="toggle-expand-content" data-content="pageMenu">
                                                    <ul class="nk-block-tools g-3">
                                                        {{-- <li><a href="#" class="btn btn-white btn-outline-light"><em class="icon ni ni-download-cloud"></em><span>Export</span></a></li> --}}
                                                        <li class="nk-block-tools-opt">
                                                            <div class="drodown">
                                                                {{-- <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addexperience"><em class="icon ni ni-plus"></em></a> --}}
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- .toggle-wrap -->
                                        </div><!-- .nk-block-head-content -->
                                    </div><!-- .nk-block-between -->
                                </div><!-- .nk-block-head -->
                                <div class="nk-block nk-block-lg">
                                        <div class="row g-gs">
                                            @forelse($list as $liste)

                                                <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6 col-xl-6">
                                                    <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="project">
                                                                    <div class="project-head">
                                                                        <a href="#" class="project-title">
                                                                            <div class="project-info">
                                                                                <h6 class="title">{{ $liste->label_formation }}</h6>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="project-details">
                                                                        <p>Ecole :{{ $liste->ecole_formation }}</p>
                                                                        <p>Du :{{date("d-m-Y", strtotime($liste->anneeDebut_formation)) }} Au : {{ date("d-m-Y", strtotime($liste->anneeFin_formation)) }} </p>
                                                                        <p>Ville :{{ $liste->ville_formation }} | Pays :{{ $liste->pays_formation }} </p>
                                                                    </div>
                                                                </div>
                                                                <a href="{{ route('getUpdate',['formation',$liste->id_formation]) }}" class="btn btn-md btn-secondary"><em class="icon ni ni-edit"></em></a>
                                                                <a href="{{ route('getsup',['formation',$liste->id_formation]) }}" class="btn btn-md btn-danger"><em class="icon ni ni-trash"></em></a>
                                                            </div>
                                                    </div>
                                                </div>
                                            @empty
                                            <p> Aucune donnée n'a été enregistré</p>
                                            @endforelse
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('admin.modals.addform')
@endsection


@elseif ($contenu == 'competence')
@section('title')
  Competences
@endsection

@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Competences</h3>
                                            <div class="nk-block-des text-soft">
                                                {{-- <p>You have total 2,595 users.</p> --}}
                                            </div>
                                        </div><!-- .nk-block-head-content -->
                                        <div class="nk-block-head-content">
                                            <div class="toggle-wrap nk-block-tools-toggle">
                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addcomp"><em class="icon ni ni-plus"></em></a>
                                                <div class="toggle-expand-content" data-content="pageMenu">
                                                    <ul class="nk-block-tools g-3">
                                                        {{-- <li><a href="#" class="btn btn-white btn-outline-light"><em class="icon ni ni-download-cloud"></em><span>Export</span></a></li> --}}
                                                        <li class="nk-block-tools-opt">
                                                            <div class="drodown">
                                                                {{-- <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addexperience"><em class="icon ni ni-plus"></em></a> --}}
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- .toggle-wrap -->
                                        </div><!-- .nk-block-head-content -->
                                    </div><!-- .nk-block-between -->
                                </div><!-- .nk-block-head -->
                                <div class="nk-block nk-block-lg">
                                        <div class="row g-gs">
                                            @forelse($list as $liste)

                                                <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6 col-xl-6">
                                                    <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="project">
                                                                    <div class="project-head">
                                                                        <a href="#" class="project-title">
                                                                            <div class="project-info">
                                                                                <h6 class="title">{{ $liste->label_competence }}</h6>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="project-details">
                                                                        <p>Niveau : {{ $liste->niveau_competence }}</p>
                                                                    </div>
                                                                </div>
                                                                <a href="{{ route('getUpdate',['competence',$liste->id_competence]) }}" class="btn btn-md btn-secondary"><em class="icon ni ni-edit"></em></a>
                                                                <a href="{{ route('getsup',['competence',$liste->id_competence]) }}" class="btn btn-md btn-danger"><em class="icon ni ni-trash"></em></a>
                                                            </div>
                                                    </div>
                                                </div>
                                            @empty
                                            <p> Aucune donnée n'a été enregistré</p>
                                            @endforelse
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('admin.modals.addcomp')
@endsection


@elseif ($contenu == 'realisation')
@section('title')
  Réalisation
@endsection

@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Réalisations</h3>
                                            <div class="nk-block-des text-soft">
                                                {{-- <p>You have total 2,595 users.</p> --}}
                                            </div>
                                        </div><!-- .nk-block-head-content -->
                                        <div class="nk-block-head-content">
                                            <div class="toggle-wrap nk-block-tools-toggle">
                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addrea"><em class="icon ni ni-plus"></em></a>
                                                <div class="toggle-expand-content" data-content="pageMenu">
                                                    <ul class="nk-block-tools g-3">
                                                        {{-- <li><a href="#" class="btn btn-white btn-outline-light"><em class="icon ni ni-download-cloud"></em><span>Export</span></a></li> --}}
                                                        <li class="nk-block-tools-opt">
                                                            <div class="drodown">
                                                                {{-- <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addexperience"><em class="icon ni ni-plus"></em></a> --}}
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- .toggle-wrap -->
                                        </div><!-- .nk-block-head-content -->
                                    </div><!-- .nk-block-between -->
                                </div><!-- .nk-block-head -->
                                <div class="nk-block nk-block-lg">
                                        <div class="row g-gs">
                                            @forelse($list as $liste)

                                                <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6 col-xl-6">
                                                    <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="project">
                                                                    <div class="project-head">
                                                                        <a href="#" class="project-title">
                                                                            <div class="project-info">
                                                                                <h6 class="title">{{ $liste->label_realisation }}</h6>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="project-details">
                                                                        <p>Lien : {{ $liste->lien_realisation }}</p>
                                                                        <p>Description :{{ $liste->desc_realisation }} </p>
                                                                    </div>
                                                                </div>
                                                                <a href="{{ route('getUpdate',['realisation',$liste->id_realisation]) }}" class="btn btn-md btn-secondary"><em class="icon ni ni-edit"></em></a>
                                                                <a href="{{ route('getsup',['realisation',$liste->id_realisation]) }}" class="btn btn-md btn-danger"><em class="icon ni ni-trash"></em></a>
                                                            </div>
                                                    </div>
                                                </div>
                                            @empty
                                            <p> Aucune donnée n'a été enregistré</p>
                                            @endforelse
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('admin.modals.addrea')
@endsection



@elseif ($contenu == 'langue')
@section('title')
  Langue
@endsection

@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Langues</h3>
                                            <div class="nk-block-des text-soft">
                                                {{-- <p>You have total 2,595 users.</p> --}}
                                            </div>
                                        </div><!-- .nk-block-head-content -->
                                        <div class="nk-block-head-content">
                                            <div class="toggle-wrap nk-block-tools-toggle">
                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#langues"><em class="icon ni ni-plus"></em></a>
                                                <div class="toggle-expand-content" data-content="pageMenu">
                                                    <ul class="nk-block-tools g-3">
                                                        {{-- <li><a href="#" class="btn btn-white btn-outline-light"><em class="icon ni ni-download-cloud"></em><span>Export</span></a></li> --}}
                                                        <li class="nk-block-tools-opt">
                                                            <div class="drodown">
                                                                {{-- <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addexperience"><em class="icon ni ni-plus"></em></a> --}}
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- .toggle-wrap -->
                                        </div><!-- .nk-block-head-content -->
                                    </div><!-- .nk-block-between -->
                                </div><!-- .nk-block-head -->
                                <div class="nk-block nk-block-lg">
                                        <div class="row g-gs">
                                            @forelse($list as $liste)

                                                <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6 col-xl-6">
                                                    <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="project">
                                                                    <div class="project-head">
                                                                        <a href="#" class="project-title">
                                                                            <div class="project-info">
                                                                                <h6 class="title">{{ $liste->label_langue }}</h6>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="project-details">
                                                                         <p>Niveau : {{ $liste->niveau_langue }}</p>
                                                                    </div>
                                                                </div>
                                                                <a href="{{ route('getUpdate',['langue',$liste->id_langue]) }}" class="btn btn-md btn-secondary"><em class="icon ni ni-edit"></em></a>
                                                                <a href="{{ route('getsup',['langue',$liste->id_langue]) }}" class="btn btn-md btn-danger"><em class="icon ni ni-trash"></em></a>
                                                            </div>
                                                    </div>
                                                </div>
                                            @empty
                                            <p> Aucune donnée n'a été enregistré</p>
                                            @endforelse
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('admin.modals.addlangue')
@endsection



@elseif ($contenu == 'ci')
@section('title')
  Centre d'interêt
@endsection

@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block-head nk-block-head-sm">
                                    <div class="nk-block-between">
                                        <div class="nk-block-head-content">
                                            <h3 class="nk-block-title page-title">Centre d'interêt</h3>
                                            <div class="nk-block-des text-soft">
                                                {{-- <p>You have total 2,595 users.</p> --}}
                                            </div>
                                        </div><!-- .nk-block-head-content -->
                                        <div class="nk-block-head-content">
                                            <div class="toggle-wrap nk-block-tools-toggle">
                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addci"><em class="icon ni ni-plus"></em></a>
                                                <div class="toggle-expand-content" data-content="pageMenu">
                                                    <ul class="nk-block-tools g-3">
                                                        {{-- <li><a href="#" class="btn btn-white btn-outline-light"><em class="icon ni ni-download-cloud"></em><span>Export</span></a></li> --}}
                                                        <li class="nk-block-tools-opt">
                                                            <div class="drodown">
                                                                {{-- <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#addexperience"><em class="icon ni ni-plus"></em></a> --}}
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- .toggle-wrap -->
                                        </div><!-- .nk-block-head-content -->
                                    </div><!-- .nk-block-between -->
                                </div><!-- .nk-block-head -->
                                <div class="nk-block nk-block-lg">
                                        <div class="row g-gs">
                                            @forelse($list as $liste)

                                                <div class="col-xs-12 col-sm-12 col-lg-6 col-md-6 col-xl-6">
                                                    <div class="card card-bordered h-100">
                                                            <div class="card-inner">
                                                                <div class="project">
                                                                    <div class="project-head">
                                                                        <a href="#" class="project-title">
                                                                            <div class="project-info">
                                                                                <h6 class="title">{{ $liste->label_ci }}</h6>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                    {{-- <div class="project-details">
                                                                         <p>Niveau : {{ $liste->niveau_langue }}</p>
                                                                    </div> --}}
                                                                </div>
                                                                <a href="{{ route('getUpdate',['ci',$liste->id_ci]) }}" class="btn btn-md btn-secondary"><em class="icon ni ni-edit"></em></a>
                                                                <a href="{{ route('getsup',['ci',$liste->id_ci]) }}" class="btn btn-md btn-danger"><em class="icon ni ni-trash"></em></a>
                                                            </div>
                                                    </div>
                                                </div>
                                            @empty
                                            <p> Aucune donnée n'a été enregistré</p>
                                            @endforelse
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('admin.modals.addci')
    {{-- @include('admin.modals.editci') --}}
@endsection










@endif

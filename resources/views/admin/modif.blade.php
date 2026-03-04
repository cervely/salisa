@extends('layouts.layout')



@if ($contenu == 'user')
@section('title')
  Utilisateur
@endsection



@section('contenu')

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
                                            <h3 class="nk-block-title page-title">Liste des Utilisateurs</h3>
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
                                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#utilisateur"><em class="icon ni ni-plus"></em></a>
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
                                                <table class="datatable-init-export nowrap table" data-export-title="Export">
                                                    <thead>
                                                        <tr>
                                                            <th>Image</th>
                                                            <th>Nom(s) & Prénom(s)</th>
                                                            <th>Email</th>
                                                            <th>Téléphone</th>
                                                            <th>Adresse</th>
                                                            <th>Rôle</th>
                                                            <th>Option</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                      @forelse($list as $liste)
                                                        <tr>
                                                            <td><img src="{{URL::asset('$liste->img')}}" alt=""></td>
                                                            <td>{{$liste->nom .' '.$liste->nom}}</td>
                                                            <td>{{$liste->email}}</td>
                                                            <td>{{$liste->tel}}</td>
                                                            <td>{{$liste->adr}}</td>
                                                            <td>{{$liste->role}}</td>

                                                            <td>
                                                                <a href="" class="edit"><em class="ti ti-edit"></em></a> |
                                                                <a href="{{route('del',['user',$liste->id])}}" ><em class="ti ti-trash"></em></a>

                                                            </td>
                                                        </tr>
                                                      @empty
                                                            <tr>
                                                                <td>Aucune information n'a été enregistrer</td>
                                                            </tr>
                                                      @endforelse




                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!-- .card-preview -->
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('modals.utilisateur')

@endsection


@elseif ($contenu == 'migrant')
@section('title')
  Migration
@endsection



@section('contenu')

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
                                            <h3 class="nk-block-title page-title">Liste des Identités de Venant</h3>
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
                                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#migrant"><em class="icon ni ni-plus"></em></a>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- .toggle-wrap -->
                                        </div><!-- .nk-block-head-content -->
                                    </div><!-- .nk-block-between -->
                                </div><!-- .nk-block-head -->
                                <div class="nk-block nk-block-lg">
                                           <form action="{{route('toUpdate',['migrant'])}}" class="form-validate" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-gs">

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                   <div class="custom-file">
                                                        <input type="file" class="custom-file-input" name="img" id="customFile" value="{{URL::asset($liste->img_migrant)}}">
                                                        <label class="custom-file-label" for="customFile">Choisir une image</label>
                                                    </div>
                                                </div>
                                            </div>

                                             <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="id_idnt">Numéro Dossier</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="dossier">
                                                    </div>

                                                </div>
                                            </div>



                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="nom">Nom(s)</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="nom">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                 <div class="form-group">
                                                    <label class="form-label" for="prenom">Prenom(s)</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="prenom">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="tel">Téléphone</label>
                                                    <div class="form-control-wrap">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                {{-- <span class="input-group-text" id="fv-phone">+242</span> --}}
                                                            </div>
                                                            <input type="text" class="form-control" name="tel">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                              <div class="col-md-6">
                                                 <div class="form-group">
                                                    <label class="form-label" for="passNum">Numéros de Passeport</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control"  name="passNum">
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="adr">Adresse</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="adr">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="nationalite">Nationalité</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="nationalite">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="">Ville d'Habitation</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="VHabit">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="nationalite">Pays d'Habitation</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="PHabit">
                                                    </div>
                                                </div>
                                            </div>

                                              <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="VilleArriver">Ville d'Arriver</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="VilleArriver">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="PaysArriver">Pays d'Arriver</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="PaysArriver">
                                                    </div>
                                                </div>
                                            </div>

                                              <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="dateA">Date d'Arriver</label>
                                                    <div class="form-control-wrap">
                                                        <input type="date" class="form-control" id="fv-full-name" name="dateA">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="dateR">Date de Retour</label>
                                                    <div class="form-control-wrap">
                                                        <input type="date" class="form-control" id="fv-full-name" name="dateR">
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="nomEnqueteur">Nom de l'enqueteur</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" name="nomEnqueteur">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="numEnqueteur">Numéro de l'enqueteur</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" name="numEnqueteur">
                                                    </div>
                                                </div>
                                            </div>

                                             <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="arr_migrant">Arrondissement</label>
                                                    <div class="form-control-wrap">
                                                        <select class="form-select"  name="arr_migrant">
                                                           <option value="Makelekele">Makelekele</option>
                                                           <option value="Bacongo">Bacongo</option>
                                                           <option value="Poto-poto">Poto-poto</option>
                                                           <option value="Moungali">Moungali</option>
                                                           <option value="Ouenze">Ouenze</option>
                                                           <option value="Talangaï">Talangaï</option>
                                                           <option value="Mfilou">Mfilou</option>
                                                           <option value="Madibou">Madibou</option>
                                                           <option value="Djiri">Djiri</option>
                                                        </select>

                                                    </div>
                                                </div>
                                            </div>



                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="id_idnt">Nom de l'Hébergeur</label>
                                                    <div class="form-control-wrap">
                                                        <select class="form-select"  name="id_idnt">
                                                           @forelse(\App\Http\Controllers\IdntController::list() as $eq)
                                                            <option {{ (old('id_idnt') == $eq->id_idnt) ? 'selected' : '' }} value="{{ $eq->id_idnt }}">
                                                                {{ $eq->nom_idnt .' '. $eq->prenom_idnt }}
                                                                </option>
                                                            @empty
                                                                    Aucune information n'a été enregistré
                                                            @endforelse
                                                        </select>

                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-lg btn-primary">Enregistrer les informations</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                        <div class="card card-preview">
                                            <div class="card-inner">
                                                <table class="datatable-init-export nowrap table responsive" data-export-title="Export">
                                                    <thead>
                                                        <tr>
                                                            <th>Image</th>
                                                            <th>Num Dossier</th>
                                                            <th>Nom(s) & Prénom(s)</th>
                                                            <th>Téléphone</th>
                                                            {{-- <th>Numéro de Passeport</th> --}}
                                                            <th>Pays & Ville d'Arriver</th>
                                                            <th>Date Arriver & Retour</th>
                                                            {{-- <th>Par</th> --}}
                                                            <th>Option</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                      @forelse($list as $liste)
                                                        <tr>
                                                            <td><img src="" width="50%"></td>
                                                            <td>{{$liste->numDossier}}</td>
                                                            <td>{{$liste->nom_migrant .' '. $liste->prenom_migrant}}</td>
                                                            <td>{{$liste->tel_migrant}}</td>
                                                            {{-- <td>{{$liste->passNum_migrant}}</td> --}}
                                                            <td>{{$liste->villeArriver_migrant .' - '. $liste->paysArriver_migrant}}</td>
                                                            <td>{{$liste->dateArriver_migrant .' - '. $liste->dateRetour_migrant}}</td>
                                                            {{-- <td>{{$liste->User->nom.' '.$liste->User->prenom }}</td> --}}


                                                            <td>
                                                               <a href="{{route('getByid',['migrant',$liste->id_migrant])}}"><em class="icon ni ni-eye-fill"></em></a> |
                                                                <a href="{{route('getModify',['migrant',$liste->id_migrant])}}" class="edit"><em class="icon ni ni-edit"></em></a> |
                                                                <a href="{{route('del',['migrant',$liste->id_migrant])}}" ><em class="icon ni ni-trash-empty"></em></a>

                                                            </td>
                                                        </tr>
                                                      @empty
                                                            <tr>
                                                                <td>Aucune information n'a été enregistrer</td>
                                                            </tr>
                                                      @endforelse




                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!-- .card-preview -->
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('modals.migrant')

@endsection




@elseif ($contenu == 'certificat')
@section('title')
  Certificat
@endsection



@section('contenu')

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
                                            <h3 class="nk-block-title page-title">Liste des Certificats</h3>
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
                                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#certificat"><em class="icon ni ni-plus"></em></a>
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
                                                <table class="datatable-init-export nowrap table responsive" data-export-title="Export">
                                                    <thead>
                                                        <tr>
                                                            <th>Image</th>
                                                            <th>Nom(s) & Prénom(s)</th>
                                                            <th>Par</th>
                                                            <th>Option</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                      @forelse($list as $liste)
                                                        <tr>
                                                          <td>
                                                            <div class="user-avatar">
                                                              <span><img src="{{URL::asset($liste->img_certificat)}}"" alt=""></span>
                                                            </div>
                                                          </td>


                                                          <td>
                                                            {{$liste->Migrant->nom_migrant .' '. $liste->Migrant->prenom_migrant}}
                                                          </td>

                                                          <td>Ntsiete Cervely</td>


                                                          <td>
                                                                <a href="" class="edit"><i class="fa fa-edit"></i></a> |
                                                                <a href="{{route('del',['certificat',$liste->id_certificat])}}" ><i class="fa fa-trash-o"></i></a>

                                                            </td>
                                                        </tr>
                                                      @empty
                                                            <tr>
                                                                <td>Aucune information n'a été enregistrer</td>
                                                            </tr>
                                                      @endforelse




                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!-- .card-preview -->
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('modals.certificat')
@endsection


@elseif ($contenu == 'idnt')
@section('title')
  identité Hebergeur
@endsection



@section('contenu')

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
                                            <h3 class="nk-block-title page-title">Liste des Identités de l'Hébergeur</h3>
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
                                                                <a href="#" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#hebergement"><em class="icon ni ni-plus"></em></a>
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
                                                <table class="datatable-init-export nowrap table responsive" data-export-title="Export">
                                                    <thead>
                                                        <tr>
                                                            <th>Image</th>
                                                            <th>Visa</th>
                                                            <th>Nom(s) & Prénom(s)</th>
                                                            <th>Téléphone</th>
                                                            <th>Email</th>
                                                            <th>Numéro de Passeport</th>
                                                            <th>Adresse</th>
                                                            <th>Nationalité</th>
                                                            <th>Pays & Ville D'habitation</th>
                                                            <th>Par</th>
                                                            <th>Option</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                      @forelse($list as $liste)
                                                        <tr>
                                                            <td><img src="{{URL::asset($liste->img_idnt)}}" alt=""></td>
                                                            <td><img src="{{URL::asset($liste->visa_idnt)}}" alt=""></td>
                                                            <td>{{$liste->nom_idnt .' '. $liste->prenom_idnt}}</td>
                                                            <td>{{$liste->tel_idnt}}</td>
                                                            <td>{{$liste->email_idnt}}</td>
                                                            <td>{{$liste->passNum_idnt}}</td>
                                                            <td>{{$liste->adr_idnt}}</td>
                                                            <td>{{$liste->nationalite_idnt}}</td>
                                                            <td>{{$liste->villeHabitation_idnt.' - '.$liste->paysHabitation_idnt}}</td>

                                                            <td>{{$liste->User->nom.' '.$liste->User->prenom }}</td>


                                                            <td>
                                                                <a href="" class="edit"><i class="fa fa-edit"></i></a> |
                                                                <a href="{{route('del',['idnt',$liste->id_idnt])}}" ><i class="fa fa-trash-o"></i></a>

                                                            </td>
                                                        </tr>
                                                      @empty
                                                            <tr>
                                                                <td>Aucune information n'a été enregistrer</td>
                                                            </tr>
                                                      @endforelse




                                                    </tbody>
                                                </table>
                                            </div>
                                        </div><!-- .card-preview -->
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    @include('modals.hebergeur')
@endsection








@endif

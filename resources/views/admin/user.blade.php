
@extends('admin.layouts.layout')

@if ($contenu == 'user')
@section('title')
  Utilisateur
@endsection



@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <!-- main header @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block">
                                    <div class="card card-bordered">
                                        <div class="card-aside-wrap">
                                            <div class="card-inner card-inner-lg">
                                                <div class="nk-block-head nk-block-head-lg">
                                                    <div class="nk-block-between">
                                                        <div class="nk-block-head-content">
                                                            <h4 class="nk-block-title">Informations Personnelles</h4>
                                                            <div class="nk-block-des">
                                                                <p></p>
                                                            </div>
                                                        </div>
                                                        <div class="nk-block-head-content align-self-start d-lg-none">
                                                            <a href="#" class="toggle btn btn-icon btn-trigger mt-n1" data-target="userAside"><em class="icon ni ni-menu-alt-r"></em></a>
                                                        </div>
                                                    </div>
                                                </div><!-- .nk-block-head -->
                                                <div class="nk-block">
                                                    <div class="nk-data data-list">
                                                        <div class="data-head">
                                                            <h6 class="overline-title">Personnel</h6>
                                                        </div>
                                                        <div class="data-item" data-toggle="modal" data-target="#edituser">
                                                            <div class="data-col">
                                                                <span class="data-label">Nom(s) & Prénom(s)</span>
                                                                <span class="data-value">{{Auth::user()->civilite.' '.Auth::user()->nom.' '.Auth::user()->prenom}}</span>
                                                            </div>
                                                            <div class="data-col data-col-end"><span class="data-more"><em class="icon ni ni-forward-ios"></em></span></div>
                                                        </div><!-- data-item -->
                                                        <div class="data-item" data-toggle="modal" data-target="#edituser">
                                                            <div class="data-col">
                                                                <span class="data-label">Pseudo</span>
                                                                <span class="data-value">{{Auth::user()->pseudo}}</span>
                                                            </div>
                                                            <div class="data-col data-col-end"><span class="data-more"><em class="icon ni ni-forward-ios"></em></span></div>
                                                        </div><!-- data-item -->
                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Email</span>
                                                                <span class="data-value">{{Auth::user()->email}}</span>
                                                            </div>
                                                            <div class="data-col data-col-end"><span class="data-more disable"><em class="icon ni ni-lock-alt"></em></span></div>
                                                        </div><!-- data-item -->
                                                        <div class="data-item" data-toggle="modal" data-target="#edituser">
                                                            <div class="data-col">
                                                                <span class="data-label">Téléphone</span>
                                                                <span class="data-value text-soft">{{Auth::user()->tel}}</span>
                                                            </div>
                                                            <div class="data-col data-col-end"><span class="data-more"><em class="icon ni ni-forward-ios"></em></span></div>
                                                        </div><!-- data-item -->
                                                        <div class="data-item" data-toggle="modal" data-target="#edituser">
                                                            <div class="data-col">
                                                                <span class="data-label">Date de Naissance</span>
                                                                <span class="data-value">{{date("d-m-Y", strtotime(Auth::user()->ddn ))}}</span>
                                                            </div>
                                                            <div class="data-col data-col-end"><span class="data-more"><em class="icon ni ni-forward-ios"></em></span></div>
                                                        </div><!-- data-item -->
                                                        <div class="data-item" data-toggle="modal" data-target="#edituser" data-tab-target="#address">
                                                            <div class="data-col">
                                                                <span class="data-label">Adresse</span>
                                                                <span class="data-value">{{Auth::user()->adr}}</span>
                                                            </div>
                                                            <div class="data-col data-col-end"><span class="data-more"><em class="icon ni ni-forward-ios"></em></span></div>
                                                        </div><!-- data-item -->
                                                    </div><!-- data-list -->
                                                    <div class="nk-data data-list">
                                                        <div class="data-head">
                                                            <h6 class="overline-title">Confidentiel</h6>
                                                        </div>
                                                        <div class="data-item">
                                                            <div class="data-col">
                                                                <span class="data-label">Clé Unique</span>
                                                                <span class="data-value">{{Auth::user()->cleUnique}}</span>
                                                            </div>
                                                            <div class="data-col data-col-end"><span class="data-more disable"><em class="icon ni ni-lock-alt"></em></span></div>

                                                        </div><!-- data-item -->

                                                    </div><!-- data-list -->
                                                </div><!-- .nk-block -->
                                            </div>
                                           @include('admin.includes.userProfile')
                                        </div><!-- .card-aside-wrap -->
                                    </div><!-- .card -->
                                </div><!-- .nk-block -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                @include('admin.modals.edituser')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    {{-- @include('admin.modals.utilisateur') --}}

@endsection


@elseif ($contenu == 'activite')
@section('title')
  Activité
@endsection



@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <!-- main header @e -->
                <!-- content @s -->
            <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block">
                                    <div class="card card-bordered">
                                        <div class="card-aside-wrap">
                                            <div class="card-inner card-inner-lg">
                                                            <div class="nk-block-head nk-block-head-lg">
                                                                <div class="nk-block-between">
                                                                    <div class="nk-block-head-content">
                                                                        <h4 class="nk-block-title">Historique de Connexion</h4>
                                                                        <div class="nk-block-des">
                                                                            <p>liste des 20 dernières connexion au compte. <span class="text-soft"><em class="icon ni ni-info"></em></span></p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="nk-block-head-content align-self-start d-lg-none">
                                                                        <a href="#" class="toggle btn btn-icon btn-trigger mt-n1" data-target="userAside"><em class="icon ni ni-menu-alt-r"></em></a>
                                                                    </div>
                                                                </div>
                                                            </div><!-- .nk-block-head -->
                                                            <div class="nk-block card card-bordered">
                                                                <table class="table table-ulogs">
                                                                    <thead class="thead-light">
                                                                        <tr>
                                                                            <th class="tb-col-os"><span class="overline-title">Navigateur <span class="d-sm-none">/ IP</span></span></th>
                                                                            <th class="tb-col-ip"><span class="overline-title">IP</span></th>
                                                                            <th class="tb-col-time"><span class="overline-title">Date & Heure</span></th>
                                                                            <th class="tb-col-action"><span class="overline-title">&nbsp;</span></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td class="tb-col-os">Chrome on Window</td>
                                                                            <td class="tb-col-ip"><span class="sub-text">192.149.122.128</span></td>
                                                                            <td class="tb-col-time"><span class="sub-text">11:34 PM</span></td>
                                                                            <td class="tb-col-action"></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="tb-col-os">Mozilla on Window</td>
                                                                            <td class="tb-col-ip"><span class="sub-text">86.188.154.225</span></td>
                                                                            <td class="tb-col-time"><span class="sub-text">Nov 20, 2019 <span class="d-none d-sm-inline-block">10:34 PM</span></span></td>
                                                                            <td class="tb-col-action"><a href="#" class="link-cross mr-sm-n1"><em class="icon ni ni-cross"></em></a></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="tb-col-os">Chrome on iMac</td>
                                                                            <td class="tb-col-ip"><span class="sub-text">192.149.122.128</span></td>
                                                                            <td class="tb-col-time"><span class="sub-text">Nov 12, 2019 <span class="d-none d-sm-inline-block">08:56 PM</span></span></td>
                                                                            <td class="tb-col-action"><a href="#" class="link-cross mr-sm-n1"><em class="icon ni ni-cross"></em></a></td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td class="tb-col-os">Mozilla on Window</td>
                                                                            <td class="tb-col-ip"><span class="sub-text">86.188.154.225</span></td>
                                                                            <td class="tb-col-time"><span class="sub-text">Oct 13, 2019 <span class="d-none d-sm-inline-block">05:43 AM</span></span></td>
                                                                            <td class="tb-col-action"><a href="#" class="link-cross mr-sm-n1"><em class="icon ni ni-cross"></em></a></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="tb-col-os">Chrome on iMac</td>
                                                                            <td class="tb-col-ip"><span class="sub-text">192.149.122.128</span></td>
                                                                            <td class="tb-col-time"><span class="sub-text">Oct 03, 2019 <span class="d-none d-sm-inline-block">04:12 AM</span></span></td>
                                                                            <td class="tb-col-action"><a href="#" class="link-cross mr-sm-n1"><em class="icon ni ni-cross"></em></a></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div><!-- .nk-block-head -->
                                                        </div><!-- .card-inner -->
                                                       @include('admin.includes.userProfile')
                                        </div><!-- card-aside-wrap -->
                                    </div><!-- .card -->
                                </div><!-- .nk-block -->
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

    {{-- @include('admin.modals.utilisateur') --}}

@endsection



@elseif ($contenu == 'securite')
@section('title')
  Sécurité
@endsection



@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <!-- main header @e -->
                <!-- content @s -->
            <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block">
                                    <div class="card card-bordered">
                                        <div class="card-aside-wrap">
                                            <div class="card-inner card-inner-lg">
                                                <div class="nk-block-head nk-block-head-lg">
                                                    <div class="nk-block-between">
                                                        <div class="nk-block-head-content">
                                                            <h4 class="nk-block-title">Parametre de Sécurité</h4>
                                                            <div class="nk-block-des">
                                                                {{-- <p>These settings are helps you keep your account secure.</p> --}}
                                                            </div>
                                                        </div>
                                                        <div class="nk-block-head-content align-self-start d-lg-none">
                                                            <a href="#" class="toggle btn btn-icon btn-trigger mt-n1" data-target="userAside"><em class="icon ni ni-menu-alt-r"></em></a>
                                                        </div>
                                                    </div>
                                                </div><!-- .nk-block-head -->
                                                <div class="nk-block">
                                                    <div class="card card-bordered">
                                                        <div class="card-inner-group">

                                                            <div class="card-inner">
                                                                <div class="between-center flex-wrap g-3">
                                                                    <div class="nk-block-text">
                                                                        <h6>Changer votre Mot de Passe </h6>
                                                                        <p>votre Mot de passe est unique à votre compte, memoriser et ne pas l'exposer au yeux de tous.</p>
                                                                    </div>
                                                                    <div class="nk-block-actions flex-shrink-sm-0">
                                                                        <ul class="align-center flex-wrap flex-sm-nowrap gx-3 gy-2">
                                                                            <li class="order-md-last">
                                                                                <a href="#" class="btn btn-primary">Changer le Mot de Passe</a>
                                                                            </li>
                                                                            <li>
                                                                                {{-- <em class="text-soft text-date fs-12px">Last changed: <span>Oct 2, 2019</span></em> --}}
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div><!-- .card-inner -->

                                                        </div><!-- .card-inner-group -->
                                                    </div><!-- .card -->

                                                    <div class="card card-bordered">
                                                        <div class="card-inner-group">

                                                            <div class="card-inner">
                                                                <div class="between-center flex-wrap g-3">
                                                                    <div class="nk-block-text">
                                                                        <h6>Changer votre Adresse Mail </h6>
                                                                        <p>votre adresse email est unique à votre compte, soyez sûr de votre avant de le modifier.</p>
                                                                    </div>
                                                                    <div class="nk-block-actions flex-shrink-sm-0">
                                                                        <ul class="align-center flex-wrap flex-sm-nowrap gx-3 gy-2">
                                                                            <li class="order-md-last">
                                                                                <a href="#" class="btn btn-primary">Changer l'adresse Email</a>
                                                                            </li>
                                                                            <li>
                                                                                {{-- <em class="text-soft text-date fs-12px">Last changed: <span>Oct 2, 2019</span></em> --}}
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div><!-- .card-inner -->

                                                        </div><!-- .card-inner-group -->
                                                    </div>

                                                     <div class="card card-bordered">
                                                        <div class="card-inner-group">

                                                            <div class="card-inner">
                                                                <div class="between-center flex-wrap g-3">
                                                                    <div class="nk-block-text">
                                                                        <h6>Changer votre Pseudo </h6>
                                                                        <p>votre Pseudo est unique à votre compte, soyez sûr de votre action avant de le modifier.</p>
                                                                    </div>
                                                                    <div class="nk-block-actions flex-shrink-sm-0">
                                                                        <ul class="align-center flex-wrap flex-sm-nowrap gx-3 gy-2">
                                                                            <li class="order-md-last">
                                                                                <a href="#" class="btn btn-primary">Changer le Pseudo </a>
                                                                            </li>
                                                                            <li>
                                                                                {{-- <em class="text-soft text-date fs-12px">Last changed: <span>Oct 2, 2019</span></em> --}}
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div><!-- .card-inner -->

                                                        </div><!-- .card-inner-group -->
                                                    </div>





                                                </div><!-- .nk-block -->
                                            </div><!-- .card-inner -->
                                          @include('admin.includes.userProfile')
                                        </div><!-- .card-aside-wrap -->
                                    </div><!-- .card -->
                                </div><!-- .nk-block -->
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

    {{-- @include('admin.modals.utilisateur') --}}

@endsection



@endif




@extends('layouts/layout')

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
                                                            <th>Date Ajout</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td>Ntsiete Cervely</td>
                                                            <td>cervelyntsiete@gmail.com</td>
                                                            <td>+242 06 896 87 91</td>
                                                            <td>6 rue le manguier Brazzaville</td>
                                                            <td>Administrateur</td>
                                                            <td>02/02/2022</td>
                                                        </tr>

                                                        <tr>
                                                            <td></td>
                                                            <td>Ntsiete Cervely</td>
                                                            <td>cervelyntsiete@gmail.com</td>
                                                            <td>+242 06 896 87 91</td>
                                                            <td>6 rue le manguier Brazzaville</td>
                                                            <td>Administrateur</td>
                                                            <td>02/02/2022</td>
                                                        </tr>



                                                        <tr>
                                                            <td></td>
                                                            <td>Ntsiete Cervely</td>
                                                            <td>cervelyntsiete@gmail.com</td>
                                                            <td>+242 06 896 87 91</td>
                                                            <td>6 rue le manguier Brazzaville</td>
                                                            <td>Administrateur</td>
                                                            <td>02/02/2022</td>
                                                        </tr>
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

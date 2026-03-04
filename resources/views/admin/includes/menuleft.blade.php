<div class="nk-sidebar-element nk-sidebar-body">
                    <div class="nk-sidebar-content">
                        <div class="nk-sidebar-menu" data-simplebar>
                            <ul class="nk-menu">

                                <!-- .nk-menu-item -->
                                <li class="nk-menu-heading">
                                    <h6 class="overline-title text-primary-alt">Tableau de Bord</h6>
                                </li><!-- .nk-menu-item -->

                                <li class="nk-menu-item has-sub">
                                    <a href="#" class="nk-menu-link nk-menu-toggle">
                                        <span class="nk-menu-icon"><em class="icon ni ni-card-view"></em></span>
                                        <span class="nk-menu-text">Profile CV</span>
                                    </a>
                                    <ul class="nk-menu-sub">
                                        <li class="nk-menu-item">
                                            <a href="{{ route('listPages',['profil']) }}" class="nk-menu-link"><span class="nk-menu-text">Profil</span></a>
                                        </li>
                                        <li class="nk-menu-item">
                                            <a href="{{ route('listPages',['experience']) }}" class="nk-menu-link"><span class="nk-menu-text">Experiences Professionnelles</span></a>
                                        </li>
                                        <li class="nk-menu-item">
                                            <a href="{{ route('listPages',['formation']) }}" class="nk-menu-link"><span class="nk-menu-text">Formations</span></a>
                                        </li>
                                        <li class="nk-menu-item">
                                            <a href="{{ route('listPages',['competence']) }}" class="nk-menu-link"><span class="nk-menu-text">Competences</span></a>
                                        </li>
                                        <li class="nk-menu-item">
                                            <a href="{{ route('listPages',['realisation']) }}" class="nk-menu-link"><span class="nk-menu-text">Réalisations</span></a>
                                        </li>
                                        <li class="nk-menu-item">
                                            <a href="{{ route('listPages',['langue']) }}" class="nk-menu-link"><span class="nk-menu-text">Langues</span></a>
                                        </li>
                                        <li class="nk-menu-item">
                                            <a href="{{ route('listPages',['ci']) }}" class="nk-menu-link"><span class="nk-menu-text">Centre d'interêt</span></a>
                                        </li>
                                    </ul><!-- .nk-menu-sub -->
                                </li>

                                <li class="nk-menu-item">
                                    <a href="{{ route('getPages',['cv']) }}" class="nk-menu-link">
                                        <span class="nk-menu-icon"><em class="icon ni ni-file-fill"></em></span>
                                        <span class="nk-menu-text">CV</span>
                                    </a>
                                </li>


                                 <li class="nk-menu-item has-sub">
                                    <a href="#" class="nk-menu-link nk-menu-toggle">
                                        <span class="nk-menu-icon"><em class="icon ni ni-file-docs"></em></span>
                                        <span class="nk-menu-text">Modèle de CV</span>
                                    </a>
                                    <ul class="nk-menu-sub">
                                        {{-- <li class="nk-menu-item">
                                            <a href="html/product-list.html" class="nk-menu-link"><span class="nk-menu-text">CV</span></a>
                                        </li> --}}
                                        <li class="nk-menu-item">
                                            <a href="html/product-card.html" class="nk-menu-link"><span class="nk-menu-text">Modeles</span></a>
                                        </li>

                                    </ul><!-- .nk-menu-sub -->
                                </li>


                                <li class="nk-menu-item">
                                    <a href="{{ route('getPages',['user']) }}" class="nk-menu-link ">
                                        <span class="nk-menu-icon"><em class="icon ni ni-users"></em></span>
                                        <span class="nk-menu-text">Informations Personnelles</span>
                                    </a>
                                </li><!-- .nk-menu-item -->





                            </ul><!-- .nk-menu -->
                        </div><!-- .nk-sidebar-menu -->
                    </div><!-- .nk-sidebar-content -->
                </div>

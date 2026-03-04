  <div class="card-aside card-aside-left user-aside toggle-slide toggle-slide-left toggle-break-lg" data-content="userAside" data-toggle-screen="lg" data-toggle-overlay="true">
                                                <div class="card-inner-group" data-simplebar>
                                                    <div class="card-inner">
                                                        <div class="user-card">
                                                            <div class="user-avatar bg-primary">
                                                                <span><img src="{{ URL::asset(Auth::user()->image) }}" alt=""></span>
                                                            </div>
                                                            <div class="user-info">
                                                                <span class="lead-text">{{Auth::user()->nom.' '.Auth::user()->prenom}}</span>
                                                                <span class="sub-text">{{Auth::user()->email}}</span>
                                                            </div>
                                                            <div class="user-action">
                                                                <div class="dropdown">
                                                                    <a class="btn btn-icon btn-trigger mr-n2" data-toggle="dropdown" href="#"><em class="icon ni ni-more-v"></em></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                    <ul class="link-list-opt no-bdr">
                                                                        <li><a href="#"  data-toggle="modal" data-target="#editImage"><em class="icon ni ni-camera-fill"></em><span>Image</span></a></li>
                                                                        {{-- <li><a href="#"><em class="icon ni ni-edit-fill"></em><span>Update Profile</span></a></li> --}}
                                                                    </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- .user-card -->
                                                    </div><!-- .card-inner -->

                                                    <div class="card-inner p-0">
                                                        <ul class="link-list-menu">
                                                            <li><a class="active" href="{{ route('getPages',['user']) }}"><em class="icon ni ni-user-fill-c"></em><span>Infomations Personnelles</span></a></li>
                                                                {{-- <li><a href="html/user-profile-notification.html"><em class="icon ni ni-bell-fill"></em><span>Notifications</span></a></li> --}}
                                                            <li><a href="{{ route('getPages',['activite']) }}" ><em class="icon ni ni-activity-round-fill"></em><span>Activité du Compte</span></a></li>
                                                            <li><a href="{{ route('getPages',['securite']) }}"><em class="icon ni ni-lock-alt-fill"></em><span>Parametre de Sécurité</span></a></li>
                                                                {{-- <li><a href="html/user-profile-social.html"><em class="icon ni ni-grid-add-fill-c"></em><span>Connected with Social</span></a></li> --}}
                                                        </ul>
                                                    </div><!-- .card-inner -->
                                                </div><!-- .card-inner-group -->
                                            </div><!-- card-aside -->
@include('admin.modals.image')


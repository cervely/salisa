 <!-- select region modal -->
    <div class="modal fade" tabindex="-1" role="dialog" id="utilisateur">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <a href="#" class="close" data-dismiss="modal"><em class="icon ni ni-cross-sm"></em></a>
                <div class="modal-body modal-body-md">
                     <div class="nk-block nk-block-lg">
                        <div class="nk-block-head">
                            <div class="nk-block-head-content">
                                <h4 class="title nk-block-title">Formulaire D'enregistrement d'un Utilisateur </h4>
                            </div>
                        </div>
                        <div class="card card-bordered">
                            <div class="card-inner">
                                    <form action="{{route('postPages',['user'])}}" class="form-validate" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-gs">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                   <div class="custom-file">
                                                        <input type="file" class="custom-file-input" name="img" id="customFile">
                                                        <label class="custom-file-label" for="customFile">Choisir une image</label>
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
                                                    <label class="form-label" for="email">Email</label>
                                                    <div class="form-control-wrap">
                                                        <div class="form-icon form-icon-right">
                                                            <em class="icon ni ni-mail"></em>
                                                        </div>
                                                        <input type="email" class="form-control" id="fv-email" name="email">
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
                                                    <label class="form-label" for="adr">Adresse</label>
                                                    <div class="form-control-wrap">
                                                        <input type="text" class="form-control" id="fv-full-name" name="adr">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="role">Role</label>
                                                    <div class="form-control-wrap">
                                                        <select class="form-select" name="role">
                                                            <option value="admin">admin</option>
                                                            <option value="enqueteur">enqueteur</option>
                                                            <option value="Chef de Service">Chef de Service</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="password">Mot de Passe</label>
                                                    <div class="form-control-wrap">
                                                        <input type="password" class="form-control" id="fv-full-name" name="password">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label" for="password_confirmation">Confirmation de Mot de Passe</label>
                                                    <div class="form-control-wrap">
                                                        <input type="password" class="form-control" id="fv-full-name" name="password_confirmation">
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
                            </div>
                        </div>
                    </div>

                </div>
            </div><!-- .modal-content -->
        </div><!-- .modla-dialog -->
    </div><!-- .modal -->

 <form action="{{ route('goUpdate',['experience', $nts->id_experience]) }}" method="post" class="row">
                @csrf
                @method('PUT')

                 <div class="col-md-6">
                      <div class="form-group">
                        <label>Emploi</label>
                        <input type="text" class="form-control" name="label" value="{{ old('label') ?? $nts->label_experience }}">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Poste Occupé</label>
                        <input type="text" class="form-control" name="type" value="{{ old('type') ?? $nts->type_experience }}">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Date de Debut </label>
                        <input type="date" class="form-control" name="dateDebut" value="{{ old('dateDebut') ?? $nts->dateDebut_experience }}">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Date de Fin </label>
                        <input type="date" class="form-control" name="dateFin" value="{{ old('dateFin') ?? $nts->dateFin_experience }}">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Ville</label>
                        <input type="text" class="form-control" name="ville" value="{{ old('ville') ?? $nts->ville_experience }}">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Pays</label>
                        <input type="text" class="form-control" name="pays" value="{{ old('pays') ?? $nts->pays_experience }}">
                      </div>
                  </div>



                  <div class="col-md-12">
                      <div class="form-group">
                        <label>Desciption</label>
                        <textarea class="form-control" rows="7" name="contenu" value="{{ old('contenu') ?? $nts->contenu_experience }}" >{{ old('contenu') ?? $nts->contenu_experience }}</textarea>
                      </div>
                    </div>

              <div class="modal-footer">
                <button class="btn btn-raised btn-primary btn-round waves-effect m-l-20">Enregistrer</button>
                {{-- <button class="btn btn-simple btn-round waves-effect" data-dismiss="modal">Fermer</button> --}}
              </div>

</form>



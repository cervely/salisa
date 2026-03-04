 <form action="{{ route('goUpdate',['formation', $nts->id_formation]) }}" method="post" class="row">
                @csrf
                @method('PUT')

                 <div class="col-md-6">
                      <div class="form-group">
                        <label>Label</label>
                        <input type="text" class="form-control" name="label" value="{{ old('label') ?? $nts->label_formation }}">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Ecole</label>
                        <input type="text" class="form-control" name="ecole" value="{{ old('ecole') ?? $nts->ecole_formation }}">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Date de Debut </label>
                        <input type="date" class="form-control" name="dateDebut" value="{{ old('dateDebut') ?? $nts->anneeDebut_formation }}">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Date de Fin </label>
                        <input type="date" class="form-control" name="dateFin" value="{{ old('dateFin') ?? $nts->anneeFin_formation }}">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Ville</label>
                        <input type="text" class="form-control" name="ville" value="{{ old('ville') ?? $nts->ville_formation }}">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Pays</label>
                        <input type="text" class="form-control" name="pays" value="{{ old('pays') ?? $nts->pays_formation }}">
                      </div>
                  </div>



              <div class="modal-footer">
                <button class="btn btn-raised btn-primary btn-round waves-effect m-l-20">Enregistrer</button>
                {{-- <button class="btn btn-simple btn-round waves-effect" data-dismiss="modal">Fermer</button> --}}
              </div>

</form>



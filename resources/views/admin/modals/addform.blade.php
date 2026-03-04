
    <!-- Default Size -->
<div class="modal fade" id="addform" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title text-center" id="defaultModalLabel">Formulaire d'ajout d'une Formation</h4>
            </div>
            <div class="modal-body">

               <form action="{{ route('postPage',['formation']) }}" method="post" class="row">
                @csrf

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Label</label>
                        <input type="text" class="form-control" name="label" placeholder="ex: License en Marketing Digital">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Ecole</label>
                        <input type="text" class="form-control" name="ecole" placeholder="Ex: Salisa School">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Date de Debut </label>
                        <input type="date" class="form-control" name="dateDebut" >
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Date de Fin </label>
                        <input type="date" class="form-control" name="dateFin" >
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Ville</label>
                        <input type="text" class="form-control" name="ville" placeholder="Ex: Brazzaville">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Pays</label>
                        <input type="text" class="form-control" name="pays" placeholder="Ex: Republique du Congo">
                      </div>
                  </div>




               <div class="modal-footer">
                <button class="btn btn-raised btn-primary btn-round waves-effect m-l-20">Enregistrer</button>
                <button class="btn btn-simple btn-round waves-effect" data-dismiss="modal">Fermer</button>
                </div>

              </form>

            </div>

        </div>
    </div>
</div>

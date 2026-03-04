
    <!-- Default Size -->
<div class="modal fade" id="addexperience" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title text-center" id="defaultModalLabel">Formulaire d'ajout d'une Experience</h4>
            </div>
            <div class="modal-body">

               <form action="{{ route('postPage',['experience']) }}" method="post" class="row">
                @csrf

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Emploi</label>
                        <input type="text" class="form-control" name="label" placeholder="ex: Total (CDI)">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Poste Occupé</label>
                        <input type="text" class="form-control" name="type" placeholder="Ex: Administrateur en chef">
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



                  <div class="col-md-12">
                      <div class="form-group">
                        <label>Desciption</label>
                        <textarea class="form-control" rows="7" name="contenu"
                          placeholder="Faites un descriptif de votre experience"></textarea>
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

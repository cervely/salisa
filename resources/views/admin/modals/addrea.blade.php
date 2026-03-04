
    <!-- Default Size -->
<div class="modal fade" id="addrea" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title text-center" id="defaultModalLabel">Formulaire d'ajout d'une Réalisation</h4>
            </div>
            <div class="modal-body">

               <form action="{{ route('postPage',['realisation']) }}" method="post" class="row">
                @csrf

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Label</label>
                        <input type="text" class="form-control" name="label" placeholder="entrez le titre de votre réalisation">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Lien</label>
                        <input type="text" class="form-control" name="lien" value="Pas de lien" placeholder="entrez le lien de votre réalisation">
                      </div>
                  </div>


                  <div class="col-md-12">
                      <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" rows="7" name="desc"
                          placeholder="Décrivez-votre réalisation en quelque ligne"></textarea>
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

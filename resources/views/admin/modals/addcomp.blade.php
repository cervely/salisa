
    <!-- Default Size -->
<div class="modal fade" id="addcomp" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title text-center" id="defaultModalLabel">Formulaire d'ajout d'une Competence</h4>
            </div>
            <div class="modal-body">

               <form action="{{ route('postPage',['competence']) }}" method="post" class="row">
                @csrf

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Label</label>
                        <input type="text" class="form-control" name="label" placeholder="ex: HTML5  & CSS3">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Niveau</label>
                        <select name="niveau" id="" class="form-control">
                          <option value="Debutant">Debutant</option>
                          <option value="Intermediaire">Intermediaire</option>
                          <option value="Excellent">Excellent</option>
                          <option value="Expert">Expert</option>
                        </select>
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

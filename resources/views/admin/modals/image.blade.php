
    <!-- Default Size -->
<div class="modal fade" id="editImage" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title text-center" id="defaultModalLabel">Modification de votre Image de Profil</h4>
            </div>
            <div class="modal-body">
              <form action="{{ route('editParams',['user']) }}" method="post" class="row" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                  <div class="col-md-12">
                      <div class="form-group">

                        <input type="file" accept="images/*" name="image" />
                        <small id="fileHelp" class="form-text text-muted">fichier image accepter : .png, .jpg, .jpeg</small>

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

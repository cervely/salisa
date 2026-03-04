
    <!-- Default Size -->
{{-- <div class="modal fade" id="addci" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content"> --}}
            {{-- <div class="modal-header">
                <h4 class="title text-center" id="defaultModalLabel">Formulaire d'ajout d'un Centre D'interet</h4>
            </div>
            <div class="modal-body"> --}}

              <form action="{{ route('goUpdate',['profil', $nts->id_profil]) }}" method="post" class="row">
                @csrf
                @method('PUT')

                   <div class="col-md-6">
                      <div class="form-group">
                        <label>Titre</label>
                        <input type="text" class="form-control" name="label"  value="{{ old('label') ?? $nts->label_profil }}" >
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Proffession </label>
                        <input type="text" class="form-control" name="metier" value="{{ old('metier') ?? $nts->metier_profil }}">
                      </div>
                  </div>


                  <div class="col-md-12">
                      <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" rows="7" name="desc" value="{{ old('desc') ?? $nts->desc_profil }}">{{ old('desc') ?? $nts->desc_profil }}</textarea>
                      </div>
                    </div>

               <div class="modal-footer">
                <button class="btn btn-raised btn-primary btn-round waves-effect m-l-20">Enregistrer</button>
                {{-- <button class="btn btn-simple btn-round waves-effect" data-dismiss="modal">Fermer</button> --}}
                </div>

              </form>

            {{-- </div> --}}
{{--
        </div>
    </div>
</div> --}}

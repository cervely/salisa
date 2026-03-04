 <form action="{{ route('goUpdate',['realisation', $nts->id_realisation]) }}" method="post" class="row">
                @csrf
                @method('PUT')



                   <div class="col-md-6">
                      <div class="form-group">
                        <label>Label</label>
                        <input type="text" class="form-control" name="label"  value="{{ old('label') ?? $nts->label_realisation }}">
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Lien</label>
                        <input type="text" class="form-control" name="lien" value="{{ old('lien') ?? $nts->lien_realisation }}">
                      </div>
                  </div>


                  <div class="col-md-12">
                      <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" rows="7" name="desc" value="{{ old('desc') ?? $nts->desc_realisation }}">{{ old('desc') ?? $nts->desc_realisation }}</textarea>
                      </div>
                  </div>

              <div class="modal-footer">
                <button class="btn btn-raised btn-primary btn-round waves-effect m-l-20">Enregistrer</button>
                {{-- <button class="btn btn-simple btn-round waves-effect" data-dismiss="modal">Fermer</button> --}}
              </div>

</form>



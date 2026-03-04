
    <!-- Default Size -->
{{-- <div class="modal fade" id="addci" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content"> --}}
            {{-- <div class="modal-header">
                <h4 class="title text-center" id="defaultModalLabel">Formulaire d'ajout d'un Centre D'interet</h4>
            </div>
            <div class="modal-body"> --}}

               <form action="{{ route('goUpdate',['ci', $nts->id_ci]) }}" method="post" class="row">
                @csrf
                @method('PUT')

                  <div class="col-md-12">
                      <div class="form-group">
                        <label>Label</label>
                        <input type="text" class="form-control" name="label" value="{{ old('label') ?? $nts->label_ci }}">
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

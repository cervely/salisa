 <form action="{{ route('goUpdate',['competence', $nts->id_competence]) }}" method="post" class="row">
                @csrf
                @method('PUT')


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Label</label>
                        <input type="text" class="form-control" name="label" value="{{ old('label') ?? $nts->label_competence }}">
                      </div>
                  </div>


                  <div class="col-md-6">
                      <div class="form-group">
                        <label>Niveau</label>
                        <select name="niveau" id="" class="form-control">
                          {{-- <option value="{{ old('niveau') ?? $nts->niveau_competence }}">{{ old('niveau') ?? $nts->niveau_competence }}</option> --}}
                          <option @if ($nts->niveau_competence == "Debutant") {{ "selected" }} @endif>Debutant</option>
                          <option @if ($nts->niveau_competence == "Intermediaire") {{ "selected" }} @endif>Intermediaire</option>
                          <option @if ($nts->niveau_competence == "Excellent") {{ "selected" }} @endif>Excellent</option>
                          <option @if ($nts->niveau_competence == "Expert") {{ "selected" }} @endif>Expert</option>
                        </select>
                      </div>
                  </div>

              <div class="modal-footer">
                <button class="btn btn-raised btn-primary btn-round waves-effect m-l-20">Enregistrer</button>
                {{-- <button class="btn btn-simple btn-round waves-effect" data-dismiss="modal">Fermer</button> --}}
              </div>

</form>



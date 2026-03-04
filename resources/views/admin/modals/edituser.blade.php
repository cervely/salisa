
    <!-- Default Size -->
<div class="modal fade" id="edituser" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title text-center" id="defaultModalLabel">Modification de votre Profil</h4>
            </div>
            <div class="modal-body">
              <form action="{{ route('editParams',['edituser']) }}" method="post" class="row" enctype="multipart/form-data">
                @csrf
                @method('PUT')


                <div class="col-md-4">
                  <div class="form-group">
                    <label>Civilité</label>
                    <select name="civilite" id="" class="form-control">
                      <option  @if (Auth::user()->civilite == "Mr") {{ "selected" }} @endif >Mr</option>
                      <option  @if (Auth::user()->civilite == "Mlle") {{ "selected" }} @endif >Mlle</option>
                      <option  @if (Auth::user()->civilite == "Mme") {{ "selected" }} @endif >Mdme</option>
                    </select>
                  </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Nom(s)</label>
                  <input type="text" class="form-control" name="nom"  value="{{ old('nom') ?? Auth::user()->nom }}">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Prénom(s)</label>
                  <input type="text" class="form-control" name="prenom"  value="{{ old('prenom') ?? Auth::user()->prenom }}">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Date de Naissance</label>
                  <input type="date" class="form-control" name="ddn"  value="{{ old('ddn') ?? Auth::user()->ddn }}">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Téléphone</label>
                  <input type="text" class="form-control" name="tel"  value="{{ old('tel') ?? Auth::user()->tel }}">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Nationalité</label>
                  <input type="text" class="form-control" name="nationalite"  value="{{ old('nationalite') ?? Auth::user()->nationalite }}" >
                </div>
              </div>

              {{-- <div class="col-6">
                <div class="form-group">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email"  value="{{ old('email') ?? Auth::user()->email }}">
                </div>
              </div> --}}


              <div class="col-md-6">
                <div class="form-group">
                  <label>Adresse</label>
                  <input type="text" class="form-control" name="adr"  value="{{ old('adr') ?? Auth::user()->adr }}">
                </div>
              </div>


              {{-- <div class="col-md-6">
                <div class="form-group">
                  <label>Identifiant</label>
                  <input type="text" class="form-control" name="pseudo"  value="{{ old('pseudo') ?? Auth::user()->pseudo }}">
                </div>
              </div> --}}



               <div class="modal-footer">
                <button class="btn btn-raised btn-primary btn-round waves-effect m-l-20">Enregistrer</button>
                <button class="btn btn-simple btn-round waves-effect" data-dismiss="modal">Fermer</button>
                </div>

              </form>

            </div>

        </div>
    </div>
</div>

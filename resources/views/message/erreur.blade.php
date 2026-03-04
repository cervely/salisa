@if(Session::has('erreur'))



  <div class="example-alert">
    <div class="alert alert-danger alert-icon alert-dismissible">
      <em class="icon ni ni-cross-circle"></em> {{Session::get('erreur')}} <strong>Update failed</strong>! There is some technical issues. <button class="close" data-dismiss="alert"></button>
    </div>
  </div>


@endif

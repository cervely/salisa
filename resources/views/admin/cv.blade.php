
@extends('admin.layouts.layout')

@if ($contenu == 'cv')
@section('title')
  cv
@endsection



@section('contenu')

            <!-- sidebar @e -->
            <!-- wrap @s -->
            <div class="nk-wrap ">
                <!-- top Menu @s -->
                @include('admin.includes.menutop')
                <!-- top Menu @e -->
                <!-- content @s -->
                <!-- main header @e -->
                <!-- content @s -->
                <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="nk-block">
                                    <div class="card card-bordered">
                                        <div class="invoice-action">
                                            <a class="btn btn-primary btn-lg btn-white btn-dim" href="{{ route('getPages',['print']) }}" target="_blank">Télecharger le CV !</a>

                                            <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" href="{{ route('getPages',['print']) }}" target="_blank"><em class="icon ni ni-printer-fill"></em></a>
                                        </div> <br> <br>
                                        <div class="card-aside-wrap">
                                          @include('cv.un')
                                        </div><!-- .card-aside-wrap -->
                                    </div><!-- .card -->
                                </div><!-- .nk-block -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content @e -->
                <!-- footer @s -->
                @include('admin.includes.footer')
                <!-- footer @e -->
            </div>
            <!-- wrap @e -->


    <!-- app-root @e -->
    <!-- select region modal -->

    {{-- @include('admin.modals.utilisateur') --}}

@endsection

@endif

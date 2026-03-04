@extends('layouts/layout')

@section('title')
  Accueil
@endsection

@section('contenu')

      <!-- Stat main -->
      <main data-spy="scroll" data-target="#navbar-example2" data-offset="0">
        <!-- Start Banner Section -->
        <section class="demo_1 banner_section banner_demo8 demo__charity">
          <div class="container">
            <div class="row">
              <div class="col-md-8 col-lg-5 order-2 order-lg-1 my-auto">
                <div class="banner_title">
                  <h1>
                    Salisa <br>
                    Change ton CV
                    en Un instant !
                  </h1>
                  <p>
                    La revolution professionnel est en marche, participez y dès le debut !
                  </p>
                  {{-- <button type="button" class="btn scale btn_md_primary btn_video btn_vdo_default rounded-pill"
                    data-toggle="modal" data-src="https://www.youtube.com/embed/VvHoHw5AWTk" data-target="#mdllVideo">
                    <svg class="mr-1" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
                      <g id="Group_6267" data-name="Group 6267" transform="translate(-3 -3)">
                        <circle id="Combined-Shape" cx="9" cy="9" r="9" transform="translate(3 3)" fill="#fd6b3b"
                          opacity="0.3" />
                        <path id="Path-10"
                          d="M11.158,15.873l3.992-3.482a.5.5,0,0,0,0-.753l-3.992-3.5a.5.5,0,0,0-.83.376V15.5a.5.5,0,0,0,.829.377Z"
                          fill="#fd6b3b" fill-rule="evenodd" />
                      </g>
                    </svg>
                    Discover Video
                  </button> --}}
                </div>
              </div>
              <div class="col-lg-6 ml-auto order-1 order-lg-1">
                <div class="illustration__ch">
                  <img class="img-fluid" src="{{ URL::asset('assets/img/charity/ch1.svg') }}">
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- End Banner -->



        <!-- Section save__nature -->
        <section class="services_section save__nature margin-t-12">
          <div class="container">
            <div class="row justify-content-center text-center">
              <div class="col-md-8 col-lg-5">
                <div class="title_sections">
                  <div class="before_title">
                    {{-- <span>Conserving</span> --}}
                    {{-- <span class="c-lightgreen">Nature</span> --}}
                  </div>
                  <h2>Comment ça marche ?</h2>
                  <p>processus de creation d'un CV sur Salisa</p>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
                <div class="items_serv">
                  <div class="media">
                    <div class="item-img">
                      <img src="../../assets/img/icons/phone.svg" alt="" />
                    </div>
                    <div class="media-body">
                      <div class="txt-small">
                        <span>Etape 1</span>
                      </div>
                      <h3>connexion au compte</h3>
                      <p>
                        connectez-vous à votre compte utilisateur en cliquant sur connexion, si vous ne possédez pas de compte, inscrivez-vous
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
                <div class="items_serv">
                  <div class="media">
                    <div class="item-img">
                      <img src="../../assets/img/icons/name.svg" alt="" />
                    </div>
                    <div class="media-body">
                      <div class="txt-small">
                        <span>Etape 2</span>
                      </div>
                      <h3>Remplir les champs</h3>
                      <p>
                        remplir tous les champs vides afin de constituer votre CV selon les normes,puis choisissez le modèle
                        de votre choix disponible
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
                <div class="items_serv">
                  <div class="media">
                    <div class="item-img">
                      <img src="../../assets/img/icons/discount.svg" alt="" />
                    </div>
                    <div class="media-body">
                      <div class="txt-small">
                        <span>Etape 3</span>
                      </div>
                      <h3>Telécharger votre CV</h3>
                      <p>
                       cette dernière étaque consiste à télechager le CV en version PDF une fois la procedure terminer
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- End. save__nature -->

        <!-- Start section__priorities -->
        {{-- <section class="section__priorities padding-t-12" id="Priorities">
          <div class="container">
            <div class="row">
              <div class="col-lg-7">
                <div class="illustration_pro" data-aos="fade-up" data-aos-delay="0">
                  <img class="img-fluid" src="../../assets/img/charity/ch2.svg">
                </div>
              </div>
              <div class="col-lg-4 ml-auto">
                <div class="title_sections">
                  <div class="before_title">
                    <span>Our</span>
                    <span class="c-lightgreen">Priorities</span>
                  </div>
                  <h2>A World Where People and Nature Thrive</h2>
                  <p>We work to meet this ambitious goal by focusing on these key areas of conservation.</p>
                </div>
                <div class="point__item">
                  <div class="row">
                    <div class="col-md-6 item__ico" data-aos="fade-up" data-aos-delay="0">
                      <div class="icon__ch">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21.5" height="23.585" viewBox="0 0 21.5 23.585">
                          <g id="_01" data-name="01" transform="translate(-943 -2486.387)">
                            <path id="Combined-Shape"
                              d="M11.906,22.119a1,1,0,1,1-1.225.707A1,1,0,0,1,11.906,22.119Zm4,0a1,1,0,1,1-1.225.707A1,1,0,0,1,15.906,22.119Zm-8,0a1,1,0,1,1-1.225.707A1,1,0,0,1,7.906,22.119ZM13,15a4,4,0,1,1,4-4A4,4,0,0,1,13,15Zm7.5-5.5H22a1.5,1.5,0,0,1,0,3H20.5a1.5,1.5,0,0,1,0-3ZM17.061,4.871l1.061-1.061a1.5,1.5,0,1,1,2.121,2.121L19.182,6.993a1.5,1.5,0,1,1-2.121-2.121ZM13,.5A1.5,1.5,0,0,1,14.5,2V3.5a1.5,1.5,0,0,1-3,0V2A1.5,1.5,0,0,1,13,.5ZM5.811,3.811a1.5,1.5,0,0,1,2.121,0L8.993,4.871A1.5,1.5,0,1,1,6.871,6.993L5.811,5.932A1.5,1.5,0,0,1,5.811,3.811Z"
                              transform="translate(941 2485.887)" fill="#0b2238" fill-rule="evenodd" opacity="0.3" />
                            <path id="Combined-Shape-2" data-name="Combined-Shape"
                              d="M4.747,19.043A6,6,0,1,1,13.811,12.5H16.25a3.75,3.75,0,0,1,0,7.5h-9A3.736,3.736,0,0,1,4.747,19.043Z"
                              transform="translate(941 2485.887)" fill="#0b2238" fill-rule="evenodd" />
                          </g>
                        </svg>
                      </div>
                      <h3>
                        Tackle Climate Change
                      </h3>
                    </div>
                    <div class="col-md-6 item__ico" data-aos="fade-up" data-aos-delay="100">
                      <div class="icon__ch">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="15.5" viewBox="0 0 21 15.5">
                          <g id="_02" data-name="02" transform="translate(-1.5 -4.5)">
                            <path id="Combined-Shape" d="M8,16a4,4,0,0,1,8,0ZM4,18H20a1,1,0,0,1,0,2H4a1,1,0,0,1,0-2Z"
                              fill="#0b2238" />
                            <path id="Oval"
                              d="M19.5,13H21a1.5,1.5,0,0,1,0,3H19.5a1.5,1.5,0,0,1,0-3ZM16.061,8.871l1.061-1.061a1.5,1.5,0,1,1,2.121,2.121l-1.061,1.061a1.5,1.5,0,1,1-2.121-2.121ZM3,13H4.5a1.5,1.5,0,0,1,0,3H3a1.5,1.5,0,0,1,0-3Zm9-8.5A1.5,1.5,0,0,1,13.5,6V7.5a1.5,1.5,0,0,1-3,0V6A1.5,1.5,0,0,1,12,4.5ZM4.811,7.811a1.5,1.5,0,0,1,2.121,0L7.993,8.871a1.5,1.5,0,1,1-2.121,2.121L4.811,9.932A1.5,1.5,0,0,1,4.811,7.811Z"
                              fill="#0b2238" opacity="0.3" />
                          </g>
                        </svg>

                      </div>
                      <h3>
                        Protect Land & Water
                      </h3>
                    </div>
                    <div class="col-md-6 item__ico" data-aos="fade-up" data-aos-delay="200">
                      <div class="icon__ch">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="20" viewBox="0 0 14 20">
                          <g id="_03" data-name="03" transform="translate(-5 -2)">
                            <path id="Oval-2" d="M12,19a7,7,0,0,0,7-7q0-3.866-7-10Q5,8.134,5,12A7,7,0,0,0,12,19Z"
                              fill="#0b2238" fill-rule="evenodd" opacity="0.3" />
                            <rect id="Rectangle" width="2" height="11" rx="1" transform="translate(11 11)"
                              fill="#0b2238" />
                          </g>
                        </svg>

                      </div>
                      <h3>
                        Provide Food & Water
                      </h3>
                    </div>
                    <div class="col-md-6 item__ico" data-aos="fade-up" data-aos-delay="300">
                      <div class="icon__ch">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17.328" viewBox="0 0 18 17.328">
                          <path id="_04" data-name="04"
                            d="M3.957,8.415l7.521-4.6a1,1,0,0,1,1.043,0l7.521,4.6A2,2,0,0,1,21,10.122V19a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V10.122A2,2,0,0,1,3.957,8.415ZM10,13a1,1,0,0,0-1,1v3a1,1,0,0,0,1,1h4a1,1,0,0,0,1-1V14a1,1,0,0,0-1-1Z"
                            transform="translate(-3 -3.672)" fill="#0b2238" fill-rule="evenodd" />
                        </svg>

                      </div>
                      <h3>
                        Build Healthy Cities
                      </h3>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section> --}}
        <!-- End. section__priorities -->

        <!-- Start section__stories -->
        <section class="section__stories padding-t-12" id="Stories">
          <div class="container">
            {{-- <div class="swip__topic">
              <!-- Swiper -->
              <div class="swiper-container swipe_basic_topic">
                <div class="swiper-wrapper">
                  <div class="swiper-slide">
                    <div class="item">
                      <div class="media">
                        <div class="ico__top">
                          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="20" viewBox="0 0 14 20">
                            <g id="_03" data-name="03" transform="translate(-5 -2)">
                              <path id="Oval-2" d="M12,19a7,7,0,0,0,7-7q0-3.866-7-10Q5,8.134,5,12A7,7,0,0,0,12,19Z"
                                fill-rule="evenodd" opacity="0.3"></path>
                              <rect id="Rectangle" width="2" height="11" rx="1" transform="translate(11 11)"></rect>
                            </g>
                          </svg>
                        </div>
                        <div class="media-body">
                          <div class="t_text">
                            <h3>Forests</h3>
                            <span>54 Topic</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="swiper-slide">
                    <div class="item">
                      <div class="media">
                        <div class="ico__top">
                          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16">
                            <g id="Group_6267" data-name="Group 6267" transform="translate(-2 -4)">
                              <path id="Combined-Shape"
                                d="M12,8a2,2,0,1,1,2-2A2,2,0,0,1,12,8ZM3,18H21a1,1,0,0,1,0,2H3a1,1,0,0,1,0-2Z"
                                fill="#fff" fill-rule="evenodd" opacity="0.3" />
                              <path id="Oval-38" d="M21,16A9,9,0,0,0,3,16Z" fill="#fff" fill-rule="evenodd" />
                            </g>
                          </svg>

                        </div>
                        <div class="media-body">
                          <div class="t_text">
                            <h3>Food</h3>
                            <span>23 Topic</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="swiper-slide">
                    <div class="item">
                      <div class="media">
                        <div class="ico__top">
                          <svg xmlns="http://www.w3.org/2000/svg" width="21.916" height="13" viewBox="0 0 21.916 13">
                            <g id="Group_6268" data-name="Group 6268" transform="translate(-1.494 -6)">
                              <path id="Combined-Shape"
                                d="M7.223,10.494a5.8,5.8,0,0,1,.669.035,5.8,5.8,0,0,1-.061,1.682,5.8,5.8,0,0,1,.061,1.682,5.8,5.8,0,0,1-.669.035,5.773,5.773,0,0,1-5.695,2.965A5.753,5.753,0,0,1,3.154,12.21,5.753,5.753,0,0,1,1.528,7.528a5.773,5.773,0,0,1,5.695,2.965Z"
                                fill="#fff" fill-rule="evenodd" opacity="0.3" />
                              <path id="Combined-Shape-2" data-name="Combined-Shape"
                                d="M14,6c3.813,0,7.211,3.149,9.409,6.6-2.2,3.255-5.6,6.4-9.409,6.4s-7.211-3.149-9.409-6.4C6.789,9.149,10.187,6,14,6Zm6,7a1,1,0,1,0-1-1A1,1,0,0,0,20,13Z"
                                fill="#fff" fill-rule="evenodd" />
                            </g>
                          </svg>
                        </div>
                        <div class="media-body">
                          <div class="t_text">
                            <h3>Oceans</h3>
                            <span>15 Topic</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="swiper-slide">
                    <div class="item">
                      <div class="media">
                        <div class="ico__top">
                          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="19" viewBox="0 0 22 19">
                            <g id="Group_6269" data-name="Group 6269" transform="translate(-1 -2)">
                              <path id="Combined-Shape"
                                d="M21.982,8.189a.993.993,0,0,1-.467.668l-5,3A1,1,0,0,1,16,12H8a1,1,0,0,1-.514-.143l-5-3a.993.993,0,0,1-.467-.668l-1-4.993A1,1,0,0,1,2.981,2.8l.634,3.168L6.293,3.293A1,1,0,0,1,7.707,4.707L4.613,7.8,8.277,10h7.446l3.664-2.2L16.293,4.707a1,1,0,0,1,1.414-1.414l2.679,2.679L21.019,2.8a1,1,0,0,1,1.961.392Zm-6.929.705a1,1,0,1,1,.894-1.789l3,1.5a1,1,0,0,1,.067,1.752l-2.5,1.5A1,1,0,0,1,16,12H8a1,1,0,0,1-.514-.143l-2.5-1.5a1,1,0,0,1,0-1.715l2.5-1.5A1,1,0,1,1,8.514,8.857L7.444,9.5l.833.5h7.446l.7-.42Z"
                                fill="#fff" opacity="0.3" />
                              <path id="Rectangle-192"
                                d="M9.855,10h4.289a2,2,0,0,1,1.88,2.683L13.342,20.06A1.428,1.428,0,0,1,12,21h0a1.428,1.428,0,0,1-1.342-.94L7.976,12.683A2,2,0,0,1,9.855,10Z"
                                fill="#fff" fill-rule="evenodd" />
                            </g>
                          </svg>
                        </div>
                        <div class="media-body">
                          <div class="t_text">
                            <h3>Animals</h3>
                            <span>13 Topic</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="swiper-slide">
                    <div class="item">
                      <div class="media">
                        <div class="ico__top">
                          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
                            <g id="Group_6272" data-name="Group 6272" transform="translate(-3 -3)">
                              <circle id="Oval" cx="9" cy="9" r="9" transform="translate(3 3)" opacity="0.3" />
                              <path id="Combined-Shape"
                                d="M11.736,21A9,9,0,0,1,3,12q0-.125,0-.249c.659.063,1.853.206,1.909.669.078.641,0,1.441.545,1.681s.7-.961,1.169-.641,1.714.629,1.714,1.195-.234,1.447,0,1.607A6.338,6.338,0,0,1,9.509,17.7c0,.16.329.975.231,1.286a4.411,4.411,0,0,1-.89,1.424A8.742,8.742,0,0,0,11.736,21ZM8.283,3.8A9.009,9.009,0,0,1,20.036,7.944a4.578,4.578,0,0,0,.2,1.689c.877,1.227-2.137,2.072-1.679,3.928.2.819-2,.559-2.543,1.326s-1.857.251-2.162.1-1.475.344-1.373-.491.813-.884,1.577-1.228,1.863-1.485,1.323-1.634a5.392,5.392,0,0,1-3.414-3.159c-.153-.03-.114-1.737-.775-1.786a8.832,8.832,0,0,1-1.984,0c-.967-.2-.763-.835-.916-2.21A2.545,2.545,0,0,1,8.283,3.8ZM21,11.877q0,.061,0,.123a9,9,0,0,1-8.91,9A9.137,9.137,0,0,0,21,11.877Z"
                                fill-rule="evenodd" opacity="0.3" />
                            </g>
                          </svg>
                        </div>
                        <div class="media-body">
                          <div class="t_text">
                            <h3>Livelihoods</h3>
                            <span>24 Topic</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="swiper-slide">
                    <div class="item">
                      <div class="media">
                        <div class="ico__top">
                          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="13" viewBox="0 0 20 13">
                            <g id="Group_6270" data-name="Group 6270" transform="translate(-2 -7)">
                              <path id="Combined-Shape"
                                d="M4.308,13A2.279,2.279,0,0,1,2,10.75Q2,9.507,4.308,7q2.308,2.507,2.308,3.75A2.279,2.279,0,0,1,4.308,13Zm15.385,0a2.279,2.279,0,0,1-2.308-2.25q0-1.243,2.308-3.75Q22,9.507,22,10.75A2.279,2.279,0,0,1,19.692,13ZM8.308,20A2.279,2.279,0,0,1,6,17.75Q6,16.507,8.308,14q2.308,2.507,2.308,3.75A2.279,2.279,0,0,1,8.308,20ZM16,20a2.279,2.279,0,0,1-2.308-2.25q0-1.243,2.308-3.75,2.308,2.507,2.308,3.75A2.279,2.279,0,0,1,16,20Z"
                                fill-rule="evenodd" opacity="0.3" />
                              <path id="Oval-2-Copy"
                                d="M12,13a2.279,2.279,0,0,0,2.308-2.25Q14.308,9.507,12,7,9.692,9.507,9.692,10.75A2.279,2.279,0,0,0,12,13Z"
                                fill-rule="evenodd" />
                            </g>
                          </svg>

                        </div>
                        <div class="media-body">
                          <div class="t_text">
                            <h3>Fresh Water</h3>
                            <span>7 Topic</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div> --}}
            <div class="swip__stories">
              <!-- Swiper -->
              <div class="swiper-container feature_strories">
                <div class="title_sections">
                  <h2>Modèle CV Récent</h2>
                </div>
                <div class="swiper-wrapper">
                  <div class="swiper-slide">
                    <a href="#" class="item">
                      <div class="img__nature">
                        <img src="{{ URL::asset('cv/cv-1-black.jpg') }}">
                      </div>
                      <div class="inf__txt">
                        <span>Classique</span>
                        <h3>Cv Nst 1</h3>
                        <time>09 Mai, 2022</time>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide">
                    <a href="#" class="item">
                      <div class="img__nature">
                        <img src="../../assets/img/charity/004.jpg">
                      </div>
                      <div class="inf__txt">
                        <span>Food</span>
                        <h3>Siting Wind Right for Wildlife</h3>
                        <time>Jul 06, 2020</time>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide">
                    <a href="#" class="item">
                      <div class="img__nature">
                        <img src="../../assets/img/charity/006.jpg">
                      </div>
                      <div class="inf__txt">
                        <span>Climate Change</span>
                        <h3>Siting Wind Right for Wildlife</h3>
                        <time>Jul 06, 2020</time>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide">
                    <a href="#" class="item">
                      <div class="img__nature">
                        <img src="../../assets/img/charity/007.jpg">
                      </div>
                      <div class="inf__txt">
                        <span>Animals</span>
                        <h3>Siting Wind Right for Wildlife</h3>
                        <time>Jul 06, 2020</time>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide">
                    <a href="#" class="item">
                      <div class="img__nature">
                        <img src="../../assets/img/charity/005.jpg">
                      </div>
                      <div class="inf__txt">
                        <span>Forests</span>
                        <h3>Siting Wind Right for Wildlife</h3>
                        <time>Jul 06, 2020</time>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide">
                    <a href="#" class="item">
                      <div class="img__nature">
                        <img src="../../assets/img/charity/004.jpg">
                      </div>
                      <div class="inf__txt">
                        <span>Food</span>
                        <h3>Siting Wind Right for Wildlife</h3>
                        <time>Jul 06, 2020</time>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide">
                    <a href="#" class="item">
                      <div class="img__nature">
                        <img src="../../assets/img/charity/006.jpg">
                      </div>
                      <div class="inf__txt">
                        <span>Climate Change</span>
                        <h3>Siting Wind Right for Wildlife</h3>
                        <time>Jul 06, 2020</time>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-slide">
                    <a href="#" class="item">
                      <div class="img__nature">
                        <img src="../../assets/img/charity/007.jpg">
                      </div>
                      <div class="inf__txt">
                        <span>Animals</span>
                        <h3>Siting Wind Right for Wildlife</h3>
                        <time>Jul 06, 2020</time>
                      </div>
                    </a>
                  </div>
                </div>

                <!-- Add Arrows -->
                <div class="swiper-button-next">
                  <i class="tio chevron_right"></i>
                </div>
                <div class="swiper-button-prev">
                  <i class="tio chevron_left"></i>
                </div>

              </div>

            </div>
          </div>
        </section>
        <!-- End. section__stories -->

        <!-- Start help__ch -->
        <section class="help__ch margin-t-5 padding-py-12">
          <div class="container">
            <div class="row justify-content-center text-center">
              <div class="col-md-8 col-lg-5">
                <div class="title_sections">
                  <div class="before_title">
                    <span class="c-lightgreen">How to help</span>
                  </div>
                  <h2>Voulez-vous contribués à l'evolution de la Plateforme </h2>
                  {{-- <p>Your backyard is full of nature's wonders that need your support.</p> --}}
                </div>
                <div class="back__img">
                  <img class="part__1" src="{{ URL::asset('assets/img/charity/part-1.svg') }}" alt="">
                  <img class="part__2" src="{{ URL::asset('assets/img/charity/part-2.svg') }}" alt="">
                </div>

                <div class="button__super">
                  <a href="#" class="btn btn_md_primary sweep_top sweep_letter rounded-pill bg-lightgreen c-white">
                    <div class="inside_item">
                      <span data-hover="Pesa 👋">Donation</span>
                    </div>
                  </a>
                  <a href="#" class="btn btn_md_primary rounded-pill border-1 bg-white c-dark">
                    Discover
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- Edm. help__ch -->

          <!-- Start creative_box_contact -->
        <section class="creative_box_contact padding-t-12">
          <div class="container">
            <div class="content">
              <div class="row justify-content-center text-center">
                <div class="col-lg-5">
                  <div class="title_sections_inner margin-b-4">
                    <h2 class="c-white" data-aos="fade-up" data-aos-delay="0">Avez-vous besoin de nos services ?</h2>
                    <p class="c-light" data-aos="fade-up" data-aos-delay="100">
                     Nous Sommes à votre dispositions pour des moments de bénédictions et de Grâces</p>
                  </div>
                  <a href="#" class="btn btn_xl_primary bg-red c-white rounded-8" data-aos="fade-up"
                    data-aos-delay="200">Contactez-nous</a>
                </div>
              </div>
            </div>

          </div>
        </section>
        <!-- End. creative_box_contact -->



      </main>


@endsection


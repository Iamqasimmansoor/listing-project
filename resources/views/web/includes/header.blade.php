<!-- Main Header Nav -->
<header class="header-nav nav-innerpage-style main-menu">
    <!-- Ace Responsive Menu -->
    <nav class="posr"> 
      <div class="container-fluid posr menu_bdrt1">
        <div class="row align-items-center justify-content-between">
          <div class="col-auto pe-0">
            <div class="d-flex align-items-center">
              <a class="header-logo pr30 pr5-xl" href="{{ route('web.list_business') }}"><img src="{{ asset('images/app-logo.png') }}" height="60" alt="Header Logo"></a>
            </div>
          </div>
          <div class="col-auto">
            <div class="d-flex align-items-center">
              <!-- Responsive Menu Structure-->
              <ul id="respMenu" class="ace-responsive-menu" data-menu-style="horizontal">
                <li><a class="list-item" href="{{ route('web.list_business') }}">List Business</a></li>
                <li class="visible_list"> <a class="list-item" href="javascript:void(0)"><span class="title">Requests</span></a>
                  <ul>
                    <li><a href="{{ route('web.add_business_request') }}">Add Business</a></li>
                    <li><a href="{{ route('web.edit_business_request') }}">Edit Business</a></li>
                    <li><a href="{{ route('web.del_business_request') }}">Delete Business</a></li>
                  </ul>
                </li>
                <li><a class="list-item" href="{{ route('web.faq') }}">Faq's</a></li>
                <li><a class="list-item" href="{{ route('web.about') }}">About</a></li>
                <li><a class="list-item" href="{{ route('web.contact') }}">Contact</a></li>
                <li><a class="list-item" href="{{ route('web.blogs') }}">Blogs</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </nav>
  </header>
  
  <!-- Filter Content In Hiddn SideBar -->
  <div class="lefttside-hidden-bar">
    <div class="hsidebar-header bdrb1">
      <h4 class="list-title">All filters</h4>
      <div class="sidebar-close-icon"><span class="far fa-times"></span></div>
    </div>
    <div class="hsidebar-content">
      <div class="widget-wrapper">
        <div class="sidebar-accordion">
          <div class="accordion" id="accordionExample2">
            <div class="card mb20 pb10">
              <div class="card-header active" id="headingZero">
                <h4>
                  <button class="btn btn-link ps-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseZero" aria-expanded="true" aria-controls="collapseZero">Delivery Time</button>
                </h4>
              </div>
              <div id="collapseZero" class="collapse show" aria-labelledby="headingZero" data-parent="#accordionExample">
                <div class="card-body card-body px-0 pt-0">
                  <div class="radio-element">
                    <div class="form-check d-flex align-items-center mb10">
                      <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1s">
                      <label class="form-check-label" for="flexRadioDefault1s">Express 24H</label><span class="right-tags">(1,945)</span>
                    </div>
                    <div class="form-check d-flex align-items-center mb10">
                      <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2s" checked="checked">
                      <label class="form-check-label" for="flexRadioDefault2s">Up to 3 days</label><span class="right-tags">(8,136)</span>
                    </div>
                    <div class="form-check d-flex align-items-center mb10">
                      <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault3s">
                      <label class="form-check-label" for="flexRadioDefault3s">Up to 7 days</label><span class="right-tags">(917)</span>
                    </div>
                    <div class="form-check d-flex align-items-center">
                      <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault4s">
                      <label class="form-check-label" for="flexRadioDefault4s">Anytime</label><span class="right-tags">(240)</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb20 pb0">
              <div class="card-header" id="headingOnes">
                <h4>
                  <button class="btn btn-link ps-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOnes" aria-expanded="true" aria-controls="collapseOnes">Budget</button>
                </h4>
              </div>
              <div id="collapseOnes" class="collapse" aria-labelledby="headingOnes" data-parent="#accordionExample">
                <div class="card-body card-body px-0 pt-0">
                  <!-- Range Slider Mobile Version -->
                  <div class="range-slider-style2">
                    <div class="range-wrapper">
                      <div class="mb10 mt15" id="slider"></div>
                      <div class="d-flex align-items-center justify-content-center">
                        <span id="slider-range-value1"></span><i class="fa-sharp fa-solid fa-minus mx-2 dark-color icon"></i>
                        <span id="slider-range-value2"></span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb20 pb5">
              <div class="card-header" id="headingTwos">
                <h4>
                  <button class="btn btn-link ps-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwos" aria-expanded="true" aria-controls="collapseTwos">Design Tool</button>
                </h4>
              </div>
              <div id="collapseTwos" class="collapse" aria-labelledby="headingTwos" data-parent="#accordionExample">
                <div class="card-body card-body px-0 pt-0">
                  <div class="checkbox-style1 mb15">
                    <label class="custom_checkbox">Adobe Photoshop
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(1,945)</span>
                    </label>
                    <label class="custom_checkbox">Figma
                      <input type="checkbox" checked="checked">
                      <span class="checkmark"></span>
                      <span class="right-tags">(8,136)</span>
                    </label>
                    <label class="custom_checkbox">Sketch
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(917)</span>
                    </label>
                    <label class="custom_checkbox">Adobe XD
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(240)</span>
                    </label>
                    <label class="custom_checkbox">Balsamiq
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">((2,460)</span>
                    </label>
                  </div>
                  <a class="text-thm" href="#">+20 more</a>
                </div>
              </div>
            </div>
            <div class="card mb20 pb5">
              <div class="card-header" id="headingThrees">
                <h4>
                  <button class="btn btn-link ps-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThrees" aria-expanded="true" aria-controls="collapseThrees">Location</button>
                </h4>
              </div>
              <div id="collapseThrees" class="collapse" aria-labelledby="headingThrees" data-parent="#accordionExample">
                <div class="card-body card-body px-0 pt-0">
                  <div class="search_area mb15">
                    <input type="text" class="form-control" placeholder="What are you looking for?">
                    <label><span class="flaticon-loupe"></span></label>
                  </div>
                  <div class="checkbox-style1 mb15">
                    <label class="custom_checkbox">United States
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(1,945)</span>
                    </label>
                    <label class="custom_checkbox">United Kingdom
                      <input type="checkbox" checked="checked">
                      <span class="checkmark"></span>
                      <span class="right-tags">(8,136)</span>
                    </label>
                    <label class="custom_checkbox">Canada
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(917)</span>
                    </label>
                    <label class="custom_checkbox">Germany
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(240)</span>
                    </label>
                    <label class="custom_checkbox">Turkey
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">((2,460)</span>
                    </label>
                  </div>
                  <a class="text-thm" href="#">+20 more</a>
                </div>
              </div>
            </div>
            <div class="card mb20 pb5">
              <div class="card-header" id="headingFours">
                <h4>
                  <button class="btn btn-link ps-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFours" aria-expanded="true" aria-controls="collapseFours">Speaks</button>
                </h4>
              </div>
              <div id="collapseFours" class="collapse" aria-labelledby="headingFours" data-parent="#accordionExample">
                <div class="card-body card-body px-0 pt-0">
                  <div class="checkbox-style1 mb15">
                    <label class="custom_checkbox">Turkish
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(1,945)</span>
                    </label>
                    <label class="custom_checkbox">English
                      <input type="checkbox" checked="checked">
                      <span class="checkmark"></span>
                      <span class="right-tags">(8,136)</span>
                    </label>
                    <label class="custom_checkbox">Italian
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(917)</span>
                    </label>
                    <label class="custom_checkbox">Spanish
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(240)</span>
                    </label>
                  </div>
                  <a class="text-thm" href="#">+20 more</a>
                </div>
              </div>
            </div>
            <div class="card mb20 pb0">
              <div class="card-header" id="headingFives">
                <h4>
                  <button class="btn btn-link ps-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFives" aria-expanded="true" aria-controls="collapseFives">Level</button>
                </h4>
              </div>
              <div id="collapseFives" class="collapse" aria-labelledby="headingFives" data-parent="#accordionExample">
                <div class="card-body card-body px-0 pt-0">
                  <div class="checkbox-style1">
                    <label class="custom_checkbox">Top Rated Seller
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(1,945)</span>
                    </label>
                    <label class="custom_checkbox">Level Two
                      <input type="checkbox" checked="checked">
                      <span class="checkmark"></span>
                      <span class="right-tags">(8,136)</span>
                    </label>
                    <label class="custom_checkbox">Level One
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(917)</span>
                    </label>
                    <label class="custom_checkbox">New Seller
                      <input type="checkbox">
                      <span class="checkmark"></span>
                      <span class="right-tags">(240)</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Filter Content In Hiddn SideBar -->
  <div class="hiddenbar-body-ovelay"></div>

  <!-- Mobile Nav  -->
  <div id="page" class="mobilie_header_nav stylehome1">
    <div class="mobile-menu">
      <div class="header bdrb1">
        <div class="menu_and_widgets">
          <div class="mobile_menu_bar d-flex justify-content-between align-items-center">
            <a class="mobile_logo" href="{{ route('web.list_business') }}"><img src="{{ asset('images/app-logo.png') }}" height="60" alt="logo"></a>
            <div class="right-side text-end">
              <a class="menubar ml30" href="#menu"><img src="{{ asset('images/mobile-dark-nav-icon.svg') }}" alt="icon"></a>
            </div>
          </div>
        </div>
        <div class="posr"><div class="mobile_menu_close_btn"><span class="far fa-times"></span></div></div>
      </div>
    </div>
    <!-- /.mobile-menu -->
    <nav id="menu" class="">
      <ul>
        <li>
            <a href="{{ route('web.list_business') }}">List Business</a>
        </li>
        <li><span>Requests</span>
          <ul>
            <li><a href="{{ route('web.add_business_request') }}">Add Business</a></li>
            <li><a href="{{ route('web.del_business_request') }}">Edit Business</a></li>
            <li><a href="{{ route('web.edit_business_request') }}">Delete Business</a></li>
          </ul>
        </li>
        <li>
            <a href="{{ route('web.faq') }}">Faq's</a>
        </li>
        <li>
            <a href="{{ route('web.about') }}">About</a>
        </li>
        <li>
            <a href="{{ route('web.contact') }}">Contact</a>
        </li>
        <li>
            <a href="{{ route('web.blogs') }}">Blogs</a>
        </li>
        <!-- Only for Mobile View -->
      </ul>
    </nav>
  </div>
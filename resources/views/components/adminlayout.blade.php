<!DOCTYPE html >
<html lang="en">
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content=" user panel"/>
    <meta name="keywords" content="user panel"/>
    <meta name="author" content="pixelstrap"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Dashboard</title>
    <!-- Favicon icon-->
    <link rel="icon" href="{{asset('public/assets/images/favicon.png')}}" type="image/x-icon"/>
    <link rel="shortcut icon" href="{{asset('public/assets/images/favicon.png')}}" type="image/x-icon"/>
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/"/>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&amp;display=swap" rel="stylesheet"/>
    <!-- Flag icon css -->
    <link rel="stylesheet" href="{{asset('public/assets/css/vendors/flag-icon.css')}}"/>
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{asset('public/assets/css/iconly-icon.css')}}"/>
    <link rel="stylesheet" href="{{asset('public/assets/css/bulk-style.css')}}"/>
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{asset('public/assets/css/themify.css')}}"/>
    <!--fontawesome-->
    <link rel="stylesheet" href="{{asset('public/assets/css/fontawesome-min.css')}}"/>


    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/css/vendors/datatables.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/css/vendors/datatable-extension.css')}}">


    <!-- Whether Icon css-->
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/css/vendors/weather-icons/weather-icons.min.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/css/vendors/scrollbar.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/css/vendors/date-picker.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/css/vendors/slick.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('public/assets/css/vendors/slick-theme.css')}}"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />


     <!-- App css -->
    
    <link id="color" rel="stylesheet" href="{{asset('public/assets/css/color-1.css')}}" media="screen"/>
    <link rel="stylesheet" href="{{asset('public/assets/css/style.css')}}"/>
    <style>
 .setting-sidebar .customizer-body .color-body .color-img {
    position: relative;
    border: 5px solid rgba(48, 142, 135, 0.3);
    border-radius: 10px;
    width: 100%;
}
.customizer-footer {
  display: none !important;
}

.btn.btn-primary.buttons-pdf.buttons-html5 {
  display: none !important;
}



      </style>
  </head>
  <body>
    <!-- page-wrapper Start-->

    <!-- tap on top starts-->
    <div class="tap-top"><i class="fa-solid fa-arrow-up"></i></div>
    <!-- tap on tap ends-->

    <!-- loader-->
    <div class="loader-wrapper">
      <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
    </div>
    <div class="page-wrapper compact-wrapper" id="pageWrapper"> 
      <header class="page-header row">
        <div class="logo-wrapper d-flex align-items-center col-auto"><a href="#"><img class="light-logo img-fluid" src="{{asset('public/assets/images/logo/logo1.png')}}" alt="logo"/><img class="dark-logo img-fluid" src="{{asset('public/assets/images/logo/logo-dark.png')}}" alt="logo"/></a><a class="close-btn toggle-sidebar" href="javascript:void(0)">
         <i class="fa-solid fa-list-alt" aria-hidden="true"></i>  
        </a></div>
        <div class="page-main-header col">
          <div class="header-left">
            <form class="form-inline search-full col" action="#" method="get">
              <div class="form-group w-100">
                <div class="Typeahead Typeahead--twitterUsers">
                  <div class="u-posRelative">
                    <input class="demo-input Typeahead-input form-control-plaintext w-100" type="text" placeholder="Search Admiro .." name="q" title="" autofocus="autofocus"/>
                    <div class="spinner-border Typeahead-spinner" role="status"><span class="sr-only">Loading...</span></div><i class="close-search" data-feather="x"></i>
                  </div>
                  <div class="Typeahead-menu"></div>
                </div>
              </div>
            </form>
            </div>
          <div class="nav-right">
            <ul class="header-right"> 
              <li class="custom-dropdown">
                <div class="translate_wrapper">
                  
              </li>
             
              <li>  <a class="dark-mode" href="javascript:void(0)">
                   <i class="fa-solid fa-moon"></i> </a></li>
              
              <li class="custom-dropdown"><a href="javascript:void(0)">
                 <i class="fa-solid fa-bell"></i>

                </a><span class="badge rounded-pill badge-primary">4</span>
                <div class="custom-menu notification-dropdown py-0 overflow-hidden">
                  <h3 class="title bg-primary-light dropdown-title">Notification <span class="font-primary">View all</span></h3>
                  <ul class="activity-timeline">
                    <li class="d-flex align-items-start">
                      <div class="activity-line"></div>
                      <div class="activity-dot-primary"></div>
                      <div class="flex-grow-1">
                        <h6 class="f-w-600 font-primary">30-04-2024<span>Today</span><span class="circle-dot-primary float-end">
                            <svg class="circle-color">
                              <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#circle"></use>
                            </svg></span></h6>
                        <h5>Alice Goodwin</h5>
                        <p class="mb-0">Fashion should be fun. It shouldn't be labelled intellectual.</p>
                      </div>
                    </li>
                                  <li class="d-flex align-items-start">
                                    <div class="activity-dot-secondary"></div>
                                    <div class="flex-grow-1">
                                      <h6 class="f-w-600 font-secondary">28-06-2024<span>1 hour ago</span><span class="float-end circle-dot-secondary">
                                          <svg class="circle-color">
                                            <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#circle"></use>
                                          </svg></span></h6>
                                      <h5>Herry Venter</h5>
                                      <p>I am convinced that there can be luxury in simplicity.</p>
                                    </div>
                                  </li>
                                  <li class="d-flex align-items-start">
                                    <div class="activity-dot-primary"></div>
                                    <div class="flex-grow-1">
                                      <h6 class="f-w-600 font-primary">04-08-2024<span>Today</span><span class="float-end circle-dot-primary">
                                          <svg class="circle-color">
                                            <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#circle"></use>
                                          </svg></span></h6>
                                      <h5>Loain Deo</h5>
                                      <p>I feel that things happen for open new opportunities.</p>
                                    </div>
                                  </li>
                                  <li class="d-flex align-items-start">
                                    <div class="activity-dot-secondary"></div>
                                    <div class="flex-grow-1">
                                      <h6 class="f-w-600 font-secondary">12-11-2024<span>Yesterday</span><span class="float-end circle-dot-secondary">
                                          <svg class="circle-color">
                                            <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#circle"></use>
                                          </svg></span></h6>
                                      <h5>Fenter Jessy</h5>
                                      <p>Sometimes the simplest things are the most profound.</p>
                                    </div>
                                  </li>
                  </ul>
                </div>
              </li>
              <li><a class="full-screen" href="javascript:void(0)"> 
                <i class="fas fa-vector-square"></i>
                </a></li>
             

              <li class="profile-nav custom-dropdown">
                <div class="user-wrap">
                  <div class="user-img"><img src="{{asset('public/assets/images/profile.png')}}" alt="user"/></div>
                  <div class="user-content">

                    <h6>@if (Auth::guard('admin')->check())
                      <h6>{{ ucwords(Auth::guard('admin')->user()->name) }}</h6>
                  @elseif (Auth::check())
                      <h6>{{ ucwords(Auth::user()->name) }}</h6>
                  @else
                      <h6>User is not authenticated</h6>
                  @endif
                  </h6>
                    <p class="mb-0">Admin<i class="fa-solid fa-chevron-down"></i></p>
                  </div>
                </div>
                <div class="custom-menu overflow-hidden">
                  <ul class="profile-body">
                    <li class="d-flex"> 
                     <i class="fa-solid fa-user"></i>

                      <a class="ms-2" href="{{ url('/profile/edit') }}">Update Profile</a>
                    </li>
                   <li class="d-flex"> 
                     <i class="fa-solid fa-lock"></i>

                      <a class="ms-2" href="{{ url('/profile/enable_authentication') }}">Enable 2FA</a>
                    </li>
                    
                    <li class="d-flex">
                      <i class="fa-solid fa-sign-out"></i>
                      <a class="ms-2" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                          Logout
                      </a>
                  </li>

                  </ul>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </header>
      <!-- Page Body Start-->
      <div class="page-body-wrapper"> 
        <!-- Page sidebar start-->
        <aside class="page-sidebar"> 
          <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
          <div class="main-sidebar" id="main-sidebar">
            <ul class="sidebar-menu" id="simple-bar">
              <li class="pin-title sidebar-main-title">  
                <div> 
                  <h5 class="sidebar-title f-w-700">Pinned</h5>
                </div>
              </li>
              <li class="sidebar-main-title">
                <div>
                  <h5 class="lan-1 f-w-700 sidebar-title">Admin Dashboard</h5>

                </div>
              </li>
             

              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('index') }}"> 
                 <i class="fa-solid fa-gauge"></i>

                  <h6 class="f-w-600">Dashboard</h6></a></li>
              
               <li class="sidebar-main-title">
                <div>
                  <h5 class="f-w-700 sidebar-title pt-3">Documents</h5>
                </div>
               </li>

               <li class="sidebar-list"><a class="sidebar-link" href="{{ url('documents')}}"> 
                <i class="fa-solid fa-server"></i>

                  <h6 class="f-w-600"> Documents</h6></a></li>

                <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/documents/pending')}}"> 
                <i class="fa-solid fa-server"></i>

                  <h6 class="f-w-600"> Pending User Document</h6></a></li>
             

                   <li class="sidebar-main-title">
                <div>
                  <h5 class="f-w-700 sidebar-title pt-3">Offers</h5>
                </div>
               </li>
                <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/add-offer')}}"> 
                <i class=" fa-solid fa-credit-card"></i>
                <h6 class="f-w-600"> Offers</h6></a></li>
              
              <li class="sidebar-main-title">
                <div>
                  <h5 class="f-w-700 sidebar-title pt-3">Orders</h5>
                </div>
              </li>

               <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/orders')}}"> 
                <i class=" fa-solid fa-credit-card"></i>
                <h6 class="f-w-600"> Orders</h6></a></li>

                <li class="sidebar-main-title">
                <div>
                  <h5 class="f-w-700 sidebar-title pt-3">Services</h5>
                </div>
              </li>

               <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)">
                 <i class="fa-solid fa-thumbtack"></i>
                  <h6 class="lan-3">Reports</h6>
                   <i class="fa-solid fa-arrow-right"></i>
                  </a>
                <ul class="sidebar-submenu">
                  <li> <a href="{{ url('admin/logs')}}">Admin Login/Logout Report</a></li>
                  <li><a href="#">Records update record</a></li>
                  <li> <a href="#">Audit Report</a></li>
                </ul>
              </li>


{{--                
              <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)">
                 <i class="fa-solid fa-plus" aria-hidden="true"></i>

                  <h6 class="f-w-600">Value Added Services</h6> <i class="fa-solid fa-arrow-right"></i></a>
                <ul class="sidebar-submenu">
                  <li> <a href="#">WaaS</a></li>
                  <li> <a href="#">L-MaaS</a></li>
                </ul>
              </li> --}}
            
{{--              
             <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="#">
                  <i class="fa-solid fa-phone" aria-hidden="true"></i>
                  <h6 class="f-w-600">Contacts Us  </h6></a></li>
                  
              
              <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="#">
                 
                 <i class="fa-solid fa-comments" aria-hidden="true"></i>
              <h6 class="f-w-600">Feedback</h6></a></li> --}}
             
           
             <li class="sidebar-list">
              <i class="fa-solid fa-thumbtack"></i>
              <a class="sidebar-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="fa-solid fa-sign-out" aria-hidden="true"></i>
                  <h6 class="f-w-600">Logout</h6>
              </a>
          </li>



            </ul>
          </div>

          <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </aside>
          <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
              @csrf
          </form>

        {{$slot}}
        
          <footer class="footer"> 
          <div class="container-fluid">
            <div class="row"> 
              <div class="col-md-6 footer-copyright">
                <p class="mb-0">Copyright 2024 © Intileo Technology.</p>
              </div>
              <div class="col-md-6">
                <p class="float-end mb-0">Hand crafted &amp; made with
                  <svg class="svg-color footer-icon">
                    <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#heart"></use>
                  </svg>
                </p>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <!-- jquery-->
    <script src="{{asset('public/assets/js/vendors/jquery/jquery.min.js')}}"></script>
    <!-- bootstrap js-->
    <script src="{{asset('public/assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js')}}" defer=""></script>
    <script src="{{asset('public/assets/js/vendors/bootstrap/dist/js/popper.min.js')}}" defer=""></script>
    <!--fontawesome-->
    <script src="{{asset('public/assets/js/vendors/font-awesome/fontawesome-min.js')}}"></script>
    <!-- sidebar -->
    <script src="{{asset('public/assets/js/sidebar.js')}}"></script>
    <!-- config-->
    <script src="{{asset('public/assets/js/config.js')}}"></script>
    <!-- apex-->
    <script src="{{asset('public/assets/js/chart/apex-chart/apex-chart.js')}}"></script>
    <script src="{{asset('public/assets/js/chart/apex-chart/stock-prices.js')}}"></script>
    <!-- scrollbar-->
    <script src="{{asset('public/assets/js/scrollbar/simplebar.js')}}"></script>
    <script src="{{asset('public/assets/js/scrollbar/custom.js')}}"></script>
    <!-- slick-->
    <script src="{{asset('public/assets/js/slick/slick.min.js')}}"></script>
    <script src="{{asset('public/assets/js/slick/slick.js')}}"></script>
    <!-- date picker-->
    <script src="{{asset('public/assets/js/datepicker/date-picker/datepicker.js')}}"></script>
    <script src="{{asset('public/assets/js/datepicker/date-picker/datepicker.en.js')}}"></script>
    <script src="{{asset('public/assets/js/datepicker/date-picker/datepicker.custom.js')}}"></script>
    <!-- data_table-->
    <script src="{{asset('public/assets/js/js-datatables/datatables/jquery.dataTables.min.js')}}"></script>
    <!-- page_datatable-->
    <script src="{{asset('public/assets/js/js-datatables/datatables/datatable.custom.js')}}"></script>
    <!-- page_datatable1-->
    <script src="{{asset('public/assets/js/js-datatables/datatables/datatable.custom1.js')}}"></script>
    <!-- page_datatable-->
    <script src="{{asset('public/assets/js/datatable/datatables/datatable.custom.js')}}"></script>
    <!-- theme_customizer-->
    <script src="{{asset('public/assets/js/theme-customizer/customizer.js')}}"></script>
    <!-- dashboard_3-->
    <script src="{{asset('public/assets/js/dashboard/dashboard_3.js')}}"></script>
    <!-- echart_pie-->
    <script src="{{asset('public/assets/js/chart/echart/pie-chart/facePrint.js')}}"></script>
    <script src="{{asset('public/assets/js/chart/echart/pie-chart/testHelper.js')}}"></script>
    <script src="{{asset('public/assets/js/chart/echart/pie-chart/custom-transition-texture.js')}}"></script>
    <script src="{{asset('public/assets/js/chart/echart/data/symbols.js')}}"></script>
    <!-- morrischart-->
    <script src="{{asset('public/assets/js/chart/morris-chart/raphael.js')}}"></script>
    <script src="{{asset('public/assets/js/chart/morris-chart/morris.js')}}"> </script>
    <script src="{{asset('public/assets/js/chart/morris-chart/prettify.min.js')}}"></script>
    <!-- custom script -->



    <script src="{{asset('public/assets/js/script.js')}}"></script>
    <script src="{{asset('public/assets//js/datatable/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/jszip.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/buttons.colVis.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/pdfmake.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/vfs_fonts.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.autoFill.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.select.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/buttons.bootstrap4.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/buttons.html5.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/buttons.print.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/responsive.bootstrap4.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.keyTable.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.colReorder.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.fixedHeader.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.rowReorder.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/dataTables.scroller.min.js')}}"></script>
    <script src="{{asset('public/assets/js/datatable/datatable-extension/custom.js')}}"></script>


  </body>

</html>
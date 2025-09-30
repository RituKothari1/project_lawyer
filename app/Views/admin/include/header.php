
<body>
  <div class="loader"></div><!DOCTYPE html>
<html lang="en">


<!-- Mirrored from radixtouch.in/templates/admin/aegis/source/dark/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 04 Feb 2020 05:06:45 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Lawyer</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>css/app.min.css">
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>bundles/prism/prism.css">
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>bundles/jqvmap/dist/jqvmap.min.css">
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>bundles/weather-icon/css/weather-icons.min.css">
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>bundles/weather-icon/css/weather-icons-wind.min.css">
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>bundles/summernote/summernote-bs4.css">
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/datatables.min.css">
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
  
  <!-- Template CSS -->
 
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>css/style.css">
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>css/components.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="<?= site_url().ADMIN_ASSETS_URL?>css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='<?= site_url().ADMIN_ASSETS_URL?>img/favicon.ico' />
</head>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar">
        <div class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg
									collapse-btn"> <i data-feather="align-justify"></i></a></li>
            <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                <i data-feather="maximize"></i>
              </a></li>
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">
          
          <li class="dropdown"><a href="#" data-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="<?= site_url().ADMIN_ASSETS_URL?>img/user.png"
                class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
              <div class="dropdown-title">Hello Sarah Smith</div>
              <a href="profile.html" class="dropdown-item has-icon"> <i class="far
										fa-user"></i> Profile
              </a>
              <div class="dropdown-divider"></div>
              <a href="auth-login.html" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
      </nav>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="index.html"> <img alt="image" src="<?= site_url().ADMIN_ASSETS_URL?>img/logo.png" class="header-logo" /> <span
                class="logo-name">LAWYER FINDER</span>
            </a>
          </div>
          <div class="sidebar-user">
            <div class="sidebar-user-picture">
              <img alt="image" src="<?= site_url().ADMIN_ASSETS_URL?>img/userbig.png">
            </div>
            <div class="sidebar-user-details">
              <div class="user-name">Sarah Smith</div>
              <div class="user-role">Administrator</div>
            </div>
          </div>
          <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li class="dropdown active">
              <a href="#" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
              
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Admin</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('admin/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('admin/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Lawyer</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('lawyer/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('lawyer/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>LawyerCategory</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('lawyercategory/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('lawyercategory/view');?>">View</a></li>
              </ul>
            </li>


            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Case</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('cases/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('cases/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>CaseHistory</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('caseHistory/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('caseHistory/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Appointment</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('appoinment/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('appoinment/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Customer</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('customer/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('customer/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Contact</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('contact/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('contact/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Document</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('document/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('document/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Feedback</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('feedback/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('feedback/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>City</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('city/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>State</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('state/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>User</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('user/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('user/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Payment</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('payment/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('payment/view');?>">View</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#" class="nav-link has-dropdown"><i data-feather="briefcase"></i><span>Auth</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="<?= site_url('auth/add');?>">Add</a></li>
                <li><a class="nav-link" href="<?= site_url('auth/view');?>">View</a></li>
              </ul>
            </li>

            
          </ul>
        </aside>
      </div>
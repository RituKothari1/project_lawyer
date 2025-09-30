<!DOCTYPE html>
<html lang="en">

<head>
	<title>Lawyer Finder | Home</title>
	<meta charset="UTF-8">
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no">
	<meta name="format-detection" content="address=no">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<!-- Favicon -->
	<link rel="shortcut icon" href="img/favicon/favicon.ico" type="image/x-icon">
	<link rel="apple-touch-icon" href="img/favicon/apple-icon-57x57.png">
	<link rel="apple-touch-icon" sizes="72x72" href="img/favicon/apple-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="114x114" href="img/favicon/apple-icon-114x114.png">

	<!-- Bootstrap grid -->
	<link rel="stylesheet" href="<?= site_url().CLIENT_ASSETS_URL?>css/bootstrap-grid.min.css">

	<!-- Normalize -->
	<link rel="stylesheet" href="<?= site_url().CLIENT_ASSETS_URL?>css/normalize.css">

	<!-- Font Awesome -->
	<link rel="stylesheet" href="<?= site_url().CLIENT_ASSETS_URL?>css/font-awesome.min.css">

	<!-- Main style -->
	<link rel="stylesheet" href="<?= site_url().CLIENT_ASSETS_URL?>css/style.css">

	<!-- REVOLUTION STYLE SHEETS -->
	<link rel="stylesheet" type="text/css" href="<?= site_url().CLIENT_ASSETS_URL?>revolution/css/settings.css">
	<link rel="stylesheet" type="text/css" href="<?= site_url().CLIENT_ASSETS_URL?>revolution/css/layers.css">
	<link rel="stylesheet" type="text/css" href="<?= site_url().CLIENT_ASSETS_URL?>revolution/css/navigation.css">

	<!-- JQuery -->
	<script src="<?= site_url().CLIENT_ASSETS_URL?>js/jquery/jquery-2.2.4.min.js"></script>

	<!-- REVOLUTION JS FILES -->
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/jquery.themepunch.tools.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/jquery.themepunch.revolution.min.js"></script>

	<!-- SLIDER REVOLUTION 5.0 EXTENSIONS
        (Load Extensions only on Local File Systems !
        The following part can be removed on Server for On Demand Loading) -->
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.actions.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.carousel.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.migration.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.navigation.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.parallax.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
	<script src="<?= site_url().CLIENT_ASSETS_URL?>revolution/js/extensions/revolution.extension.video.min.js"></script>

</head>

<body>

	<div class="wrapp-content">

		<!-- Header -->
		<header class="wrapp-header">
			<div class="info-block-01">
				<div class="container-fluid">
					<div class="row">
						<div class="col-md-8 col-lg-8 col-xl-5 text-md-center">
							<div class="info-block-01__address-wrapp">
								<p class="info-block-01__address">121 King Street, Melbourne , Australia</p>
							</div>
							<a class="info-block-01__email" href="mailto:info@company.com">info@company.com</a>
						</div>
						<div class="col-md-4 col-lg-4 col-xl-7">
							<ul class="social-list-02">
								<li>
									<a href="#">
										<i class="fa fa-twitter" aria-hidden="true"></i>
									</a>
								</li>
								<li>
									<a href="#">
										<i class="fa fa-facebook" aria-hidden="true"></i>
									</a>
								</li>
								<li>
									<a href="#">
										<i class="fa fa-linkedin" aria-hidden="true"></i>
									</a>
								</li>
								<li>
									<a href="#">
										<i class="fa fa-instagram" aria-hidden="true"></i>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="header-content">
				<div class="container-fluid">
					<div class="row">
						<div class="col-12 col-md-12 col-lg-2 col-xs-4">
							<div class="logo-img">
								<a href="<?= site_url('/')?>">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/header_logo_light.png" alt="">
								</a>
							</div>
						</div>
						<div class="col-12 col-md-12 col-lg-10 col-xs-8">
							<div class="header-content-block">
								<nav class="main-nav">
									<div class="main-nav__btn-wrapp">
										<div class="main-nav__btn">
											<div class="icon-left"></div>
											<div class="icon-right"></div>
										</div>
									</div>
								<ul class="main-nav__list">
										<li class="menu-item current-menu-ancestor">
											<a href="<?= site_url('/')?>">Home</a>											
										</li>
									
										<li class="menu-item">
											<a href="<?= site_url('team')?>">Team</a>
										</li>
										<li>
											<a href="<?= site_url('cases')?>">Cases</a>
										</li>
							

										<?php if (isset($_SESSION['user_login'])){?>
											<li class="menu-item">
											<a href="<?= site_url('appointmentDetails')?>">Appointment</a>											
										</li>
										<?php }?>

										<li class="menu-item">
											<a href="<?= site_url('contacts')?>">Contacts</a>											
										</li>
										<li class="menu-item">
											<a href="<?= site_url('about')?>">About Us</a>
										</li>

										<?php if(isset($_SESSION['user_login'])){?>
										
										            <li class="menu-item">
													<a href="<?= site_url('profile')?>">
										          <i class='fa fa-user' aria-hidden="true"></i></a>
											<ul>
								
												<li><a href="<?= site_url('profile')?>">Profile</a></li>
												<li><a href="<?= site_url('logout')?>">Logout</a></li>
											</ul>
										</li>
										<?php }else
										        {?>
											<li class="menu-item">
												<a href="#">
													<i class='fa fa-user' aria-hidden="true"></i></a>
													<ul>
								                     <li><a href="<?= site_url('login')?>">Login</a></li>
								                     <li><a href="<?= site_url('register')?>">Register</a></li>
							                         </ul>
													 <?php }
													 ?>
									</ul>
												</nav>
							       
								 <div class="search-block">
									<button class="search-icon-btn">Search</button>
									<div class="search-block__dropdown">
										<form action="#" class="search-block__form">
											<input class="search-block__input" type="text" name="search_btn" placeholder="Search...">
											<button class="search-block__btn" type="button">Search</button>
										</form>
									</div>
								</div>
							</ul>
							</nav>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>
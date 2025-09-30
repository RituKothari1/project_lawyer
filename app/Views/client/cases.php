
<?php include 'include/header.php';?>

<main class="content-row">
			<div class="page-header page-header--01 page-header-06">
				<div class="container">
					<div class="row">
						<div class="col">
							<h4 class="page-subtitle">Leading Criminal Defense Lawyer Team</h4>
							<h2 class="page-title">Cases</h2>
						</div>
					</div>
				</div>
			</div>
			<div class="gallery-wrapp">
				<div class="container">
					<div class="row">
					<div class="col">
					<div class="gallery-01-btn-wrapp gallery-01-filters">
					<a href="#" class="gallery-01-btn is-checked" data-filter="*">All</a>
					<?php foreach($caseData as $caseRow){ ?>            
						<?=$caseRow['caseType'];?>

						<?php }?>

						<!-- 
								 <a href="#" class="gallery-01-btn is-checked" data-filter="*">All</a>
								<a href="#" class="gallery-01-btn" data-filter=".corporate">Corporate</a>
								<a href="#" class="gallery-01-btn" data-filter=".banking">Banking &amp; Finance</a>
								<a href="#" class="gallery-01-btn" data-filter=".intellectual-property">Intellectual Property</a>
								<a href="#" class="gallery-01-btn" data-filter=".dispute-resolution">Dispute Resolution</a> -->
							</div>
						</div>
					</div>
				</div>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				<br>
				 <div class="container">	
				<div class="row">
					<div class="col">
						<div class="team-block team-block--01">
						<?php foreach($caseData as $caseRow){ ?>
							<div class="team-block__item">
								<figure class="team-block__item-img">
									<a href="<?=site_url('casedetail/'.$caseRow['caseID'])?>">
									<img height="200px" src="<?=base_url() .$caseRow['image'] ?>" alt="">
									</a>
								</figure>								
								<div class="team-block__item-content">
									<h3 class="team-block__item-title"><?= $caseRow['caseType'];?></h3>
									<p class="team-block__item-subtitle"><?= $caseRow['caseDetail'];?></p>
								</div>
							</div>
							<?php }?>
						</div>
					</div>
				</div>
			</div>	


				<!-- <div class="container-fluid gallery-wrapp--01">
					<div class="gallery-01 row no-gutters">
						<div class="gallery-01__item col col-sm-6 col-md-3 corporate banking">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_01.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Corporate</h4>
										<h3 class="gallery-01__item-title">Court House </h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 banking intellectual-property">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_02.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Lorem ipsum</h4>
										<h3 class="gallery-01__item-title">Dolor sit amet</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 intellectual-property banking">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_03.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Praesent dictum</h4>
										<h3 class="gallery-01__item-title">Ligula facilisis</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 dispute-resolution intellectual-property">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_04.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Morbi</h4>
										<h3 class="gallery-01__item-title">In dolor eget</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 corporate banking">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_05.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Quam</h4>
										<h3 class="gallery-01__item-title">Tristique commodo</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 banking intellectual-property">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_06.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Cras</h4>
										<h3 class="gallery-01__item-title">Aliquam vulputate</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 intellectual-property banking">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_07.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Sed</h4>
										<h3 class="gallery-01__item-title">Aliquam vulputate</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 dispute-resolution">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_08.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Sed</h4>
										<h3 class="gallery-01__item-title">Bibendum et sapien</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 corporate intellectual-property">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_09.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Pellentesque</h4>
										<h3 class="gallery-01__item-title">Feugiat placerat massa</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 banking ">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_10.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Phasellus</h4>
										<h3 class="gallery-01__item-title">Pellentesque sit amet</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 intellectual-property">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_11.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Maximus</h4>
										<h3 class="gallery-01__item-title">Suspendisse mollis</h3>
									</div>
								</a>
							</figure>
						</div>
						<div class="gallery-01__item col col-sm-6 col-md-3 dispute-resolution banking">
							<figure class="gallery-01__item-img">
								<a href="single_case.html">
									<img src="<?= site_url().CLIENT_ASSETS_URL?>img/gallery/gallery_12.jpg" alt="">
									<div class="gallery-01__item-content">
										<h4 class="gallery-01__item-subtitle">Aliquam mattis</h4>
										<h3 class="gallery-01__item-title">Fermentum</h3>
									</div>
								</a>
							</figure>
						</div>
					</div>
				</div>
			</div> -->
			<div class="color-block-03 color-block-03--01">
				<div class="container">
					<div class="row">
						<div class="col-lg-4 col-xl-4">
							<h4 class="subscribe-box-title">Stay Always In Touch</h4>
						</div>
						<div class="col-lg-8 col-xl-8">
							<form class="subscribe-box" action="./">
								<input class="subscribe-box__text" type="text" placeholder="Enter Your Email Address">
								<button class="subscribe-box__btn" type="button">Subscribe</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</main>

        <?php include 'include/footer.php';?>

<?php include 'include/header.php';?>


<!-- Content -->
<main class="content-row">
			<div class="page-header page-header-08">
				<div class="container">
					<div class="row">
						<div class="col">
							<h4 class="page-subtitle">Leading Criminal Defense Lawyer Team</h4>
							<h2 class="page-title">Team</h2>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="row">
					<div class="col">
						<h2 class="content-title-02">Only Qualified Attorneys</h2>
						<div class="content-subtitle-02">
							<p>Our commitment and dedication to continually move forward enables us to improve our
								<br> representation and provide you with a service you can’t find anywhere else. </p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-4">
						<div class="icon-box-02">
							<figure class="icon-box-02__img">
								<img src="img/icon/icon_box_04.png" alt="">
							</figure>
							<div class="icon-box-02__content">
								<h3 class="icon-box-02__title">Best Legal Defence</h3>
								<p class="icon-box-02__text">Our criminal defense attorneys will protect your rights in court.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="icon-box-02">
							<figure class="icon-box-02__img">
								<img src="img/icon/icon_box_05.png" alt="">
							</figure>
							<div class="icon-box-02__content">
								<h3 class="icon-box-02__title">Only Skilled Attorneys</h3>
								<p class="icon-box-02__text">We have best skilled attorneys with extensive backgrounds.</p>
							</div>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="icon-box-02">
							<figure class="icon-box-02__img">
								<img src="img/icon/icon_box_06.png" alt="">
							</figure>
							<div class="icon-box-02__content">
								<h3 class="icon-box-02__title">Strive for Excellence</h3>
								<p class="icon-box-02__text">We have received more than 150 jury and court trial victories.</p>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col">
						<div class="indents-15"></div>
					</div>
				</div>
			</div>

			<div class="full-block-06">
				<div class="container">
					<div class="row">
						<div class="col-lg-6">
							<div class="full-block-06__content">
								<h2 class="full-block-06__title">Why O’Connor Group?</h2>
								<p class="full-block-06__text">If you have been arrested, you need a knowledgeable, determined criminal defense attorney supporting you. We defend many clients against charges of robbery, sexual assault, murder, and other serious crimes.</p>
								<button class="full-block-06__btn" type="button">Read more</button>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="color-block-01 color-block-01--02">
				<div class="container">
					<div class="row">
						<div class="col">
							<div class="indents-20"></div>
						</div>
					</div>
					<div class="row">
						<div class="col-xl-3">
							<h2 class="content-title-01">Meet Our Attorneys</h2>
						</div>
						<div class="col-xl-9">
							<div class="content-text-01">
								<p>We bring each client a combination of deep industry knowledge and expert perspectives from other industries on the challenge at stake, to offer our clients fresh perspectives and breakthrough business insights.</p>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col">
							<div class="indents-70 indents-xl-25"></div>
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
			<div class="container">	
				<div class="row">
					<div class="col">
						<div class="team-block team-block--01">
						<?php foreach($lawyerData as $lawyerRow){ ?>
							<div class="team-block__item">
								<figure class="team-block__item-img">
									<a href="<?=site_url('lawyerdetail/'.$lawyerRow['lawyerID'])?>">
									<img height="200px" src="<?=base_url() .$lawyerRow['image'] ?>" alt="">
									</a>
								</figure>								
								<div class="team-block__item-content">
									<h3 class="team-block__item-title"><?= $lawyerRow['lawyerName'];?></h3>
									<p class="team-block__item-subtitle"><?= $lawyerRow['qualification'];?></p>
								</div>
							</div>
							<?php }?>
						</div>
					</div>
				</div>
			</div>	

			<br><br>

							<!-- <div class="team-block team-block--02">
								<div class="team-block__item">
									<figure class="team-block__item-img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/team_img/team_img_01.jpg" alt="">
										</a>
									</figure>
									<div class="team-block__item-content">
										<h3 class="team-block__item-title">Peter Abrams</h3>
										<p class="team-block__item-subtitle">partner | New York</p>
									</div>
								</div>
								<div class="team-block__item">
									<figure class="team-block__item-img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/team_img/team_img_02.jpg" alt="">
										</a>
									</figure>
									<div class="team-block__item-content">
										<h3 class="team-block__item-title">Sarah Johnson</h3>
										<p class="team-block__item-subtitle">partner | New York</p>
									</div>
								</div>
								<div class="team-block__item">
									<figure class="team-block__item-img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/team_img/team_img_03.jpg" alt="">
										</a>
									</figure>
									<div class="team-block__item-content">
										<h3 class="team-block__item-title">John Abrams</h3>
										<p class="team-block__item-subtitle">partner | New York</p>
									</div>
								</div>
								<div class="team-block__item">
									<figure class="team-block__item-img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/team_img/team_img_04.jpg" alt="">
										</a>
									</figure>
									<div class="team-block__item-content">
										<h3 class="team-block__item-title">Samantha Ford</h3>
										<p class="team-block__item-subtitle">partner | New York</p>
									</div>
								</div>
								<div class="team-block__item">
									<figure class="team-block__item-img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/team_img/team_img_05.jpg" alt="">
										</a>
									</figure>
									<div class="team-block__item-content">
										<h3 class="team-block__item-title">Martin Williams</h3>
										<p class="team-block__item-subtitle">of counsel | New York</p>
									</div>
								</div>
								<div class="team-block__item">
									<figure class="team-block__item-img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/team_img/team_img_06.jpg" alt="">
										</a>
									</figure>
									<div class="team-block__item-content">
										<h3 class="team-block__item-title">Emma Stoun</h3>
										<p class="team-block__item-subtitle">partner | New York</p>
									</div>
								</div>
								<div class="team-block__item">
									<figure class="team-block__item-img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/team_img/team_img_07.jpg" alt="">
										</a>
									</figure>
									<div class="team-block__item-content">
										<h3 class="team-block__item-title">Harry Walker</h3>
										<p class="team-block__item-subtitle">of counsel | New York</p>
									</div>
								</div>
								<div class="team-block__item">
									<figure class="team-block__item-img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/team_img/team_img_08.jpg" alt="">
										</a>
									</figure>
									<div class="team-block__item-content">
										<h3 class="team-block__item-title">Irene Oswald</h3>
										<p class="team-block__item-subtitle">associate | New York</p>
									</div>
								</div>
							</div> -->
			               <!-- <div class="color-block-02">
				<div class="att-logo-wrapper">
					<div class="container">
						<div class="row">
							<div class="col">
								<div class="indents-97"></div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<img class="att-logo" src="<?= site_url().CLIENT_ASSETS_URL?>img/att_logo/att_logo_01.png" alt="">
							</div>
							<div class="col-md-3">
								<img class="att-logo" src="<?= site_url().CLIENT_ASSETS_URL?>img/att_logo/att_logo_02.png" alt="">
							</div>
							<div class="col-md-3">
								<img class="att-logo" src="<?= site_url().CLIENT_ASSETS_URL?>img/att_logo/att_logo_03.png" alt="">
							</div>
							<div class="col-md-3">
								<img class="att-logo" src="<?= site_url().CLIENT_ASSETS_URL?>img/att_logo/att_logo_04.png" alt="">
							</div>
						</div>
					</div>
				</div>
			                </div> -->
			<div class="container">
				<div class="row">
					<div class="col">
						<div class="indents-39"></div>
					</div>
				</div>
				<div class="row">
					<div class="col">
						<h2 class="content-title-02">Recent News</h2>
						<div class="content-subtitle-02">
							<p>We offer our clients fresh perspectives and breakthrough business insights.</p>
						</div>
					</div>
				</div>
				<br>
				<br>
				<div class="row">
					<div class="col-8 col-md-6 col-lg-4">
						<div class="recent-news-post">
							<figure class="recent-news-post__img">
								<img src="<?= site_url().CLIENT_ASSETS_URL?>img/recent_news/recent_news_01.jpg" alt="">
							</figure>
							<div class="recent-news-post__content">
								<div class="recent-news-user">
									<figure class="recent-news-user__img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/user_img/user_img_04.jpg" alt="">
										</a>
									</figure>
									<p class="recent-news-user__text">By
										<a href="#">Ben Moss</a>
									</p>
								</div>
								<div class="recent-news-post__text-wrapp">
									<div class="recent-news-post__backend-block">
										<h4 class="recent-news-post__title">
											<a href="#">US Sues California Over Immigration Laws</a>
										</h4>
										<div class="recent-news-post__text">
											<p>Our Company is the world’s leading manufacturer. We are also a leading financial services provider. We are in it for the long haul—for our customers and for our world. </p>
										</div>
									</div>
									<div class="recent-news-post__front-block">
										<h4 class="recent-news-post__title">
											<a href="#">US Sues California Over Immigration Laws</a>
										</h4>
									</div>
								</div>
								<div class="recent-news-post__meta">
									<a href="#" class="recent-news-post__meta-category">COMMENTARY</a>
									<span class="recent-post-divider"></span>
									<p class="recent-news-post__meta-date">12/01/2019</p>
									<div class="share-icon-wrapp">
										<span class="share-icon">
											<i class="fa fa-share-alt" aria-hidden="true"></i>
										</span>
										<ul class="share-list">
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
					</div>
					<div class="col-12 col-md-6 col-lg-4">
						<div class="recent-news-post">
							<figure class="recent-news-post__img">
								<img src="<?= site_url().CLIENT_ASSETS_URL?>img/recent_news/recent_news_02.jpg" alt="">
							</figure>
							<div class="recent-news-post__content">
								<div class="recent-news-user">
									<figure class="recent-news-user__img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/user_img/user_img_05.jpg" alt="">
										</a>
									</figure>
									<p class="recent-news-user__text">By
										<a href="#">Ben Moss</a>
									</p>
								</div>
								<div class="recent-news-post__text-wrapp">
									<div class="recent-news-post__backend-block">
										<h4 class="recent-news-post__title">
											<a href="#">Special Master Delays High-Stakes Report on $75M Class Action Fee Request</a>
										</h4>
										<div class="recent-news-post__text">
											<p>Our Company is the world’s leading manufacturer. We are also a leading financial services provider. We are in it for the long haul—for our customers and for our world. </p>
										</div>
									</div>
									<div class="recent-news-post__front-block">
										<h4 class="recent-news-post__title">
											<a href="#">Special Master Delays High-Stakes Report on $75M Class Action Fee Request</a>
										</h4>
									</div>
								</div>
								<div class="recent-news-post__meta">
									<a href="#" class="recent-news-post__meta-category">Musings</a>
									<span class="recent-post-divider"></span>
									<p class="recent-news-post__meta-date">12/01/2019</p>
									<div class="share-icon-wrapp">
										<span class="share-icon">
											<i class="fa fa-share-alt" aria-hidden="true"></i>
										</span>
										<ul class="share-list">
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
					</div>
					<div class="col-12 col-md-6 col-lg-4">
						<div class="recent-news-post">
							<figure class="recent-news-post__img">
								<img src="<?= site_url().CLIENT_ASSETS_URL?>img/recent_news/recent_news_03.jpg" alt="">
							</figure>
							<div class="recent-news-post__content">
								<div class="recent-news-user">
									<figure class="recent-news-user__img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/user_img/user_img_06.jpg" alt="">
										</a>
									</figure>
									<p class="recent-news-user__text">By
										<a href="#">Carla Johnson</a>
									</p>
								</div>
								<div class="recent-news-post__text-wrapp">
									<div class="recent-news-post__backend-block">
										<h4 class="recent-news-post__title">
											<a href="#">So You’ve Had a Compliance Breach—Now What?</a>
										</h4>
										<div class="recent-news-post__text">
											<p>Our Company is the world’s leading manufacturer. We are also a leading financial services provider. We are in it for the long haul—for our customers and for our world. </p>
										</div>
									</div>
									<div class="recent-news-post__front-block">
										<h4 class="recent-news-post__title">
											<a href="#">So You’ve Had a Compliance Breach—Now What?</a>
										</h4>
									</div>
								</div>
								<div class="recent-news-post__meta">
									<a href="#" class="recent-news-post__meta-category">News</a>
									<span class="recent-post-divider"></span>
									<p class="recent-news-post__meta-date">12/01/2019</p>
									<div class="share-icon-wrapp">
										<span class="share-icon">
											<i class="fa fa-share-alt" aria-hidden="true"></i>
										</span>
										<ul class="share-list">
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
					</div>
					<div class="col-12 col-md-6 col-lg-4 d-lg-none">
						<div class="recent-news-post">
							<figure class="recent-news-post__img">
								<img src="<?= site_url().CLIENT_ASSETS_URL?>img/recent_news/recent_news_04.jpg" alt="">
							</figure>
							<div class="recent-news-post__content">
								<div class="recent-news-user">
									<figure class="recent-news-user__img">
										<a href="#">
											<img src="<?= site_url().CLIENT_ASSETS_URL?>img/user_img/user_img_06.jpg" alt="">
										</a>
									</figure>
									<p class="recent-news-user__text">By
										<a href="#">Carla Johnson</a>
									</p>
								</div>
								<div class="recent-news-post__text-wrapp">
									<div class="recent-news-post__backend-block">
										<h4 class="recent-news-post__title">
											<a href="#">Lorem ipsum dolor sit amet, consectetur</a>
										</h4>
										<div class="recent-news-post__text">
											<p>Phasellus non justo quis leo sodales bibendum. Suspendisse potenti. Fusce ut varius tellus. Phasellus leo orci, gravida vel nulla a, tincidunt ornare purus.</p>
										</div>
									</div>
									<div class="recent-news-post__front-block">
										<h4 class="recent-news-post__title">
											<a href="#">Lorem ipsum dolor sit amet, consectetur</a>
										</h4>
									</div>
								</div>
								<div class="recent-news-post__meta">
									<a href="#" class="recent-news-post__meta-category">News</a>
									<span class="recent-post-divider"></span>
									<p class="recent-news-post__meta-date">12/01/2019</p>
									<div class="share-icon-wrapp">
										<span class="share-icon">
											<i class="fa fa-share-alt" aria-hidden="true"></i>
										</span>
										<ul class="share-list">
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
					</div>
				</div>
				<div class="row">
					<div class="col">
						<div class="indents-80"></div>
					</div>
				</div>
			</div>
		</main>

        <?php include 'include/footer.php';?>


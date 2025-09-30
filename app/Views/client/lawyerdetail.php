<?php include 'include/header.php';?>


<!-- Content -->
<main class="content-row">
			<div class="page-header page-header-04">
				<div class="container">
					<div class="row">
						<div class="col">
							<h4 class="page-subtitle">Leading Criminal Defense Lawyer Team</h4>
							<h2 class="page-title"><?=$lawyerDetailData['lawyerName']?></h2>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="row">
					<div class="col-md-3">
						<h3 class="content-title--04">Our Attorneys</h3>
						<ul class="sidebar-menu-list list-01">
							<?php foreach($allLawyerData as $lawyerRow){ ?>
							<li class="<?=$lawyerRow['lawyerID'] == $lawyerDetailData['lawyerID'] ?'active':'' ?>" >
								<a href="<?=site_url('lawyerDetail/'.$lawyerRow['lawyerID'])?>"><?= $lawyerRow['lawyerName']?></a>
							</li>
							<?php }?>
						</ul>
					</div>
					<div class="col-md-9">
						<div class="row">
							<div class="col-lg-6">
								<div class="indents-15"></div>
								<div class="single-team-img">
									<img src="<?=site_url().$lawyerDetailData['image']?>"height="500px" width="300%" alt="">
									<a href="#" class="vcard-btn">VCard</a>
								</div>
								<div class="indents-lg-30"></div>
							</div>
							<div class="col-lg-6">
								<h2 class="content-title--01 content-title--02"><?=$lawyerDetailData['lawyerName']?></h2>
								<ul class="single-team-list-01">
									<li>
										<span>Qualification:</span> <?=$lawyerDetailData['qualification']?></li>
									<li>
										<span>Practice Areas:</span> Criminal Defence, Federal Attorney, DUI Defence, Expungements</li>
									<li>
										<span>Experience:</span> <?=$lawyerDetailData['experience']?> Years</li>
									<li>
										<span>Location:</span> Fargo Bank, 355 S Grand Ave, Los Angeles, CA 90071</li>
									<li>
										<span>Email:</span>
										<a href="<?=$lawyerDetailData['email']?>"><?=$lawyerDetailData['email']?></a>
									</li>
									<li>
										<span>Phone:</span><?=$lawyerDetailData['contactNo1']?> , <?=$lawyerDetailData['contactNo2']?></li>
									<li>
										<span>Charges:</span>Rs. <?=$lawyerDetailData['charges']?> </li>
								</ul>
							
								<p class="profile-link">
								<a class="button-02" href="<?=site_url('appoinmentDetails')?>" style=" color:black">MAKE AN APPOINTMENT</a>

								</p>
							</div>
						</div>
						
					</div>
				</div>
			</div>
		</main>

        <?php include 'include/footer.php';?>

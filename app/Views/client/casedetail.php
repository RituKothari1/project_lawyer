
<?php include 'include/header.php';?>


<!-- Content -->
<main class="content-row">
			<div class="page-header page-header-04">
				<div class="container">
					<div class="row">
						<div class="col">
							<h4 class="page-subtitle">Leading Criminal Defense case Team</h4>
							<h2 class="page-title"><?=$caseDetailData['caseType']?></h2>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="row">
					<div class="col-md-3">
						<h3 class="content-title--04">Our Attorneys</h3>
						<ul class="sidebar-menu-list list-01">
							<?php foreach($caseData as $caseRow){ ?>
							<li class="<?=$caseRow['caseID'] == $caseDetailData['caseID'] ?'active':'' ?>" >
								<a href="<?=site_url('caseDetail/'.$caseRow['caseID'])?>"><?= $caseRow['caseType']?></a>
							</li>
							<?php }?>
						</ul>
					</div>
					<div class="col-md-9">
						<div class="row">
							<div class="col-lg-6">
								<div class="indents-15"></div>
								<div class="single-team-img">
									<img src="<?=site_url().$caseDetailData['image']?>"height="500px" width="300%" alt="">
									<a href="#" class="vcard-btn">VCard</a>
								</div>
								<div class="indents-lg-30"></div>
							</div>
							<div class="col-lg-6">
								<h2 class="content-title--01 content-title--02"><?=$caseDetailData['caseType']?></h2>
								<ul class="single-team-list-01">
									<li>
										<span>Lawyer:</span> <?=$caseDetailData['lawyerID']?></li>
									
									<li>
										<span>File No:</span> <?=$caseDetailData['fileNo']?> </li>
									
									<li>
										<span>Case No:</span>
										<a href="<?=$caseDetailData['caseNo']?>"><?=$caseDetailData['caseNo']?></a>
									</li>
									<li>
										<span>Case Details:</span><?=$caseDetailData['caseDetail']?> </li>
									<li>
										<span>Charges:</span>Rs. <?=$caseDetailData['estimateCost']?> </li>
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

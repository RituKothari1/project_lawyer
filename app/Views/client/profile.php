<?php include 'include/header.php';?>



<main class="content-row">
       <div class ="page-header page-header-02">
        <div class="container">
            <div class="row">
                <div class="col">
                <h4 class="page-subtitle">Leading Criminal Defense Lawyer Team</h4>
                <h2 class="page-title">Dashboard</h2>
                </div>
            </div>
        </div>
       </div>


      

<div class="container">
        <div class="row">
            <div class=col-md-3>
                <div class="card">
                <h3 class="content-title--04"><?=$customerData['customerName']?></h3>
                    <ul class="sidebar-menu-list">
                        <li>
                            <a href="<?= site_url('profile')?>">
                                <i class="fa fa-columns"></i>
                                <span>Dashboard</span></a>
                        </li>

                        <li>
                            <a href="<?= site_url('appointmentlist')?>">
                                <i class="fa fa-calendar"></i>
                                <span>Appointments</span></a>
                        </li>

                        <li>
                            <a href="<?= site_url('profileSetting')?>">
                                <i class="fa fa-user"></i>
                                <span>Profile Settings</span></a>
                        </li>

                        <li>
                            <a href="<?= site_url('changePassword')?>">
                                <i class="fa fa-lock"></i>
                                <span>Change Password</span></a>
                        </li>

                        <li>
                            <a href="<?= site_url('logout')?>">
                                <i class="fa fa-sign-out"></i>
                                <span>Logout</span></a>
                        </li>

                    </ul>
                </div>
            </div>
            

           
            <div class="row"> 
              <div class="col-lg-4 col-xl-6">
                 <div class="icon-box-01 icon-box-01--icon-01">
                        <h4 class="icon-box-01__title">Appointment</h4>
                        <p class="icon-box-01__text"><?= $appoinmentCount;?></p>
                 </div>
              </div> 
                          
              <div class="col-lg-4 col-xl-6">
                 <div class="icon-box-01 icon-box-01--icon-02">
                        <h4 class="icon-box-01__title">Cases</h4>
                        <p class="icon-box-01__text"><?= $caseCount;?></p>
                 </div>
              </div>
              </div>

         </div>
         </div>
              
       


       
       
</main>

<?php include 'include/footer.php';?>
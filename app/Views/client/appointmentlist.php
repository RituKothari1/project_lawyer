 
 <style>
.section{
    margin-bottom:20px;
}

.appointment{
    border:1px solid #ddd;
    padding: 10px;
    margin-bottom: 10px;
    background-color: #f9f9f9;
}
 </style>

<?php include 'include/header.php';?>
<main class="content-row">
      <div class="page-header page-header-07">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h4 class="page-subtitle">Leading Criminal Defense Lawyer Team</h4>
                    <h2 class="page-title">Appointment List</h2>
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
             <div class="col-md-9 col-lg-6-col-xl-9">
                <div class="appointments">
                    <div class="appointment-list">
                        <div class="profile-info-widget">
                            <div class="profile-det-info">
                                <?php  foreach($appoinmentData as $appoinmentRow){?>
                                <div class="appointment">
                                    <h3><?=$appoinmentRow['lawyerName']?></h3>
                                    <div class="patient-details">
                                        <?php
                                        $date = new DateTime($appoinmentRow['date']);
                                        $date=$date->format('F j, Y');
                                        $time = new DateTime($appoinmentRow['time']);
                                        $time=$time->format('g:i A');
                                        ?> 
                                        Date : <i class="far fa-clock"></i> <?=$date?><br/></br>
                                        Time : <?=$time?><br/></br>
                                        Subject : <?=$appoinmentRow['status']?><br/></br>
                                        Details : <?=$appoinmentRow['subject']?>
                                    </div>
                                </div>
                                <?php  }?>
                            </div>
                                </div>
                    </div>
                </div>
             </div>
        </div>
      </div>
</main>
<?php include 'include/footer.php';?>
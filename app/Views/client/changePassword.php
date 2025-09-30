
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
                    <h2 class="page-title">Change Password</h2>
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

            <form action="<?=site_url('updatePassword')?>" method="post">
                                                                <div class="row">                                                                        
                                                                        <div class="col-9">
                                                                            <div>
                                                                            <label>Old Password :</label>
                                                                            <input type="password" placeholder="Old Password" id="oldPassword" name="oldPassword">
                                                                            </div><br>
                                                                            <div>
                                                                            <label>New Password :</label>
                                                                            <input type="password" placeholder="New Password" id="newPassword" name="newPassword">
                                                                            </div><br>
                                                                            <div>
                                                                            <label>Confirm Password :</label>
                                                                            <input type="password" placeholder="Confirm Password" id="confirmPassword" name="confirmPassword">
                                                                            </div>

                                                                            <br>
                                                                       <button class="appointment-btn-01" type="submit">Submit</button>
                               
                                                                           
                                                                        </div>
                  </form>
</main>
<?php include 'include/footer.php';?>

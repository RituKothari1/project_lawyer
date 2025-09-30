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
                    <h2 class="page-title">Profile Setting</h2>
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

            <div class="col-9 avail-time">
                <div class="mb-12">
                       <form action="<?=site_url('updateProfile')?>" method="post">
                                       <div class ="appointment-input-box-01">
                                        <span class="available-appoinment">Customer Name:</span>
                                        <input type="text" class="appointment-input" name="customerName" id="customerName" value="<?=$customerData['customerName']?>">
                                     </div>

                                     <div class ="appointment-input-box-02">
                                        <span class="available-appoinment">E-mail:</span>
                                        <input type="email" class="appointment-input" name="email" id="email" value="<?=$customerData['email']?>">
                                     </div>

                                     <div class ="appointment-input-box-01">
                                        <span class="available-appoinment">Contact 1:</span>
                                        <input type="number" class="appointment-input" name="contactNo1" id="contactNo1" value="<?=$customerData['contactNo1']?>">
                                     </div>

                                     <div class ="appointment-input-box-02">
                                        <span class="available-appoinment">Contact 2:</span>
                                        <input type="number" class="appointment-input" name="contactNo2" id="contactNo2" value="<?=$customerData['contactNo2']?>">
                                     </div>

                                     <div class ="appointment-input-box-01">
                                        <span class="available-appoinment">Address:</span>
                                        <input type="text" class="appointment-input" name="address" id="address" value="<?=$customerData['address']?>">
                                     </div>

                                     <div class ="appointment-input-box-02">
                                        <span class="available-appoinment">City:</span>
                                        <input type="text" class="appointment-input" name="cityID" id="cityID" value="<?=$customerData['cityID']?>">
                                     </div>

                                     <div class ="appointment-input-box-01">
                                        <span class="available-appoinment">State:</span>
                                        <input type="text" class="appointment-input" name="stateID" id="stateID" value="<?=$customerData['stateID']?>">
                                     </div>

                                     <div class ="appointment-input-box-02">
                                        <span class="available-appoinment">Pincode:</span>
                                        <input type="text" class="appointment-input" name="pincode" id="pincode" value="<?=$customerData['pincode']?>">
                                     </div>
                                     <br> 
                                     <button class="appointment-btn-01" type="submit">Save Changes</button>
                            </form>                  

                  </div>
                </div>
                </div>
          

           
</main>
<?php include 'include/footer.php';?>

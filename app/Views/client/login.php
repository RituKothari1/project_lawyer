
<?php include 'include/header.php';?>
<!-- Content -->
<main class="content-row">
                <div class="page-header page-header-09">
                        <div class="container">
                                <div class="row">
                                        <div class="col">
                                                <h4 class="page-subtitle">Leading Criminal Defense Lawyer Team</h4>
                                                <h2 class="page-title">Login</h2>
                                        </div>
                                </div>
                        </div>
                </div>
                <div class="container contacts_wrap  pb60" >
                        
                        <h2 class="full-block-03__title">Login</h2>
                        <div class="row">                                
                                <div class="col-md-12">
                                        <div class="contact_form">
                                                <div id="note"></div>
                                                <div id="fields">
                                                <?php
                                                
                                                $loginError = session()->getFlashdata('loginError');
                                                echo '<span style="color:red"> '.$loginError.'</span>';
                                        ?>
                                                        <form action="<?=site_url('login')?>" method="post">
                                                                <div class="row">                                                                        
                                                                        <div class="col-md-9"><input type="text" name="userName" id="userName"  placeholder="Enter Your Name *" /></div>
                                                                        <div class="col-md-9"><input type="password" name="password" id="password" placeholder="Enter Your Password *" /></div>
                                                                        <div class="col-md-9">
                                                                                <input type="submit" value="Login">
                                                                        </div>
                                                                </div>
                                                        </form>
                                                </div>
                                        </div>
                                </div>
                        </div>
                </div>
        </main>
        <?php include 'include/footer.php';?>



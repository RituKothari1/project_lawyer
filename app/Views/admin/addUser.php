<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('user/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add User</h4>
                            </div>
                            <div class="card-body">
                            <div class="form-group">
                                   
                                <div class="form-group">
                                    <label> User Name</label>
                                    <input type="text" name="userName" class="form-control" required="">
                                </div>

                               
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="tel" name="phone" class="form-control" required="">
                                </div>


                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('user/update')?>" method="post">
                                <input type="hidden" name="userID" value="<?= $userData['userID']?>"/>
                            <div class="card-header">
                                <h4>Update user</h4>
                            </div>
                            <div class="card-body">

                            <div class="form-group">
                                    <label>userID</label>
                                    <input type="text" name="userID" value="<?= $userData['userID']?>" class="form-control" required="">
                                </div>
                                <div class="form-group">
                                    <label> User Name</label>
                                    <input type="text" name="userName" value="<?= $userData['userName']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" value="<?= $userData['email']?>" class="form-control" required="">
                                </div>
            
            
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="tel" name="phone" value="<?= $userData['phone']?>" class="form-control" required="">
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php include('include/footer.php')?>
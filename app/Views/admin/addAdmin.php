<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('admin/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add Admin</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>UserName</label>
                                    <input type="text" name="userName" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required="">
                                </div>
                                

                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('admin/update')?>" method="post">
                                <input type="hidden" name="adminID" value="<?= $adminData['adminID']?>"/>
                            <div class="card-header">
                                <h4>Update Admin</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>UserName</label>
                                    <input type="text" name="userName" value="<?= $adminData['userName']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" value="<?= $adminData['password']?>" class="form-control" required="">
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
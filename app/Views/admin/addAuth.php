<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('auth/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add Auth</h4>
                            </div>
                            <div class="card-body">
                            <select class="form-control" name="userID" id="userID">
                                  <option value="0">Select User</option>
                                  <?php foreach($userData as $user) { ?>
                                  <option value ="<?= $user['userID']?>"><?=$user['userName']?></option>
                                  <?php }?>
                                </select>
                                <br>

                                <div class="form-group">
                                    <label>  UserName</label>
                                    <input type="text" name="Name" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>  UserType</label>
                                    <input type="text" name="userType" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" required="">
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
                            <form action="<?= site_url('auth/update')?>" method="post">
                                <input type="hidden" name="authID" value="<?= $authData['authID']?>"/>
                            <div class="card-header">
                                <h4>Update Auth</h4>
                            </div>
                            <div class="card-body">
                            <select class="form-control"  name="userID" id="userID"> 
                                 <option value="0">Select user</option>
                                 <?php foreach($userData as $user) { ?>
                                 <option value ="<?=$user['userID']?>" <?=$user['userID']==$authData['userID']?"selected":""?>><?=$user['userName']?></option>
                                 <?php }?>
                                 </select>
                                   <br> 
                                 
                                   <div class="form-group">
                                    <label>  UserName</label>
                                    <input type="text" name="Name" value="<?= $authData['Name']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label> UserType</label>
                                    <input type="text" name="userType" value="<?= $authData['userType']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" value="<?= $authData['email']?>" class="form-control" required="">
                                </div>
                    
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" value="<?= $authData['password']?>" class="form-control" required="">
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
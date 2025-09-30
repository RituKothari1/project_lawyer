<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('contact/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add Contact</h4>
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
                                    <label> First Name</label>
                                    <input type="text" name="firstName" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label> Last Name</label>
                                    <input type="text" name="lastName" class="form-control" required="">
                                </div>

                               
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>ContactNo</label>
                                    <input type="tel" name="contactNo" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Subject</label>
                                    <input type="tel" name="subject" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Message</label>
                                    <input type="text" name="message" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Status</label>
                                    <input type="text" name="status" class="form-control" required="">
                                </div>

                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('contact/update')?>" method="post">
                                <input type="hidden" name="contactID" value="<?= $contactData['contactID']?>"/>
                            <div class="card-header">
                                <h4>Update contact</h4>
                            </div>
                            <div class="card-body">

                            <select class="form-control"  name="userID" id="userID"> 
                                 <option value="0">Select User</option>
                                 <?php foreach($userData as $user) { ?>
                                 <option value ="<?=$user['userID']?>" <?=$user['userID']==$contactData['userID']?"selected":""?>><?=$user['userName']?></option>
                                 <?php }?>
                                 </select>
                                 <br>
                                <div class="form-group">
                                    <label> First Name</label>
                                    <input type="text" name="firstName" value="<?= $contactData['firstName']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label> Last Name</label>
                                    <input type="text" name="lastName" value="<?= $contactData['lastName']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" value="<?= $contactData['email']?>" class="form-control" required="">
                                </div>
            
            
                                <div class="form-group">
                                    <label>contactNo</label>
                                    <input type="tel" name="contactNo" value="<?= $contactData['contactNo']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Subject</label>
                                    <input type="tel" name="subject" value="<?= $contactData['subject']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Message</label>
                                    <input type="text" name="message" value="<?= $contactData['message']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Status</label>
                                    <input type="text" name="status" value="<?= $contactData['status']?>" class="form-control" required="">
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
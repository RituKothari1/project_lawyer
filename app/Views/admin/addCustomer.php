<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('customer/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add Customer</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="customerName" class="form-control" required="">
                                </div>


                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>ContactNo1</label>
                                    <input type="text" name="contactNo1" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>ContactNo2</label>
                                    <input type="text" name="contactNo2" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" name="address" class="form-control" required="">
                                </div>

                        

                                <select class="form-control" name="cityID" id="cityID">
                                  <option value="0">Select City</option>
                                  <?php foreach($cityData as $city) { ?>
                                  <option value ="<?= $city['Cid']?>"><?=$city['Cname']?></option>
                                  <?php }?>
                                </select>
                                <br>


                                <select class="form-control" name="stateID" id="stateID">
                                  <option value="0">Select State</option>
                                  <?php foreach($stateData as $state) { ?>
                                  <option value ="<?= $state['id']?>"><?=$state['name']?></option>
                                  <?php }?>
                                </select>
                                <br>
                                
                               
                                <div class="form-group">
                                    <label>Pincode</label>
                                    <input type="text" name="pincode" class="form-control" required="">
                                </div>
                                

                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('customer/update')?>" method="post" >
                                <input type="hidden" name="customerID" value="<?= $customerData['customerID']?>"/>
                            <div class="card-header">
                                <h4>Update Customer</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="customerName" value="<?= $customerData['customerName']?>" class="form-control" required="">
                                </div>
            
                              
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" value="<?= $customerData['email']?>" class="form-control" required="">
                                </div>
            
            
                                <div class="form-group">
                                    <label>ContactNo1</label>
                                    <input type="text" name="contactNo1" value="<?= $customerData['contactNo1']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>ContactNo2</label>
                                    <input type="text" name="contactNo2" value="<?= $customerData['contactNo2']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" name="address" value="<?= $customerData['address']?>" class="form-control" required="">
                                </div>
            
                                <select class="form-control"  name="cityID" id="cityID"> 
                                 <option value="0">Select City</option>
                                 <?php foreach($cityData as $city) { ?>
                                 <option value ="<?=$city['Cid']?>" <?=$city['Cid']==$customerData['cityID']?"selected":""?>><?=$city['Cname']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                 <select class="form-control"  name="stateID" id="stateID"> 
                                 <option value="0">Select State</option>
                                 <?php foreach($stateData as $state) { ?>
                                 <option value ="<?=$state['id']?>" <?=$state['id']==$customerData['stateID']?"selected":""?>><?=$state['name']?></option>
                                 <?php }?>
                                 </select>
                                 <br>
            
                               
            
                                <div class="form-group">
                                    <label>Pincode</label>
                                    <input type="text" name="pincode" value="<?= $customerData['pincode']?>" class="form-control" required="">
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
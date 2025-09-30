<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('feedback/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add Feedback</h4>
                            </div>
                            <div class="card-body">

                            <div class="form-group">
                                    <label>Message </label>
                                    <input type="text" name="message" class="form-control" required="">
                                </div>

                            <select class="form-control" name="customerID" id="customerID">
                                  <option value="0">Select Customer</option>
                                  <?php foreach($customerData as $customer) { ?>
                                  <option value ="<?= $customer['customerID']?>"><?=$customer['customerName']?></option>
                                  <?php }?>
                                </select>
                                <br>

                            

                              
                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('feedback/update')?>" method="post" >
                                <input type="hidden" name="feedbackID" value="<?= $feedbackData['feedbackID']?>"/>
                            <div class="card-header">
                                <h4>Update feedback</h4>
                            </div>
                            <div class="card-body">

                            <div class="form-group">
                                    <label>Message</label>
                                    <input type="text" name="message" value="<?= $feedbackData['message']?>" class="form-control" required="">
                                </div>

                            <select class="form-control"  name="customerID" id="customerID"> 
                                 <option value="0">Select Customer</option>
                                 <?php foreach($customerData as $customer) { ?>
                                 <option value ="<?=$customer['customerID']?>" <?=$customer['customerID']==$feedbackData['customerID']?"selected":""?>><?=$customer['customerName']?></option>
                                 <?php }?>
                                 </select>
                    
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
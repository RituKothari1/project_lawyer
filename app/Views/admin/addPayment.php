<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('payment/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add Payment</h4>
                            </div>
                            <div class="card-body">

                            <select class="form-control" name="caseID" id="caseID">
                                  <option value="0">Select Case</option>
                                  <?php foreach($caseData as $case) { ?>
                                  <option value ="<?= $case['caseID']?>"><?=$case['caseType']?></option>
                                  <?php }?>
                                </select>
                                <br>

                                <select class="form-control" name="customerID" id="customerID">
                                  <option value="0">Select Customer</option>
                                  <?php foreach($customerData as $customer) { ?>
                                  <option value ="<?= $customer['customerID']?>"><?=$customer['customerName']?></option>
                                  <?php }?>
                                </select>
                                <br>

                                   
                                <div class="form-group">
                                    <label> payment Type</label>
                                    <input type="text" name="paymentType" class="form-control" required="">
                                </div>

                               
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="date" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="tel" name="amount" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Detail</label>
                                    <input type="text" name="detail" class="form-control" required="">
                                </div>


                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('payment/update')?>" method="post">
                                <input type="hidden" name="paymentID" value="<?= $paymentData['paymentID']?>"/>
                            <div class="card-header">
                                <h4>Update payment</h4>
                            </div>
                            <div class="card-body">

                            <select class="form-control"  name="caseID" id="caseID"> 
                                 <option value="0">Select Case</option>
                                 <?php foreach($caseData as $case) { ?>
                                 <option value ="<?=$case['caseID']?>" <?=$case['caseID']==$paymentData['caseID']?"selected":""?>><?=$case['caseType']?></option>
                                 <?php }?>
                                 </select>
                                 <br>


                            <select class="form-control"  name="customerID" id="customerID"> 
                                 <option value="0">Select Customer</option>
                                 <?php foreach($customerData as $customer) { ?>
                                 <option value ="<?=$customer['customerID']?>" <?=$customer['customerID']==$paymentData['customerID']?"selected":""?>><?=$customer['customerName']?></option>
                                 <?php }?>
                                 </select>

                            <div class="form-group">
                                    <label>paymentID</label>
                                    <input type="text" name="paymentID" value="<?= $paymentData['paymentID']?>" class="form-control" required="">
                                </div>
                                <div class="form-group">
                                    <label> payment Type</label>
                                    <input type="text" name="paymentType" value="<?= $paymentData['paymentType']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>date</label>
                                    <input type="date" name="date" value="<?= $paymentData['date']?>" class="form-control" required="">
                                </div>
            
            
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="text" name="amount" value="<?= $paymentData['amount']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Detail</label>
                                    <input type="text" name="detail" value="<?= $paymentData['detail']?>" class="form-control" required="">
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
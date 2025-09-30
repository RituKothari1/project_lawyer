<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('appoinment/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add Appoinment</h4>
                            </div>
                            <div class="card-body">

                            <select class="form-control" name="customerID" id="customerID">
                                  <option value="0">Select Customer</option>
                                  <?php foreach($customerData as $customer) { ?>
                                  <option value ="<?= $customer['customerID']?>"><?=$customer['customerName']?></option>
                                  <?php }?>
                                </select>
                                <br>
        
                                <select class="form-control" name="lawyerID" id="lawyerID">
                                  <option value="0">Select Lawyer</option>
                                  <?php foreach($lawyerData as $lawyer) { ?>
                                  <option value ="<?= $lawyer['lawyerID']?>"><?=$lawyer['lawyerName']?></option>
                                  <?php }?>
                                </select>
                                <br>


                                <select class="form-control" name="caseType" id="caseType">
                                  <option value="0">Select Case</option>
                                  <?php foreach($caseData as $case) { ?>
                                  <option value ="<?= $case['caseID']?>"><?=$case['caseType']?></option>
                                  <?php }?>
                                </select>
                                <br>

                                <div class="form-group">
                                    <label>Subject</label>
                                    <input type="text" name="subject" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="date" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Time</label>
                                    <input type="time" name="time" class="form-control" required="">
                                </div>


                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('appoinment/update')?>" method="post">
                                <input type="hidden" name="appoinmentID" value="<?= $appoinmentData['appoinmentID']?>"/>
                            <div class="card-header">
                                <h4>Update appoinment</h4>
                            </div>
                            <div class="card-body">

                            <select class="form-control"  name="customerID" id="customerID"> 
                                 <option value="0">Select Customer</option>
                                 <?php foreach($customerData as $customer) { ?>
                                 <option value ="<?=$customer['customerID']?>" <?=$customer['customerID']==$appoinmentData['customerID']?"selected":""?>><?=$customer['customerName']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                 <select class="form-control"  name="lawyerID" id="lawyerID"> 
                                 <option value="0">Select Lawyer</option>
                                 <?php foreach($lawyerData as $lawyer) { ?>
                                 <option value ="<?=$lawyer['lawyerID']?>" <?=$lawyer['lawyerID']==$appoinmentData['lawyerID']?"selected":""?>><?=$lawyer['lawyerName']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                 <select class="form-control"  name="caseType" id="caseType"> 
                                 <option value="0">Select Case</option>
                                 <?php foreach($caseData as $case) { ?>
                                 <option value ="<?=$case['caseType']?>" <?=$case['caseType']==$appoinmentData['caseType']?"selected":""?>><?=$case['caseType']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                <div class="form-group">
                                    <label>Subject</label>
                                    <input type="text" name="subject" value="<?= $appoinmentData['subject']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="date" value="<?= $appoinmentData['date']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Time</label>
                                    <input type="time" name="time" value="<?= $appoinmentData['time']?>" class="form-control" required="">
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
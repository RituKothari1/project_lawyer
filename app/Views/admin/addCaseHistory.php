<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('caseHistory/insert')?>" method="post" >
                            <div class="card-header">
                                <h4>Add CaseHistory</h4>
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
                                    <label>CourtNo</label>
                                    <input type="text" name="courtNo" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>CourtName</label>
                                    <input type="text" name="courtName" class="form-control" required="">
                                </div>

                                <select class="form-control" name="city" id="city">
                                  <option value="0">Select City</option>
                                  <?php foreach($cityData as $city) { ?>
                                  <option value ="<?= $city['Cid']?>"><?=$city['Cname']?></option>
                                  <?php }?>
                                </select>
                                <br>


                                <select class="form-control" name="state" id="state">
                                  <option value="0">Select State</option>
                                  <?php foreach($stateData as $state) { ?>
                                  <option value ="<?= $state['id']?>"><?=$state['name']?></option>
                                  <?php }?>
                                </select>
                                <br>
                                

                                <div class="form-group">
                                    <label>Floor</label>
                                    <input type="text" name="floor" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>RoomNo</label>
                                    <input type="text" name="roomNo" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Comment</label>
                                    <input type="text" name="comment" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>History</label>
                                    <input type="text" name="history" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="date" class="form-control" required="">
                                </div>

                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('caseHistory/update')?>" method="post" >
                                <input type="hidden" name="caseHistoryID" value="<?= $caseHistoryData['caseHistoryID']?>"/>
                            <div class="card-header">
                                <h4>Update CaseHistory</h4>
                            </div>
                            <div class="card-body">
                            <select class="form-control"  name="caseID" id="caseID"> 
                                 <option value="0">Select Case</option>
                                 <?php foreach($caseData as $case) { ?>
                                 <option value ="<?=$case['caseID']?>" <?=$case['caseID']==$caseHistoryData['caseID']?"selected":""?>><?=$case['caseType']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                <select class="form-control"  name="customerID" id="customerID"> 
                                 <option value="0">Select Customer</option>
                                 <?php foreach($customerData as $customer) { ?>
                                 <option value ="<?=$customer['customerID']?>" <?=$customer['customerID']==$caseHistoryData['customerID']?"selected":""?>><?=$customer['customerName']?></option>
                                 <?php }?>
                                 </select>
                                 <br>
            
                                <div class="form-group">
                                    <label>CourtNo</label>
                                    <input type="text" name="courtNo" value="<?= $caseHistoryData['courtNo']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>CourtName</label>
                                    <input type="text" name="courtName" value="<?= $caseHistoryData['courtName']?>" class="form-control" required="">
                                </div>
            
                                <select class="form-control"  name="city" id="city"> 
                                 <option value="0">Select City</option>
                                 <?php foreach($cityData as $city) { ?>
                                 <option value ="<?=$city['Cid']?>" <?=$city['Cid']==$caseHistoryData['city']?"selected":""?>><?=$city['Cname']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                 <select class="form-control"  name="state" id="state"> 
                                 <option value="0">Select State</option>
                                 <?php foreach($stateData as $state) { ?>
                                 <option value ="<?=$state['id']?>" <?=$state['id']==$caseHistoryData['state']?"selected":""?>><?=$state['name']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                <div class="form-group">
                                    <label>Floor</label>
                                    <input type="text" name="floor" value="<?= $caseHistoryData['floor']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Room No</label>
                                    <input type="text" name="roomNo" value="<?= $caseHistoryData['roomNo']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Comment</label>
                                    <input type="text" name="comment" value="<?= $caseHistoryData['comment']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>History</label>
                                    <input type="text" name="history" value="<?= $caseHistoryData['history']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="date" value="<?= $caseHistoryData['date']?>" class="form-control" required="">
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
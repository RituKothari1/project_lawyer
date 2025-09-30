<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('cases/insert')?>" method="post" enctype="multipart/form-data">
                            <div class="card-header">
                                <h4>Add Case</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>CaseType</label>
                                    <input type="text" name="caseType" class="form-control" required="">
                                </div>

                                <select class="form-control" name="lawyerID" id="lawyerID">
                                  <option value="0">Select Lawyer</option>
                                  <?php foreach($lawyerData as $lawyer) { ?>
                                  <option value ="<?= $lawyer['lawyerID']?>"><?=$lawyer['lawyerName']?></option>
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
                                    <label>FileNo</label>
                                    <input type="text" name="fileNo" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>CaseNo</label>
                                    <input type="text" name="caseNo" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                Upload Image <input type ="file" name ="image" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>CaseDetail</label>
                                    <input type="text" name="caseDetail" class="form-control" required="">
                                  </div>
                                 
                                <div class="form-group">
                                    <label>StartDate</label>
                                    <input type="date" name="startDate" class="form-control" required="">
                                </div>
                                

                                <div class="form-group">
                                    <label>Next Hiring</label>
                                    <input type="date" name="nextHiring" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>EstimateCost</label>
                                    <input type="text" name="estimateCost" class="form-control" required="">
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('cases/update')?>" method="post"  enctype="multipart/form-data" >
                                <input type="hidden" name="caseID" value="<?= $caseData['caseID']?>"/>
                            <div class="card-header">
                                <h4>Update case</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>CaseType</label>
                                    <input type="text" name="caseType" value="<?= $caseData['caseType']?>" class="form-control" required="">
                                </div>

                                <select class="form-control"  name="lawyerID" id="lawyerID"> 
                                 <option value="0">Select Lawyer</option>
                                 <?php foreach($lawyerData as $lawyer) { ?>
                                 <option value ="<?=$lawyer['lawyerID']?>" <?=$lawyer['lawyerID']==$caseData['lawyerID']?"selected":""?>><?=$lawyer['lawyerName']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                 <select class="form-control"  name="customerID" id="customerID"> 
                                 <option value="0">Select Customer</option>
                                 <?php foreach($customerData as $customer) { ?>
                                 <option value ="<?=$customer['customerID']?>" <?=$customer['customerID']==$caseData['customerID']?"selected":""?>><?=$customer['customerName']?></option>
                                 <?php }?>
                                 </select>
                                 <br>

                                <div class="form-group">
                                    <label>FileNo</label>
                                    <input type="text" name="fileNo" value="<?= $caseData['fileNo']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>CaseNo</label>
                                    <input type="text" name="caseNo" value="<?= $caseData['caseNo']?>" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                Upload Image <input type ="file" name ="image" class="form-control">
                                </div>

            
                                <div class="form-group">
                                    <label>CaseDetail</label>
                                    <input type="text" name="caseDetail" value="<?= $caseData['caseDetail']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>StartDate</label>
                                    <input type="date" name="startDate" value="<?= $caseData['startDate']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Next Hiring</label>
                                    <input type="date" name="nextHiring" value="<?= $caseData['nextHiring']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Estimate Cost</label>
                                    <input type="text" name="estimateCost" value="<?= $caseData['estimateCost']?>" class="form-control" required="">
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
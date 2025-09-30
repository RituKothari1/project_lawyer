<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('document/insert')?>" method="post" enctype="multipart/form-data">
                            <div class="card-header">
                                <h4>Add Document</h4>
                            </div>
                            <div class="card-body">
                            <select class="form-control" name="caseID" id="caseID">
                                  <option value="0">Select Case</option>
                                  <?php foreach($caseData as $case) { ?>
                                  <option value ="<?= $case['caseID']?>"><?=$case['caseType']?></option>
                                  <?php }?>
                                </select>
                                <br>

                                <div class="form-group">
                                Upload Document <input type ="file" name ="url" class="form-control" >
                                </div>

                              
                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('document/update')?>" method="post"  enctype="multipart/form-data" >
                                <input type="hidden" name="documentID" value="<?= $documentData['documentID']?>"/>
                            <div class="card-header">
                                <h4>Update document</h4>
                            </div>
                            <div class="card-body">
                            <select class="form-control"  name="caseID" id="caseID"> 
                                 <option value="0">Select Case</option>
                                 <?php foreach($caseData as $case) { ?>
                                 <option value ="<?=$case['caseID']?>" <?=$case['caseID']==$documentData['caseID']?"selected":""?>><?=$case['caseType']?></option>
                                 <?php }?>
                                 </select>
            
                                <div class="form-group">
                                Upload Document <input type ="file" name ="url" class="form-control">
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
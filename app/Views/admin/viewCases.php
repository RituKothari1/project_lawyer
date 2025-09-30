<?php include('include/header.php');?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View Case</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>caseType</th>
                                            <th>LawyerID</th>
                                            <th>CustomerID</th>
                                            <th>FileNo</th>
                                            <th>CaseNo</th>
                                            <th>Image</th>
                                            <th>CaseDetail</th>
                                            <th>Status</th>
                                            <th>StartDate</th>
                                            <th>NextHiring</th>
                                            <th>EstimateCost</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($caseData as $case){?>
                                        <tr>
                                            <td><?= $no++;?></td>
                                            <td><?= $case['caseType']?></td>
                                            <td><?= $case['lawyerName']?></td>
                                            <td><?= $case['customerName']?></td>
                                            <td><?= $case['fileNo']?></td>
                                            <td><?= $case['caseNo']?></td>
                                            <td><img src="<?= site_url().UPLOAD_URL.$case['image'];?>" height="100" width="100"/></td>
                                            <td><?= $case['caseDetail']?></td>
                                            <td><?= $case['status']?></td>
                                            <td><?= $case['startDate']?></td>
                                            <td><?= $case['nextHiring']?></td>
                                            <td><?= $case['estimateCost']?></td>
                                              
                                            <td>
                                                <a class="btn btn-primary"
                                                    href="<?= site_url('cases/edit/').$case['caseID']?>">Edit</a><br />
                                                <br />
                                                <a class="btn btn-danger" data-toggle="modal"
                                                    data-target="#deletecases-<?=$case['caseID']?>">Delete</a>
                                                    
                                                    
                                            </td>
                                        </tr>

                                        <div id="deletecases-<?=$case['caseID']?>" class="modal bd-example-modal-sm" >
                                            <div class="modal-dialog modal-dialog-centered" >
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="formModal">Delete</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span >&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form class="" action="<?= site_url('cases/delete');?>" method="post">

                                                            Are your sure you want to delete <?= $case['caseType']?>?
                                                            <br /><br />
                                                            <input type="hidden" name="caseID"
                                                                value="<?= $case['caseID']?>" />
                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    
</script>
<?php include('include/footer.php');?>
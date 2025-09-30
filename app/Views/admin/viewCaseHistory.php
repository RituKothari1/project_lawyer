<?php include('include/header.php');?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View CaseHistoryHistory</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>CaseID</th>
                                            <th>CustomerID</th>
                                            <th>CourtNo</th>
                                            <th>CourtName</th>
                                            <th>City</th>
                                            <th>State</th>
                                            <th>Floor</th>
                                            <th>RoomNo</th>
                                            <th>Comment</th>
                                            <th>History</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($caseHistoryData as $caseHistory){?>
                                        <tr>
                                            <td><?= $no++;?></td>
                                            <td><?= $caseHistory['caseType']?></td>
                                            <td><?= $caseHistory['customerName']?></td>
                                            <td><?= $caseHistory['courtNo']?></td>
                                            <td><?= $caseHistory['courtName']?></td>
                                            <td><?= $caseHistory['Cname']?></td>
                                            <td><?= $caseHistory['name']?></td>
                                            <td><?= $caseHistory['floor']?></td>
                                            <td><?= $caseHistory['roomNo']?></td>
                                            <td><?= $caseHistory['comment']?></td>
                                            <td><?= $caseHistory['history']?></td>
                                            <td><?= $caseHistory['date']?></td>

                                              
                                            <td>
                                                <a class="btn btn-primary"
                                                    href="<?= site_url('caseHistory/edit/').$caseHistory['caseHistoryID']?>">Edit</a><br />
                                                <br />
                                                <a class="btn btn-danger" data-toggle="modal"
                                                    data-target="#deletecaseHistory-<?=$caseHistory['caseHistoryID']?>">Delete</a>
                                                    
                                                    
                                            </td>
                                        </tr>

                                        <div id="deletecaseHistory-<?=$caseHistory['caseHistoryID']?>" class="modal bd-example-modal-sm" >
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
                                                        <form class="" action="<?= site_url('caseHistory/delete');?>" method="post">

                                                            Are your sure you want to delete <?= $caseHistory['customerID']?>?
                                                            <br /><br />
                                                            <input type="hidden" name="caseHistoryID"
                                                                value="<?= $caseHistory['caseHistoryID']?>" />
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
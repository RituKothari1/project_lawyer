<?php include('include/header.php');?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View Appoinment</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>CustomerID</th>
                                            <th>LawyerID</th>
                                            <th>CaseType</th>
                                            <th>Subject</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                          
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($appoinmentData as $appoinment){?>
                                        <tr>
                                            <td><?= $no++;?></td>
                                            <td><?= $appoinment['customerName']?></td>
                                            <td><?= $appoinment['lawyerName']?></td>
                                            <td><?= $appoinment['caseType']?></td>
                                            <td><?= $appoinment['subject']?></td>
                                            <td><?= $appoinment['date']?></td>
                                            <td><?= $appoinment['time']?></td>
                                           
                                            <td>
                                                <a class="btn btn-primary"
                                                    href="<?= site_url('appoinment/edit/').$appoinment['appoinmentID']?>">Edit</a><br />
                                                <br />
                                                <a class="btn btn-danger" data-toggle="modal"
                                                    data-target="#deleteappoinment-<?=$appoinment['appoinmentID']?>">Delete</a>
                                                    
                                                    
                                            </td>
                                        </tr>

                                        <div id="deleteappoinment-<?=$appoinment['appoinmentID']?>" class="modal bd-example-modal-sm" >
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
                                                        <form class="" action="<?= site_url('appoinment/delete');?>" method="post">

                                                            Are your sure you want to delete <?= $appoinment['customerName']?>?
                                                            <br /><br />
                                                            <input type="hidden" name="appoinmentID"
                                                                value="<?= $appoinment['appoinmentID']?>" />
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
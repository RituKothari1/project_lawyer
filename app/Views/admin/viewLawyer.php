<?php include('include/header.php');?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View Lawyer</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Name</th>
                                            <th>Image</th>
                                            <th>Email</th>
                                            <th>Password</th>
                                            <th>ContactNo1</th>
                                            <th>ContactNo2</th>
                                            <th>CategoryID</th>
                                            <th>Exeprience</th>
                                            <th>Qualification</th>
                                            <th>Charges</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($lawyerData as $lawyer){?>
                                        <tr>
                                            <td><?= $no++;?></td>
                                            <td><?= $lawyer['lawyerName']?></td>
                                            <td><img src="<?= site_url().UPLOAD_URL.$lawyer['image'];?>" height="100" width="100"/></td>
                                            <td><?= $lawyer['email']?></td>
                                            <td><?= $lawyer['password']?></td>
                                            <td><?= $lawyer['contactNo1']?></td>
                                            <td><?= $lawyer['contactNo2']?></td>
                                            <td><?= $lawyer['categoryName']?></td>
                                            <td><?= $lawyer['experience']?></td>
                                            <td><?= $lawyer['qualification']?></td>
                                            <td><?= $lawyer['charges']?></td>
                                              
                                            <td>
                                                <a class="btn btn-primary"
                                                    href="<?= site_url('lawyer/edit/').$lawyer['lawyerID']?>">Edit</a><br />
                                                <br />
                                                <a class="btn btn-danger" data-toggle="modal"
                                                    data-target="#deleteLawyer-<?=$lawyer['lawyerID']?>">Delete</a>
                                                    
                                                    
                                            </td>
                                        </tr>

                                        <div id="deletelawyer-<?=$lawyer['lawyerID']?>" class="modal bd-example-modal-sm" >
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
                                                        <form class="" action="<?= site_url('lawyer/delete');?>" method="post">

                                                            Are your sure you want to delete <?= $lawyer['lawyerName']?>?
                                                            <br /><br />
                                                            <input type="hidden" name="lawyerID"
                                                                value="<?= $lawyer['lawyerID']?>" />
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
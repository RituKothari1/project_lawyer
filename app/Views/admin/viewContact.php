<?php include('include/header.php');?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View Contact</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>UserID</th>
                                            <th>FirstName</th>
                                            <th>LastName</th>
                                            <th>Email</th>
                                            <th>ContactNo</th>
                                            <th>Subject</th>
                                            <th>Message</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($contactData as $contact){?>
                                        <tr>
                                            <td><?= $no++;?></td>
                                            <td><?= $contact['userName']?></td>
                                            <td><?= $contact['firstName']?></td>
                                            <td><?= $contact['lastName']?></td>
                                            <td><?= $contact['email']?></td>
                                            <td><?= $contact['contactNo']?></td>
                                            <td><?= $contact['subject']?></td>
                                            <td><?= $contact['message']?></td>
                                            <td><?= $contact['status']?></td>
                                            <td>
                                                <a class="btn btn-primary"
                                                    href="<?= site_url('contact/edit/').$contact['contactID']?>">Edit</a><br />
                                                <br />
                                                <a class="btn btn-danger" data-toggle="modal"
                                                    data-target="#deletecontact-<?=$contact['contactID']?>">Delete</a>
                                                    
                                                    
                                            </td>
                                        </tr>

                                        <div id="deletecontact-<?=$contact['contactID']?>" class="modal bd-example-modal-sm" >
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
                                                        <form class="" action="<?= site_url('contact/delete');?>" method="post">

                                                            Are your sure you want to delete <?= $contact['firstName']?>?
                                                            <br /><br />
                                                            <input type="hidden" name="contactID"
                                                                value="<?= $contact['contactID']?>" />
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
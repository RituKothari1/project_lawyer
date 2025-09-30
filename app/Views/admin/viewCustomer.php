<?php include('include/header.php');?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View Customer</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>ContactNo1</th>
                                            <th>ContactNo2</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>State</th>
                                            <th>Pincode</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($customerData as $customer){?>
                                        <tr>
                                            <td><?= $no++;?></td>
                                            <td><?= $customer['customerName']?></td>
                                            <td><?= $customer['email']?></td>
                                            <td><?= $customer['contactNo1']?></td>
                                            <td><?= $customer['contactNo2']?></td>
                                            <td><?= $customer['address']?></td>
                                            <td><?= $customer['Cname']?></td>
                                            <td><?= $customer['name']?></td>
                                            <td><?= $customer['pincode']?></td>
                                              
                                            <td>
                                                <a class="btn btn-primary"
                                                    href="<?= site_url('customer/edit/').$customer['customerID']?>">Edit</a><br />
                                                <br />
                                                <a class="btn btn-danger" data-toggle="modal"
                                                    data-target="#deletecustomer-<?=$customer['customerID']?>">Delete</a>
                                                    
                                                    
                                            </td>
                                        </tr>

                                        <div id="deletecustomer-<?=$customer['customerID']?>" class="modal bd-example-modal-sm" >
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
                                                        <form class="" action="<?= site_url('customer/delete');?>" method="post">

                                                            Are your sure you want to delete <?= $customer['customerName']?>?
                                                            <br /><br />
                                                            <input type="hidden" name="customerID"
                                                                value="<?= $customer['customerID']?>" />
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
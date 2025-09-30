<?php include('include/header.php');?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View Payment</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>CaseID</th>
                                            <th>CustomerID</th>
                                            <th>PaymentType</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Detail</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($paymentData as $payment){?>
                                        <tr>
                                            <td><?= $no++;?></td>
                                            <td><?= $payment['caseType']?></td>
                                            <td><?= $payment['customerName']?></td>
                                            <td><?= $payment['paymentType']?></td>
                                            <td><?= $payment['date']?></td>
                                            <td><?= $payment['amount']?></td>
                                            <td><?= $payment['detail']?></td>
                                            <td>
                                                <a class="btn btn-primary"
                                                    href="<?= site_url('payment/edit/').$payment['paymentID']?>">Edit</a><br />
                                                <br />
                                                <a class="btn btn-danger" data-toggle="modal"
                                                    data-target="#deletepayment-<?=$payment['paymentID']?>">Delete</a>
                                                    
                                                    
                                            </td>
                                        </tr>

                                        <div id="deletepayment-<?=$payment['paymentID']?>" class="modal bd-example-modal-sm" >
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
                                                        <form class="" action="<?= site_url('payment/delete');?>" method="post">

                                                            Are your sure you want to delete <?= $payment['customerName']?>?
                                                            <br /><br />
                                                            <input type="hidden" name="paymentID"
                                                                value="<?= $payment['paymentID']?>" />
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
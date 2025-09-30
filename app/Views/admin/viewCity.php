<?php include('include/header.php');?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>View City</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Name</th>
                                            <th>   </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($cityData as $city){?>
                                        <tr>
                                            <td><?= $no++;?></td>
                                            <td><?= $city['Cname']?></td>
                                           
                                              
                                            <td>
                                                
                                                <a  data-toggle="modal" a>
                                                    
                                            </td>
                                        </tr>

                                        <div id="deletecity-<?=$city['Cid']?>" class="modal bd-example-modal-sm" >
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
                                                        <form class="" action="<?= site_url('city/delete');?>" method="post">

                                                            Are your sure you want to delete <?= $city['Cname']?>?
                                                            <br /><br />
                                                            <input type="hidden" name="Cid"
                                                                value="<?= $city['Cid']?>" />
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
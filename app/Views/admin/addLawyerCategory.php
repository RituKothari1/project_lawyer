<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('lawyercategory/insert')?>" method="post" enctype="multipart/form-data">
                            <div class="card-header">
                                <h4>Add LawyerCategory</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="categoryName" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                Upload Image <input type ="file" name ="categoryImage" class="form-control" >
                                </div>

                               
                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('lawyercategory/update')?>" method="post"  enctype="multipart/form-data" >
                                <input type="hidden" name="lawyerCategoryID" value="<?= $lawyercategoryData['lawyerCategoryID']?>"/>
                            <div class="card-header">
                                <h4>Update lawyercategory</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="categoryName" value="<?= $lawyercategoryData['categoryName']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                Upload Image <input type ="file" name ="categoryImage"  class="form-control">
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
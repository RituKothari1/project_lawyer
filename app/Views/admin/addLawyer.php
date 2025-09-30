<?php include('include/header.php')?>
<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php if($operation == "insert") {?>
                        <form action="<?= site_url('lawyer/insert')?>" method="post" enctype="multipart/form-data">
                            <div class="card-header">
                                <h4>Add Lawyer</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="lawyerName" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                Upload Image <input type ="file" name ="image" class="form-control" >
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>ContactNo1</label>
                                    <input type="tel" name="contactNo1" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>ContactNo2</label>
                                    <input type="tel" name="contactNo2" class="form-control" required="">
                                </div>
                                 
                                <select class="form-control" name="categoryID" id="categoryID">
                                  <option value="0">Select category</option>
                                  <?php foreach($lawyercategoryData as $lawyercategory) { ?>
                                  <option value ="<?= $lawyercategory['lawyerCategoryID']?>"><?=$lawyercategory['categoryName']?></option>
                                  <?php }?>
                                </select>
                                <br>

                                <div class="form-group">
                                    <label>Experience</label>
                                    <input type="text" name="experience" class="form-control" required="">
                                </div>

                                <div class="form-group">
                                    <label>Qualification</label>
                                    <input type="text" name="qualification" class="form-control" required="">
                                </div>
                                
                                <div class="form-group">
                                    <label>Charges</label>
                                    <input type="text" name="charges" class="form-control" required="">
                                </div>
                                

                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                        <?php }else{ ?>
                            <form action="<?= site_url('lawyer/update')?>" method="post"  enctype="multipart/form-data" >
                                <input type="hidden" name="lawyerID" value="<?= $lawyerData['lawyerID']?>"/>
                            <div class="card-header">
                                <h4>Update lawyer</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="lawyerName" value="<?= $lawyerData['lawyerName']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                Upload Image <input type ="file" name ="image" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" value="<?= $lawyerData['email']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" value="<?= $lawyerData['password']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>ContactNo1</label>
                                    <input type="tel" name="contactNo1" value="<?= $lawyerData['contactNo1']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>ContactNo2</label>
                                    <input type="tel" name="contactNo2" value="<?= $lawyerData['contactNo2']?>" class="form-control" required="">
                                </div>

                                <select class="form-control"  name="categoryID" id="categoryID"> 
                                 <option value="0">Select category</option>
                                 <?php foreach($lawyercategoryData as $lawyercategory) { ?>
                                 <option value ="<?=$lawyercategory['lawyerCategoryID']?>" <?=$lawyercategory['lawyerCategoryID']==$lawyerData['categoryID']?"selected":""?>><?=$lawyercategory['categoryName']?></option>
                                 <?php }?>
                                 </select>
                                 <br>
            
                                <div class="form-group">
                                    <label>Experience</label>
                                    <input type="text" name="experience" value="<?= $lawyerData['experience']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Qualification</label>
                                    <input type="text" name="qualification" value="<?= $lawyerData['qualification']?>" class="form-control" required="">
                                </div>
            
                                <div class="form-group">
                                    <label>Charges</label>
                                    <input type="text" name="charges" value="<?= $lawyerData['charges']?>" class="form-control" required="">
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
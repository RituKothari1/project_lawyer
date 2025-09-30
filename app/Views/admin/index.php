<?php include('include/header.php')?>

<!-- Main Content -->
<div class="main-content">
        <section class="section">
          <div class="row ">
            <div class="col-xl-3 col-lg-6">
              <div class="card l-bg-green-dark">
                <div class="card-statistic-3">
                  <div class="card-icon card-icon-large"><i class="fa fa-award"></i></div>
                  <div class="card-content">
                    <h4 class="card-title">Cases</h4>
                    <span><?= $caseCount;?></span>
                    <div class="progress mt-1 mb-1" data-height="8">
                      <div class="progress-bar l-bg-purple" role="progressbar" data-width="25%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="mb-0 text-sm">
                      <span class="mr-2"><i class="fa fa-arrow-up"></i> 10%</span>
                      <span class="text-nowrap">Since last month</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6">
              <div class="card l-bg-cyan-dark">
                <div class="card-statistic-3">
                  <div class="card-icon card-icon-large"><i class="fa fa-briefcase"></i></div>
                  <div class="card-content">
                    <h4 class="card-title">Appoinment</h4>
                    <span><?= $appoinmentCount;?></span>
                    <div class="progress mt-1 mb-1" data-height="8">
                      <div class="progress-bar l-bg-orange" role="progressbar" data-width="25%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="mb-0 text-sm">
                      <span class="mr-2"><i class="fa fa-arrow-up"></i> 10%</span>
                      <span class="text-nowrap">Since last month</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6">
              <div class="card l-bg-purple-dark">
                <div class="card-statistic-3">
                  <div class="card-icon card-icon-large"><i class="fa fa-globe"></i></div>
                  <div class="card-content">
                    <h4 class="card-title">Lawyer</h4>
                    <span><?= $lawyerCount;?></span>
                    <div class="progress mt-1 mb-1" data-height="8">
                      <div class="progress-bar l-bg-cyan" role="progressbar" data-width="25%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="mb-0 text-sm">
                      <span class="mr-2"><i class="fa fa-arrow-up"></i> 10%</span>
                      <span class="text-nowrap">Since last month</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6">
              <div class="card l-bg-orange-dark">
                <div class="card-statistic-3">
                  <div class="card-icon card-icon-large"><i class="fa fa-money-bill-alt"></i></div>
                  <div class="card-content">
                    <h4 class="card-title">Customer</h4>
                    <span><?= $customerCount;?></span>
                    <div class="progress mt-1 mb-1" data-height="8">
                      <div class="progress-bar l-bg-green" role="progressbar" data-width="25%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="mb-0 text-sm">
                      <span class="mr-2"><i class="fa fa-arrow-up"></i> 10%</span>
                      <span class="text-nowrap">Since last month</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
  
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h4>Cases</h4>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <tr>
                        <th style="width:35%;">Image</th>
                        <th style="width:35%;">CaseNo</th>
                        <th style="width:35%;">Lawyer</th>
                        <th>Customer</th>
                        <th>Hiring Date</th>
                      </tr>
                      <tr>
                        <td>
                          <div class="media">
                            <img alt="image"  width="100" src="assets\uploads\IMG_CASEaccident_1725964000_32eb99527028e8ee9eb3.jpeg">
                          </div>
                        </td>
                        <td>246567</td>
                        <td>Neha Patra </td>

                        <td>Shreya Chaplot</td>
                        <td>
                          25/09/2024
                        </td>
                      </tr>

                      <tr>
                        <td>
                          <div class="media">
                            <img alt="image"  width="100" src="assets\uploads\IMG_CASEfamilyissue_1726481956_145bdaf65ad42c33c2e5.jpeg">
                          </div>
                        </td>
                        <td>246568</td>
                        <td>Raj Patel</td> 

                        <td>Rajat Shah</td>
                        <td>
                          26/09/2024
                        </td>
                      </tr>

                      <tr>
                        <td>
                          <div class="media">
                            <img alt="image" width="100" src="assets\uploads\IMG_CASEfamilyissue_1726481956_145bdaf65ad42c33c2e5.jpeg">
                          </div>
                        </td>
                        <td>246570</td>
                        <td>Raj Parmar</td> 

                        <td>Rajesh Patel</td>
                        <td>
                          27/09/2024
                        </td>
                        </tr>
                        <tr>
                        <td>
                          <div class="media">
                            <img alt="image"  width="100" src="assets\uploads\IMG_CASEaccident_1725964000_32eb99527028e8ee9eb3.jpeg">
                          </div>
                        </td>
                        <td>246583</td>
                        <td>Jiyansh Shah </td>

                        <td>Shreya Patel</td>
                        <td>
                          28/09/2024
                        </td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
   
          
        </section>
       
      </div>


<?php include('include/footer.php')?>
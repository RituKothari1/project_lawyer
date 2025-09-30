

<?php include 'include/header.php';?>


<main class="content-row">
			<div class="page-header page-header--01 page-header-06">
				<div class="container">
					<div class="row">
						<div class="col">
							<h4 class="page-subtitle">Leading Criminal Defense Lawyer Team</h4>
							<h2 class="page-title">Appointment</h2>
						</div>
					</div>
				</div>
			</div>

            <div class ="container">
              <div class ="row">
                <div class = "col-sm-12">
                    <h4 class="card-title">Schedule Timings</h4>
                    <div class="row">


                    <div class="col-sm-6 col-12 avail-time">
                          <div class="mb-3">
                              <div class ="schedule-calendar-col justify-content-start">
                                <form action="<?=site_url('addAppoinment')?>" method="post" class="appointment-popup-form">
                                     <div class ="appointment-input-box-01">
                                        <span class="available-appoinment">Date:</span>
                                        <input type="date" class="appointment-input" name="date" id="date">
                                     </div>
                                     

                                     <div class ="appointment-input-box-02">
                                        <span class="available-appoinment">Time:</span>
                                        <input type="time" class="appointment-input" name="time" id="time">
                                     </div>

                                    <div class ="appointment-input-box-01">
                                     <span class="available-appoinment">Lawyer:</span>
                                       <select id="lawyerID" name="lawyerID" class="appointment-input">
                                           <option value="">---Please Select---</option>
                                           <?php
                                        if ($lawyerData != null){
                                                  foreach ($lawyerData as $lawyerRow) {?>
                                                <option value="<?=$lawyerRow['lawyerID'];?>">
                                                  <?=$lawyerRow['lawyerName'];?>
                                                  </option>
                                                  <?php }
                                                   }
                                                        ?>
                                       </select> 
                                     </div>

                                  <div class ="appointment-input-box-02">
                                      <span class="available-appoinment">Case Type:</span>
                                      <select id="caseType" name="caseType" class="appointment-input">
                                         <option value="">---Please Select---</option>
                                         <?php
                                        if ($caseData != null){
                                          foreach ($caseData as $caseRow) {?>
                                                  <option value="<?=$caseRow['caseType'];?>">
                                                          <?=$caseRow['caseType'];?>
                                              </option>
                                              <?php }
                                                      }
                                                         ?>
                                       </select>     
                                   </div>      
                                   
                                   <div class ="appointment-input-box-01">
                                        <span class="available-appoinment">Contact No:</span>
                                        <input type="number" class="appointment-input" name="contactNo1" 
                                             value="<?$customerData['contactNo1']?>">
                                     </div>

                                     <div class ="appointment-input-box-02">
                                        <span class="available-appoinment">Subject:</span>
                                        <input type="text" class="appointment-input" name="subject" id="subject">
                                     </div>

                                     <br>
                                     <button class="appointment-btn-01" type="submit">Submit</button>
                                </form>
                                    
                              </div>
                        </div>
                    </div>
                    </div>
                </div>
              </div>    
            </div>
     <div class="indents-90"></div>
		</main>
<?php include 'include/footer.php';?>
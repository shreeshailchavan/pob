<?php 
require_once('components/header.php');
require_once('components/includes.php');
?>

<div class="container-fluid px-4 py-5 bg vh-100">
    <div class="d-flex justify-content-center pt-5 mt-5 vh-90 ">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow-lg rounded-4" >
                <div 
                    class="card-header bg-prim text-white text-center py-3 rounded-top-4" 
                >
                    <h4 class="mb-0 text-prim">
                        <i class="fas fa-calendar-plus me-2"></i>
                        Add Academic Year
                    </h4>
                </div>
                <div class="card-body p-4">
                    <p class="text-center text-muted mb-4">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        All fields are mandatory
                    </p>
                    
                    <form action="../../rse/controllers/academicyearcontroller.php" method="POST">
                        <div class="row mb-3">
                            <div class="col-12 col-md-4">
                                <label for="semester" class="form-label">
                                    <i class="fas fa-calendar-alt text-primary me-2"></i>
                                    Semester
                                </label>
                            </div>
                            <div class="col-12 col-md-8">
                                <select 
                                    name="semester" 
                                    class="form-select rounded-3 bg border-dark form-control" 
                                    id="semester" 
                                    required
                                >
                                    <option value="" selected disabled>Select Semester</option>
                                    <option value="winter">Winter</option>
                                    <option value="summer">Summer</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-12 col-md-4">
                                <label for="year" class="form-label">
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    Year
                                </label>
                            </div>
                            <div class="col-12 col-md-8">
                                <input 
                                    type="number" 
                                    name="year" 
                                    placeholder="Enter Academic Year" 
                                    class="form-control rounded-3" 
                                    id="year" 
                                    min="2000" 
                                    max="2099"
                                    required
                                >
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 text-center">
                            <button 
                              type="submit" 
                              class="button px-4 py-2 mt-3 rounded-4"
                          >
                              <i class="fas fa-save me-2"></i>
                              Submit Academic Year
                          </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once('components/footer.php');
?>
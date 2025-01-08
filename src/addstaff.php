<?php 
require_once("components/header.php");
require_once("components/includes.php");
require_once('components/session.php');
require_once('../models/connect.php');
$res = mysqli_query($connection,"SELECT *FROM institutes;");
$insts = mysqli_fetch_all($res,MYSQLI_ASSOC);
?>
<?= $_SESSION['error'];?>
<div class="bg d-flex justify-content-center align-items-start pt-5 mt-4 pb-4 min-vh-100">
    <div class="card shadow-lg mt-4 p-5 py-sm-2 px-sm-2 col-md-10 col-lg-8 col-sm-12 mb-4 bg-sec">
        <h5 class="card-title text-center mb-4 text-prim">Add Staff Members</h5>
        <div class="card-body p-4 px-sm-2 py-sm-2">
            <form action="/rse/controllers/staffentrycontroller.php" method="post">
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label for="title">Title</label>
                        <select name="title" class="form-control bg" id="title">
                            <option value="" selected disabled>Select Title</option>
                            <option value="Mr">Mr</option>
                            <option value="Mrs">Mrs</option>
                            <option value="Ms">Ms</option>
                            <option value="Dr">Dr</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="firstName">First Name</label>
                        <input type="text" name="firstname" class="form-control" placeholder="First Name" aria-label="First Name">
                    </div>
                    <div class="col-md-3">
                        <label for="middleName">Middle Name</label>
                        <input type="text" name="middlename" class="form-control" placeholder="Middle Name" aria-label="Middle Name">
                    </div>
                    <div class="col-md-4">
                        <label for="lastName">Last Name</label>
                        <input type="text" name="lastname" class="form-control" placeholder="Last Name" aria-label="Last Name">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"> 
                        <label for="designation">Designation</label> 
                        <select name="designation" class="form-control bg" id="designation">
                        <option value="" selected disabled>Select Designation</option>
                            <option value="Lecturer">Lecturer</option>
                            <option value="Laboratory Assistant">Laboratory Assistant</option>
                            <option value="Tech. Hamal">Tech. Hamal</option>
                            <option value="Instructor Machinist">Instructor Machinist</option>
                            <option value="Superintendent">Superintendent</option>
                            <option value="Peon">Peon</option>
                            <option value="Foremen">Foremen</option>
                            <option value="Senior Clerk">Senior Clerk</option>
                            <option value="Watchman">Watchman</option>
                            <option value="Head of Department">Head of Department</option>
                            <option value="Junior Clerk / Junior Clerk Cum Typist">Junior Clerk / Junior Clerk Cum Typist</option>
                            <option value="Mali">Mali</option>
                            <option value="Instructor Turner">Instructor Turner</option>
                            <option value="Instructor Electrician">Instructor Electrician</option>
                            <option value="Instructor Welder">Instructor Welder</option>
                            <option value="Instructor Pattern Maker">Instructor Pattern Maker</option>
                            <option value="Laboratory Attendant">Laboratory Attendant</option>
                            <option value="Registrar">Registrar</option>
                            <option value="Stenographer">Stenographer</option>
                            <option value="Instructor Blacksmith">Instructor Blacksmith</option>
                            <option value="Principal">Principal</option>
                            <option value="Instructor Carpenter">Instructor Carpenter</option>
                            <option value="Head Clerk">Head Clerk</option>
                            <option value="Store Keeper">Store Keeper</option>
                            <option value="Instructor (Laboratory Assistant Technical)">Instructor (Technical Laboratory Assistant)</option>
                            <option value="Instructor Moulder">Instructor Moulder</option>
                            <option value="Data Entry Operator">Data Entry Operator</option>
                            <option value="Instructor General Mechanic">Instructor General Mechanic</option>
                            <option value="Instructor Instrument Mechanic">Instructor Instrument Mechanic</option>
                            <option value="Programmer">Programmer</option>
                            <option value="Chargeman">Chargeman</option>
                            <option value="Driver">Driver</option>
                            <option value="Sweeper">Sweeper</option>
                            <option value="Jr. Clerk">Jr. Clerk</option>
                        </select> 
                    </div>
                    <div class="col-md-6"> 
                        <label for="department">Department</label> 
                        <select name="department" class="form-control bg" id="department">
                        <option value="" selected disabled>Select Department</option>
                            <option value="Automobile Engineering">Automobile Engineering</option>
                            <option value="AI/ML Engineering">AI/ML Engineering</option>
                            <option value="Applied Mechanics">Applied Mechanics</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Chemistry">Chemistry</option>
                            <option value="Computer Engineering">Computer Engineering</option>
                            <option value="English">English</option>
                            <option value="Electrical Engineering">Electrical Engineering</option>
                            <option value="Electronics Engineering">Electronics Engineering</option>
                            <option value="Electronics and Telecommunication">Electronics and Telecommunication</option>
                            <option value="Electronics and Computer">Electronics and Computer</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Maths">Maths</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Metallurgy">Metallurgy</option>
                            <option value="Physics">Physics</option>
                            <option value="Sugar">Sugar</option>
                            <option value="Workshop">Workshop</option>
                        </select> 
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"> 
                        <label for="instituteCode">Institute Code</label> 
                        <select name="institutecode" class="form-control" id="institutecode" required>
                            <option value="" selected disabled>Institute Code</option>
                            <?php
                            for($i = 0;$i<count($insts);$i++){
                                ?>
                                <option value="<?= $insts[$i]['code']?>"><?= $insts[$i]['code']?></option>
                                <?php
                            }
                            ?>
                        </select> 
                    </div>
                    <div class="col-md-6"> 
                        <label for="instituteName">Institute Name</label> 
                        <input type="text" name="institutename" id="institutename" class="form-control" placeholder="Institute Name" aria-label="Institute Name" readonly> 
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"> 
                        <label for="mobileNo">Mobile No.</label> 
                        <input type="text" name="mobileno" class="form-control" placeholder="Mobile No." aria-label="Mobile No."> 
                    </div>
                    <div class="col-md-6"> 
                        <label for="email">Email</label> 
                        <input type="email" name="email" class="form-control" placeholder="Email" aria-label="Email"> 
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"> 
                        <label for="bankName">Bank Name</label> 
                        <input type="text" name="bankname" class="form-control" placeholder="Bank Name" aria-label="Bank Name"> 
                    </div>
                    <div class="col-md-4"> 
                        <label for="accountNumber">Account Number</label> 
                        <input type="text" name="bankaccountno" class="form-control" placeholder="Account Number" aria-label="Account Number"> 
                    </div>
                    <div class="col-md-4"> 
                        <label for="ifscCode">IFSC Code</label> 
                        <input type="text" name="bankifsc" class="form-control" placeholder="IFSC Code" aria-label="IFSC Code"> 
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"> 
                        <label for="aadharNumber">Aadhar Number</label> 
                        <input type="text" name="adharno" class="form-control" placeholder="Aadhar Card Number" aria-label="Aadhar Number"> 
                    </div>
                    <div class="col-md-6"> 
                        <label for="panCard">Pan Card Number</label> 
                        <input type="text" name="panno" class="form-control" placeholder="Pan Card Number" aria-label="Pan Card Number"> 
                    </div>
                </div>
                <div class="col d-flex justify-content-center gap-3 mt-5"> 
                    <button class="outline-btn-prim">Submit</button> 
                </div>
            </form>
            
        </div>
    </div>
</div>
<script>
    const institutes = <?= json_encode($insts) ?>;
    let instituteName = document.getElementById("institutename");
    const instituteCode = document.getElementById("institutecode");
    instituteCode.addEventListener("change",()=>{
        const instname = setInstituteName();
        instituteName.value = instname;

    })

    function setInstituteName(){
        const code = instituteCode.value;
        const result = institutes.filter(inst => inst.code == code)        
        return result[0].name;
    }
    
</script>
<?php require_once('components/footer.php'); ?>
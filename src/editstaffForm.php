<?php 
require_once("components/header.php");
require_once("components/includes.php");
require_once('components/session.php');
require_once("../models/connect.php");
$contactNumber = isset($_GET['contact']) ? $_GET['contact'] : '';
$res = mysqli_execute_query($connection,"SELECT *FROM staff WHERE mobileno = ?",[$contactNumber]);
if(!$res){
    $_SESSION['message'] = "Error ! No contact. no matched";
    header("Location: /rse/src/editstaff.php");
    exit();
}
$staff = mysqli_fetch_array($res,MYSQLI_ASSOC);
print_r($staff);
?>

<div class="bg d-flex justify-content-center align-items-start pt-5 mt-4 pb-4 min-vh-100">
    <div class="card shadow-lg mt-4 p-5 py-sm-2 px-sm-2 col-md-10 col-lg-8 col-sm-12 mb-4 bg-sec">
        <h5 class="card-title text-center mb-4 text-prim">Edit Staff Members for contact number : <?php echo htmlspecialchars($contactNumber); ?></h5>
        <div class="card-body p-4 px-sm-2 py-sm-2">
            <form action="" method="post">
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
                        <input type="text" name="firstName" class="form-control" value="<?= $staff['firstname'] ?>"  placeholder="First Name" aria-label="First Name">
                    </div>
                    <div class="col-md-3">
                        <label for="middleName">Middle Name</label>
                        <input type="text" name="middleName" class="form-control" value="<?= $staff['middlename'] ?>" placeholder="Middle Name" aria-label="Middle Name">
                    </div>
                    <div class="col-md-4">
                        <label for="lastName">Last Name</label>
                        <input type="text" name="lastName" class="form-control" value="<?= $staff['lastname'] ?>" placeholder="Last Name" aria-label="Last Name">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"> 
                        <label for="designation">Designation</label> 
                        <select name="designation" class="form-control bg" id="designation">
                        <option value="" selected disabled>Select Designation</option>
                            <option <?php $staff['designation'] == "Lecturer"?"selected":""; ?> value="Lecturer">Lecturer</option>
                            <option <?php $staff['designation'] == "Laboratory Assistant"?"selected":""; ?> value="Laboratory Assistant">Laboratory Assistant</option>
                            <option <?php $staff['designation'] == "Tech. Hamal"?"selected":""; ?> value="Tech. Hamal">Tech. Hamal</option>
                            <option <?php $staff['designation'] == "Instructor Machinist"?"selected":""; ?> value="Instructor Machinist">Instructor Machinist</option>
                            <option <?php $staff['designation'] == "Superintendent"?"selected":""; ?> value="Superintendent">Superintendent</option>
                            <option <?php $staff['designation'] == "Peon"?"selected":""; ?> value="Peon">Peon</option>
                            <option <?php $staff['designation'] == "Foremen"?"selected":""; ?> value="Foremen">Foremen</option>
                            <option <?php $staff['designation'] == "Senior Clerk"?"selected":""; ?> value="Senior Clerk">Senior Clerk</option>
                            <option <?php $staff['designation'] == "Watchman"?"selected":""; ?> value="Watchman">Watchman</option>
                            <option <?php $staff['designation'] == "Head of Department"?"selected":""; ?> value="Head of Department">Head of Department</option>
                            <option <?php $staff['designation'] == "Junior Clerk / Junior Clerk Cum Typist"?"selected":""; ?> value="Junior Clerk / Junior Clerk Cum Typist">Junior Clerk / Junior Clerk Cum Typist</option>
                            <option <?php $staff['designation'] == "Mali"?"selected":""; ?> value="Mali">Mali</option>
                            <option <?php $staff['designation'] == "Instructor Turner"?"selected":""; ?> value="Instructor Turner">Instructor Turner</option>
                            <option <?php $staff['designation'] == "Instructor Electrician"?"selected":""; ?> value="Instructor Electrician">Instructor Electrician</option>
                            <option <?php $staff['designation'] == "Instructor Welder"?"selected":""; ?> value="Instructor Welder">Instructor Welder</option>
                            <option <?php $staff['designation'] == "Instructor Pattern Maker"?"selected":""; ?> value="Instructor Pattern Maker">Instructor Pattern Maker</option>
                            <option <?php $staff['designation'] == "Laboratory Attendant"?"selected":""; ?> value="Laboratory Attendant">Laboratory Attendant</option>
                            <option <?php $staff['designation'] == "Registrar"?"selected":""; ?> value="Registrar">Registrar</option>
                            <option <?php $staff['designation'] == "Stenographer"?"selected":""; ?> value="Stenographer">Stenographer</option>
                            <option <?php $staff['designation'] == "Instructor Blacksmith"?"selected":""; ?> value="Instructor Blacksmith">Instructor Blacksmith</option>
                            <option <?php $staff['designation'] == "Principal"?"selected":""; ?> value="Principal">Principal</option>
                            <option <?php $staff['designation'] == "Instructor Carpenter"?"selected":""; ?> value="Instructor Carpenter">Instructor Carpenter</option>
                            <option <?php $staff['designation'] == "Head Clerk"?"selected":""; ?> value="Head Clerk">Head Clerk</option>
                            <option <?php $staff['designation'] == "Store Keeper"?"selected":""; ?> value="Store Keeper">Store Keeper</option>
                            <option <?php $staff['designation'] == "Instructor (Laboratory Assistant Technical)"?"selected":""; ?> value="Instructor (Laboratory Assistant Technical)">Instructor (Technical Laboratory Assistant)</option>
                            <option <?php $staff['designation'] == "Instructor Moulder"?"selected":""; ?> value="Instructor Moulder">Instructor Moulder</option>
                            <option <?php $staff['designation'] == "Data Entry Operator"?"selected":""; ?> value="Data Entry Operator">Data Entry Operator</option>
                            <option <?php $staff['designation'] == "Instructor"?"selected":""; ?> value="Instructor General Mechanic">Instructor General Mechanic</option>
                            <option <?php $staff['designation'] == "Instructor General Mechanic"?"selected":""; ?> value="Instructor Instrument Mechanic">Instructor Instrument Mechanic</option>
                            <option <?php $staff['designation'] == "Programmer"?"selected":""; ?> value="Programmer">Programmer</option>
                            <option <?php $staff['designation'] == "Chargeman"?"selected":""; ?> value="Chargeman">Chargeman</option>
                            <option <?php $staff['designation'] == "Driver"?"selected":""; ?> value="Driver">Driver</option>
                            <option <?php $staff['designation'] == "Sweeper"?"selected":""; ?> value="Sweeper">Sweeper</option>
                            <option <?php $staff['designation'] == "Jr Clerk"?"selected":""; ?> value="Jr. Clerk">Jr. Clerk</option>
                        </select> 
                    </div>
                    <div class="col-md-6"> 
                        <label for="department">Department</label> 
                        <select name="department" class="form-control bg" id="department">
                        <option value="" selected disabled>Select Department</option>
                            <option <?= ($staff['department'] == "Automobile Engineering")?"?selected":""?> value="Automobile Engineering">Automobile Engineering</option>
                            <option <?= ($staff['department'] == "AI/ML Engineering")?"selected":""?> value="AI/ML Engineering">AI/ML Engineering</option>
                            <option <?= ($staff['department'] == "Applied Mechanics")?"selected":""?> value="Applied Mechanics">Applied Mechanics</option>
                            <option <?= ($staff['department'] == "Civil Engineering")?"selected":""?> value="Civil Engineering">Civil Engineering</option>
                            <option <?= ($staff['department'] == "Chemistry")?"selected":""?> value="Chemistry">Chemistry</option>
                            <option <?= ($staff['department'] == "Computer Engineering")?"selected":""?> value="Computer Engineering">Computer Engineering</option>
                            <option <?= ($staff['department'] == "English")?"selected":""?> value="English">English</option>
                            <option <?= ($staff['department'] == "Electrical Engineering")?"selected":""?> value="Electrical Engineering">Electrical Engineering</option>
                            <option <?= ($staff['department'] == "Electronics Engineering")?"selected":""?> value="Electronics Engineering">Electronics Engineering</option>
                            <option <?= ($staff['department'] == "Electronics and Telecommunication")?"selected":""?> value="Electronics and Telecommunication">Electronics and Telecommunication</option>
                            <option <?= ($staff['department'] == "Electronics and Computer")?"selected":""?> value="Electronics and Computer">Electronics and Computer</option>
                            <option <?= ($staff['department'] == "Information Technology")?"selected":""?> value="Information Technology">Information Technology</option>
                            <option <?= ($staff['department'] == "Maths")?"selected":""?> value="Maths">Maths</option>
                            <option <?= ($staff['department'] == "Mechanical Engineering")?"selected":""?> value="Mechanical Engineering">Mechanical Engineering</option>
                            <option <?= ($staff['department'] == "Metallurgy")?"selected":""?> value="Metallurgy">Metallurgy</option>
                            <option <?= ($staff['department'] == "Physics")?"selected":""?> value="Physics">Physics</option>
                            <option <?= ($staff['department'] == "Sugar")?"selected":""?> value="Sugar">Sugar</option>
                            <option <?= ($staff['department'] == "Workshop")?"selected":""?> value="Workshop">Workshop</option>
                        </select> 
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"> 
                        <label for="instituteCode">Institute Code</label> 
                        <input type="text" name="instituteCode" class="form-control" value="<?= $staff['institutecode'] ?>" placeholder="Institute Code" aria-label="Institute Code"> 
                    </div>
                    <div class="col-md-6"> 
                        <label for="instituteName">Institute Name</label> 
                        <input type="text" name="instituteName" class="form-control" value="<?= $staff['institutename'] ?>" placeholder="Institute Name" aria-label="Institute Name"> 
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"> 
                        <label for="mobileNo">Mobile No.</label> 
                        <input type="text" name="mobileNo" class="form-control" placeholder="Old contact <?php echo htmlspecialchars($contactNumber); ?>"  aria-label="Mobile No."> 
                    </div>
                    <div class="col-md-6"> 
                        <label for="email">Email</label> 
                        <input type="email" name="email" class="form-control" value="<?= $staff['email'] ?>" placeholder="Email" aria-label="Email"> 
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"> 
                        <label for="bankName">Bank Name</label> 
                        <input type="text" name="bankName" class="form-control" value="<?= $staff['bankname'] ?>" placeholder="Bank Name" aria-label="Bank Name"> 
                    </div>
                    <div class="col-md-4"> 
                        <label for="accountNumber">Account Number</label> 
                        <input type="text" name="accountNumber" class="form-control" value="<?= $staff['bankaccountno'] ?>" placeholder="Account Number" aria-label="Account Number"> 
                    </div>
                    <div class="col-md-4"> 
                        <label for="ifscCode">IFSC Code</label> 
                        <input type="text" name="ifscCode" class="form-control" value="<?= $staff['bankifsc'] ?>" placeholder="IFSC Code" aria-label="IFSC Code"> 
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"> 
                        <label for="aadharNumber">Aadhar Number</label> 
                        <input type="text" name="aadharNumber" class="form-control" value="<?= $staff['adharno'] ?>" placeholder="Aadhar Card Number" aria-label="Aadhar Number"> 
                    </div>
                    <div class="col-md-6"> 
                        <label for="panCard">Pan Card Number</label> 
                        <input type="text" name="panCard" class="form-control" value="<?= $staff['panno'] ?>" placeholder="Pan Card Number" aria-label="Pan Card Number"> 
                    </div>
                </div>
                <div class="col d-flex justify-content-center gap-3 mt-5"> 
                    <button class="outline-btn-prim">Edit Details</button> 
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once('components/footer.php'); ?>
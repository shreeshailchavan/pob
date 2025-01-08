<?php 
require_once("components/header.php");
require_once("components/includes.php");
require_once('components/session.php');
?>
<div class="bg d-flex justify-content-center align-items-start pt-5 mt-4 pb-4 min-vh-100">
<div class="card shadow-lg mt-4 p-5 py-sm-2 px-sm-2 col-md-10 col-lg-8 col-sm-12 mb-2 bg-sec" >
    <h5 class="card-title text-center mb-4 text-prim">Practical/Oral Billing</h5>
    <div class="card-body p-4 px-sm-2 py-sm-2">
        <form action="" method="post">
  <div class="row mb-3">
    <div class="col-md-6">
      <label for="">Is Final Year Exam</label>
      <select  class="form-control bg" placeholder="First name" aria-label="First name">
          <option value="Y">Yes</option>
          <option value="N" selected>No</option>
      </select>
  </div>
  <div class="col-md-6">
    <label for="">Program</label>
    <input type="text" class="form-control" placeholder="Program" aria-label="Last name">
  </div>
</div>
<div class="row mb-3">
  <div class="col-md-6">
    <label for="">Course code</label>
    <input type="text" name="coursecode" class="form-control" placeholder="Course code" aria-label="Last name">
  </div>
  <div class="col-md-6">
    <label for="">Course name</label>
    <input type="text" name="coursename" class="form-control" placeholder="Course name" aria-label="First name">
  </div>
</div>
<div class="row mb-3">
  <div class="col-md-6">
    <label for="">Semester/Year</label>
    <select name="semseter" class="form-control bg" id="">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
        <option value="6">6</option>
    </select>
  </div>
  <div class="col-md-6">
    <label for="">Exam Type</label>
    <select name="examtype" class="form-control bg" id="">
        <option value="" selected disabled>Exam Type</option>
        <option value="1">In-Oral</option>
        <option value="2">Ex-Oral</option>
        <option value="3">In-Practical</option>
        <option value="4">Ex-Practical</option>
        <option value="5">In- Oral & Pracrical</option>
        <option value="6">Ex- Oral & Practical</option>
        <option value="7">Internship Oral</option>
    </select>
  </div>
</div>

<div class="row mb-3">
  <div class="col-md-6">
    <label for="">Date of Exam</label>
    <input type="date" class="form-control bg" placeholder="First name" aria-label="First name">
  </div>
  <div class="col-md-6">
    <label for="">No. of candidates</label>
    <input type="number" min="0" name="candidatesno" class="form-control" placeholder="0" aria-label="Last name">
  </div>
</div>
<div class="row mb-3">
  <div class="col-md-6">
    <label for="">Session/Duration</label>
    <select name="session" id="" class="form-control bg">
        <option value="M">Morning</option>
        <option value="A">Afternoon</option>
        <option value="D">Full day</option>
    </select>
  </div>
  <div class="col-md-6">
    <label for="">Name of Internal Examiner</label>
    <input type="text" name="internalexaminer" class="form-control" placeholder="Name of Internal Examiner" aria-label="Last name">
  </div>
</div>
<div class="row mb-3">
  <div class="col-md-6">
    <label for="">Name of Lab Asst.</label>
    <input type="text" name="labasst" class="form-control" placeholder="Name of Lab Asst" aria-label="First name">
  </div>
  <div class="col-md-6">
    <label for="">Name of Expert Asst.</label>
    <input type="text" name="expertasst" class="form-control" placeholder="Name of Expert Asst." aria-label="Last name">
  </div>
</div>
<div class="row mb-3">
  <div class="col-md-6">
    <label for="">Name of Peon</label>
    <input type="text" name="peon" class="form-control" placeholder="Name of Peon" aria-label="First name">
  </div>
  <div class="col-md-6">
     
  <label for="">Name of External Examiner</label>
  <input type="text" name="externalexaminer" class="form-control" placeholder="Name of External Examiner" aria-label="First name">
  </div>
</div>
<div class="row mb-3">
  <div class="col-md-6">
  <label for="">Department of external examiner</label>
  <input type="text" class="form-control" placeholder="Department of external examiner" aria-label="Last name">
  </div>
  <div class="col-md-6">
  <label for="">Inst code of external examiner</label>
  <input type="text" name="instcode" class="form-control" placeholder="Inst code of external examiner" aria-label="Last name">
  </div>
</div>
<div class="col d-flex justify-content-center mt-4">
    <button class="outline-btn-prim">Submit</button>
</div>
</form>
</div>
</div>
</div>

<?php 
require_once('components/footer.php');
?>
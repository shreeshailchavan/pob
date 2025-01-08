<div class="d-flex align-items-center justify-content-center col-12 mt-5">

<div class="card col-md-8 col-12 mt-5" >
  <!-- <img src="..." class="card-img-top" alt="..."> -->
  <div class="card-body p-4">
    <h5 class="card-title">Add Staff Details
    </h5>
    <p class="card-text text-primary">All the Fields in the following form are Compulsory . Institute must fill the Correct Information of All Staff Members From Principal to Peon (All Class I to Class IV Staff)</p>
    <form action="../../rse/controllers/staffentrycontroller.php" method="POST">
    <div class="row">
    <div class="col">
    <select name="designation" class="form-control" id="">
        <option value="Dr.">Dr</option>
        <option value="Mr.">Mr.</option>
        <option value="Mrs.">Mrs.</option>
    </select>
  </div>
  <div class="col">
    <input type="text" class="form-control" placeholder="First name" name="firstname" aria-label="First name">
  </div>
  <div class="col">
    <input type="text" class="form-control" placeholder="Middle name" name="middlename" aria-label="Last name">
  </div>
  <div class="col mb-3">
    <input type="text" class="form-control" placeholder="Last name" name="lastname" aria-label="Last name">
  </div>
  <div class="col-12 mb-3">
    <p>Gender</p>
      <div class="form-check">
          <input class="form-check-input" type="radio" value="M" name="gender" id="flexRadioDefault1">
          <label class="form-check-label" for="flexRadioDefault1">
              Male
            </label>
        </div>
        <div class="form-check">
  <input class="form-check-input" type="radio" value="F" name="gender" id="flexRadioDefault2" >
  <label class="form-check-label" for="flexRadioDefault2">
    Female
  </label>
    </div>
</div>
<div class="mb-3">
  <label for="formGroupExampleInput" class="form-label">Staff Designation	</label>
  <input type="text" class="form-control" id="formGroupExampleInput" name="designation" placeholder="Designation">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Bank Account Number	</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="bankaccountno" placeholder="Account no">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput" class="form-label">Bank Name		</label>
  <input type="text" class="form-control" id="formGroupExampleInput" name="bankname" placeholder="Bank name">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Branch Name		</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="branchname"  placeholder="Branch name">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Bank IFSC code			</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="bankifsc" placeholder="IFSC">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Staff Mobile No
  (WhatsApp Number)		</label>
  <input type="text" class="form-control"  maxlength="10" name="mobileno" id="formGroupExampleInput2" placeholder="Mobile no.">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Staff Email ID			</label>
  <input type="email" class="form-control" id="formGroupExampleInput2" name="email" placeholder="Email">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Adhar Card Number			</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="adharno" maxlength="12"   placeholder="Adhar no.">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Pan Card Number			</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="panno" maxlength="12"   placeholder="PAN no.">
</div>
<div class="mb-3">
  <label for="formGroupExampleInput2" class="form-label">Staff Address			</label>
  <input type="text" class="form-control" id="formGroupExampleInput2" name="address" placeholder="Address">
</div>
</div>
    <button type="submit" class="btn btn-success col-md-4">Submit</button>
  </div>
  </form>
</div>
</div>

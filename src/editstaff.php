<?php 
require_once("components/header.php");
require_once("components/includes.php");
require_once('components/session.php');
?>
<div class="bg d-flex justify-content-center align-items-center min-vh-100">
    <div class="card py-4 shadow-lg col-md-10 col-lg-8 col-sm-12 mb-4 bg-sec">
        <h5 class="card-title text-center mb-4 text-prim">Edit Staff Details</h5>
        <div class="card-body p-4 px-sm-2 py-sm-2">
            <form method="post">
                <div class="row mb-3 justify-content-center">
                    <div class="col-md-6">
                        <label for="staffContactNo">Staff Contact No.</label>
                        <input 
                            type="tel" 
                            name="staffContactNo" 
                            class="form-control" 
                            placeholder="Enter 10-digit Contact No." 
                            aria-label="Staff Contact No." 
                            pattern="[0-9]{10}" 
                            minlength="10" 
                            maxlength="10" 
                            required
                        >
                    </div>
                </div>
                <div class="col d-flex justify-content-center gap-3 mt-2">
                    <button type="submit" class="outline-btn-prim" id="editStaff">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const contactInput = document.querySelector('input[name="staffContactNo"]');

    contactInput.addEventListener('input', function(e) {

        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
    });

    contactInput.addEventListener('invalid', function(e) {
        if (this.validity.patternMismatch) {
            this.setCustomValidity('Please enter a 10-digit phone number');
        } else {
            this.setCustomValidity('');
        }
    });

    const editbtn = document.getElementById("editStaff");

    editbtn.addEventListener("click", (event) => {
        event.preventDefault(); 

        const contactNumber = contactInput.value;

        if(/^\d{10}$/.test(contactNumber)) {
            window.location.href = `editstaffForm.php?contact=${contactNumber}`;
        } else {
            alert("Please enter a valid 10-digit contact number");
        }
    });
</script>
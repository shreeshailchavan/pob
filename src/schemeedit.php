<?php 
require_once("components/header.php");
require_once("components/includes.php");
require_once('components/session.php');
?>

<?php
$programCode = isset($_GET['programCode']) ? $_GET['programCode'] : '';
$courseCode = isset($_GET['courseCode']) ? $_GET['courseCode'] : '';
$courseName = isset($_GET['courseName']) ? $_GET['courseName'] : '';
$term = isset($_GET['term']) ? $_GET['term'] : '';
$internalExternal = isset($_GET['internalExternal']) ? $_GET['internalExternal'] : '';
?>
<div class="bg d-flex justify-content-center align-items-start pt-5 mt-4 pb-4 min-vh-100">
<div class="card shadow-lg mt-4 py-3 px-5 col-md-10 col-lg-8 col-sm-12 mb-4 bg-sec" >
<form action="../../../rse/controllers/updatecontroller.php" method="post">
    <div class="mb-3 pt-4 mt-4">
        <label for="department" class="form-label">Select Department</label>
        <select class="form-control bg" name="programcode" id="programcode">
            <option value="" selected disabled>Select Department</option>
            <option value="1" <?= ($programCode == '1') ? 'selected' : '' ?>>Civil Engineering</option>
            <option value="2" <?= ($programCode == '2') ? 'selected' : '' ?>>Mechanical Engineering</option>
            <option value="3" <?= ($programCode == '3') ? 'selected' : '' ?>>Electrical Engineering</option>
            <option value="6" <?= ($programCode == '6') ? 'selected' : '' ?>>Information Technology</option>
            <option value="7" <?= ($programCode == '7') ? 'selected' : '' ?>>Metallurgy (Foundry)</option>
            <option value="8" <?= ($programCode == '8') ? 'selected' : '' ?>>Electronics and Telecommunication</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="courseCode" class="form-label">Course Code</label>
        <input class="form-control" type="text" name="courseCode" id="courseCode" value="<?= $courseCode ?>" />
    </div>

    <div class="mb-3">
        <label for="courseName" class="form-label">Course Name</label>
        <input class="form-control" type="text" name="courseName" id="courseName" value="<?= $courseName ?>" />
    </div>

    <div class="mb-3">
        <label for="term" class="form-label">Term</label>
        <select class="form-control bg" name="term" id="term">
            <option value="1" <?= ($term == '1') ? 'selected' : '' ?>>1</option>
            <option value="2" <?= ($term == '2') ? 'selected' : '' ?>>2</option>
            <option value="3" <?= ($term == '3') ? 'selected' : '' ?>>3</option>
            <option value="4" <?= ($term == '4') ? 'selected' : '' ?>>4</option>
            <option value="5" <?= ($term == '5') ? 'selected' : '' ?>>5</option>
            <option value="6" <?= ($term == '6') ? 'selected' : '' ?>>6</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="internalExternal" class="form-label">Internal/External</label>
        <select class="form-control bg" name="internalExternal" id="internalExternal">
            <option value="1" <?= ($internalExternal == '1') ? 'selected' : '' ?>>Internal Oral</option>
            <option value="2" <?= ($internalExternal == '2') ? 'selected' : '' ?>>External Oral</option>
            <option value="3" <?= ($internalExternal == '3') ? 'selected' : '' ?>>Internal Practical</option>
            <option value="4" <?= ($internalExternal == '4') ? 'selected' : '' ?>>External Practical</option>
        </select>
    </div>

    <button type="submit" class="outline-btn-prim text-success btn-success">Save Changes</button>
</form>
</div>
</div>
<?php 
require_once("components/footer.php");
?>
<?php 
require_once('components/header.php');
require_once('components/includes.php');
require_once('components/session.php');
require_once('../models/connect.php');
$billing_rates = mysqli_query($connection,"SELECT *FROM billingrate",0);

function get_examtype($id){
    $examtype;
    switch ($id) {
        case 1:
            $examtype="In-Oral";
            break;
        case 2:
            $examtype="Ex-Oral";
            break;
        case 3:
            $examtype="In-Practical";
            break;
        case 4:
            $examtype="Ex-Practical";
            break;
        case 5:
            $examtype="In- Oral & Pracrical";
            break;
        case 6:
            $examtype="Ex- Oral & Pracrical";
            break;
        case 7:
            $examtype="Internship Oral";
            break;
    }
    return $examtype;
}

$data = [];
function set_examtype($id){

    global $data,$connection;
    $res = mysqli_execute_query($connection,"SELECT *FROM billingrate WHERE id = ?",[$id]);
    $data = mysqli_fetch_array($res);
}


if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])){
    set_examtype($_GET['id']);
}
?>

<div class="d-flex justify-content-start flex-column align-items-center bg pb-5 min-vh-100 mt-5">
    <div class="card shadow-lg p-2 bg-sec mt-5 col-md-7 col-12">
        <h5 class="card-title text-center text-prim">Add Billing Rate</h5>
        <div class="card-body">
<form action="<?= isset($data) && $data != null? "../../rse/controllers/billingratecontroller.php?id={$data['id']}":'../../rse/controllers/billingratecontroller.php' ?>" method="post">
    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">Practical/Oral</label>
        <select name="examtype" id="" class="form-control bg" required>
            <option value="" selected disabled>Exam Type</option>
            <option value="1" <?= isset($data['examtype']) && $data['examtype'] == 1 ? "selected" : " ";?>>In-Oral</option>
            <option value="2" <?= isset($data['examtype']) && $data['examtype'] == 2 ? "selected" : " ";?>>Ex-Oral</option>
            <option value="3" <?= isset($data['examtype']) && $data['examtype'] == 3 ? "selected" : " ";?>>In-Practical</option>
            <option value="4" <?= isset($data['examtype']) && $data['examtype'] == 4 ? "selected" : " ";?>>Ex-Practical</option>
            <option value="5" <?= isset($data['examtype']) && $data['examtype'] == 5 ? "selected" : " ";?>>In- Oral & Pracrical</option>
            <option value="6" <?= isset($data['examtype']) && $data['examtype'] == 6 ? "selected" : " ";?>>Ex- Oral & Practical</option>
            <option value="7" <?= isset($data['examtype']) && $data['examtype'] == 7 ? "selected" : " ";?>>Internship Oral</option>
    </select>
    </div>
<div class="mb-4">
    <label for="formGroupExampleInput2" class="form-label">Rate</label>
    <input type="text" name="rate" class="form-control" value="<?= (isset($data) && isset($data['rate']))? $data['rate']:"" ?>" id="formGroupExampleInput2" placeholder="Rate" required>
</div>
<button type="submit" class="outline-btn-prim">Submit</button>
</form>
</div>
</div>
<div class="card shadow-lg p-4 mt-4 bg-sec col-md-7 col-12">
    <div class="card-body">
        <table class="table table-bordered border-dark table-responsive">
            <thead>
                <tr>
                    <td class="bg-prim text-white">Sr. no.</td>
                    <td class="bg-prim text-white">Exam Type</td>
                    <td class="bg-prim text-white">Rate</td>
                    <td class="bg-prim text-white">Actions</td>
                </tr>
            </thead>
            <tbody>
            <?php
while($br = mysqli_fetch_assoc($billing_rates)) {
?>
<tr>
    <td><?= htmlspecialchars($br['id']) ?></td>
    <td><?= htmlspecialchars(get_examtype($br['examtype'])) ?></td>
    <td><?= htmlspecialchars($br['rate']) ?></td>
    <td>
        <div class="d-flex flex-wrap row-2 gap-4">
            <a href="/rse/src/billingrate.php?id=<?= $br['id'] ?>" class="outline-btn-prim text-decoration-none">Edit</a>
            <a href="/rse/controllers/billingratecontroller.php?id=<?= $br['id'] ?>"  class="outline-btn-prim text-decoration-none text-danger">Delete</a>
        </div>
    </td>
</tr>
<?php } ?>

            </tbody>
        </table>
    </div>
</div>
</div>
<?php
require_once('components/footer.php');
?>
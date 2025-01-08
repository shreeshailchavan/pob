<?php 
require_once('components/header.php');
require_once('components/includes.php');
require_once('components/session.php');
require_once('../models/connect.php');
$insts = mysqli_query($connection,"SELECT *FROM institutes",0);

// function get_examtype($id){
//     $examtype;
//     switch ($id) {
//         case 1:
//             $examtype="In-Oral";
//             break;
//         case 2:
//             $examtype="Ex-Oral";
//             break;
//         case 3:
//             $examtype="In-Practical";
//             break;
//         case 4:
//             $examtype="Ex-Practical";
//             break;
//         case 5:
//             $examtype="In- Oral & Pracrical";
//             break;
//         case 6:
//             $examtype="Ex- Oral & Pracrical";
//             break;
//         case 7:
//             $examtype="Internship Oral";
//             break;
//     }
//     return $examtype;
// }

$data = [];
function set_examtype($id){

    global $data,$connection;
    $res = mysqli_execute_query($connection,"SELECT *FROM institutes WHERE id = ?",[$id]);
    $data = mysqli_fetch_array($res);
}

print_r($data);
if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])){
    set_examtype($_GET['id']);
}
?>

<div class="d-flex justify-content-start flex-column align-items-center bg pb-5 min-vh-100 mt-5">
    <div class="card shadow-lg p-2 bg-sec mt-5 col-md-7 col-12">
        <h5 class="card-title text-center text-prim">Add Institute</h5>
        <div class="card-body">
<form action="<?= isset($data) && $data != null? "/rse/controllers/institutecontroller.php?id={$data['id']}":"/rse/controllers/institutecontroller.php" ?>" method="post">
    <div class="mb-3">
        <label for="formGroupExampleInput" class="form-label">Code</label>
        <input type="text" name="code" required value="<?= (isset($data) && isset($data['code']))? $data['code']:"" ?>" class="form-control" placeholder="Institute code" required>
                </select>
    </div>
<div class="mb-4">
    <label for="formGroupExampleInput2" class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="<?= (isset($data) && isset($data['name']))? $data['name']:"" ?>" id="formGroupExampleInput2" placeholder="Institute name" required>
</div>
<button type="submit" class="outline-btn-prim">Submit</button>
</form>
</div>
</div>
<div class="card shadow-lg p-4 mt-4 bg-sec col-md-7 col-12">
    <div class="card-body">
        <table class="table table-bordered border-dark table-responsive" style="max-height:50rem;overflow-y:scroll;">
            <thead>
                <tr>
                    <td class="bg-prim text-white">Sr. no.</td>
                    <td class="bg-prim text-white">Code</td>
                    <td class="bg-prim text-white">Name</td>
                    <td class="bg-prim text-white col-md-3">Actions</td>
                </tr>
            </thead>
            <tbody >
            <?php
while($i = mysqli_fetch_assoc($insts)) {
?>
<tr>
    <td><?= htmlspecialchars($i['id']) ?></td>
    <td><?= htmlspecialchars($i['code']) ?></td>
    <td><?= htmlspecialchars($i['name']) ?></td>
    <td>
        <div class="d-flex flex-wrap row-2 gap-4">
            <a href="/rse/src/institutes.php?id=<?= $i['id'] ?>" class="outline-btn-prim text-decoration-none">Edit</a>
            <a href="/rse/controllers/institutecontroller.php?id=<?= $i['id'] ?>"  class="outline-btn-prim text-decoration-none text-danger">Delete</a>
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
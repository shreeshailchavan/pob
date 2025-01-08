<!-- coursecode,coursename,oral/practical,internal/external -->
<?php 
require_once("components/header.php");
require_once("components/includes.php");
require_once('components/session.php');
?>
<div class="bg d-flex justify-content-center align-items-start col-12 min-vh-100 pb-4 pt-4">
    <div class="card shadow-lg col-md-8 mt-5 p-4 bg-sec">
    <h5 class="card-title text-center text-prim text-uppercase">Add Scheme</h5>
    <p class="card-text text-primary"></p>

<form action="../../../rse/controllers/schemeuploadcontroller.php" method="post">
 <table id="scheme" class="table table-bordered border-dark">
  <thead>
    <tr>
        <td  class="bg-prim text-white">Sr no.</td>
        <td  class="bg-prim text-white">Path</td>
        <td  class="bg-prim text-white">Program Code</td>
        <td  class="bg-prim text-white">Course Code</td>
        <td  class="bg-prim text-white">Term</td>
        <td  class="bg-prim text-white">Course Name</td>
        <td  class="bg-prim text-white">Internal/External</td>
    </tr>
  </thead>
  <tbody>
    <?php
    for($count = 1;$count<=1;$count++){
    ?>
    <tr>
        <td><span><?= $count ?></span></td>
        
        <td><input  class="form-control" placeholder="Path" type="number" name="<?= "path" . $count ?>" id=""></td>
        <td><select class="form-control bg"  name="<?= "programcode".$count ?>" id="">
            <option value=""selected disabled>Program Code</option>
            <option value="1">Civil Engineering</option>
            <option value="2">Mechanical Engineering</option>
            <option value="3">Electrical Engineering </option>
            <option value="6">Information Technology </option>
            <option value="7">Metallurgy (Foundry)</option>
            <option value="8">Electronics and Telecommunication</option>
        </select></td>
        <td><input  class="form-control" placeholder="course code" type="text" name="<?= "coursecode".$count ?>" id=""></td>
        <td><select class="form-control bg"  name="<?= "term".$count ?>" id="">
            <option value=""selected disabled>Term</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
      
        </select></td>
     
        <td><input  class="form-control " placeholder="course name" type="text" name="<?= "coursename".$count ?>" id=""></td>
        <td><select class="form-control bg" name="<?= "internalexternal".$count ?>" id="">
            <option value=""selected disabled>Internal/External</option>
            <option value="1">Internal Oral</option>
            <option value="2">External Oral</option>
            <option value="3">Internal Practical</option>
            <option value="4">External Practical</option>
        </select></td>
    </tr>
    <?php } ?>
  </tbody>
</table>
<div class="mb-3 w-50 px-4 py-2 d-flex ">
  <div class="d-flex w-50 gap-3">
    <select name="rowcount" class="form-control w-auto" id="rowcount">
      <option value="1" selected>1</option>
      <option value="2">2</option>
      <option value="50">50</option>
    </select>   
    
    <!-- HIDDEN INPUT FIELD FOR count -->
    <div class="w-100 d-flex gap-2">
    <input type="hidden" name="count_of_rows" value="<?= $count ?>">
    <button type="button" class="outline-btn-prim" id="addRows" onclick="addTableRows()">Add+ </button>
    <input type="submit" class="outline-btn-prim text-success" value="Save">
    </div>
  </div>
</div>
</form>
 </div> 
 </div>

 <script>
    

    let table = document.getElementById("scheme").querySelector("tbody")
    console.log(table);
    console.log(currentRowCount);
    
    
    // let rowCount = 1; // Start with the existing row count

function addTableRows() {
  let addRow = document.getElementById("addRows");
    let currentRowCount = document.getElementById("scheme").querySelectorAll("tbody tr").length;
    const rowCount = parseInt(document.getElementById("rowcount").value)+parseInt(currentRowCount);

    while(currentRowCount!=rowCount){
    currentRowCount+=1;
  // Create a new table row
  const newRow = document.createElement('tr');

  newRow.innerHTML = `
    <td><span>${currentRowCount}</span></td>
    <td><input  class="form-control" placeholder="Path" type="number" name="path${rowCount}" id=""></td>
        <td><select class="form-control bg"  name="programcode${rowCount}" id="">
            <option value=""selected disabled>Program Code</option>
            <option value="1">Civil Engineering</option>
            <option value="2">Mechanical Engineering</option>
            <option value="3">Electrical Engineering </option>
            <option value="6">Information Technology </option>
            <option value="7">Metallurgy (Foundry)</option>
            <option value="8">Electronics and Telecommunication</option>
        </select></td>
        <td><input  class="form-control" placeholder="course code" type="text" name="coursecode${rowCount}" id=""></td>
        <td><select class="form-control bg"  name="term${rowCount}" id="">
            <option value=""selected disabled>Term</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
      
        </select></td>
     
        <td><input  class="form-control" placeholder="course name" type="text" name="coursename${rowCount}" id=""></td>
        <td><select class="form-control bg" name="internalexternal${rowCount}" id="">
            <option value=""selected disabled>Internal/External</option>
            <option value="1">Internal Oral</option>
            <option value="2">External Oral</option>
            <option value="3">Internal Practical</option>
            <option value="4">External Practical</option>
        </select></td>
  `;

  // Append the new row to the table body
  table.appendChild(newRow)
  
    }
}
 </script>

 <?php 
require_once("components/footer.php");
 ?>

  <!-- 1/10 CIVIL -->
  <!-- 2/11 MECH -->
  <!--  4 indus -->
  <!-- 6 it -->
  <!-- 7 meta -->
  <!-- 8/12 ECE -->
  <!-- semester -->

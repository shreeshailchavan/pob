<?php 
require_once("components/header.php");
require_once("components/includes.php");
require_once('components/session.php');
?>
<div class="bg d-flex justify-content-center align-items-start col-12 min-vh-100 pb-4 pt-4">
    <div class="card shadow-lg col-md-8 mt-5 p-4 bg-sec">
        <h5 class="card-title text-center text-prim text-uppercase">Edit Scheme</h5>
        <p class="card-text text-primary"></p>

        <form action="../../../rse/controllers/fetchcoursescontroller.php" method="get">
            <div class="mb-3">
                <label for="department" class="form-label">Select Department</label>
                <select class="form-control bg" name="department" id="department">
                    <option value="" selected disabled>Select Department</option>
                    <option value="1">Civil Engineering</option>
                    <option value="2">Mechanical Engineering</option>
                    <option value="3">Electrical Engineering</option>
                    <option value="6">Information Technology</option>
                    <option value="7">Metallurgy (Foundry)</option>
                    <option value="8">Electronics and Telecommunication</option>
                </select>
            </div>

            <table id="scheme" class="table table-bordered border-dark table-responsive">
                <thead>
                    <tr>
                        <td class="bg-prim text-white">Sr no.</td>
                        <td class="bg-prim text-white">Path</td>
                        <td class="bg-prim text-white">Program Code</td>
                        <td class="bg-prim text-white">Course Code</td>
                        <td class="bg-prim text-white">Term</td>
                        <td class="bg-prim text-white">Course Name</td>
                        <td class="bg-prim text-white">Internal/External</td>
                        <td class="bg-prim text-white">Action</td>
                        <td class="bg-prim text-white">Action</td>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    for ($count = 1; $count <= 1; $count++) {
                    ?>
                    <tr>
                        <td><span><?= $count ?></span></td>
                        <td><input class="form-control" placeholder="Path" type="text" name="<?= "path" . $count ?>" id="" disabled></td>
                        <td>
                            <select class="form-control bg" name="<?= "ProgramCode".$count ?>" id="" disabled>
                                <option value="" selected disabled>Program Code</option>
                                <option value="1">Civil Engineering</option>
                                <option value="2">Mechanical Engineering</option>
                                <option value="3">Electrical Engineering</option>
                                <option value="6">Information Technology</option>
                                <option value="7">Metallurgy (Foundry)</option>
                                <option value="8">Electronics and Telecommunication</option>
                            </select>
                        </td>
                        <td><input class="form-control" placeholder="Course Code" type="text" name="<?= "coursecode".$count ?>" id="" disabled></td>
                        <td><input class="form-control" placeholder="Course Name" type="text" name="<?= "coursename".$count ?>" id="" disabled></td>
                        <td>
                            <select class="form-control bg" name="<?= "term".$count ?>" id="" disabled>
                                <option value="" selected disabled>Term</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                            </select>
                        </td>
                        <td>
                            <select class="form-control bg" name="<?= "internalexternal".$count ?>" id="" disabled>
                                <option value="" selected disabled>Internal/External</option>
                                <option value="1">Internal Oral</option>
                                <option value="2">External Oral</option>
                                <option value="3">Internal Practical</option>
                                <option value="4">External Practical</option>
                            </select>
                        </td>
                        <td>
                            <button type="button" class="btn-warning outline-btn-prim">Edit</button>
                            </td>
                            <td>
                            <button type="button" class="btn-danger outline-btn-prim text-danger">Delete</button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

        </form>
    </div>
</div>

<script>
document.getElementById('department').addEventListener('change', function() {
    var departmentId = this.value;
    
    if (departmentId) {
        // Make AJAX request to fetch courses based on the department
        fetch(`../../../rse/controllers/fetchcoursescontroller.php?department=${departmentId}`)
            .then(response => response.json())
            .then(data => {
                if (data && Array.isArray(data)) {
                    populateCourseTable(data);
                } else {
                    console.error('Invalid data format');
                }
            })
            .catch(error => console.error('Error fetching courses:', error));
    }
});


function populateCourseTable(courses) {
    let tableBody = document.getElementById("scheme").querySelector("tbody");
    tableBody.innerHTML = ''; // Clear existing rows
    
    courses.forEach((course, index) => {
        let row = document.createElement('tr');
        row.innerHTML = `
            <td><span>${index + 1}</span></td>
            <td><input class="form-control" placeholder="Path" type="text" name="path${index + 1}" value="${course.path}" disabled></td>
            <td>
                <select class="form-control" name="ProgramCode${index + 1}" disabled>
                    <option value="${course.program_code}" selected>${course.program_code}</option>
                    <option value="1">Civil Engineering</option>
                    <option value="2">Mechanical Engineering</option>
                    <option value="3">Electrical Engineering</option>
                    <option value="6">Information Technology</option>
                    <option value="7">Metallurgy (Foundry)</option>
                    <option value="8">Electronics and Telecommunication</option>
                </select>
            </td>
            <td><input class="form-control" placeholder="Course Code" type="text" name="coursecode${index + 1}" value="${course.course_code}" disabled></td>
            <td>
                <select class="form-control" name="term${index + 1}" disabled>
                    <option value="${course.term}" selected>${course.term}</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                </select>
            </td>
            <td><input class="form-control" placeholder="Course Name" type="text" name="coursename${index + 1}" value="${course.course_name}" disabled></td>
            <td>
                <select class="form-control" name="internalexternal${index + 1}" disabled>
                    <option value="${course.internal_external}" selected>${course.internal_external}</option>
                    <option value="1">Internal Oral</option>
                    <option value="2">External Oral</option>
                    <option value="3">Internal Practical</option>
                    <option value="4">External Practical</option>
                </select>
            </td>
            <td>
                <button type="button" class="btn btn-warning outline-btn-prim">Edit</button>
            </td>
            <td>
                <button type="button" class="btn btn-danger outline-btn-prim text-danger" data-program-code="${course.program_code}" 
        data-course-code="${course.course_code}">Delete</button>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

function addTableRows() {
    const rowCount = document.getElementById("rowcount").value;
    const tableBody = document.getElementById("scheme").querySelector("tbody");

    // Add rows based on rowCount
    for (let i = 0; i < rowCount; i++) {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><span>${tableBody.children.length + 1}</span></td>
            <td><input class="form-control" placeholder="Path" type="text" name="path${tableBody.children.length + 1}" disabled></td>
            <td><input class="form-control" placeholder="Program Code" type="text" name="ProgramCode${tableBody.children.length + 1}"></td>
            <td><input class="form-control" placeholder="Course Code" type="text" name="coursecode${tableBody.children.length + 1}"></td>
            <td><input class="form-control" placeholder="Term" type="text" name="term${tableBody.children.length + 1}"></td>
            <td><input class="form-control" placeholder="Course Name" type="text" name="coursename${tableBody.children.length + 1}"></td>
            <td><input class="form-control" placeholder="Internal/External" type="text" name="internalexternal${tableBody.children.length + 1}"></td>
            <td>
                <button type="button" class="btn btn-warning">Edit</button>
            </td>
            <td>
                <button type="button" class="btn btn-danger">Delete</button>
            </td>
        `;
        tableBody.appendChild(row);
    }
}

document.querySelector('table').addEventListener('click', function(event) {
    if (event.target && event.target.classList.contains('btn-danger')) {
        const programCode = event.target.getAttribute('data-program-code');
        const courseCode = event.target.getAttribute('data-course-code');
        const row = event.target.closest('tr');

        if (confirm("Are you sure you want to delete this record?")) {
            fetch('../../../rse/controllers/deletecoursecontroller.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    programCode: parseInt(programCode, 10),
                    courseCode: courseCode
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    row.remove(); // Remove the row from the table
                    alert('Record deleted successfully');
                } else {
                    alert('Error deleting record: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
    }
});

document.querySelector('table').addEventListener('click', function(event) {
    if (event.target && event.target.classList.contains('btn-warning')) {
        const row = event.target.closest('tr');
        const programCode = row.querySelector('select[name^="ProgramCode"]').value;
        const courseCode = row.querySelector('input[name^="coursecode"]').value;
        const courseName = row.querySelector('input[name^="coursename"]').value;
        const term = row.querySelector('select[name^="term"]').value;
        const internalExternal = row.querySelector('select[name^="internalexternal"]').value;


        window.location.href = `schemeedit.php?programCode=${programCode}&courseCode=${courseCode}&courseName=${courseName}&term=${term}&internalExternal=${internalExternal}`;
    }
});

</script>

<?php 
require_once("components/footer.php");
?>
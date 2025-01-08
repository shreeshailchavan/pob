<div class="card position-absolute top-50 start-50 translate-middle col-md-6 col-12 p-2">
  <div class="card-body p-4">
    <h5 class="card-title text-center mb-4">User Login</h5>
    <form action="../../../rse/controllers/loginscontroller.php" method="post">
        <div class="mb-3">
            <label for="formGroupExampleInput" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="formGroupExampleInput" placeholder="Enter username">
        </div>
        <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="formGroupExampleInput2" placeholder="Enter password">
        </div>
        <div class="mb-3 text-center">
            <button type="submit" class="btn btn-success w-100">Login</button>
        </div>
    </form>
  </div>
</div>

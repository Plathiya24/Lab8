<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lab 8 - CRUD Form</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: Arial, sans-serif;
      padding: 30px;
    }
    .btn-submit {
      background-color: #6f42c1;
      color: white;
    }
    .btn-view {
      background-color: #5bc0de;
      color: white;
      font-weight: 500;
    }
    .btn-delete {
      background-color: #d9534f;
      color: white;
      font-weight: 500;
    }
    .light-green {
      background-color: #dfffd8 !important;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2 class="text-center mb-4">Lab 8 - CRUD Operations</h2>

    <!-- Form for Adding Data -->
    <form action="insert.php" method="post">

    <div class="row mb-3">
        <div class="col-md-6">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label>Address</label>
            <input type="text" name="Address" class="form-control" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label>City</label>
            <input type="text" name="City" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label>Province</label>
            <select name="Province" class="form-select" required>
                <option value="">Choose...</option>
                <option>ON</option>
                <option>QC</option>
                <option>BC</option>
                <option>AB</option>
                <option>MB</option>
                <option>SK</option>
                <option>NS</option>
                <option>NB</option>
            </select>
        </div>

        <div class="col-md-4">
            <label>PinCode</label>
            <input type="text" name="PinCode" class="form-control" required>
        </div>
    </div>

    <button type="submit" class="btn btn-submit">Submit</button>

</form>


    <hr class="my-4">

    <!-- View and Delete Section -->
    <div class="text-center">
      <a href="view.php" class="btn btn-view w-50 mb-3">View Records</a>

      <form action="delete.php" method="post" class="row justify-content-center align-items-center g-0">
        <div class="col-md-2">
          <input type="text" name="Client_ID" class="form-control light-green text-center" placeholder="Primary Key" required>
        </div>
        <div class="col-md-4">
          <input type="submit" value="To delete a record, click this button" class="btn btn-delete w-100">
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

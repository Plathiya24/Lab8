<?php
require 'db_connection.php';
$result = $conn->query("SELECT * FROM client_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Records - Lab 8</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2 class="text-center mb-4">All Records</h2>

    <table class="table table-bordered table-striped text-center">
      <thead class="table-primary">
        <tr>
          <th>Client_ID</th>
          <th>Email</th>
          <th>Address</th>
          <th>City</th>
          <th>Province</th>
          <th>PinCode</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['Client_ID']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['Address']) ?></td>
          <td><?= htmlspecialchars($row['City']) ?></td>
          <td><?= htmlspecialchars($row['Province']) ?></td>
          <td><?= htmlspecialchars($row['PinCode']) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <div class="text-center">
      <a href="index.php" class="btn btn-secondary mt-3">Back to Form</a>
    </div>
  </div>
</body>
</html>

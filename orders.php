<?php
include '../backend/db.php';
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Manage Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <h2 class="mb-4">Admin - Manage Orders</h2>

  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>Order ID</th>
        <th>User Email</th>
        <th>Date</th>
        <th>Total</th>
        <th>Payment</th>
        <th>Status</th>
        <th>Change Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['order_id'] ?></td>
          <td><?= $row['user_email'] ?></td>
          <td><?= $row['order_date'] ?></td>
          <td>₹<?= $row['total_amount'] ?></td>
          <td><?= $row['payment_method'] ?></td>
          <td><span class="badge bg-<?= getStatusColor($row['status']) ?>"><?= $row['status'] ?></span></td>
          <td>
            <form method="POST" action="update_status.php" class="d-flex gap-2">
              <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
              <select name="status" class="form-select form-select-sm" required>
                <?php foreach(['Processing', 'Shipped', 'Delivered', 'Cancelled'] as $status): ?>
                  <option <?= $status === $row['status'] ? 'selected' : '' ?>><?= $status ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" class="btn btn-sm btn-primary">Update</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>

<?php
function getStatusColor($status) {
  return match(strtolower($status)) {
    'processing' => 'warning',
    'shipped' => 'info',
    'delivered' => 'success',
    'cancelled' => 'danger',
    default => 'secondary',
  };
}
?>

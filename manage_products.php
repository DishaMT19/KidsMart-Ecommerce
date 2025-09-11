<?php
session_start();
require_once("backend/db.php");

if (!isset($_SESSION['admin_logged_in'])) {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if ($username === 'admin' && $password === 'admin123') {
      $_SESSION['admin_logged_in'] = true;
      header("Location: admin.php");
      exit;
    } else {
      $error = "Invalid username or password.";
    }
  }
  ?>
  <!DOCTYPE html>
  <html>
  <head>
    <title>Admin Login - KidsMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.0.0/remixicon.css" rel="stylesheet">
  </head>
  <body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
      <h3 class="text-center mb-3 text-primary"><i class="ri-shield-user-line"></i> Admin Login</h3>
      <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>
    </div>
  </body>
  </html>
  <?php exit; }

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
$users = $conn->query("SELECT id, name, email, created_at FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Panel - KidsMart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.0.0/remixicon.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <ul class="nav nav-tabs mb-4" id="adminTabs">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#products">Products</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#orders">Orders</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#users">Users</a></li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane fade show active" id="products">
      <h3>Add Product</h3>
      <form id="productForm">
        <div class="mb-3">
          <label class="form-label">Product Name</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Price (in ₹)</label>
          <input type="number" class="form-control" name="price" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Image Path (e.g. images/toy.jpg)</label>
          <input type="text" class="form-control" name="image" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Category</label>
          <select class="form-select" name="category" required>
            <option value="">Select Category</option>
            <?php while($cat = $categories->fetch_assoc()): ?>
              <option value="<?= htmlspecialchars($cat['name']) ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
      </form>

      <hr>
      <h4>Current Products</h4>
      <div id="productTable">Loading...</div>
    </div>

    <div class="tab-pane fade" id="orders">
      <h3>Orders</h3>
      <table class="table table-bordered">
        <thead>
          <tr><th>ID</th><th>User</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php while($order = $orders->fetch_assoc()): ?>
          <tr>
            <td><?= $order['order_id'] ?></td>
            <td><?= $order['user_email'] ?></td>
            <td>₹<?= $order['total_amount'] ?></td>
            <td><?= $order['status'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="tab-pane fade" id="users">
      <h3>Users</h3>
      <table class="table table-bordered">
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Joined</th></tr>
        </thead>
        <tbody>
          <?php while($user = $users->fetch_assoc()): ?>
          <tr>
            <td><?= $user['id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $user['email'] ?></td>
            <td><?= $user['created_at'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function loadProducts() {
  fetch('backend/get_products.php?category=all')
    .then(res => res.json())
    .then(products => {
      const container = document.getElementById('productTable');
      if (!Array.isArray(products) || products.length === 0) {
        container.innerHTML = '<p>No products found.</p>';
        return;
      }
      let html = `<table class="table"><thead><tr>
                    <th>Image</th><th>Name</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead><tbody>`;
      products.forEach(p => {
        html += `<tr>
                  <td><img src="${p.image}" width="60"></td>
                  <td>${p.name}</td>
                  <td>₹${p.price}</td>
                  <td>
                    <button class="btn btn-sm ${p.in_stock ? 'btn-success' : 'btn-secondary'}" onclick="toggleStock(${p.id}, ${p.in_stock})">
                      ${p.in_stock ? 'In Stock' : 'Out of Stock'}
                    </button>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-danger" onclick="deleteProduct(${p.id})">Delete</button>
                  </td>
                </tr>`;
      });
      html += '</tbody></table>';
      container.innerHTML = html;
    });
}

document.getElementById('productForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const form = e.target;
  const data = {
    name: form.name.value,
    price: form.price.value,
    image: form.image.value,
    category: form.category.value
  };

  fetch('backend/add_products.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(data)
  })
  .then(res => res.json())
  .then(result => {
    if (result.success) {
      alert('Product added');
      form.reset();
      loadProducts();
    } else {
      alert('Failed: ' + result.message);
    }
  });
});

function deleteProduct(id) {
  if (!confirm('Delete this product?')) return;
  fetch(`backend/delete_product.php?id=${id}`, { method: 'DELETE' })
    .then(res => res.json())
    .then(result => {
      if (result.success) loadProducts();
      else alert('Delete failed');
    });
}

function toggleStock(id, status) {
  if (!confirm(status ? 'Mark as Out of Stock?' : 'Mark as In Stock?')) return;
  fetch(`backend/toggle_stock.php?id=${id}`, { method: 'POST' })
    .then(res => res.json())
    .then(result => {
      if (result.success) loadProducts();
      else alert('Failed to toggle stock');
    });
}

loadProducts();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
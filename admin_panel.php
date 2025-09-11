<?php
session_start();
require_once("backend/db.php");

if (!isset($_SESSION['admin_logged_in'])) {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'admin@gmail.com' && $password === 'admin123') {
      $_SESSION['admin_logged_in'] = true;
      header("Location: admin_panel.php");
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
  <style>
    :root {
      --sidebar-bg: #343a40;
      --sidebar-hover: #495057;
      --primary-color: #0d6efd;
    }
    body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
    .sidebar { 
      height: 100vh; 
      background: var(--sidebar-bg); 
      color: white;
      position: sticky;
      top: 0;
    }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; }
    .sidebar a:hover { background-color: var(--sidebar-hover); }
    .product-image { width: 60px; height: 60px; object-fit: cover; }
    .nav-pills .nav-link.active { background-color: var(--primary-color); }
    .tab-content { 
      padding: 20px; 
      background: white; 
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .badge-processing { background-color: #ffc107; }
    .badge-shipped { background-color: #0dcaf0; }
    .badge-delivered { background-color: #198754; }
    .badge-cancelled { background-color: #dc3545; }
    .dashboard-card { border-radius: 1rem; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
    .table thead { background-color: var(--primary-color); color: white; }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 sidebar d-flex flex-column p-3">
      <h4 class="mb-3"><i class="ri-admin-line"></i> Admin Dashboard</h4>
      <hr class="bg-secondary">
      <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist">
        <a class="nav-link active" id="products-tab" data-bs-toggle="pill" href="#products" role="tab">
          <i class="ri-product-hunt-line"></i> Products
        </a>
        <a class="nav-link" id="orders-tab" data-bs-toggle="pill" href="#orders" role="tab">
          <i class="ri-shopping-bag-line"></i> Orders
        </a>
        <a class="nav-link" id="users-tab" data-bs-toggle="pill" href="#users" role="tab">
          <i class="ri-user-line"></i> Users
        </a>
      </div>
      <form method="post" action="logout.php" class="mt-auto">
        <button class="btn btn-outline-light btn-sm w-100">
          <i class="ri-logout-box-r-line"></i> Logout
        </button>
      </form>
    </div>

    <div class="col-md-10 p-4">
      <div class="tab-content" id="v-pills-tabContent">

        <!-- Products Tab -->
        <div class="tab-pane fade show active" id="products" role="tabpanel">
          <h2 class="mb-4"><i class="ri-product-hunt-line"></i> Product Management</h2>

          <div class="mb-5 dashboard-card">
            <div class="card-body">
              <h5 class="mb-3"><i class="ri-add-line"></i> Add New Product</h5>
              <form id="productForm">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="name" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" class="form-control" name="price" required step="0.01">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Image Path (e.g. uploads/products/toy.png)</label>
                    <input type="text" class="form-control" name="image" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category" required>
                      <option value="">Select Category</option>
                      <?php $categories2 = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                      while($cat = $categories2->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($cat['name']) ?>">
                          <?= htmlspecialchars($cat['name']) ?>
                        </option>
                      <?php endwhile; ?>
                    </select>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Add Product</button>
              </form>
            </div>
          </div>

          <div class="dashboard-card">
            <div class="card-body">
              <h5 class="mb-3"><i class="ri-list-check"></i> Current Products</h5>
              <div id="productTable">Loading...</div>
            </div>
          </div>
        </div>

        <!-- Orders and Users Tabs here (same as before) -->

        <!-- Orders Tab -->
        <div class="tab-pane fade show active" id="orders" role="tabpanel">
          <h2 class="mb-4"><i class="ri-shopping-bag-line"></i> Order Management</h2>
          
          <div class="table-responsive">
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>User Email</th>
                  <th>Date</th>
                  <th>Total</th>
                  <th>Payment</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php while($order = $orders->fetch_assoc()): ?>
                  <tr>
                    <td><?= htmlspecialchars($order['order_id']) ?></td>
                    <td><?= htmlspecialchars($order['user_email']) ?></td>
                    <td><?= htmlspecialchars($order['order_date']) ?></td>
                    <td>₹<?= htmlspecialchars($order['total_amount']) ?></td>
                    <td><?= htmlspecialchars($order['payment_method']) ?></td>
                    <td>
                      <span class="badge rounded-pill badge-<?= strtolower($order['status']) ?>">
                        <?= htmlspecialchars($order['status']) ?>
                      </span>
                    </td>
                    <td>
                      <form method="POST" action="backend/update_status.php" class="d-flex gap-2">
                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                        <select name="status" class="form-select form-select-sm" required>
                          <?php foreach(['Processing', 'Shipped', 'Delivered', 'Cancelled'] as $status): ?>
                            <option <?= $status === $order['status'] ? 'selected' : '' ?>>
                              <?= $status ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                      </form>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
       

              <!-- Users Tab -->
        <div class="tab-pane fade" id="users" role="tabpanel">
          <h2 class="mb-4"><i class="ri-user-line"></i> User Management</h2>
          
          <div class="dashboard-card">
            <div class="card-body p-4">
              <table class="table table-bordered table-hover table-striped">
                <thead>
                  <tr>
                    <th>#ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registered On</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($users->num_rows > 0): ?>
                    <?php while($user = $users->fetch_assoc()): ?>
                      <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= date("d M Y, h:i A", strtotime($user['created_at'])) ?></td>
                        <td>
                          <button class="btn btn-sm btn-danger" onclick="deleteUser(<?= $user['id'] ?>)">
                            <i class="ri-delete-bin-line"></i> Delete
                          </button>
                        </td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">No users registered yet.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


 

      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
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
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  })
  .then(res => res.json())
  .then(result => {
    if (result.success) {
      alert('✅ Product added successfully!');
      form.reset();
      loadProducts();
    } else {
      alert('❌ Error: ' + result.message);
    }
  })
  .catch(err => {
    console.error('Fetch error:', err);
    alert('❌ Network error');
  });
});

function loadProducts() {
  fetch('backend/get_products.php?category=all')
    .then(res => res.json())
    .then(products => {
      const container = document.getElementById('productTable');
      if (!Array.isArray(products) || products.length === 0) {
        container.innerHTML = '<p>No products found.</p>';
        return;
      }
      let html = `<table class="table table-bordered"><thead>
                    <tr><th>Image</th><th>Name</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead><tbody>`;
      products.forEach(p => {
        html += `<tr>
                  <td><img src="${p.image}" class="product-image"></td>
                  <td>${p.name}</td>
                  <td>₹${p.price}</td>
                  <td><button class="btn btn-sm ${p.in_stock ? 'btn-success' : 'btn-secondary'}" onclick="toggleStock(${p.id}, ${p.in_stock})">
                    ${p.in_stock ? '<i class="ri-check-line"></i> In Stock' : '<i class="ri-close-line"></i> Out of Stock'}
                  </button></td>
                  <td><button class="btn btn-sm btn-danger" onclick="deleteProduct(${p.id})">
                    <i class="ri-delete-bin-line"></i> Delete
                  </button></td>
                </tr>`;
      });
      html += '</tbody></table>';
      container.innerHTML = html;
    });
}

function toggleStock(id, inStock) {
  if (!confirm(inStock ? 'Mark as Out of Stock?' : 'Mark as In Stock?')) return;
  fetch(`backend/toggle_stock.php?id=${id}`, { method: 'POST' })
    .then(res => res.json())
    .then(result => {
      if (result.success) loadProducts();
      else alert('❌ Stock toggle failed');
    });
}

function deleteProduct(id) {
  if (!confirm('Delete this product?')) return;
  fetch(`backend/delete_product.php?id=${id}`, { method: 'DELETE' })
    .then(res => res.json())
    .then(result => {
      if (result.success) loadProducts();
      else alert('❌ Delete failed');
    });
}

loadProducts();
</script>
</body>
</html>

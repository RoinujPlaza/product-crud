<?php
// HTML Template
require_once __DIR__ . '/../db.php';

// Get categories for sidebar
$categories = [];
$stmt = $pdo->prepare('SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ""');
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tangub Market — Product Manager</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/SIMPLE-CRUD/assets/styles.css">
</head>
<body>

<!-- ── TOPBAR ──────────────────────────────────────────────── -->
<div class="topbar">
  <div class="topbar-brand">
    ✦ Tangub<span>Market</span>
  </div>
  <div class="theme-toggle" onclick="toggleTheme()">
    <span class="icon" id="theme-icon">🌙</span>
  </div>
</div>

<!-- ── LAYOUT ──────────────────────────────────────────────── -->
<div class="layout">

  <!-- Main Content -->
  <div class="main">

    <!-- Search Bar -->
    <div class="card">
      <div class="search-bar">
        <input type="text" id="search-input" placeholder="Search products...">
      </div>
    </div>

    <!-- Alerts -->
    <div id="alerts-container"></div>

    <!-- Table -->
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="products-tbody">
          <tr>
            <td colspan="5" style="text-align: center; padding: 32px;">
              <span class="loading"></span> Loading products...
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>

  <!-- Sidebar -->
  <div class="sidebar">

    <!-- Add/Edit Product Form -->
    <div class="card">
      <div class="card-title">Product Form</div>
      <form id="product-form" onsubmit="handleSaveProduct(event)">
        <div class="form-group">
          <label>Product Name *</label>
          <input type="text" id="form-name" required>
        </div>
        <div class="form-group">
          <label>Category</label>
          <select id="form-category">
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Price *</label>
          <input type="number" id="form-price" step="0.01" required>
        </div>
        <div class="form-group">
          <label>Stock *</label>
          <input type="number" id="form-stock" required>
        </div>
        <div class="button-group">
          <button type="submit">Save Product</button>
          <button type="button" class="secondary" onclick="resetForm()">Clear</button>
        </div>
      </form>
    </div>

    <!-- Stats -->
    <div class="card">
      <div class="card-title">Statistics</div>
      <div class="stats-grid">
        <div class="stat-item">
          <span class="stat-label">Total Products</span>
          <span class="stat-value" id="stat-total">0</span>
        </div>
        <div class="stat-item">
          <span class="stat-label">Total Stock</span>
          <span class="stat-value" id="stat-stock">0</span>
        </div>
        <div class="stat-item">
          <span class="stat-label">Categories</span>
          <span class="stat-value" id="stat-categories">0</span>
        </div>
      </div>
    </div>

  </div>

</div>

<!-- ── MODALS ──────────────────────────────────────────────── -->

<!-- Delete Confirmation Modal -->
<div class="modal" id="delete-modal">
  <div class="modal-content">
    <button class="modal-close" onclick="closeDeleteModal()">×</button>
    <div class="modal-header">Delete Product?</div>
    <p id="delete-message" style="margin-bottom: 20px; color: var(--text-muted);">
      Are you sure you want to delete this product? This action cannot be undone.
    </p>
    <div class="button-group">
      <button class="danger" onclick="confirmDelete()">Delete</button>
      <button class="secondary" onclick="closeDeleteModal()">Cancel</button>
    </div>
  </div>
</div>

<!-- ── SCRIPTS ─────────────────────────────────────────────── -->
<script src="/SIMPLE-CRUD/assets/app.js"></script>

</body>
</html>

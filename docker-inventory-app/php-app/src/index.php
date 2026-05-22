<?php 
// ============================================================ 
// index.php — Inventory list (READ) 
// ============================================================ 
require_once 'config.php'; 
  
$pdo = getConnection(); 
  
// Handle flash messages from redirects 
$flash = ''; 
if (!empty($_GET['success'])) { 
    $msgs = [ 
        'created' => 'Product added successfully.', 
        'updated' => 'Product updated successfully.', 
        'deleted' => 'Product deleted successfully.', 
    ]; 
    $flash = $msgs[$_GET['success']] ?? ''; 
} 
  
// Search / filter 
$search   = trim($_GET['search']   ?? ''); 
$category = trim($_GET['category'] ?? ''); 
  
$where  = []; 
$params = []; 
  
if ($search !== '') { 
    $where[]  = '(name LIKE :search OR description LIKE :search2)'; 
    $params[':search']  = "%$search%"; 
    $params[':search2'] = "%$search%"; 
} 
if ($category !== '') { 
    $where[]            = 'category = :category'; 
    $params[':category'] = $category; 
} 
  
$sql = 'SELECT * FROM products'; 
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where); 
$sql .= ' ORDER BY created_at DESC'; 
  
$stmt = $pdo->prepare($sql);
$stmt->execute($params); 
$products = $stmt->fetchAll(); 
  
// Fetch distinct categories for the filter dropdown 
$categories = $pdo->query('SELECT DISTINCT category FROM products ORDER BY category') 
                  ->fetchAll(PDO::FETCH_COLUMN); 
  
// Total inventory value 
$totalValue = array_sum(array_map(fn($p) => $p['quantity'] * $p['unit_price'], $products)); 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
  <meta charset="UTF-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1"> 
  <title>Inventory Manager</title> 
  <link rel="stylesheet" href="assets/style.css"> 
</head> 
<body> 
<div class="app-shell"> 
  
  <!-- ── Sidebar ── --> 
  <aside class="sidebar"> 
    <div class="sidebar-logo"> 
      <span class="logo-icon">&#9634;</span> 
      <span class="logo-text">InvManager</span> 
    </div> 
    <nav class="sidebar-nav"> 
      <a href="index.php" class="nav-link active">&#128202; Dashboard</a> 
      <a href="create.php" class="nav-link">&#43; Add Product</a> 
    </nav> 
    <div class="sidebar-footer">Docker Lab &copy; <?= date('Y') ?></div> 
  </aside> 
  
  <!-- ── Main ── --> 
  <main class="main-content"> 
    <header class="page-header"> 
      <h1>Product Inventory</h1> 
      <a href="create.php" class="btn btn-primary">&#43; Add Product</a> 
    </header> 
  
    <?php if ($flash): ?> 
      <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div> 
    <?php endif; ?> 
  
    <!-- Stats --> 
    <div class="stats-row"> 
      <div class="stat-card"> 
        <span class="stat-label">Total Products</span> 
        <span class="stat-value"><?= count($products) ?></span> 
      </div> 
      <div class="stat-card"> 
        <span class="stat-label">Total Units</span> 
        <span class="stat-value"><?= array_sum(array_column($products, 'quantity')) ?></span>
         </div> 
      <div class="stat-card"> 
        <span class="stat-label">Inventory Value</span> 
        <span class="stat-value">&#8369;<?= number_format($totalValue, 2) ?></span> 
      </div> 
      <div class="stat-card"> 
        <span class="stat-label">Categories</span> 
        <span class="stat-value"><?= count($categories) ?></span> 
      </div> 
    </div> 
  
    <!-- Search / Filter --> 
    <form method="GET" class="filter-bar"> 
      <input type="text" name="search" placeholder="Search products..." value="<?= 
htmlspecialchars($search) ?>" class="input-field"> 
      <select name="category" class="input-field"> 
        <option value="">All Categories</option> 
        <?php foreach ($categories as $cat): ?> 
          <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' 
?>> 
            <?= htmlspecialchars($cat) ?> 
          </option> 
        <?php endforeach; ?> 
      </select> 
      <button type="submit" class="btn btn-secondary">Filter</button> 
      <a href="index.php" class="btn btn-ghost">Clear</a> 
    </form> 
  
    <!-- Table --> 
    <div class="table-wrapper"> 
      <table class="data-table"> 
        <thead> 
          <tr> 
            <th>#</th> 
            <th>Product Name</th> 
            <th>Category</th> 
            <th>Qty</th> 
            <th>Unit Price</th> 
            <th>Total Value</th> 
            <th>Actions</th> 
          </tr> 
        </thead> 
        <tbody> 
          <?php if (empty($products)): ?> 
            <tr><td colspan="7" class="empty-row">No products found.</td></tr> 
          <?php else: ?> 
            <?php foreach ($products as $i => $p): ?> 
              <tr> 
                <td><?= $i + 1 ?></td> 
                <td> 
                  <span class="product-name"><?= htmlspecialchars($p['name']) ?></span> 
                  <?php if ($p['description']): ?> 
                    <small class="product-desc"><?= 
htmlspecialchars(mb_strimwidth($p['description'], 0, 60, '...')) ?></small> 
                  <?php endif; ?> 
</td> 
                <td><span class="badge"><?= htmlspecialchars($p['category']) ?></span></td> 
                <td class="<?= $p['quantity'] < 10 ? 'qty-low' : '' ?>"><?= $p['quantity'] 
?></td> 
                <td>&#8369;<?= number_format($p['unit_price'], 2) ?></td> 
                <td>&#8369;<?= number_format($p['quantity'] * $p['unit_price'], 2) ?></td> 
                <td class="actions-cell"> 
                  <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-edit">Edit</a> 
                  <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" 
                     onclick="return confirm('Delete <?= htmlspecialchars(addslashes($p['name'])) ?>?')">Delete</a> 
                </td> 
              </tr> 
            <?php endforeach; ?> 
          <?php endif; ?> 
        </tbody> 
      </table> 
    </div> 
  </main> 
</div> 
</body> 
</html> 
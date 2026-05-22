<?php 
// ============================================================ 
// create.php — Add a new product (CREATE) 
// ============================================================ 
require_once 'config.php'; 
  
$errors = []; 
$input  = ['name' => '', 'description' => '', 'category' => '', 'quantity' => '', 'unit_price' => 
'']; 
  
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $input['name']        = trim($_POST['name']        ?? ''); 
    $input['description'] = trim($_POST['description'] ?? ''); 
    $input['category']    = trim($_POST['category']    ?? ''); 
    $input['quantity']    = trim($_POST['quantity']    ?? ''); 
    $input['unit_price']  = trim($_POST['unit_price']  ?? ''); 
  
    // Validation 
    if ($input['name'] === '')              $errors[] = 'Product name is required.'; 
    if ($input['category'] === '')          $errors[] = 'Category is required.'; 
    if (!is_numeric($input['quantity']) || (int)$input['quantity'] < 0) 
                                            $errors[] = 'Quantity must be a non-negative 
integer.';
 if (!is_numeric($input['unit_price']) || (float)$input['unit_price'] < 0) 
                                            $errors[] = 'Unit price must be a non-negative 
number.'; 
  
    if (empty($errors)) { 
        $pdo  = getConnection(); 
        $stmt = $pdo->prepare( 
            'INSERT INTO products (name, description, category, quantity, unit_price) 
             VALUES (:name, :description, :category, :quantity, :unit_price)' 
        ); 
        $stmt->execute([ 
            ':name'        => $input['name'], 
            ':description' => $input['description'], 
            ':category'    => $input['category'], 
            ':quantity'    => (int)$input['quantity'], 
            ':unit_price'  => (float)$input['unit_price'], 
        ]); 
        header('Location: index.php?success=created'); 
        exit; 
    } 
} 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
  <meta charset="UTF-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1"> 
  <title>Add Product — Inventory Manager</title> 
  <link rel="stylesheet" href="assets/style.css"> 
</head> 
<body> 
<div class="app-shell"> 
  <aside class="sidebar"> 
    <div class="sidebar-logo"> 
      <span class="logo-icon">&#9634;</span> 
      <span class="logo-text">InvManager</span> 
    </div> 
    <nav class="sidebar-nav"> 
      <a href="index.php" class="nav-link">&#128202; Dashboard</a> 
      <a href="create.php" class="nav-link active">&#43; Add Product</a> 
    </nav> 
    <div class="sidebar-footer">Docker Lab &copy; <?= date('Y') ?></div> 
  </aside> 
  
  <main class="main-content"> 
    <header class="page-header"> 
      <h1>Add New Product</h1> 
      <a href="index.php" class="btn btn-ghost">&larr; Back to List</a> 
    </header> 
  
    <?php if ($errors): ?> 
      <div class="alert alert-error"> 
        <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php 
endforeach; ?></ul> 
      </div>
       <?php endif; ?> 
  
    <div class="form-card"> 
      <form method="POST" action="create.php" novalidate> 
        <div class="form-grid"> 
          <div class="form-group col-span-2"> 
            <label for="name">Product Name <span class="req">*</span></label> 
            <input type="text" id="name" name="name" class="input-field" required 
                   value="<?= htmlspecialchars($input['name']) ?>" placeholder="e.g. Wireless 
Keyboard"> 
          </div> 
          <div class="form-group col-span-2"> 
            <label for="description">Description</label> 
            <textarea id="description" name="description" class="input-field" rows="3" 
                      placeholder="Optional product description"><?= 
htmlspecialchars($input['description']) ?></textarea> 
          </div> 
          <div class="form-group"> 
            <label for="category">Category <span class="req">*</span></label> 
            <input type="text" id="category" name="category" class="input-field" required 
                   value="<?= htmlspecialchars($input['category']) ?>" placeholder="e.g. 
Electronics" 
                   list="category-list"> 
            <datalist id="category-list"> 
              <option value="Electronics"> 
              <option value="Stationery"> 
              <option value="Furniture"> 
              <option value="Accessories"> 
            </datalist> 
          </div> 
          <div class="form-group"> 
            <label for="quantity">Quantity <span class="req">*</span></label> 
            <input type="number" id="quantity" name="quantity" class="input-field" min="0" 
required 
                   value="<?= htmlspecialchars($input['quantity']) ?>" placeholder="0"> 
          </div> 
          <div class="form-group"> 
            <label for="unit_price">Unit Price (&#8369;) <span class="req">*</span></label> 
            <input type="number" id="unit_price" name="unit_price" class="input-field" min="0" 
step="0.01" required 
                   value="<?= htmlspecialchars($input['unit_price']) ?>" placeholder="0.00"> 
          </div> 
        </div> 
        <div class="form-actions"> 
          <button type="submit" class="btn btn-primary">Save Product</button> 
          <a href="index.php" class="btn btn-ghost">Cancel</a> 
        </div> 
      </form> 
    </div> 
  </main> 
</div> 
</body> 
</html>
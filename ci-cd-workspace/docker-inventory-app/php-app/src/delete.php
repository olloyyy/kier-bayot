<?php 
// ============================================================ 
// delete.php — Delete a product (DELETE) 
// ============================================================ 
require_once 'config.php'; 

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT); 
  
if (!$id) { 
    header('Location: index.php'); 
    exit; 
} 
  
$pdo  = getConnection(); 
$stmt = $pdo->prepare('DELETE FROM products WHERE id = :id'); 
$stmt->execute([':id' => $id]); 
  
header('Location: index.php?success=deleted'); 
exit;
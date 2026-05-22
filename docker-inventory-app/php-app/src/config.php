<?php 
// ============================================================ 
// config.php — Database connection configuration 
// Credentials must match those set in docker-compose.yml 
// ============================================================ 
  
define('DB_HOST',     getenv('DB_HOST')     ?: 'db'); 
define('DB_PORT',     getenv('DB_PORT')     ?: '3306'); 
define('DB_NAME',     getenv('DB_NAME')     ?: 'inventory_db'); 
define('DB_USER',     getenv('DB_USER')     ?: 'inv_user'); 
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'Inv@P4ssw0rd!'); 
  
function getConnection(): PDO { 
    $dsn = sprintf( 
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', 
        DB_HOST, DB_PORT, DB_NAME 
    ); 
    try { 
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [ 
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
            PDO::ATTR_EMULATE_PREPARES   => false, 
        ]); 
        return $pdo; 
    } catch (PDOException $e) { 
        http_response_code(500);
         die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()])); 
    } 
} 
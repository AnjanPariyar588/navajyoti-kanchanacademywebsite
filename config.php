<?php
// Navajyoti & Kanchan Academy — V27 database configuration.
// For XAMPP defaults, root normally has no password. Set DB_PASS for your server.
define('DB_HOST','localhost');
define('DB_NAME','nka_school');
define('DB_USER','root');
define('DB_PASS','');

function db(){
  static $pdo=null;
  if($pdo===null){
    $pdo=new PDO(
      'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
      DB_USER, DB_PASS,
      [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]
    );
  }
  return $pdo;
}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf_token(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function csrf_check($token){return isset($_SESSION['csrf'])&&is_string($token)&&hash_equals($_SESSION['csrf'],$token);}
function require_admin(){if(empty($_SESSION['admin_id'])){header('Location: login.php');exit;}}
?>
<?php
$page = $_GET['page'] ?? 'home';

switch ($page) {
  case 'home':
    include 'home.php';
    break;
  case 'about':
    include 'about.php';
    break;
  case 'menu':
    include 'menu.php';
    break;
  case 'order':
    include 'order.php';
    break;
  default:
    include 'home.php';
    break;
}
?>
<?php
require_once 'config.php';
$pdo = Database::getConnection();

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
$stmt->execute([$id]);

header('Location: index.php');
exit;
?>
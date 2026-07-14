<?php
require_once __DIR__ . '/../config/database.php';

// clear remember token in DB and cookie when possible
if (isset($_SESSION['user_id'])) {
	try {
		$pdo = getConnection();
		$pdo->prepare('UPDATE users SET remember_token = NULL WHERE id = :id')->execute(['id' => $_SESSION['user_id']]);
	} catch (Exception $e) {
		// ignore
	}
}
setcookie('remember_token', '', time() - 3600, '/');
session_unset();
session_destroy();

header('Location: login.php');
exit;

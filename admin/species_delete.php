<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';admin_only();if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed');}verify_csrf();$id=(int)($_POST['id']??0);$st=$pdo->prepare('DELETE FROM species WHERE id=?');$st->execute([$id]);header('Location: index.php');exit;

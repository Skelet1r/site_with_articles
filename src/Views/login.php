<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="style/main.css">
	<link rel="stylesheet" href="style/login.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<title>Вход</title>
</head>
<body>
	<?php require_once VIEW_PATH . '/components/header.php'?>

	<div class="content">
		<form action="" method="get">
			<h1>Войти в аккаунт</h1>

			<label for="nickName">Ник или Email:</label>
			<input type="text" name="loginData" id="loginData" placeholder="@vasya / vasya@gmail.com" required>
		
			<label for="pass">Пароль:</label>
			<input type="password" name="pass" id="pass" placeholder="Пароль" required>

			<button type="submit">Войти</button>
			<p>Нет аккаунта? - <a href="/register">Создайте!</a></p>
		</form>
	</div>
</body>
</html>
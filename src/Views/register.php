<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=`device-width`, initial-scale=1.0">
	<link rel="stylesheet" href="style/main.css">
	<link rel="stylesheet" href="style/register.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
	<title>Document</title>
</head>
<body>
	<?php require_once VIEW_PATH . '/components/header.php'?>


	<div class="content">
		<form action="" method="get">
			<label for="name">Имя:</label>
			<input type="text" name="name" id="name" placeholder="Вася Аболдуев" required>

			<label for="nickName">Ник:</label>
			<input type="nickName" name="nickName" id="nickName" placeholder="@vasya_abolduev" required>

			<label for="email">Email:</label>
			<input type="email" name="email" id="email" placeholder="vasyaaboldyev@gmail.com" required>
		
			<label for="pass">Пароль:</label>
			<input type="pass" name="pass" id="pass" placeholder="Пароль" required>

			<label for="confirmPass">Подтвердите пароль:</label>
			<input type="confirmPass" name="confirmPass" id="confirmPass" placeholder="Подтвердите пароль">

			<button type="submit">Зарегистрироваться</button>
					<p>Есть аккаунт? - <a href="/login"> Войдите!</a></p>

		</form>

	</div>




</body>
</html>`
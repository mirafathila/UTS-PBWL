<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Form Input</title>
	<style>
		body {
			background-color: #e3f2fd;
			font-family: 'Segoe UI', sans-serif;
			display: flex;
			justify-content: center;
			align-items: center;
			height: 100vh;
			margin: 0;
		}
		.form-container {
			background: #ffffff;
			padding: 30px 25px;
			border-radius: 12px;
			box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
			width: 320px;
		}
		h2 {
			text-align: center;
			color: #1976d2;
			margin-bottom: 20px;
		}
		label {
			display: block;
			margin-bottom: 6px;
			color: #333;
			font-weight: 500;
		}
		input[type="text"],
		input[type="email"] {
			width: 100%;
			padding: 10px;
			margin-bottom: 15px;
			border: 1px solid #ccc;
			border-radius: 6px;
			box-sizing: border-box;
			font-size: 14px;
		}
		input[type="submit"] {
			width: 100%;
			padding: 10px;
			background-color: #1976d2;
			color: white;
			border: none;
			border-radius: 6px;
			font-size: 16px;
			cursor: pointer;
			transition: background-color 0.3s ease;
		}
		input[type="submit"]:hover {
			background-color: #125ea2;
		}
	</style>
</head>
<body>

	<div class="form-container">
		<h2>Form Kontak</h2>
		<form action="" method="POST">
			<label for="name">Name:</label>
			<input type="text" id="name" name="name" required>

			<label for="email">E-mail:</label>
			<input type="email" id="email" name="email" required>

			<input type="submit" value="Kirim">
		</form>
	</div>

</body>
</html>

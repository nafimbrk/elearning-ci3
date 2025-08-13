<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register Page</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nerko+One&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
	<style>
		.poppins-thin {
		  font-family: "Poppins", sans-serif;
		  font-weight: 100;
		  font-style: normal;
		}

		.poppins-extralight {
		  font-family: "Poppins", sans-serif;
		  font-weight: 200;
		  font-style: normal;
		}

		.poppins-light {
		  font-family: "Poppins", sans-serif;
		  font-weight: 300;
		  font-style: normal;
		}

		.poppins-regular {
		  font-family: "Poppins", sans-serif;
		  font-weight: 400;
		  font-style: normal;
		}

		.poppins-medium {
		  font-family: "Poppins", sans-serif;
		  font-weight: 500;
		  font-style: normal;
		}

		.poppins-semibold {
		  font-family: "Poppins", sans-serif;
		  font-weight: 600;
		  font-style: normal;
		}

		.poppins-bold {
		  font-family: "Poppins", sans-serif;
		  font-weight: 700;
		  font-style: normal;
		}

		.poppins-extrabold {
		  font-family: "Poppins", sans-serif;
		  font-weight: 800;
		  font-style: normal;
		}

		.poppins-black {
		  font-family: "Poppins", sans-serif;
		  font-weight: 900;
		  font-style: normal;
		}

		.poppins-thin-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 100;
		  font-style: italic;
		}

		.poppins-extralight-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 200;
		  font-style: italic;
		}

		.poppins-light-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 300;
		  font-style: italic;
		}

		.poppins-regular-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 400;
		  font-style: italic;
		}

		.poppins-medium-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 500;
		  font-style: italic;
		}

		.poppins-semibold-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 600;
		  font-style: italic;
		}

		.poppins-bold-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 700;
		  font-style: italic;
		}

		.poppins-extrabold-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 800;
		  font-style: italic;
		}

		.poppins-black-italic {
		  font-family: "Poppins", sans-serif;
		  font-weight: 900;
		  font-style: italic;
		}

		body{
			padding: 0;
			margin: 0;
			font-family: calibri;
		}
		.app{
			position: fixed;
			width: 100%;
			height: 100%;
			background:whitesmoke;
			display: flex;
			align-items: center;
			justify-content: start;
			flex-direction: column;
			overflow: auto;
		}
		.card{
			padding:20px;
			background: white;
			border-radius: 10px;
			width: 30%;
			box-shadow: 1px 4px #00000040;
			margin-bottom: 50px;
		}
		.card-header{
			padding:20px 10px;
			text-align: center;
			font-weight: bold;
			font-size: 24px;
			border-bottom:1px solid #ff6161;
			margin-bottom:30px;
		}
		.input-parent{
			margin-bottom:10px;
		}
		button{
			padding:10px 15px;
			width: 100%;
			background: #D81324 !important;
			color:white;
			font-weight: bold;
			border: 1px solid #ff6161;
			border-radius: 10px;
			cursor: pointer;
			transition: .5s;
		}
		button:hover{
			background: #ae3232;
		}
		.input-label{
			margin-bottom:5px;
			font-weight: bold;
		}
		.submit{
			margin-top: 20px;
		}
		.input{
			padding:10px 15px;
			display: flex;
			align-items: center;
		}
		.input i{
			margin-right: 10px;
			color: #D81324 !important;
		}
		input{
			padding:10px 15px;
			background: whitesmoke;
			border:none;
			width: 100%;
			border-radius: 10px;
			outline:none;
		}
		.icon{
      width: 154px;
      margin-bottom: 10px;
      margin-top: 50px;
    }
    .icon a{
      color: #D81324 !important;
      text-decoration: none;
      display: flex;
      gap: 10px;
      font-size: 24px;
      align-items: center;
    }
		.icon img{
			width: 100%;
			<?= $user_role === 'user' ? 'margin-top:150px;' : ''?>
		}

		@media screen and (max-width:1000px){
			.card{
				width: 80%;
			}
		}
	</style>
</head>
<body>
	<div class="app poppins-black">
		<div class="icon">
			<div class="icon">
	      <a href="<?= base_url() ?>" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
	        <i class="fa <?= $setting_data['web_icon'] ?> me-3"></i> <?= $setting_data['web_title'] ?>
	      </a>
	    </div>
		</div>
		<form class=card method=post>
			<div class=card-header>Sign Up Now!</div>
			<input type="" name="role" value="<?= $user_role ?>" hidden>
			<?php if($user_role === 'admin'): ?>
			<div class="input-parent">
				<div class="input-label">Username</div>
				<div class="input">
					<i class="fas fa-user"></i>
					<input name=username id=username placeholder="Masukan username..." required>
				</div>
			</div>
			<div class="input-parent">
				<div class="input-label">Password</div>
				<div class="input">
					<i class="fas fa-lock"></i>
					<input type="password" name=password placeholder="Masukan password..." required>
				</div>
			</div>
			<?php else: ?>
			<div class="input-parent">
				<div class="input-label">Full Name</div>
				<div class="input">
					<i class="fas fa-user"></i>
					<input name=full_name id=full_name placeholder="Masukan username..." required>
				</div>
			</div>
			<div class="input-parent">
				<div class="input-label">Username</div>
				<div class="input">
					<i class="fas fa-user"></i>
					<input name=username id=username placeholder="Masukan username..." required>
				</div>
			</div>
			<div class="input-parent">
				<div class="input-label">Password</div>
				<div class="input">
					<i class="fas fa-lock"></i>
					<input type="password" name=password placeholder="Masukan password..." required>
				</div>
			</div>
			<div class="input-parent">
				<div class="input-label">Phone</div>
				<div class="input">
					<i class="fas fa-phone"></i>
					<input type="number" name=phone placeholder="Masukan password..." required>
				</div>
			</div>
			<div class="input-parent">
				<div class="input-label">Address</div>
				<div class="input">
					<i class="fas fa-location"></i>
					<input name=address placeholder="Masukan password..." required>
				</div>
			</div>
			<?php endif ?>
			<div class="input-parent submit">
				<button>Signup</button>
			</div>
			<div class="input-parent submit">
				Sudah ada akun?
				<a href="<?= base_url() ?>login">Login sekarang</a>
			</div>
		</form>
	</div>
</body>
</html>
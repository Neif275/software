<?php
// Este archivo es parte de Simple PHP Login, un sistema de inicio de sesión facil de usar.
if (version_compare(PHP_VERSION, '5.3.7', '<')) {
    exit("Sorry, Simple PHP Login does not run on a PHP version smaller than 5.3.7 !");
} else if (version_compare(PHP_VERSION, '5.5.0', '<')) {
    // if you are using PHP 5.3 or PHP 5.4 you have to include the password_api_compatibility_library.php
    // (this library adds the PHP 5.5 password hashing functions to older versions of PHP)
    require_once("libraries/password_compatibility_library.php");
}

// incluye las configuraciones/constantes para la conexion a la base de datos.
require_once("config/db.php");

// carga la clase de login
require_once("classes/Login.php");

// crea un objeto de inicio de sesion. Al crearse, este objeto gestionara automaticamente el inicio y cierre de sesion.
$login = new Login();

// prueba si el usuario esta logueado. Si esta logueado, muestra la vista de "usted esta logueado". Si no esta logueado, muestra el formulario de login.:
if ($login->isUserLoggedIn() == true) {
    // el usuario esta logueado. Muestra la vista de "usted esta logueado".
    // Puedes hacer lo que quieras aqui. Por ejemplo, mostrar un mensaje de bienvenida, un enlace para cerrar sesion, etc.
   header("location: stock.php");

} else {
    // el usuario no esta logueado. Muestra el formulario de login. Puedes hacer lo que quieras aqui.
    // por ejemplo, mostrar el formulario de login.
    ?>
	<!DOCTYPE html>
<html lang="es">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
  <title>Simple Stock | Login</title>
	<!-- Latest compiled and minified CSS -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" crossorigin="anonymous">
  <!-- CSS  -->
   <link href="css/login.css" type="text/css" rel="stylesheet" media="screen,projection"/>
</head>
<body>
 <div class="container">
        <div class="card card-container">
            <img id="profile-img" class="profile-img-card" src="img/avatar_2x.png" />
            <p id="profile-name" class="profile-name-card"></p>
            <form method="post" accept-charset="utf-8" action="login.php" name="loginform" autocomplete="off" role="form" class="form-signin">
			<?php
				// muestra los errores o mensajes de exito
				if (isset($login)) {
					if ($login->errors) {
						?>
						<div class="alert alert-danger alert-dismissible" role="alert">
						    <strong>Error!</strong>

						<?php
						foreach ($login->errors as $error) {
							echo $error;
						}
						?>
						</div>
						<?php
					}
					if ($login->messages) {
						?>
						<div class="alert alert-success alert-dismissible" role="alert">
						    <strong>Aviso!</strong>
						<?php
						foreach ($login->messages as $message) {
							echo $message;
						}
						?>
						</div>
						<?php
					}
				}
				?>
                <span id="reauth-email" class="reauth-email"></span>
                <input class="form-control" placeholder="Usuario" name="user_name" type="text" value="" autofocus="" required>
                <input class="form-control" placeholder="Contraseña" name="user_password" type="password" value="" autocomplete="off" required>
                <button type="submit" class="btn btn-lg btn-success btn-block btn-signin" name="login" id="submit">Iniciar Sesión</button>
            </form><!-- /form -->

        </div><!-- /card-container -->
    </div><!-- /container -->
  </body>
</html>

	<?php
}

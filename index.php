<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require './includes/app.php';
    incluirTemplate('header');
?>

<h1>hola mund</h1>
<?php include "login.php" ?>

<?php
    incluirTemplate('footer');
?>
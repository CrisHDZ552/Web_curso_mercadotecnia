<?php
    // conexion.php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $servername = "localhost";
    $username = "u478513270_Kris";
    $password = "8lY+kJP+Ju";
    /*

    $servername = "localhost";
    $username = "root";
    $password = "1234";
    */

    $database = "u478513270_Mercaelecto";

    try {
        $conn = new mysqli($servername, $username, $password, $database);
        $conn->set_charset("utf8");
    } catch (mysqli_sql_exception $e) {
        error_log("Error de conexión a DB: " . $e->getMessage());
        session_start(); 
        $_SESSION['error_db'] = $e->getMessage();

        if (ob_get_length()) ob_end_clean();
        header("Location: /assets/code_404/lost_page_no_conexion.php?lang=" . $_SESSION['lang']);
        exit;
    }
?>
<?php
    include "funciones.php";

    //Variables para la base de datos
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empresa";

    $nombre = test_input($_POST['nombre_dpto'] ?? '');

    if($nombre === ''){
        echo "<div class='error'>El nombre del departamento es obligatorio.</div>";
    } else {
        try {

            //Establezco la conexión
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            //Transaccion
            $conn->beginTransaction();

            $ultimo_cod = $conn->query("SELECT MAX(cod_dpto) from departamento")->fetchColumn();
            $num = $ultimo_cod ? ((int)substr($ultimo_cod,1)) + 1 : 1;
            $nuevo_codigo = 'D' . str_pad($num, 3, '0', STR_PAD_LEFT);

            $sql = $conn->prepare("INSERT INTO departamento (cod_dpto, nombre_dpto) VALUES (?, ?)");
            $sql->execute([$nuevo_codigo, $nombre]);
            $conn->commit();

            echo "Departamento agregado correctamente con el codigo". $nuevo_codigo;


        }catch (Exception $e) {
        if (isset($conn) && $conn->inTransaction()) 
            $conn->rollBack();
            echo "<div class='error'>Error: " . h($e->getMessage()) . "</div>";
        }

        echo "<p><a href='empaltadpto.html'>Agregar otro departamento</a></p>";
    }
?>
<?php
//Variables de conexion
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "empresa";

try {
    //1.Establezco la conexión
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //2.Transaccion
    $conn->beginTransaction();

    //2.Escribo la sentencia sql
    $sql = "INSERT INTO departamento (cod_dpto, nom_dpto) VALUES ('D005', 'NOMINAS 2')";
    $conn->exec($sql);

    $sql1 = "INSERT INTO empleado (dni, nombre, ape1, ape2, fecha_nac, salario) VALUES ('33333333A','DANIEL','MUTIS',NULL,'2005-11-15', 2000)";
    $conn->exec($sql1);

    $sql2 = "INSERT INTO departamento_empleado (cod_dpto, dni, fecha_ini, fecha_fin) VALUES ('D004', '33333333A', '2026-01-15', NULL)";
    $conn->exec($sql2);

    // 3. Ejecuto
    $conn->commit();
    echo "Departamento insertado correctamente";
    }
catch(PDOException $e)
    {
    echo $sql . "<br>" . $e->getMessage();
    $conn->rollback();
    }

    //Cerrar la conexión
    $conn = null;
?>
<?php
    include "funciones.php";

    //Variables para la base de datos
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "empresa";

    //Establezco la conexión
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if($_SERVER('REQUEST_METHOD') === 'POST'){
        $dni = strtoupper(test_input($_POST['dni'] ?? ''));
        $nombre = test_input($_POST['nombre'] ?? '');
        $apellidos = test_input($_POST['apellidos'] ?? '');
        $fecha_nac = test_input($_POST['fecha_nac'] ?? '');
        $salario = test_input($_POST['salario'] ?? '');
        $cod_dpto = test_input($_POST['cod_dpto'] ?? '');

        $hoy = date('Y-m-d');

        if ($dni === '' || $nombre === '' || $apellidos === '' || $fecha_nac === '' 
            || $cod_dpto === '' || !is_numeric($salario) || $salario < 0) {
        echo "<div class='error'>Todos los campos son obligatorios y el salario debe ser un número positivo.</div>";
        } else {
            try{
                //Transaccion
                $conn->beginTransaction();

                //Insertar el nuevo empleado
                $sql1 = $conn->prepare("INSERT INTO empleado (dni, nombre, apellidos, fecha_nac, salario) VALUES (?,?,?,?,?)");
                $sql1->execute([$dni, $nombre, $apellidos, $fecha_nac, $salario]);

                //insertar la conexión con el departamento
                $sql2 = $conn->prepare("INSERT INTO emple_depart (dni, cod_dpto, fecha_ini, fecha_fin) VALUES (?,?,?,NULL)");
                $sql2->execute([$dni, $cod_dpto, $hoy]);

                $conn->commit();
                echo "Empleado agregado correctamente". $dni . $nombre;
            }catch (Exception $e){
                $conn->rollBack();
                $msg = ($e->getCode() == 23000) ? "Ya existe un empleado con el DNI " . h($dni) . "." : h($e->getMessage());
                echo "<div class='error'>Error: $msg</div>";
            }
        }
    }
?>

<form method="post">
  <label>DNI</label><input type="text" name="dni" maxlength="9" required>
  <label>Nombre</label><input type="text" name="nombre" maxlength="40" required>
  <label>Apellidos</label><input type="text" name="apellidos" maxlength="40" required>
  <label>Fecha de nacimiento</label><input type="date" name="fecha_nac" required>
  <label>Salario</label><input type="number" name="salario" step="0.01" min="0" required>
  <!--<label>Departamento inicial</label><?  ?>-->
  <br><button type="submit">Dar de alta</button>
</form>
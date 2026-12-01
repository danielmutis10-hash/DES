CREATE DATABASE empresa;

CREATE TABLE departamento
(cod_dpto  VARCHAR(6),
 nom_dpto  VARCHAR(40),
 CONSTRAINT pk_departamento PRIMARY KEY (cod_dpto)) ENGINE=INNODB;
 
CREATE TABLE empleado
(dni 	VARCHAR(9),
 nombre VARCHAR(40), 
 ape1 	VARCHAR(40),
 ape2 	VARCHAR(40),
 fecha_nac DATE,
 salario 	DECIMAL(8),
 CONSTRAINT pk_empleado PRIMARY KEY (dni)) ENGINE=INNODB;
 
 CREATE TABLE departamento_empleado
 (cod_dpto  VARCHAR(6),
  dni 	VARCHAR(9),
  fecha_ini DATE,
  fecha_fin DATE,
  CONSTRAINT pk_departamento_empleado PRIMARY KEY (cod_dpto,dni),
  CONSTRAINT fk_departamento FOREIGN KEY (cod_dpto) 
      REFERENCES departamento(cod_dpto),
  CONSTRAINT fk_empleado FOREIGN KEY (dni) 
      REFERENCES empleado(dni)) ENGINE=INNODB;
  
  
  INSERT INTO departamento (cod_dpto,nom_dpto)
  VALUES ('D001','MARKETING');
  
  INSERT INTO departamento (cod_dpto,nom_dpto)
  VALUES ('D002','CONTABILIDAD');
  
  INSERT INTO empleado (dni, nombre, ape1, ape2, fecha_nac, salario)
  VALUES ('11111111A','ALFONSO','REBOLLEDA',NULL,'2026-11-27', 5000);
  
  INSERT INTO departamento_empleado (cod_dpto,dni, fecha_ini,fecha_fin)
  VALUES ('D001','11111111A','2026-11-30',NULL);

  UPDATE departamento_empleado
  SET fecha_fin='2026-11-30'
  WHERE dni='11111111A';
  
  INSERT INTO departamento_empleado (cod_dpto, dni, fecha_ini, fecha_fin)
  VALUES ('D002', '11111111A', '2026-12-01', NULL);

  INSERT INTO departamento (cod_dpto,nom_dpto)
  VALUES ('D003','COMERCIAL');

  INSERT INTO empleado (dni, nombre, ape1, ape2, fecha_nac, salario)
  VALUES ('22222222A','ALBERTO','RUIZ','PEREZ','2006-01-07', 25000);

  INSERT INTO departamento_empleado (cod_dpto, dni, fecha_ini, fecha_fin)
  VALUES ('D003', '22222222A', '2026-01-01', NULL);


  
  -- AUTO COMMIT
  -- ENGINE=INNODB

1. Mostrar empleados de cada departamento

  SELECT departamento.nom_dpto, empleado.nombre, empleado.ape1, empleado.ape2
  FROM departamento, departamento_empleado, empleado
  WHERE departamento.cod_dpto = departamento_empleado.cod_dpto
    AND departamento_empleado.dni = empleado.dni
    AND fecha_fin IS NULL;
  
2. Mostrar empleados actuales departamento marketing

  SELECT departamento.nom_dpto, empleado.nombre, empleado.ape1, empleado.ape2
  FROM departamento, departamento_empleado, empleado
  WHERE departamento.cod_dpto = departamento_empleado.cod_dpto
    AND departamento_empleado.dni = empleado.dni
    AND departamento.nom_dpto = 'MARKETING'
    AND fecha_fin IS NULL;

3. Mostrar el empleado con el salario más alto

    Paso 1 -> Obtener el salario más alto

        SELECT MAX(salario) FROM EMPLEADO;

    Paso 2 -> Mostrar el empleado

    SELECT empleado.dni, empleado.nombre, empleado.salario
    FROM empleado
    WHERE salario=(SELECT MAX(salario) FROM empleado);

4. Mostar el coste total de los salarios por departamento

    Paso 1 -> Obtener la cuenta de salarios por departamento

        SELECT SUM(empleado.salario) 
        FROM empleado, departamento
        GROUP BY departamento.nom_dpto;

    Paso 2 -> Generar la tabla

    SELECT departamento.nom_dpto, SUM(empleado.salario)
    FROM departamento, empleado, departamento_empleado
    WHERE departamento.cod_dpto = departamento_empleado.cod_dpto
        AND departamento_empleado.dni = empleado.dni
        AND departamento_empleado.fecha_fin IS NULL
    GROUP BY departamento.nom_dpto;

5. Mostrar el número de empleados que tiene cada departamento

    Paso 1 -> Contar empleados

        SELECT COUNT(empleado.dni)
        FROM empleado, departamento
        GROUP BY departamento.nom_dpto

    Paso 2 -> Generar la tabla con permisos
  
        SELECT departamento.nom_dpto, COUNT(empleado.dni)
        FROM departamento, empleado, departamento_empleado
        WHERE departamento.cod_dpto = departamento_empleado.cod_dpto
            AND departamento_empleado.dni = empleado.dni
            AND departamento_empleado.fecha_fin IS NULL
        GROUP BY departamento.nom_dpto;
  
  
  
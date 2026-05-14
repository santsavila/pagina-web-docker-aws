<?php
$host = "mysql";
$user = "root";
$password = "root123";
$database = "mi_base";

$conn = new mysqli($host, $user, $password, $database);

$conexion_ok = true;
$error_conexion = "";

if ($conn->connect_error) {
    $conexion_ok = false;
    $error_conexion = $conn->connect_error;
}

$usuarios = [];

if ($conexion_ok) {
    $resultado = $conn->query("SELECT * FROM usuarios");

    if ($resultado) {
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios[] = $fila;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto Docker AWS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #eef2f7;
            color: #1f2937;
        }

        header {
            background: linear-gradient(135deg, #0f172a, #1d4ed8);
            color: white;
            padding: 45px 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 38px;
        }

        header p {
            margin-top: 12px;
            font-size: 18px;
            color: #dbeafe;
        }

        .contenedor {
            max-width: 1100px;
            margin: -30px auto 40px;
            padding: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .card h2 {
            margin-top: 0;
            color: #1d4ed8;
            font-size: 22px;
        }

        .estado {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }

        .ok {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .tabla-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            overflow: hidden;
            border-radius: 10px;
        }

        th {
            background: #1d4ed8;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f8fafc;
        }

        .botones {
            margin-top: 25px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .boton {
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            background: #1d4ed8;
            color: white;
            font-weight: bold;
        }

        .boton.secundario {
            background: #0f172a;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 800px) {
            .grid {
                grid-template-columns: 1fr;
            }

            header h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>Proyecto Web Dockerizado en AWS</h1>
    <p>Aplicación PHP conectada a MySQL y administrada con phpMyAdmin</p>
</header>

<main class="contenedor">

    <section class="grid">
        <div class="card">
            <h2>Servidor Web</h2>
            <p>La página está corriendo dentro de un contenedor Docker con PHP y Apache.</p>
            <span class="estado ok">Activo</span>
        </div>

        <div class="card">
            <h2>Base de Datos</h2>
            <p>La aplicación se conecta a MySQL usando la red interna de Docker Compose.</p>

            <?php if ($conexion_ok) { ?>
                <span class="estado ok">Conectada</span>
            <?php } else { ?>
                <span class="estado error">Error</span>
            <?php } ?>
        </div>

        <div class="card">
            <h2>Administración</h2>
            <p>phpMyAdmin permite administrar la base de datos desde una interfaz gráfica.</p>
            <span class="estado ok">phpMyAdmin</span>
        </div>
    </section>

    <section class="tabla-card">
        <h2>Usuarios registrados</h2>
        <p>Estos datos vienen directamente desde la tabla <strong>usuarios</strong> en MySQL.</p>

        <?php if (!$conexion_ok) { ?>

            <p class="estado error">Error de conexión: <?php echo $error_conexion; ?></p>

        <?php } else { ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($usuarios as $usuario) { ?>
                        <tr>
                            <td><?php echo $usuario["id"]; ?></td>
                            <td><?php echo $usuario["nombre"]; ?></td>
                            <td><?php echo $usuario["correo"]; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        <?php } ?>

        <div class="botones">
            <a class="boton" href="/">Actualizar página</a>
            <a class="boton secundario" href="http://localhost:8080" target="_blank">Abrir phpMyAdmin</a>
        </div>
    </section>

</main>

<footer>
    Proyecto desplegado en AWS EC2 usando Docker Compose.
</footer>

</body>
</html>
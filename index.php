<?php
// 1. CONEXIÓN: Incluimos el archivo que conecta a la base de datos
include 'db.php';

// 2. LÓGICA (ARREGLOS Y CICLOS): 
// Consultamos los servicios para llenar el menú desplegable automáticamente
$sql = "SELECT * FROM servicios";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitty Beauty - Agendar Cita</title>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fce4ec; /* Fondo rosita claro */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .contenedor-formulario {
            background-color: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(216, 27, 96, 0.2); /* Sombra rosa */
            width: 100%;
            max-width: 400px;
        }
        h1 {
            color: #d81b60; /* Rosa fuerte */
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            color: #555;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 2px solid #f8bbd0;
            border-radius: 8px;
            box-sizing: border-box; /* Para que el padding no rompa el ancho */
        }
        button {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            background-color: #d81b60;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background-color: #ad1457;
        }
    </style>
</head>
<body>

    <div class="contenedor-formulario">
        <h1>💅 Kitty Beauty</h1>
        <p style="text-align: center; color: #777;">Reserva tu momento de belleza</p>

        <form action="procesar_cita.php" method="POST">

            <label for="nombre">Nombre Completo:</label>
            <input type="text" id="nombre" name="nombre" required placeholder="Ej. María López">

            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" required placeholder="Ej. 55 1234 5678">

            <label for="servicio">¿Qué te gustaría hacerte?</label>
            <select id="servicio" name="id_servicio" required>
                <option value="">-- Selecciona un servicio --</option>
                
                <?php
                // 4. CICLO (WHILE): 
                // Aquí recorremos el ARREGLO de resultados de la base de datos
                if ($resultado->num_rows > 0) {
                    while($fila = $resultado->fetch_assoc()) {
                        // Imprimimos cada opción del menú
                        echo "<option value='" . $fila['id_servicio'] . "'>";
                        echo $fila['nombre_servicio'] . " - $" . $fila['precio'];
                        echo "</option>";
                    }
                } else {
                    echo "<option value=''>No hay servicios disponibles</option>";
                }
                ?>
            </select>

            <label for="fecha">Fecha de la cita:</label>
            <input type="date" id="fecha" name="fecha" required min="<?php echo date('Y-m-d'); ?>">

            <label for="hora">Hora:</label>
            <input type="time" id="hora" name="hora" required>

            <button type="submit">💖 Agendar Cita</button>
        </form>
    </div>

</body>
</html>
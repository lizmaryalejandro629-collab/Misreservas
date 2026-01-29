<?php

// 1. CONFIGURACIÓN SINCRONIZADA

define('DB_HOST', 'localhost');

define('DB_USER', 'root');       // Cambiado a tu usuario real

define('DB_PASS', ''); // Cambiado a tu clave real

define('DB_NAME', 'hoteles1');



if (session_status() == PHP_SESSION_NONE) {

    session_start();

}



/**

 * IMPORTANTE: Para que aparezcan las que insertaste con el otro archivo,

 * debemos asegurarnos de buscar el ID correcto.

 * Si insertaste con ID 1, aquí debemos buscar el ID 1.

 */

$id_usuario_sesion = 1; // Forzamos 1 temporalmente para verificar que los datos están ahí



$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$conn->set_charset("utf8"); // Siempre define el charset



if ($conn->connect_error) {

    die("Error: " . $conn->connect_error);

}





// 2. LÓGICA PARA ELIMINAR RESERVACIÓN



// =========================================================================



if (isset($_GET['id_eliminar'])) {



    $id_a_borrar = (int)$_GET['id_eliminar'];



   



    // Preparamos la eliminación asegurando que pertenezca al usuario logueado



    // Cambiado id_cliente por id_usuario



    $sql_delete = "DELETE FROM reservaciones WHERE id_reservacion = ? AND id_usuario = ?";



    $stmt_del = $conn->prepare($sql_delete);



   



    if ($stmt_del) {



        $stmt_del->bind_param("ii", $id_a_borrar, $id_usuario_sesion);



        if ($stmt_del->execute()) {



            echo "<script>alert('Reservación eliminada correctamente'); window.location.href=window.location.pathname;</script>";



        } else {



            echo "<script>alert('Error al eliminar la reservación');</script>";



        }



        $stmt_del->close();



    }



}



$sql = "
SELECT 
    r.id_reservacion,
    h.numero_habitacion,
    h.piso,
    r.fecha_inicio,
    r.fecha_fin,
    r.total,
    r.estado
FROM reservaciones r
INNER JOIN habitaciones h 
    ON r.id_habitacion = h.id_habitacion
WHERE r.id_usuario = ?
ORDER BY r.id_reservacion DESC
";




$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id_usuario_sesion);

$stmt->execute();

$result = $stmt->get_result();

?>





<style>

    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400&display=swap');



    .widget-reservas-table {

        margin: 20px 0;

        background-color: #FFFFFF;

        border: 1px solid #E0E0E0;

        border-radius: 8px;

        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);

        padding: 20px;

        font-family: 'Roboto', sans-serif;

    }

    .widget-reservas-table h3 {

        color: #B8860B;

        font-size: 1.5em;

        border-bottom: 2px solid #FFD700;

        padding-bottom: 10px;

        margin-top: 0;

    }

    .reserva-table {

        width: 100%;

        border-collapse: collapse;

        font-size: 0.9em;

    }

    .reserva-table th, .reserva-table td {

        padding: 10px;

        text-align: left;

        border-bottom: 1px solid #F0F0F0;

    }

    .reserva-table th {

        background-color: #F8F8F8;

        color: #B8860B;

    }



    .reserva-actions-btn {

        padding: 5px 10px;

        border-radius: 4px;

        text-decoration: none;

        font-size: 0.8em;

        transition: 0.3s;

        display: inline-block;

        margin-right: 5px;

        color: white;

    }

    .btn-pago { background-color: #38761D; }

    .btn-pago:hover { background-color: #6AA84F; }

   

    .btn-editar { background-color: #B8860B; }

    .btn-editar:hover { background-color: #DAA520; }



    .btn-eliminar { background-color: #cc0000; }

    .btn-eliminar:hover { background-color: #ff4444; }



    .estado-confirmada { color: #155724; font-weight: bold; }

    .estado-pendiente { color: #856404; font-weight: bold; }

    .no-reservas { text-align: center; padding: 20px; color: #999; }

</style>



<div class="widget-reservas-table">

    <h3>Mis Reservaciones Activas</h3>



    <?php if ($result->num_rows > 0): ?>

        <table class="reserva-table">

            <thead>

                <tr>

                    <th>Habitacion</th>

                    <th>Inicio</th>

                    <th>Fin</th>

                    <th>Total</th>

                    <th>Estado</th>

                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php while ($row = $result->fetch_assoc()):

                    $estado_class = strtolower($row['estado']) == 'confirmada' ? 'estado-confirmada' : 'estado-pendiente';

                ?>

                <tr>
                    

                    <td><?php echo $row['numero_habitacion']; ?></td>

                    <td><?php echo date('d/M/Y', strtotime($row['fecha_inicio'])); ?></td>

                    <td><?php echo date('d/M/Y', strtotime($row['fecha_fin'])); ?></td>

                    <td>$<?php echo number_format($row['total'], 2); ?></td>

                    <td class="<?php echo $estado_class; ?>"><?php echo ucfirst($row['estado']); ?></td>

                    <td>

                   <a href="pagos.php?id=<?php echo $row['id_reservacion']; ?>" class="reserva-actions-btn btn-pago">Pagar</a>


                        <a href="Editar.php?id=<?php echo $row['id_reservacion']; ?>" class="reserva-actions-btn btn-editar">Editar</a>

                       

                        <a href="?id_eliminar=<?php echo $row['id_reservacion']; ?>"

                           class="reserva-actions-btn btn-eliminar"

                           onclick="return confirm('¿Estás seguro de que deseas eliminar esta reservación permanentemente?');">

                           Eliminar

                        </a>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p class="no-reservas">No tiene reservaciones activas.</p>

    <?php endif; ?>

</div>

    </body>

<?php

$stmt->close();

$conn->close();

?>
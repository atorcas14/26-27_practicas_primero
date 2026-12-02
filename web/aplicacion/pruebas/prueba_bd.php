<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

mysqli_report(MYSQLI_REPORT_OFF);

//controlador

//datos basicos

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");
$servidor=getenv("MYSQL_SERVIDOR");;
$basedatos=getenv("MYSQL_DATABASE");


$bd = mysqli_connect($servidor, $usuario, $contrasenia,$basedatos);
if (!$bd || $bd->connect_errno)
    {
        paginaerror("No se ha podido conectar a la base de datos");
        exit;
    }
$bd->set_charset("utf8");


//generar la consulta para una tabla

//valores iniciales para la consulta
$sentSelect="id_persona, nombre";
$sentFrom=" personas";
$sentWhere="";
$sentOrder="nombre";

//miro si hay filtrado
if (isset($_POST["f"]))
    {
        $nombre=mb_trim($_POST["nombre"])??"";

        if ($nombre)
            {
                $nombre=mb_strtoupper($nombre);
                $sentWhere="upper(nombre) regexp '.*$nombre.*'";
            }
    }


//relleno la sentencia
$sentencia="SELECT $sentSelect ".
            "   from $sentFrom ";
if ($sentWhere)
    $sentencia.="   where $sentWhere";

if ($sentOrder)
    $sentencia.="   order by $sentOrder";

$consulta = mysqli_query($bd, $sentencia);

$filas=[];
while ($fila = mysqli_fetch_assoc($consulta))
    {
        $fila["enlace"]="<a href=\"prueba_bd_abrir.php?id={$fila["id_persona"]}\">".
                        "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\">".
                        "</a>".
                        "<a href=\"prueba_bd_modificar.php?id={$fila["id_persona"]}\">".
                        "<img src=\"/imagenes/24x24/modificar.png\" alt=\"ver\">".
                        "</a>";

        $filas[]=$fila;

    }


//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("BASE datos");
cuerpo($filas);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    <!-- esto va en el head -->
     <?php   



}

//vista
function cuerpo(array $f)
{
?>
    <br><br>
    Criterios de filtrado<br>
    <form method="post">
        nombre: <input type="text" name="nombre"><br>
        <input type="submit" value="filtar" name="f">
    </form>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>nombre</th>
                <th>operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($f as $fila)
                {
                    echo "<tr>";
                    echo "<td>{$fila["nombre"]}</td>";
                    echo "<td>{$fila["enlace"]}</td>";
                    echo "</tr>".PHP_EOL;
                }
            ?>
        </tbody>
    </table>

<?php
}



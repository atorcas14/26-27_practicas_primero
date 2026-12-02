<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

mysqli_report(MYSQLI_REPORT_OFF);

//controlador

//datos basicos

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");
$servidor=getenv("MYSQL_SERVIDOR");
$basedatos=getenv("MYSQL_DATABASE");


$bd = mysqli_connect($servidor, $usuario, $contrasenia,$basedatos);
if (!$bd || $bd->connect_errno)
    {
        paginaerror("No se ha podido conectar a la base de datos");
        exit;
    }
$bd->set_charset("utf8");


$id=intval($_GET["id"])??-1;
if ($id==-1)
    {
        paginaError("No se ha indicado la persona");
        exit;
    }

//verifico que existe la persona
$sentencia="select * from personas where id_persona=$id";
$consulta = mysqli_query($bd, $sentencia);
if (!$consulta)
    {
        paginaError("Se ha producido un error en base de datos");
        exit;
    }
//obtener la fila
$fila=$consulta->fetch_assoc();

//generar la consulta para una tabla
if (!$fila)
    {
        paginaError("No se encuentra la persona");
        exit;
    }

//si necesito hago cambios en campos,
//por ejemplo la fecha de formato americano al español

//valores iniciales para la consulta


//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("BASE datos");
cuerpo($fila);  //llamo a la vista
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
function cuerpo(array $fila)
{
?>
    <br><br>
  PERSONA <BR>
  NOMBRE: <?=  htmlspecialchars($fila["nombre"]) ?>
<?php
}



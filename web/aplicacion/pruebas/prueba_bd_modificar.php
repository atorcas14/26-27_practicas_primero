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

$datos=[
    "id_persona"=>0,
    "nombre"=>"",
    "domicilio"=>"",
    "edad"=>0

];

$errores=[];


$id=intval($_REQUEST["id"])??-1;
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

$datos=$fila;


//verificar el formulario
if (isset($_POST["mod"]))
    {
        $nombre="";
        if (isset($_POST["nombre"]))
            {
                $nombre=mb_trim($_POST["nombre"]);
            }
        //verifico que el nombre es correcto
        if (!$nombre || !validaCadena($nombre,10,$nombre))
            {
                $nombre=mb_substr($nombre,0,10);
                $errores["nombre"]="el nombre no puede estar vacio y tener 10 caracteres como maximo";
            }
        $datos["nombre"]=$nombre;

        //si no hay errores
        if (!$errores)
            {
                //se almacena en la base de datos
                //convertir/escapar
                $nombre=$bd->escape_string($nombre);

                $sentencia="update personas set ".
                             "   nombre='$nombre'".
                             "  where id_persona=$id";
                $res=$bd->execute_query($sentencia);
                if (!$res)
                    {  //se ha producido un error
                        $errores["general"]="se ha producido un error en el almacenamiento";
                    }
                   else
                    {
                        header("location:prue_bd_abrir.php?id=$id");
                        exit;
                    } 
            }

    }

//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("BASE datos");
cuerpo($datos);  //llamo a la vista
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
function cuerpo(array $datos)
{
?>
    <br><br>
    MODIFICAR PERSONA<br>
    <form method="POST">
        <input type="hidden" name="id" value="<?=  $datos["id_persona"] ?>">
        nombre: <input type="text" name="nombre" value="<?=  $datos["nombre"] ?>"><br>
        <input type="submit" value="modificar" name="mod">
    </form>
<?php
}



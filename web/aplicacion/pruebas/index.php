 <?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION");
cuerpo(); //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() {}
//vista
function cuerpo()
{
?>
    <br><br>
    Elemento de pruebas
    <br><br>
    <a href="basicas.php">Funcionamiento basico</a> <br> <br>
    <a href="../relacion1/index.php">Relacion 1</a><br><br>
    <a href="cadenas.php">Cadenas</a><br><br>
    <a href="../relacion2/index.php">Relacion 2</a><br><br>
    <a href="expresiones_regulares.php">Expresiones regulares</a> <br><br>
    <a href="index_funciones.php">Funciones</a> <br><br>
    <a href="../relacion3/index.php">Relacion 3</a> <br><br>
    <a href="../relacion4/index.php">Relacion 4</a> <br><br>
    <a href="./clases.php">Clases</a> <br><br>
    <a href="./pagformulario.php">Pagina formulario</a> <br><br>
    <a href="../relacion5/index.php">Relacion 5</a> <br><br>
    <a href="../relacion7/index.php">Relacion 7</a> <br><br>
    <a href="./pruebaficheros.php">Prueba ficheros</a> <br><br>
    <a href="./pruebacookie.php">Prueba cookies</a> <br><br>
    <a href="./prueba_bd.php">Prueba base de datos</a> <br><br>
<?php
}

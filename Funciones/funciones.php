<?php
function generarPalabra($num)
{
    $arrayDePalabras = [
        "manzana",
        "perro",
        "correr",
        "feliz",
        "sol",
        "luna",
        "mesa",
        "silla",
        "ventana",
        "puerta",
        "libro",
        "ratón",
        "teclado",
        "pantalla",
        "cielo",
        "mar",
        "nube",
        "lluvia",
        "trueno",
        "viento",
        "fuego",
        "agua",
        "tierra",
        "flor",
        "árbol",
        "piedra",
        "caminar",
        "saltar",
        "leer",
        "escribir",
        "hablar",
        "escuchar",
        "mirar",
        "pensar",
        "soñar",
        "reír",
        "llorar",
        "trabajar",
        "jugar",
        "comer",
        "beber",
        "vivir",
        "morir",
        "abrir",
        "cerrar",
        "subir",
        "bajar",
        "grande",
        "pequeño",
        "rápido",
        "lento"
    ];

    $palabraElegida = $arrayDePalabras[$num];

    $arrayResult = $palabraElegida;


    return $arrayResult;
}
?>

<?php
function genrarFormularioDeInicio()
{
?>
    <center>
        <h1 class="titulo">EL AHORCADO</h1>
        <hr>
        <?php
        $datos = (isset($_COOKIE["datosUsuario"])) ? explode(" ", $_COOKIE["datosUsuario"]) : [];
        ?>
        <div class="cuerpo cuerpo--secundario">
            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
                <?php
                if (!isset($_COOKIE["datosUsuario"])) {
                ?>
                    <p>Nombre de Usuario<br><input type="text" name="usuario" class="opciones"></p>
                <?php
                } else {
                    if (!empty($datos[0])) {
                        $usuario = htmlspecialchars(trim(strip_tags($datos[0])), ENT_QUOTES, "ISO-8859-1");
                    }
                    echo "<h2>Bienvenido de nuevo $usuario </h2>";
                }
                ?>
                <p class="texto">Selecciona una dificultad:<br>
                    <select name="dificultad" class="opciones">
                        <option value="7"
                            <?php
                            if (!empty($datos)) {
                                if ($datos[1] == 7) {
                                    echo "selected";
                                }
                            }
                            ?>>Nivel Facil(7 vidas)</option>
                        <option value="6"
                            <?php
                            if (!empty($datos)) {
                                if ($datos[1] == 6) {
                                    echo "selected";
                                }
                            }
                            ?>>Nivel Intermedio(6 vidas)</option>
                        <option value="5"
                            <?php
                            if (!empty($datos)) {
                                if ($datos[1] == 5) {
                                    echo "selected";
                                }
                            }
                            ?>>Nivel Difícil(5 vidas)</option>
                    </select>
                </p>
                <p>
                    <input type="submit" name="play" value="Jugar" class="opciones">
                    <input type="submit" name="exit" value="Salir" class="opciones">
                </p>
            </form>
        </div>
    </center>
<?php
}
?>


<?php
function crearCookie()
{
    if (isset($_POST["usuario"]) && isset($_POST['dificultad'])) {
        $datosUsuario =  htmlspecialchars(trim(strip_tags($_POST['usuario'])), ENT_QUOTES, "ISO-8859-1") . " " . $_POST['dificultad'];
        if (!empty($datosUsuario)) {
            if (!isset($_COOKIE["datosUsuario"])) {
                setcookie("datosUsuario", $datosUsuario, time() + (7 * 24 * 60 * 60));
            }
        }
    }
}
function genrarFormularioDeJuego()
{
    crearCookie();
    session_start();
?>
    <center>
        <div class="cuerpo">
            <fieldset>
                <legend style="text-align: center; font-size: 2vw;color: black;  font-weight: bold;">JUEGO DEL AHORCADO</legend>
                <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
                    <?php
                    //genera un num random 
                    $num = 0;
                    if (isset($_SESSION["posicion"])) {
                        $num = $_SESSION["posicion"];
                    } else {
                        $num = rand(0, 49);
                        $_SESSION["posicion"] = $num;
                    }


                    //contiene la palabra adivinar
                    $palabra = mb_str_split(mb_strtolower(generarPalabra($num)));

                    //iniciacion de los valores de las vidas 
                    $vidaRest = 1;
                    $vida = 0;

                    if (isset($_POST['dificultad'])) { // lo llamo del post del primer form
                        $vida = $_POST['dificultad'];
                        $_SESSION["vida"] = $vida;
                    } else {
                        $vida = $_SESSION["vida"];
                    }

                    //Declaración de las variables 
                    $mensaje = "";
                    $palabraEncurso = [];
                    $palabraConAciertos = "";
                    if (!isset($_SESSION["palabra"])) {
                        $_SESSION["palabra"] = $palabraConAciertos;
                    }
                    //mantengo el valor segun vaya acertando el usuario
                    if (isset($_SESSION["palabra"])) {
                        $palabraEncurso =  mb_str_split($_SESSION["palabra"]);
                    }

                    //para saber si existe esa letras y llevar un control de las vidas 
                    $letraCorrecta = false;

                    //saco la longitud de la cadena, lo hago con count , porque el mb_split me lo convirtio en array
                    $longitud = count($palabra);

                    //relleno el array de huiones bajos, si esta vacio

                    if (empty($palabraEncurso)) {
                        for ($i = 0; $i < $longitud; $i++) {
                            $palabraEncurso[$i] = "_";
                        }
                    }



                    //este codigó soló se ejecuta si se envia el form 
                    if (isset($_POST['letra'])) {
                        if ($vida > 1) {
                            $letra =  mb_strtolower(mb_substr($_POST['letra'], 0, 1));

                            //verifico si esta la letra en array de Palabra
                            for ($i = 0; $i < $longitud; $i++) {
                                if ($letra === $palabra[$i]) {
                                    $palabraEncurso[$i] = $letra;
                                    $letraCorrecta = true;
                                }
                            }


                            //resto vidas si la letra no está

                            if (!$letraCorrecta) {
                                $mensaje = "<p class='texto'>Has perdido una vida</p>";
                                if (isset($_SESSION["vida"])) {
                                    $vida = $vida - $vidaRest;
                                    $_SESSION["vida"] = $vida;
                                }
                            }
                            //si está concateno la cadena para mostrala al usuario mientras va acertando
                            for ($i = 0; $i < $longitud; $i++) {
                                if (isset($_SESSION["palabra"])) {
                                    $palabraConAciertos .=  $palabraEncurso[$i];
                                    $_SESSION["palabra"] = $palabraConAciertos;
                                }
                            }




                            if ($palabra === $palabraEncurso) {
                                echo "<h1 class='finJuegoGanar'>Ganaste</h1>";
                                echo "<a href=''><button>Volver al incio</button></a>";
                                return;
                            }
                        } else {
                            echo "<h1 class='finJuegoPerder'>Perdiste</h1>";
                            echo "<a href=''><button>Volver al incio</button></a>";
                            session_destroy();
                            session_unset();
                            return;
                        }
                    }
                    $separadaPorEspacios = implode(" ", mb_str_split($palabraConAciertos));

                    if (empty($palabraConAciertos)) {
                        for ($i = 0; $i < $longitud; $i++) {
                            $separadaPorEspacios .= "_ ";
                        }
                    }
                    echo "<p class='texto'>Pista: $separadaPorEspacios";
                    echo "<p class='texto'>Te quedan " . $vida  . " vidas</p>";
                    echo $mensaje;
                    ?>
                    <p class="texto">Introduce Una letra:<input type="text" name="letra" class="opc" autofocus></p>
                    <p>
                        <input type="submit" name="play" value="Enviar" class="opciones">
                        <input type="reset" name="exit" value="Borrar" class="opciones">
                    </p>
                </form>
            </fieldset>
        </div>
    </center>
<?php
}

function mesanjeDeSalida()
{
    echo "<p class='texto'>Muchas gracias por jugar con nosotros, hasta la proxima</p>";
    echo "<a href=''><button>Volver al incio</button></a>";
}


?>
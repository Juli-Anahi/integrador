<?PHP
//CLASE
include("..//BACK/CLASS/base.php");
class registro {

//ATRIBUTOS

private $NomUsuario;
private $Correo;
private $Contraseña;
private $ConfirmarContra;


//METODOS

public function __construct($NomUsuario,$Contraseña,$Correo,$ConfirmarContra){
    $this->NomUsuario = $NomUsuario;
    $this->Correo = $Correo;
    $this->Contraseña = $Contraseña;
    $this->ConfirmarContra = $ConfirmarContra;
}   

public function Nuevo_Cliente() {

    // IMPORTANTE: orden correcto de columnas y valores
    $sql = "INSERT INTO usuarios (nombre_usuario, correo, password, password2) 
            VALUES ('$this->NomUsuario', '$this->Contraseña', '$this->Correo', '$this->ConfirmarContra');";

    $bd = new BaseDeDatos('localhost', '3307', '', 'root', '', 'sistema_usuarios');

    if ($bd->connect()) {

        $resultado = $bd->executeQuery($sql);

        $bd->close();

        if ($resultado) {
            // ✔ Si se insertó correctamente → mandar a reporte.html
            header("Location: ../FRONT/reporte.html");
            exit();
        } else {
            echo "Error al insertar usuario";
        }

    } else {
        echo "Error de conexión a la base de datos";
    }
}

public function CambiarContraseña() {

    $sql = "UPDATE usuarios 
            SET password = '$this->Contraseña' 
            WHERE nombre_usuario = '$this->NomUsuario';";
   
    $bd = new BaseDeDatos('localhost', '3307', '', 'root', '', 'sistema_usuarios');

    if ($bd->connect()) {
        $bd->executeQuery($sql);
        $bd->close();

        // 🔥 Redirección directa a reporte.html
        header("Location: ../FRONT/reporte.html");
        exit();
    } else {
        echo "Error al conectar a la base de datos";
    }
}

public function ValidarIngreso() {

    // Consulta SQL
    $sql = "SELECT COUNT(*) AS total 
            FROM usuarios 
            WHERE nombre_usuario = '$this->NomUsuario' 
            AND password = '$this->Contraseña';";

    // Conexión a BD
    $bd = new BaseDeDatos('localhost', '3307', '', 'root', '', 'sistema_usuarios');

    if ($bd->connect()) {

        $resultado = $bd->executeQuery($sql);

        if ($resultado) {

            $fila = $resultado->fetch_assoc();

            // -------------------------------
            //  VALIDACIÓN DE INGRESO
            // -------------------------------
            if ($fila && $fila['total'] == 1) {

                // ✔ LOGIN VÁLIDO → enviar al reporte
                header("Location: ../FRONT/reporte.html");
                exit();

            } else {

                // ❌ LOGIN INVÁLIDO → enviar a página de error
                header("Location: ../FRONT/error.html");
                exit();

            }

        } else {
            echo "Error en la consulta SQL";
        }

        $bd->close();

    } else {
        echo "Error de conexión a la base de datos";
    }
}



}


    





       

       

       










?>
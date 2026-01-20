<?php
include("..//BACK/CLASS/base.php");
class FormularioDatos {



    private $fecha_contenedor;
    private $id_contenedor;
    private $ubicacion;


        public function __construct ($f,$ic,$u){
            $this->fecha_contenedor=$f;
            $this->id_contenedor=$ic;
            $this->ubicacion=$u;
        }

        public function listarSensor() {
        //instanciamos la clase base de datos en la variable $bd
       $bd= new BaseDeDatos('localhost','3307', '', 'root', '' ,'proyecto_integrador');
        

        //nos conectamos a la base de datos, si no se puede conectar no hace nada
        if ($bd->connect()) {
        //creamos una variable para guardar la expresion sql que se ejecutara en la base de datos.
       
        $sql= "SELECT * 
        FROM `contenedor_sensor`
        INNER JOIN `contenedor` 
        ON `contenedor`.`id` = `contenedor_sensor`.`id_cont`
        WHERE `contenedor_sensor`.`id_cont` = 3 ;";    

        //ejecutamos el sql en la base de datos y guardamos el resultado en memoria
        $resultado = $bd->executeQuery($sql);
        //creamos una variable fila para bajar de memoria el resultado mediante
        //la instruccion fetch_assoc()
        $fila = $resultado->fetch_assoc();
        //si $resultado es verdadero y $resultado tiene filas ,
        //quiere decir que la tabla tenia filas.
        //de alguna forma $resultado tiene la misma informacion que la
        //tabla en la base de datos.
        if ($resultado && $resultado->num_rows > 0) {
        //armamos una tabla desde el back al front
        echo "<br>";
        echo '<table class="table table-striped table-hover table-bordered align-middle">';
        echo "<tr>";
       
        echo "<th> Numero de Contenedor </th>";
        echo "<th> Tipo de Sensado </th>";
        echo "<th> Fecha y Hora </th>";
        echo "<th>Porcentaje de Medicion</th>";
        echo "</tr>";

       

        //el while va a recorrer todas las filas de la tabla
        //por cada fila va a imprimir todas sus columnas
        //hacemos el while para recorrer
        while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>";
        //por cada fila imprimimos sus columnas
       
        echo "<td>" . $fila['id_cont']. "</td>";
        echo "<td>" . $fila['id_sens'] . "</td>";
        echo "<td>" . $fila['fecha'] . "</td>";
        echo "<td>" . $fila['valor'] . "</td>";
        //cerramos la fila
        echo "</tr>";
        }
        //luego que termina cerramos la tabla
        echo "</table>";
        }
        $bd->close();
        } else {
        echo "no me puedo conectar a la base de datos";
        }
        }




}
 echo "
        <HTML>
        <HEAD>
        </HEAD>
        <BODY>
  

   
 <style> 
 
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    /* Fondo degradado animado */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(270deg, #F8B195, #F67280, #C06C84, #6C5B7B, #355C7D);
      background-size: 1000% 1000%;
      animation: gradientShift 20s ease infinite;
      margin: 40px;
      color: #355C7D;
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 80px);
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    h1 {
      font-family: Georgia, 'Times New Roman', Times, serif;
      font-size: 3rem;
      margin-bottom: 50px;
      color: #6C5B7B;
      text-align: center;
    }

    /* 🔶 CUADRO ELEGANTE AGREGADO */
    .cuadro {
      padding: 30px;
      border-radius: 20px;
      border: 3px solid rgba(255, 255, 255, 0.7);
      background: rgba(255, 255, 255, 0.25);
      box-shadow: 0 15px 40px rgba(53, 92, 125, 0.35);
      backdrop-filter: blur(8px);
      width: fit-content;
      margin-top: 20px;
    }

    .container {
      background: #ffffffdd;
      border-radius: 15px;
      overflow: hidden;
      max-width: 900px;
      width: 90vw;
      display: flex;
      box-shadow: 0 10px 30px rgba(53, 92, 125, 0.3);
      backdrop-filter: saturate(180%) blur(10px);
    }

    .image-side {
      flex: 1;
      background: url(basura.jpg) center/cover no-repeat;
      filter: grayscale(50%);
      opacity: 0.85;
    }

    .content-side {
      flex: 1;
      padding: 50px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #6C5B7B;
    }

    .buttons {
      display: flex;
      flex-direction: column;
      gap: 25px;
      width: 100%;
      max-width: 320px;
    }

    .btn-link {
      display: block;
      background: #FDE2E4;
      border: 2px solid #C06C84;
      border-radius: 50px;
      padding: 15px 25px;
      color: #355C7D;
      font-weight: 600;
      font-size: 1.1rem;
      text-decoration: none;
      cursor: pointer;
      text-align: center;
      box-shadow: 0 3px 10px rgba(53, 92, 125, 0.1);
      transition: 0.3s ease;
      user-select: none;
    }

    .btn-link:hover {
      background-color: #F8B195;
      border-color: #6C5B7B;
      color: #6C5B7B;
      transform: scale(1.05);
    }

    .btn-link.login-link {
      font-size: 1.4rem;
      padding: 20px 30px;
      background: #355C7D;
      color: white;
      border-color: #355C7D;
      box-shadow: 0 6px 20px rgba(53, 92, 125, 0.6);
      font-weight: 700;
    }

    .btn-link.login-link:hover {
      background-color: #6C5B7B;
      border-color: #6C5B7B;
      box-shadow: 0 8px 25px rgba(108, 91, 123, 0.8);
      color: white;
    }

    @media (max-width: 700px) {
      .container {
        flex-direction: column;
        max-width: 400px;
      }

      .image-side {
        height: 250px;
        flex: none;
      }

      .content-side {
        padding: 30px 20px;
      }
    }

    /* ================================
       ESTILO MODERNO PARA LA TABLA
       ================================ */

    table.table {
      font-family: 'Poppins', sans-serif;
      font-size: 15px;
      border-radius: 12px;
      overflow: hidden;
      border: 2px solid #C06C84;
      background: #ffffffc9;
      box-shadow: 0 5px 20px rgba(53, 92, 125, 0.3);
      margin-top: 30px;
    }

    table.table th {
      background-color: #C06C84;
      color: white;
      padding: 12px;
      text-align: center;
      font-weight: 600;
      letter-spacing: 0.5px;
      font-size: 16px;
    }

    table.table td {
      padding: 10px;
      text-align: center;
      vertical-align: middle;
      color: #355C7D;
      font-weight: 500;
    }

    table.table-striped tr:nth-child(even) td {
      background-color: #FDE2E4;
    }

    table.table-striped tr:nth-child(odd) td {
      background-color: #ffffff;
    }

    table.table-hover tr:hover td {
      background-color: #f8b7cc !important;
      color: #6C5B7B;
      transition: 0.2s;
    }

    table.table-bordered th,
    table.table-bordered td {
      border-color: #C06C84 !important;
    }
</style>
 </BODY>
</HTML>

";  

?>





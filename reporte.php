<?php

    include('../BACK/CLASS/sensores.php');

    // Variables de CONTENEDOR
      $fecha_contenedor = $_GET["fecha_contenedor"] ?? "";
      $id_contenedor = $_GET["id_contenedor"] ?? "";
      $ubicacion = $_GET["ubicacion"] ?? "";

  // Variables de SENSOR
    $fecha_sensor = $_GET["fecha_sensor"] ?? "";
      $id_sensor = $_GET["id_sensor"] ?? "";
    $nombre = $_GET["nombre"] ?? "";
    $unidad = $_GET["unidad"] ?? "";
    $valor = $_GET["valor"] ?? "";

 echo "
<div style='text-align:center; margin-top:20px;'>
    <h1 style='margin-bottom:20px;'>Datos recibidos:</h1>

    <button 
        style=\"padding:12px 20px; 
               background:#355C7D; 
               color:white; 
               border:none; 
               border-radius:8px; 
               cursor:pointer; 
               font-size:16px; 
               font-weight:600; 
               box-shadow:0 5px 12px rgba(108, 91, 123, 0.8);\"
        onclick=\"window.location.href='../FRONT/reporte.html'\">
        Buscar otros datos
    </button>
</div>
";
  
  $form = new FormularioDatos($fecha_contenedor,$id_contenedor,$ubicacion);
  // Mostrar datos del contenedor si existen

  $form->listarSensor();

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
      color: #ffffffff;
      text-align: center;
    }

    .container {
      background: #ffffffdd; /* blanco semitransparente */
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
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .buttons {
      display: flex;
      flex-direction: column;
      gap: 25px;
      width: 100%;
      max-width: 320px;
    }

    /* Estilo para los enlaces que parecen botones */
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
      transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, transform 0.2s ease;
      user-select: none;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .btn-link:hover {
      background-color: #F8B195;
      border-color: #6C5B7B;
      color: #6C5B7B;
      transform: scale(1.05);
    }

    /* Para que el segundo link se vea un poco más grande, tipo login */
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
  </style>
   
  </BODY>
</HTML>

";   





?>
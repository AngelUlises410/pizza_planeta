
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    
    <title>Inicio</title>


                         <!--esta etiqueta de style es para poner bordado de css en la tabla de abajo---> 
                         <style>
           table,th,td{
                   border: 2px solid black;           /*primer efecto de borde en la tabla*/
                   border-collapse: collapse;         /*segundo efecto de brode en la tabla*/
                   box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);           /*las sombras de la caja de formulario*/
                   margin: auto;                    /* para cambiar de posicion el fomulario centrado izquierdo y derecho*/
                   color: blue;
                   font-size: 12.7px;             /*para comprimir la caja en flaca*/
                }

           th,td{
            padding:8px;              /*para hacer la caja alargada haci abajo*/
           }
    </style>


<style>
        .flecha-abajo {
            width: 0;
            height: 0;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-top: 40px solid #000; /* Color de la flecha */
        }
    </style>
    
</head>
<body>
    <div class="menu-container">
        <div class="menu">
            <div class="logo">
                <a href="#">Contactos</a>
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                
            <li><a href="../menu.php">regresar a menu</a></li>
                
            </ul>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.querySelector('.menu-items');
            menu.classList.toggle('active');
        }
    </script>




<br><br<br>
 <div style="border: 5px solid black; background-color: #FFFC33 ; margin: auto; width:1260px;height:670px">









<br>

<h2 style="text-align:center;">Contactos</h2>
    <br>

       <table>
              <tr>
                  <th>Nombre</th>
                  <th>Apellido Paterno</th>
                  <th>Apellido Materno</th>
                  <th>Correo Electronico</th>
                  <th>Telefono</th>
                  <th>Pais</th>
                  <th>Ciudad o Region</th>
                  <th>Horarios</th>
                  <th>Fecha</th>
              </tr>
              <tr>
                  <th>Angel Ulises</th>
                  <th>Jimenez</th>
                  <th>Carrales</th>
                  <th>Oyiye_mexicano_gipo@hotmail.com</th>
                  <th>55-18-11-11-10</th>
                  <th>Mexico</th>
                  <th>La paz,edomex</th>
                  <th>L-V de 1:00pm a 9:30pm</th>
                  <th>08/12/2024</th>
              </tr>
        </table>

<br><br>
        <!--codigo de felcha abajo-->
        <center>
        <div class="flecha-abajo"> 
        </div>
        </center>


<br><br>        
<div class="container">
<hr>
<b>En caso de no poder responder al teléfono, en Pizza Planeta estamos disponibles para atenderte a través de nuestro correo electrónico.
 No dudes en enviarnos un mensaje y nos pondremos en contacto contigo a la brevedad para resolver cualquier duda o solicitud que tengas.
<br>
 ¡Tu satisfacción es nuestra prioridad! 
<hr>
</b>
</div>






</div>







































</body>
</html>
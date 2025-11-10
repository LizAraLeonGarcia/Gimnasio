<!DOCTYPE html>
<html lang = "es">
    <head>
        <meta charset="utf-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1">
        <title>Fitness Universe</title>
        <!-- Fonts -->
        <link rel = "stylesheet" href = "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <link href="{{ asset('css/main.css') }}" rel="stylesheet"> <!-- Ruta del CSS -->
        <!-- Styles -->
        <style>
        </style>
    </head>
    <body>
        <!-------------------------------------------------------- BARRA DE NAVEGACIÓN -------------------------------------------------------->
        <nav>
            <div class = "nav-container">
                <ul>
                    <li> <a href = "#iniciarSesion"> Iniciar sesión </a> </li>
                    <li> <a href = "#inicio" >Inicio </a> </li>
                    <li> <a href = "#ayuda"> ¿Necesitas ayuda? </a> </li>
                    <li> <a href = "#conocenos"> Conocenos </a> </li>
                </ul>
            </div>
        </nav>
        <!------------------------------------------------------------- SECCIONES ------------------------------------------------------------->
        <!------------------------------------------------------------------------------------------------------------------- Iniciar sesión -->
        <section id = "iniciarSesion" class = "iniciarSesion">
            <div>
                <h1>Hola</h1>
            </div>
        </section>
        <!--------------------------------------------------------------------------------------------------------------------------- Inicio -->
        <section id = "inicio" class = "inicio">
            <<div>
                <h1>¡Bienvenido a Fitness Universe!</h1>
                    <p> Laravel has wonderful documentation covering every aspect of the framework. Whether you are a newcomer or have prior experience with Laravel, we recommend reading our documentation from beginning to end.
                    </p>        
                </div>
            </div>
        </section>
        <!---------------------------------------------------------------------------------------------------------------------------- Ayuda -->
        <section id = "ayuda" class = "ayuda">
            <div>
                <h1>¿Tienes dudas acerca de la membresía?</h1>
                <h1>O, ¿tus dudas son técnicas?</h1>
                <h2>Entonces contáctanos en cualquiera de estos medios:</h2>
                <div>
                    <ol>
                        <li>Correo electrónico:</li>
                        <li>Facebook:</li>
                        <li>WhatsApp:</li>
                        <li>Instagram:</li>
                        <li>Twitter / X:</li>
                    </ol>
                </div>
            </div>
        </section>
        <!------------------------------------------------------------------------------------------------------------------------ Conocenos -->
        <section id = "conocenos" class = "conocenos">
            <div>
                <h1>Acerca de nosotros</h1>
                <p> Ésta es una página hecha con el fin de que los socios puedan acceder a información exclusiva y útil, tanto del gimnasio
                intuitiva con una interfaz estétitca y fácil de manejar. Cómo ya te habrás dado cuenta,
                especialmente si leíste el Inicio, sólo los usuarios registrados pueden acceder aquí, esto se hace para otorgarte una mejor
                experiencia, así que, si deseas saber que te aguarda siendo alguien nuevo que no cuenta con membresía con nosotros, te 
                contamos; una vez que te unes a nuestro gimnasio y decides aprovechar esta página haciendo Login, se te muestra:
                </p>
                <ol>
                    <li>Un menú lateral,</li>
                        <p>con opciones para ir a ver tu cuenta de usuario, tu perfil como vendedor, tu perfil como
                        comprador, los productos disponibles, crear un producto, ver tu carrito de compras, la sección de ayuda con preguntas
                        y respuestas a las dudas más comunes, además de un apartado con todas las formas en que puedes contactarnos, y hasta
                        el final una opción para cerrar sesión.</p>
                    <li>Una sección llamada Mi inicio,</li>
                        <p>donde podrás ver un resumen de tus avances, .</p>
                    <li>Una sección llamada Mi información,</li>
                        <p>donde tú manejarás</p>
                    </ol>
            </div>
        </section>
    </body>
</html>

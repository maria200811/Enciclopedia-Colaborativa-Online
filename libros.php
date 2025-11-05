<?php
error_reporting(0);
ini_set('display_errors', 0);
?>
<!doctype html>
<html lang="es-MX">
	<head>
		<meta charset="UTF-8"/>
		<meta name="description" content="La Enciclopedia Colaborativa Online - ofrece a nuestros usuarios diversas fuentes de información en formato electrónico las cuales pueden servir como complemento a la Bibliografía básica que utilizan en el aula, con la intención de contribuir en el desarrollo de habilidades en el proceso de búsqueda y recuperación."/>
		<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0"/>
		<title>Material Bibliográfico Digital - Enciclopedia Colaborativa Online</title>
		<link rel="stylesheet" href="css/general.css"/>
		<link rel="shortcut icon" type="image/x-icon" href="favicon.ico" />
		<link rel="apple-touch-icon-precomposed" href="apple-touch-icon-precomposed.png" />
		<link rel="apple-touch-icon" sizes="72x72" href="apple-touch-icon-72x72.png" />
		<link rel="apple-touch-icon" sizes="114x114" href="apple-touch-icon-114x114.png" />
		<link rel="apple-touch-icon" sizes="144x144" href="apple-touch-icon-144x144.png" />
		<link rel="author" type="text/plain" href="humans.txt" />
		<link rel="sitemap" type="application/xml" title="Sitemap" href="sitemap.xml">
	</head>
	<body>
		<style>
  body {
    /* Degradado de azul oscuro a turquesa */
    background: linear-gradient(to bottom, darkblue, turquoise);
    margin: 0;
    padding: 0;
    height: 100vh; /* asegura que ocupe toda la altura de la ventana */}
</style>
		<div id="sesion-administrador">
			<form name="frm_sesion" id="frm_sesion" method="post" action="" enctype="application/x-www-form-urlencoded">
				<div>
					<label for="txt_email_administrador">Correo / Usuario:</label>
					<input type="text" name="txt_email_administrador" class="cambio" id="txt_email_administrador" placeholder="Tu correo / usuario">
				</div><div>
					<label for="txt_password_administrador">Contraseña</label>
					<input type="password" name="txt_password_administrador" class="cambio" id="txt_password_administrador" placeholder="Tu contraseña">
				</div><div>
					<input type="submit" name="btn_iniciar_sesion" value="Entrar" class="cambio" id="btn_iniciar_sesion">
				</div>
			</form>
		</div>
		<div id="mostrar-sesion-administrador">
			<span class="cambio">Iniciar Sesión</span>	
		</div>
		<img src="assets/img/1b3d3aca-3d21-4763-a55d-111e155abac9.jpg" id="logotipo" alt="">
		<nav id="menu">
			<ul>
				<li><a href="home.php" class="cambio">BIENVENIDOS</a></li><li><a href="libros.php" class="cambio">LIBROS</a></li><li class="logo"><a href="index.php" class="cambio"><img src="assets/img/LogotipoInstitucional.png" width="90" height="75" alt=""></a></li><li><a href="contacto.php" class="cambio">CONTACTO</a></li><li><a href="nosotros.php" class="cambio">NOSOTROS</a></li>
			</ul>
		</nav>
		<div id="slideshow">
			<div id="meteor-slideshow" class="meteor-slides navnone">
				<div class="mslide mslide-1">
					<img src="https://forbes.co/_next/image?url=https%3A%2F%2Fcdn.forbes.co%2F2020%2F06%2FEducaci%C3%B3n-Getty-1280x720-1.jpg&w=1920&q=75" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-2">
					<img src="https://delatorre.ai/wp-content/uploads/2024/08/DALL%C2%B7E-2024-08-03-12.07.58-A-vectorial-image-illustrating-the-concept-of-education-in-artificial-intelligence-for-high-school-students.-The-image-features-elements-such-as-stude.webp" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-3">
					<img src="https://img.freepik.com/fotos-premium/concepto-tecnologia-negocios-ai-concepto-inteligencia-artificial-cpu-aprendizaje-automatico-central_830188-8929.jpg"  width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-4">
					<img src="https://universidadeuropea.com/resources/media/images/tecnologia_educacion_1200x630.2e16d0ba.fill-767x384.jpg" width="1000"height="313"  alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-5">
					<img src="https://media.licdn.com/dms/image/v2/C4E12AQFL2OQX-V6pWw/article-cover_image-shrink_600_2000/article-cover_image-shrink_600_2000/0/1568593519178?e=2147483647&v=beta&t=SuH6NlhkCPK3Y1nV0MhUVsNW5DJbbV28-Barx7r1Gug" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-6">
					<img src="https://media.istockphoto.com/id/1445202815/es/foto/edtech-education-concepto-de-tecnolog%C3%ADa-e-learning.jpg?s=612x612&w=0&k=20&c=lp0mrBmXXt0h7hq-s62hEhtcH9TqpDElKzb-PoMumxM=" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-7">
					<img src="https://www.humanodigital.com.ar/wp-content/uploads/2024/05/ejemplos-de-tics-tecnologia-info-y-com-1.jpg" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<img id="slideshow_dummy" src="assets/foto/slideshow-blank.jpg" alt="" />
			</div>
		</div>
		<div id="contenedor">
			<style>
  #contenedor {
    background-color: darkblue; /* fondo azul oscuro */
    color: white; /* texto blanco para que se lea bien */
    padding: 20px; /* espacio interno opcional */
  }
</style>
			<section id="biblioteca">
				<?php
					include "paginador.php";
				?>					
			</section><section id="buscador_libros">
				<form name="frm_buscador" id="frm_buscador" method="get" action="paginador.php" enctype="application/x-www-form-urlencoded">
					<fieldset>
						<legend>Buscador General</legend>
						<div>
							<label for="txt_titulo_libro">Título del Libro: </label>
							<input type="text" name="txt_titulo_libro" id="txt_titulo_libro" placeholder="Título o categoría del libro">
						</div>
						<input type="submit" value="Buscar Libro" name="btn_buscar_libro" class="cambio" id="btn_buscar_libro">
					</fieldset>
				</form>
				<?php
					include "config/conexion.php";
					$consulta = "SELECT * FROM etiquetas";
					$resultado = $conexion->query($consulta);
					echo "<div id='acordion'>";
					echo "<h2>Disciplinas Disponibles</h2>";
					while($fila = $resultado->fetch_object()){
						echo "<h4 data=\"$fila->id\">".$fila->nombre."</h4>";
						echo "<div class='oculto'>".$fila->descripcion."</div>";
					}
					echo "</div>";
					$resultado->free();
					$conexion->close();
				?>
			</section>
		</div>
		<footer id="pie">
			<section>
				<h3>Sobre nosotros</h3>
				<p>La Enciclopedia Colaborativa Online es un entorno virtual que tiene por objetivo ser un punto de encuentro entre alumnos de la comunidad estudiantil y profesores.</p>
				<img src="assets/img/MiniLogotipo.png" alt="">
			</section><section>
				<h3>Newsletter</h3>
				<p>Registrese y reciba mensualmente de forma gratuita nuestros boletines informativos con las últimas noticias acerca de cursos y diplomados.</p>
				<form name="frm_boletines" id="frm_boletines" action="" method="post" enctype="application/x-www-form-urlencoded">
					<input type="email" name="txt_email_boletin" id="txt_email_boletin" placeholder="Correo Electrónico">
					<input type="submit" name="btn_suscribirse" id="btn_suscribirse" value="Registrar" class="cambio">
				</form>
			</section><section>
				<h3>Estamos en las redes</h3>
				<p>Nos complace comunicar a nuestros alumnos y profesores que a partir de este momento ya nos pueden visitar a través de las redes sociales.</p>
				<a href="" class="facebook"><span>Facebook PrepaJV</span></a>
				<a href="" class="feed"><span>Feed PrepaJV</span></a>
				<a href="" class="youtube"><span>Youtube PrepaJV</span></a>
				<a href="" class="twitter"><span>Twitter PrepaJV</span></a>
			</section>
		</footer>
		<div class="flecha">
			<img src="assets/img/flecha.png" alt="">
		</div>
		<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
		<script>
			(!window.jQuery) && document.write("<script src='js/jquery183.min.js'><\/script>");
		</script>
		<script src="assets/plugins/meteor-slideshow/jquery.cycle.lite.min.js"></script>
		<script src="assets/plugins/meteor-slideshow/jquery.metadata.js"></script>
		<script src="js/general.js"></script>
		<script src="assets/plugins/meteor-slideshow/slideshow.js"></script>
	</body>
</html>
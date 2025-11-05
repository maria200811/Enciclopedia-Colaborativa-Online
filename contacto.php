<!doctype html>
<html lang="es-MX">
	<head>
		<meta charset="UTF-8"/>
		<meta name="description" content="Biblioteca Digital y PSEDUCA IT son productos desarrollados en el Departamento de Tecnologías de la Información, ubicado en carretera Amomolulco - Atarasquillo km. 3 San José el Llanito, Municipio de Lerma de Villada. Estado de México."/>
		<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0"/>
		<title>Biblioteca Digital - PSEDUCA IT, ahora más cerca de ti</title>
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
    height: 100vh; /* asegura que ocupe toda la altura de la ventana */
  }
</style>
		<div id="sesion-administrador">
			<form name="frm_sesion" id="frm_sesion" method="post" action="" enctype="application/x-www-form-urlencoded">
				<div>
					<label for="txt_email_administrador">Correo / Usuario:</label>
					<input type="text" name="txt_email_administrador" class="cambio" id="txt_email_administrador" placeholder="Tu correo / usuario">
				</div>
				<div>
					<label for="txt_password_administrador">Contraseña</label>
					<input type="password" name="txt_password_administrador" class="cambio" id="txt_password_administrador" placeholder="Tu contraseña">
				</div>
				<div>
					<input type="submit" name="btn_iniciar_sesion" class="cambio" value="Entrar" id="btn_iniciar_sesion">
				</div>
			</form>
		</div>
		<div id="mostrar-sesion-administrador">
			<span class="cambio">Iniciar Sesión</span>	
		</div>
		<img src="assets/img/MiniLogotipoBibliotecaDigital.png" id="logobiblioteca" alt="">
		<nav id="menu">
			<ul>
				<li><a href="home.php" class="cambio">BIENVENIDOS</a></li><li><a href="libros.php" class="cambio">LIBROS</a></li><li class="logo"><a href="index.php" class="cambio"><img src="assets/img/LogotipoInstitucional.png" width="90"height="75" alt=""></a></li><li><a href="contacto.php" class="cambio">CONTACTO</a></li><li><a href="nosotros.php" class="cambio">NOSOTROS</a></li>
			</ul>
		</nav>
		<div id="slideshow">
			<div id="meteor-slideshow" class="meteor-slides navnone">
				<div class="mslide mslide-1">
					<img src="https://media.istockphoto.com/id/1268266192/es/vector/libro-de-biblioteca-en-l%C3%ADnea-en-port%C3%A1til-tienda-de-libros-electr%C3%B3nicos-en-el-ordenador.jpg?s=612x612&w=0&k=20&c=62ABlXub74u-MmRDcAZmrqtq8W5lHbYIeTTmUJqjw6c=" width="1000"height="312" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-2">
					<img src="https://img.freepik.com/vector-premium/estudiante-que-estudia-educacion-distancia-educacion-linea-concepto-informacion-ilustracion-vector-plano_143808-1131.jpg" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-3">
					<img src="https://media.istockphoto.com/id/1218534419/es/vector/concepto-de-archivo-de-libros-multimedia-y-bibliotecas-en-l%C3%ADnea-personajes-de-personas.jpg?s=612x612&w=0&k=20&c=-yr4GmSGK7WqvNr67k4qMm66jTjRl-0EJPExhVy-miE="  width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-4">
					<img src="https://img.freepik.com/vector-premium/ilustracion-vectorial-relacionada-educacion_1412727-6.jpg" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-5">
					<img src="https://img.freepik.com/vector-premium/vacaciones-invierno-matricula-clase-formacion-tutoria-educacion-ilustracion-cartel-dia-mundial-libro_432516-905.jpg" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-6">
					<img src="https://img.freepik.com/vector-premium/leer-biblioteca-linea-libro-esta-computadora-portatil-prepararse-examenes-libros-computadora-portatil-gafas-ilustracion-vector-estilo-plano_422344-1222.jpg" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-7">
					<img src="https://img.freepik.com/vector-premium/comunicacion-ti-o-e-learning-o-red-internet-como-concepto-base-conocimiento-ilustracion-plana-tecnologia-educativa-usando-computadora-portatil-estudio-educacion-distancia-ilustracion-vectorial_589019-1644.jpg" width="1000"height="313" alt="slideshow" title="slideshow">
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
			<section id="contacto">
				<form name="frm_contacto_usuarios" id="frm_contacto_usuarios" method="post" action="" enctype="application/x-www-form-urlencoded">
					<fieldset>
						<legend>Envíanos tus comentarios</legend>
						<div>
							<label for="txt_nombre_usuario">Nombre Completo: </label>
							<input type="text" name="txt_nombre_usuario" class="cambio" id="txt_nombre_usuario" placeholder="Escribe tu nombre">
						</div>
						<div>
							<label for="txt_direccion_usuario">Dirección: </label>
							<input type="text" name="txt_direccion_usuario" class="cambio" id="txt_direccion_usuario" placeholder="Escribe tu dirección">
						</div>
						<div>
							<label for="txt_email_usuario">Correo Electrónico: </label>
							<input type="email" name="txt_email_usuario" class="cambio" id="txt_email_usuario" placeholder="Escribe tu email">
						</div>
						<div>
							<label for="txt_comentario_usuario">Comentario: </label>
							<textarea name="txt_comentario_usuario" class="cambio" id="txt_comentario_usuario" placeholder="Escribe tu comentario"></textarea>
						</div>
						<input type="submit" name="btn_enviar_comentario" class="cambio" id="btn_enviar_comentario" value="Enviar comentario">
					</fieldset>
				</form>
			</section><section id="localizacion">
				<fieldset>
					<legend>Mapa de localización</legend>
					<a id="masinfoloc" class="cambio">Mas información</a>
					<div id="infoloc">Enciclopedia Colaborativa Online<br/>Bachillerato Técnico Humanístico<br/>En la U.E.:Juan Laborde Morel<br/>Km. 6 ½ al Norte, Carretera al Norte, Barrio Nueva Jerusalén, Santa Cruz de la Sierra, Santa Cruz, Bolivia<br/>Teléfono: 69092942<br/>Email: prepajv@gmail.com</div>
					<iframe
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3823.340837440536!2d-63.1629284!3d-17.7233096!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93f1e7015d3df81b%3A0xf2156a430ab0fe3c!2sColegio%20Juan%20Laborde%20Morel!5e0!3m2!1ses!2sbo!4v1694946740000!5m2!1ses!2sbo"
  width="600"
  height="450"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>
					<a href="https://www.google.com/maps/place/Colegio+Juan+Laborde+Morel/@-17.7233144,-63.1698807,16z/data=!4m20!1m13!4m12!1m3!2m2!1d-63.1459939!2d-17.7143831!1m6!1m2!1s0x93f1e7015d3df81b:0xf2156a430ab0fe3c!2sColegio+Juan+Laborde+Morel,+Santa+Cruz+de+la+Sierra!2m2!1d-63.1603535!2d-17.7233147!3e0!3m5!1s0x93f1e7015d3df81b:0xf2156a430ab0fe3c!8m2!3d-17.7233147!4d-63.1603535!16s%2Fg%2F11crzxk6wv?entry=ttu&g_ep=EgoyMDI1MDkxNi4wIKXMDSoASAFQAw%3D%3D" class="cambio" target="_blank">Ver mapa mejorado</a>
				</fieldset>
				<!--https://maps.app.goo.gl/9JZUnW6ZpGRuKUhUA-->
			</section>
		</div>
		<footer id="pie">
			<section>
				<h3>Sobre nosotros</h3>
				<p>Enciclopedia Colaborativa Online es parte de un proyecto digital que tiene por objetivo ser un espacio abierto y dinámico donde estudiantes, docentes e investigadores construyen y comparten conocimiento de manera conjunta. Este entorno virtual busca fomentar la colaboración, el aprendizaje colectivo y el acceso libre a la información, promoviendo una comunidad educativa activa y participativa.</p>
				<img src="assets/img/MiniLogotipo.png" alt="">
			</section><section>
				<h3>Newsletter</h3>
				<p>Registrese y reciba mensualmente de forma gratuita nuestros boletines informativos con las últimas noticias acerca de cursos y diplomados.</p>
				<form name="frm_boletines" id="frm_boletines" action="" method="post" enctype="application/x-www-form-urlencoded">
					<input type="email" name="txt_email_boletin" id="txt_email_boletin" placeholder="Correo Electrónico">
					<input type="submit" name="btn_suscribirse" class="cambio" id="btn_suscribirse" value="Registrar">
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
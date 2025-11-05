<!doctype html>
<html lang="es-MX">
	<head>
		<meta charset="UTF-8">
		<meta name="description" content="La Biblioteca Digital del Centro de Bachillerato José Vasconcelos S.C. - PSEDUCA IT - tiene por objetivo reunir información de carácter especializada en materia de educación media superior, con la finalidad de apoyar a través de sus servicios a la comunidad estudiantil, profesores y público en general en el conocimiento, estudio y divulgación de temas referentes a las áreas de Matemáticas, Informática, Historia, Literatura, Biología y Sociales."/>
		<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0"/>
		<title>Bienvenidos a la Biblioteca Digital del Centro de Bachillerato José Vasconcelos SC.</title>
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
					<input type="text" name="txt_email_administrador" class="cambio" id="txt_email_administrador" placeholder="Tu correo / usuario" />
				</div><div>
					<label for="txt_password_administrador">Contraseña</label>
					<input type="password" name="txt_password_administrador" class="cambio" id="txt_password_administrador" placeholder="Tu contraseña" />
				</div><div>
					<input type="submit" name="btn_iniciar_sesion" value="Entrar" id="btn_iniciar_sesion" class="cambio" />
				</div>
			</form>
		</div>
		<div id="mostrar-sesion-administrador">
			<span class="cambio">Iniciar Sesión</span>	
		</div>
		<img src="assets/img/MiniLogotipoBibliotecaDigital.png" id="logobiblioteca" alt="">
		<nav id="menu">
			<ul>
				<li><a href="home.php" class="cambio">BIENVENIDOS</a></li><li><a href="libros.php" class="cambio">LIBROS</a></li><li style="background-color:blue;" class="logo"><a href="index.php" class="cambio"><img src="assets/img/LogotipoInstitucional.png"width="90"height="75" alt=""></a></li><li><a href="contacto.php" class="cambio">CONTACTO</a></li><li><a href="nosotros.php" class="cambio">NOSOTROS</a></li>
			</ul>
		</nav>
		<div id="slideshow">
			<div id="meteor-slideshow" class="meteor-slides navnone">
				<div class="mslide mslide-1">
					<img src="https://invigilator.app/wp-content/uploads/2024/10/Why-Digital-Transformation-is-Critical-for-Modern-Education.jpg" width="1050"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-2">
					<img src="https://media-and-learning.eu/files/2022/10/bigstock-Online-Education-Concept-With-450427925.jpg" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-3">
					<img src="https://www.eschoolnews.com/files/2024/12/k-12-tech-innovation-news.jpeg"  width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-4">
					<img src="https://web-cdn.meridianuniversity.edu/site-content-images/content-library/the-technological-innovation-revolution-are-you-ready-image-one.webp"  width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-5">
					<img src="https://media.istockphoto.com/id/1447288470/es/foto/biblioteca-electr%C3%B3nica-libros-electr%C3%B3nicos-en-l%C3%ADnea.jpg?s=612x612&w=0&k=20&c=HkjuL98wQzj5Kx0CwY0E6IgHyO2xL-n6gEjPM_MjsC4=" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-6">
					<img src="https://www.tesu.edu/info-for/current-students/_media/header-bookstore.jpg" width="1000"height="313" alt="slideshow" title="slideshow">
				</div>
				<div class="mslide mslide-7">
					<img src="https://thumbs.dreamstime.com/b/abrir-libro-con-iconos-de-contenido-digital-que-se-ciernen-sobre-la-tecnolog%C3%ADa-combina-ense%C3%B1anza-narraci%C3%B3n-biblioteca-virtual-360486282.jpg" width="1000"height="313" title="slideshow">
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
			<section id="bienvenidos">
				<h2 style="color: turquoise;">Bienvenidos</h2>
				<p>La Enciclopedia Colaborativa Online es un proyecto creado por una estudiante con el propósito de reunir, organizar y compartir información de distintas áreas del conocimiento, tales como Matemáticas, Informática, Historia, Literatura, Biología y Ciencias Sociales. Su objetivo principal es fomentar el aprendizaje colectivo mediante la participación activa de estudiantes, profesores y público en general, quienes pueden aportar, consultar y enriquecer el contenido disponible. Esta enciclopedia busca convertirse en una herramienta dinámica y accesible para apoyar el estudio, la enseñanza y la investigación, promoviendo el intercambio de saberes en un entorno digital abierto y colaborativo.</p>
			</section><form id="frm_registro_usuarios" name="frm_registro_usuarios" action="" enctype="application/x-www-form-urlencoded">
				<fieldset>
					<legend> Formulario de Registro </legend>
					<div>
						<label for="txt_nombre_usuario">Nombre</label>
						<input type="text" name="txt_nombre_usuario" id="txt_nombre_usuario" placeholder="Tu nombre completo">
					</div>
					<div>
						<label for="txt_email_usuario">Correo Electrónico</label>
						<input type="email" name="txt_email_usuario" id="txt_email_usuario" placeholder="Tu correo electrónico">
					</div>
					<div>
						<label for="txt_password_usuario">Contraseña</label>
						<input type="password" name="txt_password_usuario" id="txt_password_usuario" placeholder="Tu contraseña">
					</div>
					<input type="submit" value="Registrar Usuario" name="btn_registrar_usuario" id="btn_registrar_usuario" class="cambio">
				</fieldset>
			</form>
			<section id="empresa">
				<article>
					<h2 style="color: turquoise;">Misión</h2>
					<figure>
						<img src="https://kinsta.com/es/wp-content/uploads/sites/8/2022/08/wordpress-wiki.jpg" alt="">
						<figcaption>La misión de la Enciclopedia Colaborativa Online es reunir, organizar y difundir información de distintas áreas del conocimiento en un solo espacio digital, permitiendo que estudiantes, profesores y público en general puedan acceder a contenidos confiables y útiles que fortalezcan el aprendizaje individual y colectivo.</figcaption>
					</figure>
				</article><article>
					<h2 style="color: turquoise;">Visión</h2>
					<figure>
						<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQay_XnZLpvAEvgkScAo7zeaavJQj3Sr7eQgA&s" alt="">
						<figcaption>La visión es consolidarse como una plataforma educativa digital reconocida por su carácter colaborativo, donde la comunidad académica y social participe activamente en la construcción y mejora del conocimiento, convirtiéndose en un referente de apoyo para la educación en todos los niveles.</figcaption>
					</figure>
				</article><article>
					<h2 style="color: turquoise;">Filosofía</h2>
					<figure>
						<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSFSFiPQVrKF6MMx-EaflPjAj9Nj1TkkWK3d_5_aW2mBhFnVzradZFfOEKPfOXLv5eQhrY&usqp=CAU" alt="">
						<figcaption>La filosofía de la Enciclopedia Colaborativa Online se fundamenta en la cooperación, la libre circulación del conocimiento y la integración de saberes. Promueve el aprendizaje compartido, el respeto a las diferentes áreas del saber y la idea de que el conocimiento crece y se enriquece cuando es creado y mejorado de manera colectiva.</figcaption>
					</figure>
				</article>
			</section>
		</div>
		<footer id="pie">
			<section>
				<h3>Sobre nosotros</h3>
				<p>La Enciclopedia Colaborativa Online es un proyecto que comenzó en el Colegio Juan Laborde Morel, pero su objetivo va mucho más allá: ser una herramienta útil para todos los colegios y estudiantes en general. Está pensada como un espacio digital abierto donde se pueda encontrar y compartir información de diferentes áreas del conocimiento, como Matemáticas, Informática, Historia, Literatura, Biología y Ciencias Sociales. La idea es que no sea solo un sitio para consultar, sino también un lugar donde todos podamos aportar y aprender juntos.</p>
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
				<a href="" class="facebook" ><span>Facebook PrepaJV</span></a><a href="" class="feed"><span>Feed PrepaJV</span></a><a href="" class="youtube"><span>Youtube PrepaJV</span></a><a href="" class="twitter"><span>Twitter PrepaJV</span></a>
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
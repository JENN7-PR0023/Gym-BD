<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" />
    <title>Gym | OSOSFIT</title>
</head>

<body>
    <nav>
        <div class="nav-logo">
            <a href="#"><img src="img/ososfit.png" alt="logo" /></a>
        </div>
        <ul class="nav-links">
            <li class="link"><a href="paginas/sesiones.php">Mis Sesiones</a></li>
            <li class="link"><a href="#instructores">Instructores</a></li>
            <li class="link"><a href="#informacion">Información</a></li>
            <li class="link"><a href="#precios">Precios</a></li>
            <li class="link"><a href="#miembros">Miembros</a></li>
            <li class="link"><a href="#creditos">Créditos</a></li>
        </ul>

        <?php
        session_start();
        if (isset($_SESSION['usuario_id'])) {
            echo '<div class="user-info">
                <h6 style="color: white; text-align: center; margin-bottom: 5px;">' . $_SESSION['usuario_nombre'] . '</h6>
                <a href="php/cerrarSesion.php"><button class="btn">Cerrar Sesión</button></a>
                </div>';
        } else {
            echo '<a href="paginas/inicioSesion.php">
                <button class="btn">Iniciar Sesión</button>
                </a>';
        }
        ?>
    </nav>


    <header class="section-container header-container">
        <div class="header-content">
            <span class="bg-blur"></span>
            <span class="bg-blur header-blur"></span>
            <h4>EL MEJOR GYM DE LA CIUDAD</h4>
            <h1><span>HAZ </span> QUE TU CUERPO ESTE EN FORMA</h1>
            <p>
                Libera tu potencial y emprende un viaje hacia una versión más fuerte, en forma y segura de ti misma.
                ¡Regístrate en 'Make Your Body Shape' ahora y sé testigo de la increíble transformación de la que tu
                cuerpo es capaz!
            </p>
            <a href="paginas/sesiones.php" class="btn">¡Empecemos!</a>
        </div>
        <div class="header-image">
            <img src="img/header.png" alt="header" />
        </div>
    </header>

    <section class="section-container explore-container" id="instructores">
        <div class="explore-header">
            <h2 class="section-header">CONOCE A NUESTROS INSTRUCTORES</h2>
            <div class="explore-nav">
                <span><i class="ri-arrow-left-line"></i></span>
                <span><i class="ri-arrow-right-line"></i></span>
            </div>
        </div>
        <div class="explore-grid">
            <div class="explore-card">
                <span><i class="ri-boxing-fill"></i></span>
                <h4>Carlos - Fuerza</h4>
                <p>
                    Uso de la fuerza mientras profundizamos en sus diversas dimensiones: física, mental y
                    emocional.
                </p>
                <a href="paginas/sesiones.php">Unete a Carlos <i class="ri-arrow-right-line"></i></a>
            </div>
            <div class="explore-card">
                <span><i class="ri-heart-pulse-fill"></i></span>
                <h4>Gera - Condicion Fisica</h4>
                <p>
                    Abarca una gama de actividades que mejoran la salud, la fuerza, la flexibilidad y el bienestar
                    general.
                </p>
                <a href="paginas/sesiones.php">Unete a Gera <i class="ri-arrow-right-line"></i></a>
            </div>
            <div class="explore-card">
                <span><i class="ri-run-line"></i></span>
                <h4>Ricardo - Aumento de peso</h4>
                <p>
                    Nuestro programa ofrece un enfoque eficaz para ganar peso de forma
                    saludable.
                </p>
                <a href="paginas/sesiones.php">Unete a Ricardo <i class="ri-arrow-right-line"></i></a>
            </div>
            <div class="explore-card">
                <span><i class="ri-shopping-basket-fill"></i></span>
                <h4>Mayra - Perder Grasa</h4>
                <p>
                    Te brindaremos los
                    medios para alcanzar tus objetivos enfocado en perdida de grasa.
                </p>
                <a href="paginas/sesiones.php">Unete a mayra <i class="ri-arrow-right-line"></i></a>
            </div>
        </div>
    </section>

    <section class="section-container class-container" id="informacion">
        <div class="class-image">
            <span class="bg-blur"></span>
            <img src="img/class-1.jpg" alt="class" class="class-img-1" />
            <img src="img/class-2.jpg" alt="class" class="class-img-2" />
        </div>
        <div class="class-content">
            <h2 class="section-header">Algunas de las clases que obtendras en nuestro sitio.</h2>
            <p>
                Dirigida por nuestro equipo de instructores expertos y motivadores, aqui puedes encontrar una gran
                variedad
                sesiónes llena de energía orientadas a los resultados que combina una combinación perfecta de ejercicios
                cardiovasculares, entrenamiento de fuerza y ​​ejercicios funcionales. Cada clase está cuidadosamente
                diseñada para mantenerte motivado y desafiado, lo que garantiza que nunca te estancarás en tus esfuerzos
                de acondicionamiento físico.
            </p>
        </div>
    </section>

    <section class="section-container join-container">
        <h2 class="section-header">¿POR QUÉ UNIRTE A NOSOTROS?</h2>
        <p class="section-subheader">
            Nuestra diversa base de miembros crea un ambiente amistoso y de apoyo, donde puedes hacer amigos y
            mantenerte motivado.
        </p>
        <div class="join-image">
            <img src="img/join.jpg" alt="Join" />
            <div class="join-grid">
                <div class="join-card">
                    <span><i class="ri-user-star-fill"></i></span>
                    <div class="join-card-content">
                        <h4>Entrenador personal</h4>
                        <p>Libera tu potencial con nuestros entrenadores personales expertos.</p>
                    </div>
                </div>
                <div class="join-card">
                    <span><i class="ri-vidicon-fill"></i></span>
                    <div class="join-card-content">
                        <h4>Sesiones de práctica</h4>
                        <p>Mejora tu estado físico con algunas sesiones de practica para principiantes.</p>
                    </div>
                </div>
                <div class="join-card">
                    <span><i class="ri-building-line"></i></span>
                    <div class="join-card-content">
                        <h4>Buena Gestion</h4>
                        <p>Contamos con una Gestión de apoyo para tu éxito en el fitness.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-container price-container" id="precios">
        <h2 class="section-header">NUESTRO PLAN DE PRECIOS</h2>
        <p class="section-subheader">
            Nuestro plan de precios viene con varios niveles de membresía, cada uno diseñado para satisfacer diferentes
            preferencias y aspiraciones de fitness.
        </p>
        <div class="price-grid">
            <div class="price-card">
                <div class="price-card-content">
                    <h4>Plan Básico</h4>
                    <h3>$450</h3>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Plan de entrenamiento inteligente
                    </p>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Entrenamientos en casa
                    </p>
                </div>
                <a href="paginas/nuevaSesion.php">
                    <button class="btn price-btn">Únete ahora</button>
                </a>
            </div>
            <div class="price-card">
                <div class="price-card-content">
                    <h4>Plan Semanal</h4>
                    <h3>$500</h3>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Gimnasios PRO
                    </p>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Plan de entrenamiento inteligente
                    </p>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Entrenamientos en casa
                    </p>
                </div>
                <a href="paginas/nuevaSesion.php">
                    <button class="btn price-btn">Únete ahora</button>
                </a>
            </div>
            <div class="price-card">
                <div class="price-card-content">
                    <h4>Plan Mensual</h4>
                    <h3>$600</h3>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Gimnasios PRO
                    </p>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Clases Personalisadas
                    </p>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Plan de entrenamiento inteligente
                    </p>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Entrenamientos en casa
                    </p>
                    <p>
                        <i class="ri-checkbox-circle-line"></i>
                        Entrenamiento personal
                    </p>
                </div>
                <a href="paginas/nuevaSesion.php">
                    <button class="btn price-btn">Únete ahora</button>
                </a>
            </div>
        </div>
    </section>

    <section class="review">
        <div class="section-container review-container" id="miembros">
            <span><i class="ri-double-quotes-r"></i></span>
            <div class="review-content">
                <h4>REVISIÓN DE MIEMBROS</h4>
                <p>
                    Lo que realmente distingue a este gimnasio es su equipo de entrenadores expertos. Los entrenadores
                    son expertos, accesibles y realmente se comprometen a ayudar a los miembros a lograr sus objetivos
                    de acondicionamiento físico. Se toman el tiempo para comprender las necesidades individuales y crear
                    planes de entrenamiento personalizados, lo que garantiza los máximos resultados y la máxima
                    seguridad.
                </p>
                <div class="review-rating">
                    <span><i class="ri-star-fill"></i></span>
                    <span><i class="ri-star-fill"></i></span>
                    <span><i class="ri-star-fill"></i></span>
                    <span><i class="ri-star-fill"></i></span>
                    <span><i class="ri-star-half-fill"></i></span>
                </div>
                <div class="review-footer">
                    <div class="review-member">
                        <img src="img/ProgramadorN.jpg" alt="member" />
                        <div class="review-member-details">
                            <h4>Guerito</h4>
                            <p>Desarrollador software</p>
                        </div>
                    </div>
                    <div class="review-nav">
                        <span><i class="ri-arrow-left-line"></i></span>
                        <span><i class="ri-arrow-right-line"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="section-container footer-container" id="creditos">
        <span class="bg-blur"></span>
        <span class="bg-blur footer-blur"></span>
        <div class="footer-col">
            <div class="footer-logo"><img src="img/ososfit.png" alt="logo" /></div>
            <p>
                Da el primer paso hacia una vida más sana y más fuerte con nuestros planes de precios imbatibles.
                ¡Sudemos, logremos y conquistemos juntos!
            </p>
            <div class="footer-socials">
                <a href="#"><i class="ri-facebook-fill"></i></a>
                <a href="#"><i class="ri-instagram-line"></i></a>
                <a href="#"><i class="ri-twitter-fill"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Compañia</h4>
            <a href="#">Negocio</a>
            <a href="#">Franquicia</a>
            <a href="#">Asociación</a>
            <a href="#">Red</a>
        </div>
        <div class="footer-col">
            <h4>Sobre nosotros</h4>
            <a href="#">Blogs</a>
            <a href="#">Seguridad</a>
            <a href="#">Carreras</a>
        </div>
        <div class="footer-col">
            <h4>Contacto</h4>
            <a href="#">Contactanos </a>
            <a href="#">Politica de Privacidad</a>
            <a href="#">Terminos y condiciones</a>
            <a href="#">BMI Calculadora</a>
        </div>
    </footer>
    <div class="footer-bar">
        Copyright © 2024. All rights reserved.
    </div>

    <button class="btn-volver" onclick="scrollToTop()">↑</button>

    <script src="js/boton.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
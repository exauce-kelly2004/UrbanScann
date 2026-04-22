<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Scan Bénin</title>
    <!-- lien pour le css -->
    <link rel="stylesheet" href="style.css">
    <!-- lien pour les icones -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
</head>
<body>
    <!--Navbar -->
    <header>
        <div class="nav container">
            <!-- logo -->
             <a href="index.html" class="logo"><i class="bx bx-home"></i>Urban Scan Bénin</a>
            <!-- menu icon -->
             <input type="checkbox" name="" id="menu">
             <label for="menu"><i class="bx bx-menu" id="menu-icon"></i></label>
            <!-- Nav list -->
                <ul class="navbar">
                    <li><a href="#home">Accueil</a></li>
                    <li><a href="#about">A propos</a></li>
                    <li><a href="#property">Maison</a></li>
                    <li><a href="#concepteur">Concepteur</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
             <!-- login  btn-->
                <a href="login.php" class="btn">Login</a>
                <i class="bx bx-moon" id="theme-icon" onclick="toggleTheme()"></i>
        </div>
    </header>

    <!-- home -->
    <section class="home container" id="home">
        <div class="home-text">
            <h1>Urban Scan <br>Bénin</h1>
            <a href="#" class="btn">Sign Up</a>
        </div>
    </section>


    <!-- home -->

    <section class="about container" id="about">
        <div class="about-img">
            <img src="image/about.jpg" alt="About Us">
        </div>
        <div class="about-text">
            <span>A propos</span>
            <pre>Cette plateforme immobilière est le fruit de la collaboration entre</pre> 
            <pre>les étudiants informatique de première et deuxième année de</pre>
            <pre>l’Université Catholique de l’Afrique de l’Ouest.</pre>
            <pre>Elle a été conçue pour simplifier l’accès à l’information</pre>
            <pre>immobilière et faciliter lacommunication entre les acheteurs,</pre> 
            <pre>vendeurs et les agents immobiliers. Notre objectif est de</pre>
            <pre>fournir une expérience utilisateur fluide et efficace, en offrant</pre>
            <pre>une interface conviviale et des fonctionnalités avancées</pre>
            <br>
            <pre>Plus qu’un projet académique, c’est une preuve que la jeunesse peut innover,</pre> 
                     <pre>collaborer et créer des solutions digitales à fort impact.</pre>
            <a href="#" class="btn">Learn More</a>
        </div>
    </section>

     <!-- Propriétés -->
    <section class="property container" id="property">
        <div class="heading">
            <span>Récent</span>
            <h2>Découvrez nos propriétés de rêve</h2>
            <p>lorem ipsum dolor sit amet, consectetur <br> adipiscing elit. odio laborum</p>
        </div>
        <div class="property-content container">
            <!-- box 1-->
            <div class="box">
                <img src="image/1.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
            <!-- box 2-->
            <div class="box">
                <img src="image/2.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
            <!-- box 3-->
            <div class="box">
                <img src="image/3.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
            <!-- box 4-->
            <div class="box">
                <img src="image/4.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
            <!-- box 5-->
            <div class="box">
                <img src="image/5.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
            <!-- box 6-->
            <div class="box">
                <img src="image/6.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
            <!-- box 7-->
            <div class="box">
                <img src="image/7.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
            <!-- box 8-->
            <div class="box">
                <img src="image/8.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
            <!-- box 9-->
            <div class="box">
                <img src="image/9.jpg" alt="Property 1">
                <h3>$1,200,000</h3>
                <div class="content">
                    <div class="text">
                        <h3>Maison de luxe à Cotonou</h3>
                        <p>4 chambres, piscine, vue sur la mer</p>
                    </div>
                    <div class="icon">
                        <i class="bx bxs-bed"></i><span>5</span>
                        <i class="bx bxs-bath"></i><span>4</span>
                    </div>
                </div>
                <a href="#" class="details-btn">Voir les détails</a>
            </div>
        </div>
    </section>

    <!-- Concepteur -->
    <section class="concepteur container" id="concepteur">
        <div class="heading">
            <span>Concepteurs</span>
            <h2>Équipe de développement UCAO-UUC</p>
        </div>
            <div class="designer-group">
                <h3>Deuxième année - Backend</h3>
                <div class="designer-strip designer-strip-left">
                    <div class="designer-track">
                        <div class="designer-card">
                            <img src="image/dev4.jpg" alt="Samuel T">
                            <h3>Exaucé Hamelo</h3>
                            <span>Développeur Backend</span>
                            <p>Étudiant 2ème année, expert en logique serveur, gestion de données et sécurité.</p>
                        </div>
                        <div class="designer-card">
                            <img src="image/dev5.jpg" alt="Michel A">
                            <h3>Sergio Ahossi</h3>
                            <span>Développeur Backend</span>
                            <p>Étudiant 2ème année, responsable des flux de données et de la stabilité de la plateforme.</p>
                        </div>
                        <div class="designer-card">
                            <img src="image/dev6.jpg" alt="Michel A">
                            <h3>Ghislaine AMETEPE</h3>
                            <span>Développeur Backend</span>
                            <p>Étudiant 2ème année, responsable des flux de données et de la stabilité de la plateforme.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="designer-group">
                <h3>Première année - Front-end</h3>
                <div class="designer-strip designer-strip-right">
                    <div class="designer-track">
                        <div class="designer-card">
                            <img src="image/dev1.jpg" alt="Amina K">
                            <h3>DJOUO Eva C.</h3>
                            <span>Développeuse Front-end</span>
                            <p>Étudiante 1ère année, intégration responsive, animation CSS et expérience utilisateur.</p>
                        </div>
                        <div class="designer-card">
                            <img src="image/dev2.jpg" alt="Jean M">
                            <h3>DJOUO Eve C.</h3>
                            <span>Développeur Front-end</span>
                            <p>Étudiant 1ère année, spécialisé dans les interfaces modernes et le design interactif.</p>
                        </div>
                        <div class="designer-card">
                            <img src="image/dev3.jpg" alt="Fatou S">
                            <h3>Fatou S.</h3>
                            <span>Développeuse Front-end</span>
                            <p>Étudiante 1ère année, responsable de la mise en page et de l’ergonomie du site.</p>
                        </div>
                    </div>
                </div>
            </div>
    </section>

        <!--Newsletter  -->
        <section class="newsletter container">
            <span>Contact rapide</span>
            <h2>Une question en tete ?<br>On vous repond rapidement</h2>
            <form action="">
                <input type="email" name="email" id="email-box" placeholder="votremail@gmail.com" required>
                <input type="submit" value="Envoyer" class="btn">
            </form>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-container">
                <div class="footer-section">
                    <h3>Urban Scan Bénin</h3>
                    <p>Votre partenaire pour des solutions immobilières modernes et innovantes au Bénin.</p>
                </div>
                <div class="footer-section">
                    <h3>Liens utiles</h3>
                    <ul>
                        <li><a href="#home">Accueil</a></li>
                        <li><a href="#about">À propos</a></li>
                        <li><a href="#property">Maisons</a></li>
                        <li><a href="#concepteur">Concepteurs</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Localisation</h3>
                    <ul>
                        <li><a href="#">Cotonou</a></li>
                        <li><a href="#">Porto-Novo</a></li>
                        <li><a href="#">Abomey-Calavi</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p>Email: info@urbanscanbenin.com</p>
                    <p>Téléphone: +229 XX XX XX XX</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="bx bxl-facebook"></i></a>
                        <a href="#" class="social-link"><i class="bx bxl-twitter"></i></a>
                        <a href="#" class="social-link"><i class="bx bxl-instagram"></i></a>
                        <a href="#" class="social-link"><i class="bx bxl-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Urban Scan Bénin. Tous droits réservés.</p>
            </div>
        </footer>

    
</body>
<script src="script.js"></script>
</html>

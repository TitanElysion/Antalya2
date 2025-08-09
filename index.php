<?php
session_start();
require_once 'config.php';
require_once 'pages/fonction.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Pressing</title>
    <link rel="stylesheet" href="style/indexstyle.css">
</head>
<body>

    <header>
        <nav class="container">
            <div class="logo">Antalya</div>
            <ul>
                <li><a href="#services">Services</a></li>
                <li><a href="#prices">Tarifs</a></li>
                <li><a href="#testimonials">Témoignages</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">

            <h1>Bienvenue chez Antalya pressing</h1>
            <p>Des vêtements propres et frais, livrés à votre porte</p>
            <a href="#services" class="btn">Découvrir nos services</a>
            
            <div class="hero-image">
                
            </div>
        </div>
    </section>

    <section id="services" class="services">
        <div class="container">
            <h2>Nos Services</h2>
            <div class="service-grid">
                <div class="service-item">
                    <img src="/api/placeholder/80/80" alt="Lavage">
                    <h3>Lavage</h3>
                    <p>Nettoyage en profondeur de vos vêtements avec des produits de qualités.</p>
                </div>
                <div class="service-item">
                    <img src="/api/placeholder/80/80" alt="Repassage">
                    <h3>Repassage</h3>
                    <p>Un repassage impeccable pour des vêtements sans pli.</p>
                </div>
                <div class="service-item">
                    <img src="/api/placeholder/80/80" alt="Nettoyage à sec">
                    <h3>Nettoyage à sec</h3>
                    <p>Traitement délicat pour vos vêtements les plus précieux.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="prices" class="prices">
        <div class="container">
            <h2>Nos Tarifs</h2>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Prix</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Lavage simple</td>
                        <td>4000 FCFA/ kg</td>
                    </tr>
                    <tr>
                        <td>Repassage</td>
                        <td>2000 FCFA/ pièce</td>
                    </tr>
                    <tr>
                        <td>Nettoyage à sec</td>
                        <td>5000 FCFA / pièce</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section id="testimonials" class="testimonials">
        <div class="container">
            <h2>Témoignages Clients</h2>
            <div class="testimonial-grid">
                <div class="testimonial-item">
                    <p>"Un service exceptionnel ! Mes vêtements n'ont jamais été aussi propres."</p>
                    <p><strong>- Marie D.</strong></p>
                </div>
                <div class="testimonial-item">
                    <p>"Rapide, efficace et professionnel. Je recommande vivement Antalya Blanchisserie."</p>
                    <p><strong>- Pierre L.</strong></p>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="container footer-content">
            <div>
                <h3>Contactez-nous</h3>
                <p>Email: contact@antalya-blanchisserie.com</p>
                <p>Téléphone: 01 23 45 67 89</p>
            </div>
            <div class="social-icons">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </footer>

    <script>
        // JavaScript pour les animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animation du header au scroll
            const header = document.querySelector('header');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    header.style.backgroundColor = 'rgba(255, 255, 255, 0.9)';
                } else {
                    header.style.backgroundColor = '#ffffff';
                }
            });

            // Animation des éléments au scroll
            const animateOnScroll = function() {
                const elements = document.querySelectorAll('.service-item, .testimonial-item');
                elements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementBottom = element.getBoundingClientRect().bottom;
                    if (elementTop < window.innerHeight && elementBottom > 0) {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }
                });
            };

            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll(); // Appel initial pour animer les éléments visibles au chargement

            // Smooth scroll pour les liens d'ancrage
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burger Lomé - Fast-food & Livraison</title>
    <meta name="description" content="Burger Lomé, fast-food moderne à Lomé : burgers, pizzas, tacos et plats africains avec livraison rapide.">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="container header-inner">
            <div class="logo">
                <span class="logo-mark">BL</span>
                <span class="logo-text">Burger Lomé</span>
            </div>

            <nav class="nav">
                <a href="#hero">Accueil</a>
                <a href="#specialites">Spécialités</a>
                <a href="#menu">Menu</a>
                <a href="#avis">Avis</a>
                <a href="#contact">Contact</a>
            </nav>

            <a href="#contact" class="btn btn-small">Commander</a>
        </div>
    </header>

    <!-- HERO -->
    <section id="hero" class="hero fade">
        <div class="container hero-grid">
            <div class="hero-text">
                <h1>Le meilleur goût de Lomé</h1>
                <p class="hero-subtitle">
                    Burgers, pizzas, tacos et plats africains, préparés à la minute.<br>
                    <strong>Livraison rapide</strong> et <strong>menus abordables</strong> pour tous.
                </p>
                <div class="hero-actions">
                    <a href="#menu" class="btn">Voir le menu</a>
                    <a href="#contact" class="btn btn-outline">Commander maintenant</a>
                </div>
                <div class="hero-badges">
                    <span>🚚 Livraison en 30 min</span>
                    <span>🥗 Produits frais</span>
                    <span>💳 Paiement à la livraison</span>
                </div>
            </div>

            <div class="hero-image">
                <div class="hero-circle"></div>
                <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=900&q=80" alt="Burger appétissant">
                <div class="hero-tag">
                    <strong>Menu du jour</strong>
                    <span>Burger Chef + Frites + Boisson</span>
                    <span class="price">3 500 FCFA</span>
                </div>
            </div>
        </div>
    </section>

    <!-- SPECIALITES -->
    <section id="specialites" class="section fade">
        <div class="container">
            <h2>Nos spécialités</h2>
            <p class="section-subtitle">Des recettes signatures que nos clients adorent.</p>

            <div class="cards-3">
                <article class="card">
                    <img src="https://images.unsplash.com/photo-1550317138-10000687a72b?auto=format&fit=crop&w=800&q=80" alt="Burger Chef">
                    <div class="card-body">
                        <h3>Burger Chef</h3>
                        <p>Bœuf frais, fromage fondant, sauce maison, servi avec frites croustillantes.</p>
                        <span class="card-price">3 000 FCFA</span>
                    </div>
                </article>

                <article class="card">
                    <img src="https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?auto=format&fit=crop&w=800&q=80" alt="Pizza Royale">
                    <div class="card-body">
                        <h3>Pizza Royale</h3>
                        <p>Base tomate, fromage, jambon, champignons, olives. Cuite au four pierre.</p>
                        <span class="card-price">4 500 FCFA</span>
                    </div>
                </article>

                <article class="card">
                    <img src="https://images.unsplash.com/photo-1617731746380-9efb09c4b4d2?auto=format&fit=crop&w=800&q=80" alt="Tacos Spécial">
                    <div class="card-body">
                        <h3>Tacos Spécial</h3>
                        <p>Poulet mariné, frites, fromage et sauce secrète, bien garni comme on aime.</p>
                        <span class="card-price">3 500 FCFA</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- MENU -->
    <section id="menu" class="section section-alt fade">
        <div class="container">
            <h2>Menu</h2>
            <p class="section-subtitle">Choisissez, commandez, savourez.</p>

            <div class="menu-grid">
                <div class="menu-column">
                    <h3>Burgers</h3>
                    <div class="menu-item">
                        <div>
                            <strong>Classic Burger</strong>
                            <p>Pain brioché, steak bœuf, salade, tomate, sauce maison.</p>
                        </div>
                        <span>2 500 FCFA</span>
                    </div>
                    <div class="menu-item">
                        <div>
                            <strong>Double Cheese</strong>
                            <p>Double steak, double fromage, pour les gros appétits.</p>
                        </div>
                        <span>3 500 FCFA</span>
                    </div>
                    <div class="menu-item">
                        <div>
                            <strong>Chicken Crispy</strong>
                            <p>Poulet pané croustillant, salade, sauce spéciale.</p>
                        </div>
                        <span>3 000 FCFA</span>
                    </div>
                </div>

                <div class="menu-column">
                    <h3>Plats & Pizzas</h3>
                    <div class="menu-item">
                        <div>
                            <strong>Pizza Margherita</strong>
                            <p>Classique, simple et toujours efficace.</p>
                        </div>
                        <span>3 000 FCFA</span>
                    </div>
                    <div class="menu-item">
                        <div>
                            <strong>Riz au poulet</strong>
                            <p>Plat africain, sauce onctueuse, portion généreuse.</p>
                        </div>
                        <span>2 500 FCFA</span>
                    </div>
                    <div class="menu-item">
                        <div>
                            <strong>Tacos Mixte</strong>
                            <p>Bœuf + poulet, frites, fromage, sauce maison.</p>
                        </div>
                        <span>3 800 FCFA</span>
                    </div>
                </div>

                <div class="menu-column">
                    <h3>Boissons & Desserts</h3>
                    <div class="menu-item">
                        <div>
                            <strong>Boisson gazeuse</strong>
                            <p>Coca, Fanta, Sprite, etc.</p>
                        </div>
                            <span>500 FCFA</span>
                    </div>
                    <div class="menu-item">
                        <div>
                            <strong>Jus naturel</strong>
                            <p>Ananas, bissap, gingembre, selon saison.</p>
                        </div>
                        <span>1 000 FCFA</span>
                    </div>
                    <div class="menu-item">
                        <div>
                            <strong>Crêpe chocolat</strong>
                            <p>Crêpe faite maison, sauce chocolat, topping au choix.</p>
                        </div>
                        <span>1 500 FCFA</span>
                    </div>
                </div>
            </div>

            <div class="menu-note">
                <p>💬 Vous pouvez aussi commander un menu personnalisé via WhatsApp.</p>
                <a href="#contact" class="btn btn-outline">Commander par WhatsApp</a>
            </div>
        </div>
    </section>

    <!-- AVIS -->
    <section id="avis" class="section fade">
        <div class="container">
            <h2>Ce que disent nos clients</h2>
            <p class="section-subtitle">Des avis authentiques de vrais gourmands.</p>

            <div class="avis-grid">
                <article class="avis-card">
                    <p>“Livraison super rapide, burger bien chaud et très bon. Je recommande !”</p>
                    <span class="avis-name">— Koffi A.</span>
                    <span class="avis-stars">★★★★★</span>
                </article>

                <article class="avis-card">
                    <p>“J’ai adoré la Pizza Royale. Pâte bien cuite, garniture généreuse.”</p>
                    <span class="avis-name">— Sena D.</span>
                    <span class="avis-stars">★★★★☆</span>
                </article>

                <article class="avis-card">
                    <p>“Service client au top, ils répondent vite sur WhatsApp et sont très pro.”</p>
                    <span class="avis-name">— Afi K.</span>
                    <span class="avis-stars">★★★★★</span>
                </article>
            </div>
        </div>
    </section>

    <!-- CONTACT / COMMANDE -->
    <section id="contact" class="section section-alt fade">
        <div class="container contact-grid">
            <div>
                <h2>Commander maintenant</h2>
                <p class="section-subtitle">
                    Passez votre commande directement en ligne. Nous vous confirmons par WhatsApp.
                </p>

                <form id="orderForm" class="contact-form">
                    <input type="text" id="clientName" placeholder="Votre nom" required>
                    <input type="text" id="clientPhone" placeholder="Votre numéro WhatsApp" required>
                    <textarea id="orderDetails" placeholder="Ex : 2x Burger Chef, 1x Pizza Royale, 3x Coca..." required></textarea>

                    <div class="contact-actions">
                        <button type="button" id="sendWhatsApp" class="btn">Commander sur WhatsApp</button>
                        <button type="button" id="sendEmail" class="btn btn-outline">Envoyer par email</button>
                    </div>
                </form>
            </div>

            <div class="contact-info">
                <h3>Infos & livraison</h3>
                <p>📍 Lomé, quartier Adidogomé</p>
                <p>📞 +228 79 96 37 08</p>
                <p>🕒 Tous les jours : 11h - 23h</p>

                <iframe
                    src="https://maps.google.com/maps?q=Lomé&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    class="map"
                    loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-inner">
            <p>© 2025 Burger Lomé — Site conçu par DJAGLI Joseph Benoît</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>

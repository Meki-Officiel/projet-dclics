<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Gestion Immobilière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        /* Définition des couleurs et de la typographie */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* Section Hero */
        .hero-section {
            position: relative;
            background-image: url('https://xpertsource.com/_next/image?url=https%3A%2F%2Fimages.xpertsource.com%2Fpublic%2Fblogs%2F089b04eb-12b8-4d6f-b1ea-3fac9ca50ace%2FXpertSource_gestion-immobiliere-comment-fonctionne_gestion.png&w=3840&q=75');
            background-size: cover;
            background-position: center;
            height: 80vh;
            color: white;
            text-align: center;
            font-size: 2.5rem;
            font-weight: bold;
        }
        

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.4); /* Superposition sombre */
        }

        .hero-content {
            position: relative;
            z-index: 1;
            padding-top: 15%;
        }

        .hero-section h1 {
            margin-bottom: 20px;
            font-size: 3rem;
            font-weight: bold;
        }

        .hero-section p {
            font-size: 1.5rem;
            font-weight: normal;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            margin: 50px 0;
            text-align: center;
            color: #333;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card-body {
            text-align: center;
            padding: 30px;
        }

        .card-img-top {
            border-radius: 15px 15px 0 0;
            object-fit: cover;
        }

        .footer {
            background-color: #343a40;
            color: white;
            padding: 30px 0;
            text-align: center;
        }

        .footer p {
            font-size: 1rem;
            margin-bottom: 10px;
        }

        .footer a {
            color: #f8f9fa;
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .container {
            padding: 50px 15px;
        }
    </style>
</head>

<body>

    
    

    <!-- Section Hero avec Image de fond -->
    <div class="hero-section">
        <div class="hero-overlay"></div> <!-- Superposition sombre -->
        <div class="hero-content">
            <h1>Bienvenue sur notre plateforme</h1>
            <p>La gestion immobilière simplifiée à portée de main</p>
        </div>
    </div>

    <!-- Section de présentation du projet -->
    <div class="container">
        <h2 class="section-title">Notre Vision</h2>
        <p class="text-center">Notre plateforme a été conçue pour faciliter la gestion des projets immobiliers, que ce soit pour les propriétaires, les investisseurs ou les locataires. Nous vous offrons une interface simple, moderne et intuitive, afin de vous permettre de trouver, gérer et investir dans des biens immobiliers avec une totale transparence et efficacité.</p>
    </div>

    <!-- Section des images/illustrations -->
    <div class="container mt-5">
        <h2 class="section-title">Des Propriétés pour Tous</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://www.ledesignerfrancais.com/wp-content/uploads/2019/10/Le-designer-francais-conception-permis-de-construire-et-construction-de-votre-maison-de-reve-design-architecture.jpg"
                        class="card-img-top" alt="Maison de Rêve">
                    <div class="card-body">
                        <h5 class="card-title">Propriétés Luxueuses</h5>
                        <p>Nous proposons des maisons et appartements haut de gamme pour tous les goûts.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://files2.vinci-immobilier.com/inline-images/exposition%201.png"
                        class="card-img-top" alt="Appartement Moderne">
                    <div class="card-body">
                        <h5 class="card-title">Appartements Modernes</h5>
                        <p>Des espaces modernes avec des équipements dernier cri, pensés pour votre confort.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://d28pk2nlhhgcne.cloudfront.net/assets/app/uploads/sites/3/2023/01/how-to-design-studio-apartment-homebyme-cover.jpg"
                        class="card-img-top" alt="Jardin Luxueux">
                    <div class="card-body">
                        <h5 class="card-title">Studio</h5>
                        <p>Des Studios de classe , une bonne Vie </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pied de page -->
    <div class="footer">
        <p>&copy; 2025 Gestion Immobilière. Tous droits réservés.</p>
        <p>Adresse : 123 Rue de l'Immobilier, Senegal</p>
        <a href="#">Politique de confidentialité</a> | <a href="#">Conditions d'utilisation</a>
    </div>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php

if(isset($_POST["connexion"]))
{
   $login=htmlspecialchars($_POST["login"]);
   $mdp=htmlspecialchars($_POST["motdepasse"]);

   $sql="SELECT * from user WHERE login ='$login' AND password='$mdp'";
 
   $result=mysqli_query(mysql: $connexion,query: $sql);
   
//    test le resultat

       if($result){
        $ligne=mysqli_fetch_row($result);

        //  var_dump($ligne); 

        $_SESSION["prenom"]=$ligne[1];
        $_SESSION["nom"]=$ligne[2];

        header("location:index.php?page=home");
       }
}


?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d') no-repeat center center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Overlay sombre */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.6);
        }

        /* Carte en verre dépoli */
        .glass-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 2.5rem;
            width: 370px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            color: white;
            animation: fadeIn 1s ease-in-out;
        }

        /* Logo */
        .logo {
            width: 80px;
            margin: 0 auto 1rem auto;
            display: block;
        }

        /* Titre animé */
        .welcome {
            text-align: center;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            animation: slideIn 1s ease forwards;
        }

        /* Champs */
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding-left: 40px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #00ffcc;
            box-shadow: 0 0 15px #00ffcc;
            background: rgba(255, 255, 255, 0.15);
        }

        /* Icônes dans les champs */
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
        }

        /* Bouton gradient */
        .btn-gradient {
            background: linear-gradient(45deg, #00ffcc, #0077ff);
            border: none;
            padding: 12px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 8px;
            color: black;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,255,200,0.6);
        }

        /* Animation */
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        @keyframes slideIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* Placeholder blanc */
        ::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        /* Icône toggle password */
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(255, 255, 255, 0.7);
        }
    </style>
</head>
<body>

<div class="glass-card">
    <!-- Logo -->
    <img src="https://upload.wikimedia.org/wikipedia/commons/a/ab/Logo_TV_2015.png" alt="Logo" class="logo">
    
    <!-- Titre -->
    <div class="welcome">Bienvenue, veuillez vous connecter</div>

    <!-- Formulaire -->
    <form method="POST" action="">
        <!-- Login -->
        <div class="mb-3 position-relative">
            <i class="bi bi-person-fill input-icon"></i>
            <input type="text" name="login" class="form-control" placeholder="Nom d'utilisateur" required>
        </div>

        <!-- Password -->
        <div class="mb-4 position-relative">
            <i class="bi bi-lock-fill input-icon"></i>
            <input type="password" name="motdepasse" class="form-control" placeholder="Mot de passe" required id="password-field">
            <i class="bi bi-eye-fill toggle-password" onclick="togglePassword()"></i>
        </div>

        <!-- Bouton -->
        <div class="d-grid">
            <button type="submit" name="connexion" class="btn btn-gradient">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </button>
        </div>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fonction pour afficher/masquer le mot de passe
    function togglePassword() {
        const passField = document.getElementById("password-field");
        const icon = document.querySelector(".toggle-password");
        if (passField.type === "password") {
            passField.type = "text";
            icon.classList.remove("bi-eye-fill");
            icon.classList.add("bi-eye-slash-fill");
        } else {
            passField.type = "password";
            icon.classList.remove("bi-eye-slash-fill");
            icon.classList.add("bi-eye-fill");
        }
    }
</script>

</body>
</html>

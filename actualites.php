<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualités - EAM Progrès</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background-color: #f9f9f9; margin: 0; padding: 0; }
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        h1.page-title { color: #0056b3; text-align: center; margin-bottom: 40px; font-size: 2.3rem; }
        .actus-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .actu-card { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease; display: flex; flex-direction: column; }
        .actu-card:hover { transform: translateY(-5px); }
        .actu-image { width: 100%; height: 210px; object-fit: cover; background-color: #ddd; }
        .actu-content { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
        .actu-date { font-size: 0.85rem; color: #0056b3; font-weight: 600; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }
        .actu-title { font-size: 1.25rem; color: #222; margin: 0 0 12px 0; line-height: 1.4; }
        .actu-excerpt { font-size: 0.98rem; color: #555; margin-bottom: 20px; flex-grow: 1; }
        .btn-read { display: inline-block; background-color: #0056b3; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 5px; text-align: center; font-weight: 600; transition: background 0.2s; align-self: flex-start; }
        .btn-read:hover { background-color: #003d82; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1 class="page-title">Nos Actualités</h1>

        <div class="actus-grid">
            
            <!-- ARTICLE 1 : TORODI -->
            <article class="actu-card">
                <img src="images/lancement-torodi.jpg" alt="Lancement projet Torodi" class="actu-image" onerror="this.src='logo.png'">
                <div class="actu-content">
                    <span class="actu-date">16 Novembre 2026</span>
                    <h2 class="actu-title">Torodi : EAM Progrès lance un projet de réponse multisectorielle d'urgence</h2>
                    <p class="actu-excerpt">
                        Financé par le FHRAOC/OCHA pour 18 mois, ce projet vise à venir en aide aux personnes déplacées internes, aux retournés, aux réfugiés et aux communautés hôtes à travers l'eau, l'hygiène, l'assainissement et la sécurité alimentaire.
                    </p>
                    <a href="article-torodi.php" class="btn-read">Lire la suite</a>
                </div>
            </article>

        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>
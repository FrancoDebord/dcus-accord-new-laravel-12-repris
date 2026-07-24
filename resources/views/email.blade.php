<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau message du formulaire</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');

        body {
            background-color: #3498db; /* Couleur de fond bleu */
            color: #ffffff; /* Couleur du texte blanc */
            font-family: 'Montserrat', sans-serif; /* Police de caractères Montserrat */
            margin: 0; /* Supprime la marge par défaut du corps du document */
            padding: 0; /* Supprime le rembourrage par défaut du corps du document */
        }

        .container {
            max-width: 600px; /* Largeur maximale du conteneur pour contrôler la largeur du texte */
            margin: 0 auto; /* Centrer le conteneur sur la page */
            padding: 20px; /* Espacement interne du conteneur */
        }

        h2 {
            color: #ffffff; /* Couleur du texte blanc pour les titres */
        }

        p {
            margin-bottom: 20px; /* Ajoute une marge en bas pour séparer les paragraphes */
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Nouveau message du formulaire</h2>
        <p><strong>Nom:</strong> {{ $nom }}</p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <p><strong>Objet:</strong> {{ $objet }}</p>
        <p><strong>Message:</strong></p>
        <p>{{ $message }}</p>
    </div>
</body>
</html>

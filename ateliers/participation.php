<?php

// Les pages du dossier ateliers remontent d'un niveau pour charger les fichiers communs.
require_once __DIR__.'/../config.php';
include_once PROJECT_ROOT.'/donnees.php';
include_once PROJECT_ROOT.'/fonctions.php';

// GET affiche le formulaire ; POST signifie qu'il vient d'être envoyé.
$estPost = $_SERVER['REQUEST_METHOD'] === 'POST';

// Le formulaire renvoie l'identifiant caché dans POST après son envoi.
if ($estPost) {
    $identifiant = $_POST['id'] ?? '';
} else {
    $identifiant = $_GET['id'] ?? '';
}

$atelier = trouverAtelier($identifiant, $ateliers);
$erreur = '';
$reussite = false;
$prenom = '';
$nombreSaisi = '1';
$nombreDemande = 0;

// On recherche à nouveau l'atelier et on vérifie ses places côté serveur.
if ($atelier === null) {
    http_response_code(404);
} else {
    $placesRestantes = placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

if ($atelier !== null && $placesRestantes > 0) {
    if ($estPost) {
        $prenomRecu = $_POST['prenom'] ?? '';
        if (is_string($prenomRecu)) {
            // trim enlève les espaces au début et à la fin du prénom.
            $prenom = trim($prenomRecu);
        }

        $placesRecues = $_POST['places'] ?? '';
        if (is_string($placesRecues)) {
            $nombreSaisi = $placesRecues;
        } else {
            $nombreSaisi = '';
        }
        // Ce filtre renvoie false si la saisie n'est pas un entier valide.
        $nombreDemande = filter_var($nombreSaisi, FILTER_VALIDATE_INT);

        if ($prenom === '') {
            $erreur = 'Saisissez un prénom.';
        // || veut dire « ou » : une seule règle vraie suffit à refuser la quantité.
        } elseif ($nombreDemande === false || $nombreDemande < 1 || $nombreDemande > 3) {
            $erreur = 'Le nombre de places doit être un entier entre 1 et 3.';
        } elseif ($nombreDemande > $placesRestantes) {
            $erreur = 'Il ne reste que ' . $placesRestantes . ' place(s) pour cet atelier.';
        } else {
            // Ici, toutes les vérifications sont passées : on affiche le récapitulatif.
            $reussite = true;
        }
    }
} elseif ($atelier !== null) {
    $erreur = 'Cet atelier est complet.';
}

$pageTitle = $atelier === null ? 'Atelier introuvable' : 'Demande de participation';
include_once PROJECT_ROOT.'/fragments/header.php';
?>
<?php if ($atelier === null) { ?>
    <h1>Atelier introuvable</h1>
    <p>Revenez au programme et choisissez un atelier existant.</p>
<?php } else { ?>
    <h1><?php echo htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8'); ?></h1>

    <?php if ($erreur !== '') { ?>
        <p><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <?php if ($reussite) { ?>
        <h2>Récapitulatif</h2>
        <p>Prénom : <?php echo htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Atelier : <?php echo htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Nombre de places demandées : <?php echo htmlspecialchars((string) $nombreDemande, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>La demande ne réserve pas de place.</p>
    <?php } elseif ($placesRestantes > 0) { ?>
        <p>Places restantes : <?php echo $placesRestantes; ?></p>
        <form method="post" action="<?php echo BASE_URL; ?>/ateliers/participation.php">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($atelier['id'], ENT_QUOTES, 'UTF-8'); ?>">

            <p>
                <label for="prenom">Prénom</label><br>
                <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8'); ?>" required>
            </p>
            <p>
                <label for="places">Nombre de places</label><br>
                <input type="number" id="places" name="places" value="<?php echo htmlspecialchars($nombreSaisi, ENT_QUOTES, 'UTF-8'); ?>" min="1" max="3" step="1" required>
            </p>
            <button type="submit">Envoyer la demande</button>
        </form>
    <?php } ?>
<?php } ?>

<p><a href="<?php echo BASE_URL; ?>/index.php">Retour au programme</a></p>
<?php require_once PROJECT_ROOT.'/fragments/footer.php'; ?>

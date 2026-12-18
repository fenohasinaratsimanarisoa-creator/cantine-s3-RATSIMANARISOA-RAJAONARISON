<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Réaffiche la page unique avec, au besoin, un message et les valeurs saisies.
function afficherAccueil(?string $message = null, string $type = 'succes', array $saisie = [], string $dateJour = '2026-03-02'): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,          // 'succes' ou 'erreur'
        'saisie' => $saisie,      // valeurs à remettre dans le formulaire
        'dateJour' => $dateJour,
    ]);
}

// Champs du formulaire sous forme de textes sans espaces au début ni à la fin.
function lireFormulaire(array $champs): array
{
    $donnees = Flight::request()->data->getData();
    $saisie = [];
    foreach ($champs as $champ) {
        $valeur = $donnees[$champ] ?? '';
        $saisie[$champ] = is_string($valeur) ? trim($valeur) : '';
    }

    return $saisie;
}

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    afficherAccueil();
});

Flight::route('POST /reserver', function () {
    $saisie = lireFormulaire(['client', 'menu', 'couverts', 'date_debut', 'date_fin', 'date_jour']);
    $pdo = Database::connexion();

    $stmt = $pdo->prepare(
        'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :date_debut, :date_fin, :montant, :statut, :date_reservation)'
    );
    $stmt->execute([
        ':client' => $saisie['client'],
        ':menu' => $saisie['menu'],
        ':couverts' => (int) $saisie['couverts'],
        ':date_debut' => $saisie['date_debut'],
        ':date_fin' => $saisie['date_fin'],
        ':montant' => 0,
        ':statut' => 'confirmee',
        ':date_reservation' => $saisie['date_jour'],
    ]);

    afficherAccueil('Réservation enregistrée.', 'succes', [], $saisie['date_jour']);
});

Flight::start();

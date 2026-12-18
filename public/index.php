<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Disponibilite;
use App\Tarif;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficherAccueil(?string $message = null, string $type = 'succes', array $saisie = [], string $dateJour = '2026-03-02'): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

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

Flight::route('GET /', function () {
    afficherAccueil();
});

Flight::route('POST /reserver', function () {
    $saisie = lireFormulaire(['client', 'menu', 'couverts', 'date_debut', 'date_fin', 'date_jour']);
    $pdo = Database::connexion();

    $erreur = Validation::saisies($pdo, $saisie)
        ?? Validation::dates($saisie['date_debut'], $saisie['date_fin']);

    if ($erreur === null && !Validation::dateValide($saisie['date_jour'])) {
        $erreur = 'Date du jour invalide (format AAAA-MM-JJ).';
    }

    $erreur ??= Disponibilite::delai($saisie['date_jour'], $saisie['date_debut'])
        ?? Disponibilite::places($pdo, $saisie['date_debut'], $saisie['date_fin'], (int) $saisie['couverts']);

    if ($erreur !== null) {
        afficherAccueil($erreur, 'erreur', $saisie, $saisie['date_jour']);
        return;
    }

    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $saisie['menu']]);
    $montant = Tarif::montant(
        (int) $stmt->fetchColumn(),
        (int) $saisie['couverts'],
        Validation::ecart($saisie['date_debut'], $saisie['date_fin']) + 1,
        Validation::ecart($saisie['date_jour'], $saisie['date_debut'])
    );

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
        ':montant' => $montant,
        ':statut' => 'confirmee',
        ':date_reservation' => $saisie['date_jour'],
    ]);

    $texte = number_format($montant, 0, '', ' ');
    afficherAccueil("Réservation enregistrée. Montant : $texte Ar.", 'succes', [], $saisie['date_jour']);
});

Flight::route('POST /annuler/@id:[0-9]+', function (string $id) {
    $dateJour = lireFormulaire(['date_jour'])['date_jour'];
    [$message, $type] = Annulation::annuler(Database::connexion(), (int) $id, $dateJour);

    afficherAccueil($message, $type, [], $dateJour);
});

Flight::start();

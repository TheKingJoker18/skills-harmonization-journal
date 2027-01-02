<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
  public static function trouver(int $id): array|false
  {
    $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
  }

  public static function tous(string $recherche = ''): array|false
  {
    $query = 'SELECT * FROM equipements';
    if ($recherche !== '') {
      $query .= ' WHERE nom LIKE :recherche OR description LIKE :recherche';
    }
    $stmt = Database::connexion()->prepare($query);
    if ($recherche !== '') {
      $stmt->execute([':recherche' => "%$recherche%"]);
    } else {
      $stmt->execute();
    }
    return $stmt->fetchAll();
  }

  public static function disponibles(): array|false
  {
    $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE etat = "Disponible"');
    $stmt->execute();
    return $stmt->fetchAll();
  }

  public static function estDisponible(int $id): bool
  {
    $stmt = Database::connexion()->prepare('SELECT etat FROM equipements WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $etat = $stmt->fetchColumn();
    return $etat === 'Disponible';
  }

  public static function decompte(): array
  {
    $result = [];

    $stmt = Database::connexion()->prepare('SELECT COUNT(*) AS nbr, etat FROM equipements GROUP BY etat');
    $stmt->execute();
    $data = $stmt->fetchAll();

    foreach ($data as &$row) {
      $result[$row['etat']] = (int)$row['nbr'];
    }

    return $result;
  }
}

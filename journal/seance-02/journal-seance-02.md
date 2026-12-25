# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
| --- | --- |
| **Numéro ETU** | ETU002556 |
| **Nom et prénom** | RANAIVOSON Ny Hoavisoa Misandratra |
| **Date** | 23/12/2026 |
| **Durée réelle** | ~3h |
| **Dépôt public** | <https://github.com/TheKingJoker18/skills-harmonization-journal> |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Séance 2 : ajout du dernier commit |
| **Système et version de PHP** | Windows - PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | X |
| Connexion et requêtes avec PDO | ☐ | ☐ | X | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | X |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | X |
| Échappement et failles XSS | X | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| 14:08 | 1.1. | Complétion des trous des 3 fichiers | | |
| 14:19 | 1.2. | Exécution de `php init.php` | | |
| 14:21 | 1.3. | Vérification que `data/pret.sqlite` existe et qu'il n'apparaît pas dans `git status` | | |
| 14:22 | 1.4. | Relance de `php init.php` | | |
| 14:34 | 2 | Modification de `liste.php` | | |
| 14:53 | 3 | Réalisation du cahier de charge de `formulaire.php` | | |
| 16:02 | 4 | Réalisation du cahier de charge de `detail.php` | | |
| 16:35 | 5 | Factorisation avec `include` | | |
| 17:07 | 6 | Reproducation des 2 failles | | |
| 18:02 | 7.D. | Sur `index.php`, affichage du nombre d'équipements par état à l'aide d'une seule requête de regroupement | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La différence de comportement entre `php init.php` lancé une première fois et une seconde fois est que pour le premier lancement ça va créer les tables puis ajouter les données, alors qu'au second lancement, ça va d'abord effacer les tables à cause des scripts `DROP TABLE IF EXISTS` au début de schema.sql avant de faire la même chose qu'au premier lancement. `PDO::ERRMODE_EXCEPTION` permet de donner les erreurs au niveau de sqlite sous forme d'exception php. Le fichier `.sqlite` n'est pas versionné parce qu'il fait parti des fichiers exclus dans `.gitignore`.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : La différence entre `<?= ... ?>` et `<?php echo ... ?>` est que l'un affiche la valeur du variable en respectant son type, alors que l'autre affiche la valeur en chaîne de caractères. `(int)` devant `$eq['id']` parce qu'on veut que quand la page `detail.php` reçoit la valeur de `id` en tant que entier et non en tant que chaîne de caractères.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : À l'actualisation (F5) après un enregistrement, rien ne se passe à part le rechargement de la page `liste.php`. Le résultat ne sera pas le même sans redirection car le navigateur demandera à l'utilisateur s'il veut renvoyer les données dans `formulaire.php`.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Il avait eu *72 lignes identiques* entre mes pages avant la factorisation. La différence entre `include` et `require` est qu'avec `require` la page ne s'affiche que si le fichier à inclure est présent. Le chevauchement de valeur est fragile dans le partage de variables entre fichiers.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée ne suffit pas à elle seule à protéger l'application, car elle protège *l'injection SQL* vers la base et l'échappement HTML protège *des failles XSS (ou l'injection JS au niveau du navigateur)*. Non, ils ne sont pas interchangeables parce que chacun protège son propre domaine.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
| --- | --- | --- |
| Formulaire vide | Plusieurs messages d'erreur à cause du nom de l'emprunteur, du email, des deux dates et de l'équipement qui sont vides | Oui |
| E-mail invalide | Message d'erreur car e-mail invalide | Oui |
| Retour antérieur à la sortie | Message d'erreur qui dit que La date de sortie ne peut pas être postérieure à la date de retour | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Les données ont bien été ajoutées à la base `prets` et l'état de l'équipement a bien été modifié | Oui |
| Actualisation (F5) après enregistrement | Rien ne se passe à part le rechargement de la page `liste.php` | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message d'erreur que l'équipement sélectionné n'est pas disponible | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :

```php
$q = trim($_GET['q']);
$query = 'SELECT * FROM equipements WHERE designation = \' . $q .'\'';
$equipements = $pdo->query($query)->fetchAll();
```

- **Recherche normale** (valeur saisie et résultat) : *Caméra*, le résultat est que seul l'équipement avec la désignation *Caméra* est dans le tableau
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : `SELECT * FROM equipements WHERE designation = '' OR '1'='1'`, le résultat est que la page va afficher tous les données de la table `equipements` car dans la requête il a `OR '1'='1'`
- **Correction appliquée** (copiez la ligne de code) :

```php
$q = trim($_GET['q']);
$equipements = $pdo->prepare('SELECT * FROM equipements WHERE designation = ?');
$equipements->execute([$q]);
$equipements = $equipements->fetchAll();
```

- **Résultat après correction** : Avec `' OR '1'='1`, le tableau n'affiche rien

### Expérience B : faille XSS

- **Ligne de code sans échappement** :

```php
<td><?= $pret['emprunteur'] ?></td>
```

- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : apparition d'un alert avec le mot XSS
- **Explication** : le nom de l'emprunteur comporte des balises HTML, donc le navigateur va les lire comme tel au lieu de juste les considérer comme de simples chaînes de caractères.
- **Correction appliquée et résultat** : Même avec des balises HTML, le navigateur va juste l'afficher dans le tableau comme une simple chaîne de caractères

```php
<td><?= e($pret['emprunteur']) ?></td>
```

---

## 5. Journal IA

aucun usage

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : Utilisation d'un script SQL pour compter les équipements en les regroupant par `etat`, et affichage des résultats en utilisant des `card` qui avec des couleurs conformes à ceux des partilles de `liste.php`
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** : Néant

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET pour avoir les détails d'un élément ou pour filtrer, POST pour envoyer les données d'un formulaire

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour éviter l'injection SQL durant la soumission des données des formulaires

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Pour éviter qu'on exploite les failles XSS de l'application en traitant les balises HTML, s'il y en a parmis les données, comme de simples chaines de caractères au lieu de laisser le navigateur les exécuter

**4. Pourquoi rediriger après un POST réussi ?**

> Pour ne pas que le navigateur renvoie les mêmes données au serveur si l'utilisateur recharge la page

**5. Différence entre `include` et `require`**

> pour `require`, la page ne s'affiche que si le fichier à inclure existe, alors que pour `include`, la page s'affiche toujours

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> L'impossibilité de réutilisation et le mélange de backend et du frontend dans un même fichier

---

## 9. Bilan

- **Une notion maintenant claire** : Les failles (Injection SQl et failles XSS) à vérifier pour que personne ne les exploite
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 0%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le thème n'est toujours pas gardé quand je change de page
  2. Le backend et le frontend n'est pas séparé
  3. Le footer peut parfois cacher une partie du contenu
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | X |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | X |
| Requêtes préparées | ☐ | ☐ | ☐ | X |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | x |
| Échappement et failles XSS | ☐ | ☐ | ☐ | X |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-02/` du dépôt public
- [X] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X] Tag `seance-02` créé et poussé

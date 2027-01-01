# Journal de la séance 3 : point d'entrée unique et routage

| | |
| --- | --- |
| **Numéro ETU** | ETU002556 |
| **Nom et prénom** | RANAIVOSON Ny Hoavisoa Misandratra |
| **Date** | 25/12/2026 |
| **Durée réelle** | ~4h |
| **Dépôt public** | <https://github.com/TheKingJoker18/skills-harmonization-journal> |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | Séance 3 : partie 6 |
| **Système et version de PHP** | Windows - PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | X |
| Écrire une expression régulière simple | ☐ | X | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | X |
| Utiliser les fonctions de mise en tampon (`ob_start`) | X | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | X | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Le thème n'est toujours pas gardé quand je change de page
2. Le backend et le frontend n'est pas séparé
3. Le footer peut parfois cacher une partie du contenu

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| 14:27 | 1.1. | Observation de la requête | | |
| 14:34 | 1.2 | Isolation du chemin demandé | | |
| 14:36 | 1.3 | Configuration et connexion | | |
| (27/12/2026) 22:33 | 2.1. | Complétion des trous | | |
| (31/12/2026) 22:00 | 2.2. | Création des actions provisoires dans `src/actions.php` | | |
| 22:36 | 2.3. | Test des routes données | | |
| 23:06 | 3 | Migration de l'application | | |
| (01/01/2027) 17:35 | 4 | Teste du routeur | | |
| 18:29 | 5 | Expérience : Exposition de la base | | |
| 19:09 | 6 | C. Journal d'accès | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant et après `rtrim`, la différence de comportement entre `/equipements` et `/equipements/` est qu'avec `rtrim` ils mènent à une même route, alors qu'avant ils avaient deux routes différentes. `public/` est passé en racine du serveur plutôt que `seance-03/` parce que durant l'initialisation du serveur PHP, on l'a indiqué via `-t public`

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur `...` dans `$action(...)` indique que chaque élément du tableau va être utilisé comme arguments de la fonction dont le nom est indiqué par `$action`. On distingue 404 et 405 car 404 indique une page qui n'existe pas alors que 405 indique que le chemin n'accepte pas la méthode utilisée par l'utilisateur. L'intérêt de convertir les paramètres en entiers à cet endroit est pour suivre le regex donné qui indique bien des entiers.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Aucun fichier n'est accessible directement depuis le navigateur. Chaque ancienne page contenait la structure HTML commune (`<html>`, `<head>`, `<body>`) avec le titre de la page, la navigation, le pied de page, les liens CSS/JS et le bouton de thème que maintenant j'écris en une seule fois.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Ne jamais les mettre dans le dossier `public`

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
| --- | --- | --- |
| `GET /` | Affiche la page d'accueil | oui |
| `GET /equipements/` | Affiche la page des listes d'équipements | oui |
| `GET /equipements/3?q=x` | Affiche l'équipement avec l'`id = 3` (RP-003 Raspberry Pi 4) | oui |
| `GET /equipements/999` | Affiche une erreur 404 car aucun équipement n'a d'`id = 999` | oui |
| `GET /equipements/abc` | Affiche une erreur 404 (Page Introuvable) car ce chemin n'est pas repertorié dans `/src/routes.php` | oui |
| `POST /equipements` | Affiche une erreur 405 car l'utilisateur n'est pas censé envoyer une méthode `POST` à ce chemin | oui |
| `GET /prets/3/retour` | Affiche une erreur 405 car ce chemin est censé accepter que le méthode `POST` | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | Affiche une erreur 400 car l'équipement est `Disponible` et non `Prêté` | oui |
| `GET /index.php` | Affiche une erreur 404 car aucun fichier n'est accessible directement | oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : Le navigateur veut télécharger `pret.sqlite`
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : On obtient une erreur `404`
- **Explication du risque** : Si `pret.sqlite` était resté dans `/public`, les utilisateurs pourraient le télécharger facilement via `/pret.sqlite` ou même le modifier à leur guise
- **Règle d'architecture retenue** : Ne jamais mettre les fichiers sensibles comme les bases de données dans le dossier `public`

---

## 5. Journal IA

### Échange n° 1

- **Partie / niveau** : Partie 2, 2.1.
- **Essai seul avant le prompt (durée, résultat)** : 10 min, je savais qu'il fallait ajouter un genre de `regex` pour que le `motif` reçoit exclusivement des nombres sur les trous, donc j'ai pensé à `"(n)"`
- **Prompt envoyé** : What is the operator for a number on a regex?
- **Réponse retenue (résumé)** : L'opérateur pour les chiffres c'est `\d` ou `[0-9]`, pour plusieurs chiffres successifs pour former un nombre entier c'est `\d+` ou `[0-9]+`, et `\d{n}` représente un nombre avec *n chiffres à la suite*
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : L'opérateur pour les chiffres dans un `regex` c'est `\d` ou `[0-9]`, on y ajoute `+` pour montrer que c'est nombre entier et `{n}` pour indiquer un nombre avec *n chiffres à la suite*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : Modifier `.gitignore` pour ne pas envoyer les log vers le `repo`, dans `/public/index.php` en bas de la fonction `repartir` indiquer le chemin vers le fichier log à savoir `/data/access.log`, ouvrir le fichier via `fopen` ou le créer grâce à l'attribut `a` de `fopen` si le fichier n'existe pas encore, ajouter une `RuntimeException` si le fichier ne peut pas être ouvert, écrire à l'intérieur la date, la méthode, le chemin et le code de réponse via `fwrite`, et enfin fermer le fichier via `fclose`
- **Résultat** (captures dans `journal/seance-03/captures/`) : le déplacement de l'utilisateur dans l'application sont écrit dans le journal d'accès sous la forme `[date] methode -- chemin -- code de réponse`
- **Limites constatées** : Si plusieurs utilisateurs utilisent l'application, le journal d'accès sera beaucoup en désordre

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

>Le point d'entrée est le chemin où part l'application web. Le problème de la séance 2 qu'il résout est que l'utilisateur ne va plus pouvoir accéder directement les fichiers de l'application.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

>Pour séparer les fichiers sensibles comme les configurations et les bases de données et les fichiers que l'utilisateur peut accéder.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

>`$_SERVER['REQUEST_URI']` contient le chemin où l'utilisateur navigue. On isole le chemin en enlevant l'adresse et le port du serveur, par exemple `http://localhost:8000`

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

>Une erreur 404 indique une page introuvable alors qu'une erreur 405 indique une méthode non autorisé sur un chemin.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

>le rôle de `ob_start()` et `ob_get_clean()` est de prendre le contenu html du fichier `gabarit` inclu.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

>On a toujours besoin d'écrire le script SQL en entier et les actions et les routes sont déclarées séparément

---

## 9. Bilan

- **Une notion maintenant claire** : L'importance d'un point d'entrée unique
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les scripts SQL doivent encore être écrits à la main
  2. Les routes et les actions sont déclarées séparément
  3. La base de données n'est pas protégée quand on a l'accès au serveur
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | X |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | X |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | X |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | X |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | X |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [X] Captures dans `journal/seance-03/captures/`
- [X] Sources placées dans `seance-03/`, commits poussés
- [X] Tag `seance-03` créé et poussé

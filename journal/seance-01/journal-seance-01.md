# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
| --- | --- |
| **Numéro ETU** | ETU002556 |
| **Nom et prénom** | RANAIVOSON Ny Hoavisoa Misandratra |
| **Date** | 21/12/2026 |
| **Durée réelle** | ~4h (parce que je n'ai pas pu le faire en des minutes continues) |
| **Dépôt public** | <https://github.com/TheKingJoker18/skills-harmonization-journal> |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Séance 1 : ajustement dans le journal journal-seance-01.md et ajout de preparation-php.md |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | X |
| Formulaire HTML | ☐ | ☐ | ☐ | X |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | X | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | X |
| Tests responsive | ☐ | ☐ | ☐ | X |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| 22:44 | 1.1. | Copie du squelette `liste.html` et remplissage des 11 troues dont 4 paires de balises HTML | | |
| 22:50 | 1.2. | Ajout de 3 nouveaux équipements avec les états "Prêté" et "En panne" (pour garder la cohérence, j'ai redirigé les liens des "Voir" vers "#" pour que l'utilisateur reste sur la même page pour le moment) | | |
| 22:57 | 1.3. | Ouverture de la page dans un navigateur | | |
| 23:05 | 1.4. | Passage de la page au validateur HTML | <https://validator.w3.org/> était HS | Utilisation d'un alternatif (<https://validatehtml.com/>) |
| 23:17 | 2 | Copie du même squelette dans `formulaire.html`, ajout du formulaire dans son `<main>` et complétion des attributs manquants dont 4 troues et les 3 nouveaux équipements de `liste.html` | | |
| 23:25 | 2 | Test de la validation native (champ vide, e-mail incorrect) et observation du focus en cliquant sur un `label` | | |
| 23:44 | 3.0. | Ajout des `link` et `script` à chaque page modifié précédemment pour pouvoir utiliser Bootstrap | | |
| 23:47 | 3.1. | Modification de la barre de navigation | Je ne me souviens pas du syntaxe des `class` à ajouter pour les barres de navigation | Consultation des Docs de Bootstrap |
| 8:36 | 3.2. | Arrangement du contenu pour le centrer dans un conteneur et ajout de marges verticales cohérents | Je ne savais pas comment ajouter des marges verticales | Ajout de `.d-grid .gap-0 .row-gap-3` pour espacer les verticalement les lignes |
| 9:06 | 3.3. | Modification du tableau | Je ne savais pas comment ajouter les pastilles de couleur | Utilisation de `<button disabled>` avec `.btn-...` selon la couleur cherchée |
| 9:25 | 3.4. | Modification du bouton "Voir" en plus petit avec un contour bleu | | |
| 9:29 | 3.5. | Modification du formulaire pour avoir les champs pleine largeur avec le style Bootstrap et les deux dates côte à côte dès la largeur `md` | | |
| 9:45 | 3.6. | Modification du bouton "Enregistrer le prêt" en bouton plein | | |
| 9:51 | 3.7. | Modification du pied de page pour qu'il soit un texte discret, centré, séparé du contenu | | |
| 14:10 | 4 | Prise des captures de chaque page à 360 px, 768 px et 1280 px | | |
| 14:37 | 5 | Construction de `detail.html` à partir de maquette | | |
| 15:20 | 6.A. | Ajout d'un bouton de bascule en Javascript pour activer le mode sombre via `data-bs-theme="dark"` | Je ne savais pas comment utiliser `data-bs-theme="dark"` | Consultation des Docs de Bootsrap |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. On sépare `thead` et `tbody` pour que les deux parties du tableau, c'est-à-dire l'en-tête et le contenu, soient distinctes.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : La différence entre `id` et `name` est que `id` est surtout utilisé au niveau du *frontend* pour modifier son design, alors que `name` est surtout utilisé au niveau du *backend* pour avoir les valeurs que l'utilisateur a ajouté dans le formulaire. C'est `name` qui servira à PHP en séance 2.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie à partir de *575 px*. La classe `.navbar-expand-sm` commande ce seuil.

---

## 3. Journal IA

aucun usage

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Création d'un `<input type="checkbox" role="switch">` et ajout d'un EventListner tel que si le switch est *checké*, ajouter l'attribut `data-bs-theme="dark"` au document
- **Résultat** (captures dans `journal/seance-01/captures/`) : quand le switch est *checké*, le thème change en mode *sombre*, et quand j'enlève le check, la page redevient en mode *clair*
- **Limites constatées** : Quand je change de page, même si la page précédente était en mode *sombre*, la page actuelle revient toujours en mode *clair*

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| --- | --- | --- |
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `thead` : en-tête d'un tableau
> `tbody` : corps ou contenu d'un tableau
> `!doctype` : section pour indiquer le type du document
> `div` : balise pour partionner le contenu de la page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> `label` et champ associés avec `for` et `id` pour que si l'utilisateur clique sur le label, le focus va sur le champ

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> Effet de `col-md-6`, à 500 px *à la ligne* et à 900 px *côte à côte*

**4. Différence entre `container` et `container-fluid`**

> `container` définit une largeur maximum pour chaque taille d'écran alors que `container-fluid` utilise toujours la largeur d'écran à 100%

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> La priorité entre `style.css` et Bootstrap pour une même propriété est celui qui a été inclu en dernier via link

**6. Intérêt et coût d'un framework CSS**

> Pour un framework CSS, Intérêt : réutilisation et augmente la rapidité de développemnt en utilisant les class ; Coût : augmente la taille de l'application et présence de module non utilisé

---

## 7. Bilan

- **Une notion maintenant claire** : le contrôle de l'espacement vertical pour le contenu
- **Une notion encore floue** : le stockage de la valeur du thème pour que la page suivante reste en mode sombre
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 0
- **Question à poser en début de séance 2** : Consulter les documentations est-il considérer comme de la triche parce que je n'ai pas utilisé d'IA, mais les documentations m'ont vraiment aidé?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | X |
| Formulaire HTML | ☐ | ☐ | ☐ | X |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | X |
| Grille Bootstrap | ☐ | ☐ | ☐ | X |
| Tests responsive | ☐ | ☐ | ☐ | X |

---

## 8. Liste de contrôle avant rendu

- [ X ] Pages validées sans erreur
- [ X ] Numéro ETU renseigné en tête de journal
- [ X ] Journal placé dans `journal/seance-01/` du dépôt public
- [ X ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ X ] Sources placées dans `seance-01/`, commits poussés
- [ X ] Tag `seance-01` créé et poussé

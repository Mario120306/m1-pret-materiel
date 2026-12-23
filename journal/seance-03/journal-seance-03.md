# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003229 |
| **Nom et prénom** | TINANIAINA Mario |
| **Date** | 23 décembre 2026 |
| **Durée réelle** | 2h |
| **Dépôt public** | `Mario3229/m1-pret-materiel` |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | À compléter après le commit |
| **Système et version de PHP** | Windows - PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☑ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☑ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑ | ☐ | ☐ |

À la fin de la séance 2, j'avais repéré trois défauts. La connexion, le haut et le pied de page étaient recopiés dans chaque fichier PHP. On pouvait ouvrir les anciennes pages `.php` directement depuis le navigateur. Et le SQL, le traitement des formulaires et l'affichage étaient mélangés dans les mêmes fichiers.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | J'ai créé `public/index.php`, lu la méthode et le chemin, puis ajouté `chemin_courant()` et la connexion PDO avec sa configuration. | Je ne voyais pas bien où mettre la logique du chemin ni comment partager la configuration. | J'ai tout regroupé dans `src/config.php`, `src/helpers.php` et `src/db.php`. |
| | 2 | J'ai fait la table des routes, le routeur avec les 404 et 405, et des actions provisoires. | Gérer les captures des expressions régulières et les méthodes HTTP. | `preg_match()`, puis `array_shift()` et l'opérateur `...`. |
| | 3 | J'ai migré les pages, créé les gabarits et les actions de prêt et de retour. | Séparer les actions des gabarits sans perdre les validations. | J'ai gardé les requêtes préparées, et le formulaire se réaffiche avec les saisies et les erreurs. |
| | 4 | J'ai testé chaque adresse demandée avec le navigateur et `curl -i`. | Certains résultats changent selon l'état de la base, surtout les retours. | Je réinitialise la base avec `php init.php` avant de tester. |
| | 5 | J'ai vérifié que seul `public/` est exposé et noté le risque. | Prévoir ce qui reste accessible avec `-t public`. | Laisser les bases et les sources hors de `public/`. |
| | 6 | Je n'ai pas choisi de défi en plus. | - | - |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Avant le `rtrim`, ce sont deux chemins différents : seul `/equipements` correspond à la route `^/equipements$`. Avec `rtrim($chemin, '/')`, le `/` final disparaît et les deux adresses tombent sur la même route. Il faut juste faire une exception pour `/`. On met `public/` en racine pour que le navigateur n'accède qu'aux fichiers qui lui sont destinés. `src/`, `templates/`, `data/` et `init.php` restent hors du serveur HTTP.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> `...` « déplie » un tableau en plusieurs arguments. Les valeurs capturées par l'expression régulière deviennent donc les paramètres de l'action. Un 404 veut dire que l'adresse ou la ressource n'existe pas. Un 405 veut dire qu'elle existe, mais pas avec cette méthode. En convertissant en entiers dès le routeur, les actions reçoivent directement des identifiants du bon type pour les requêtes SQL.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Un seul : `public/index.php`. Le CSS et les images sont aussi servis depuis `public/`, mais aucune autre page PHP n'est exposée. Les anciennes pages répétaient la connexion PDO, l'inclusion du header et du footer, la mise en forme de la liste, les contrôles HTTP, les requêtes SQL et l'affichage. Maintenant c'est réparti entre la configuration, la base, le routeur, les actions, les helpers et les gabarits.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Jamais dans le dossier public. Ils restent hors de la racine HTTP, ou au minimum protégés par la configuration du serveur, avec les bonnes permissions. La base contient des données d'utilisateurs, donc aucune URL ne doit permettre d'y accéder.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | `200 OK`, page d'accueil affichée | Oui |
| `GET /equipements/` | `200 OK`, route normalisée vers `/equipements` | Oui |
| `GET /equipements/3?q=x` | `200 OK`, fiche de l'équipement 3 | Oui |
| `GET /equipements/999` | `404 Not Found`, page d'erreur dans la mise en page | Oui |
| `GET /equipements/abc` | `404 Not Found`, aucun identifiant numérique accepté | Oui |
| `POST /equipements` | `405 Method Not Allowed`, route GET existante mais méthode refusée | Oui |
| `GET /prets/3/retour` | `405 Method Not Allowed`, la méthode attendue est POST | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | `404 Not Found`, prêt introuvable ou déjà terminé | Oui |
| `GET /index.php` | `404 Not Found` | Oui |

Tant que le prêt n'est pas rendu, `POST /prets/3/retour` fonctionne : on a une redirection `302`, puis la fiche de l'équipement s'affiche.

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : test à effectuer comme indiqué dans le TP : déplacer temporairement `data/pret.sqlite` dans `public/`, adapter `DB_FILE`, relancer le serveur puis noter le code et le comportement obtenus avec `/pret.sqlite`.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : avec le serveur lancé depuis `public/`, les trois donnent `404 Not Found`.
- **Explication du risque** : si le fichier SQLite est dans le dossier public, n'importe quel visiteur peut le télécharger, avec les noms, les e-mails, l'historique des prêts et le reste.
- **Règle d'architecture retenue** : dans `public/`, seulement ce qui est destiné aux visiteurs. Le reste (sources, configuration, journaux sensibles, bases) reste hors de la racine web.

---

## 5. Journal IA

### Échange n° 1

- **Partie / niveau** : partie 3 / niveau 2 - migration de l'application vers le routage.
- **Essai seul avant le prompt (durée, résultat)** : environ 10 minutes à relire les pages de la séance 2 ; j'ai repéré les fonctions communes, les requêtes, les formulaires et les gabarits.
- **Prompt envoyé** : demander l'architecture des fichiers `src/`, `templates/` et `public/index.php` pour migrer l'application de prêt.
- **Réponse retenue (résumé)** : des actions séparées des gabarits, un routeur central et une fonction `vue()` avec mise en tampon.
- **Réponse rejetée ou modifiée, avec la raison** : j'ai refusé toute proposition qui mettait les chemins ou le SQL dans les gabarits ; ils ne doivent ni lire `$_POST`/`$_GET` ni appeler la base.
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sur tous les fichiers, serveur PHP lancé, routes testées, actions et gabarits relus.
- **Apprentissage (une phrase, avec vos mots)** : l'action prépare les données et appelle le gabarit, qui ne fait que produire du HTML.

### Échange n° 2

- **Partie / niveau** : partie 4 / niveau 2 - vérification des codes HTTP.
- **Essai seul avant le prompt (durée, résultat)** : j'ai examiné les routes et prévu des tests avec `curl -i` pour distinguer 404, 405, 200 et 302.
- **Prompt envoyé** : demander comment valider les codes 404/405 et les résultats du routeur.
- **Réponse retenue (résumé)** : utiliser `curl.exe -i`, réinitialiser la base avant les tests qui modifient les prêts et vérifier les méthodes.
- **Réponse rejetée ou modifiée, avec la raison** : je n'ai rien accepté sans le vérifier sur le serveur ; les résultats ont été mesurés en local.
- **Vérification effectuée (documentation, test, relecture du code)** : tests de `/equipements/999`, `/equipements/abc`, `POST /equipements`, `/prets/3/retour` et `/index.php`.
- **Apprentissage (une phrase, avec vos mots)** : 404, la ressource n'existe pas ; 405, l'adresse est connue mais la méthode est interdite.

---

## 6. Erreurs et corrections

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 8 attempt to write a readonly database` dans `init.php`, ligne 15 | La copie de `pret.sqlite` avait gardé l'attribut lecture seule. | J'ai supprimé le fichier puis je l'ai recréé avec `php init.php`. | Vérifier les permissions de `data/` et recréer proprement la base à l'initialisation. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : aucun défi réalisé.
- **Démarche suivie** : -
- **Résultat** (captures dans `journal/seance-03/captures/`) : -
- **Limites constatées** : -

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est le seul fichier PHP appelé directement par le serveur HTTP. Il reçoit toutes les requêtes, extrait la méthode et le chemin, puis choisit l'action correspondante dans une table de routes. Il résout la répétition du code de connexion, des gabarits et des contrôles dans chaque ancienne page.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> `public/` contient uniquement les ressources que les visiteurs sont autorisés à recevoir directement. Les sources, configurations et données sont ainsi conservées hors de la racine web.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient le chemin demandé avec les paramètres éventuels de l'URL. On utilise `parse_url(..., PHP_URL_PATH)` pour isoler le chemin, puis `rtrim()` sauf pour `/` afin de retirer une barre finale inutile.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 signifie que l'adresse ou la ressource demandée n'existe pas. 405 signifie que le chemin existe dans la table des routes mais que la méthode HTTP utilisée n'est pas autorisée.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` commence une mise en tampon de sortie. Le gabarit écrit son HTML dans cette mémoire temporaire au lieu de l'afficher directement. `ob_get_clean()` récupère ce HTML puis ferme la mise en tampon, permettant de l'insérer dans `layout.php` comme la variable `$contenu`.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les fonctions sont encore globales, ce qui peut créer des conflits de noms ou rendre le code moins extensible. Les requêtes SQL restent également au milieu des actions, ce qui mélangera davantage les responsabilités si l'application grandit.

---

## 9. Bilan

- **Une notion maintenant claire** : le lien entre la méthode, le chemin, la table des routes et l'action exécutée.
- **Une notion encore floue** : les routes avec paramètres nommés et le futur découpage du code en objets.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : le `...` dans `$action(...$trouve)` du routeur, que je dois relire en détail.
- **Part du travail assistée par l'IA** (estimation en %) : à compléter selon les échanges réellement effectués.
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les actions utilisent encore des fonctions globales.
  2. Les requêtes SQL sont écrites directement dans les actions.
  3. Validation métier, accès à la base et affichage restent mélangés à certains endroits.
- **Question à poser en début de séance 4** : comment organiser les classes pour bien séparer l'accès aux données, la validation et les actions ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☑ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☑ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`
- [ ] Commits poussés
- [ ] Tag `seance-03` créé et poussé
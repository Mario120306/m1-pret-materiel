# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003229 |
| **Nom et prénom** | TINANIAINA Mario |
| **Date** | 30 décembre 2026 |
| **Durée réelle** | 2 h 30 |
| **Dépôt public** | `Mario3229/m1-pret-materiel` |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | À compléter après le commit de rendu |
| **Système et version de Composer et PHP** | Windows - Composer 2.11.4 - PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☑ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☑ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☑ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☑ | ☐ | ☐ |

À la fin de la séance 4, j'avais identifié trois éléments écrits à la main : le routeur par expressions régulières, la lecture et le nettoyage des paramètres HTTP, ainsi que le rendu des vues et des gabarits. La séance 5 consiste justement à remplacer une partie de ce code personnel par les fonctionnalités proposées par un micro-framework.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20 min | 1 | J'ai initialisé Composer, installé Flight et configuré l'autoload PSR-4 pour l'espace `App\`. J'ai remplacé les anciens inclusions par `vendor/autoload.php`. | J'ai d'abord vérifié que composer.json n'écrasait pas les informations du projet. | J'ai ajouté l'autoload PSR-4, lancé `composer dump-autoload`, puis vérifié les scripts. |
| 35 min | 2 | J'ai remplacé le point d'entrée maison par `Flight::start()` et déclaré les routes des équipements. J'ai commencé à tester les paramètres numériques. | Les classes des contrôleurs sont appelées depuis un nouvel espace de noms et leurs méthodes reçoivent les paramètres comme des chaînes. | J'ai ajouté `\Flight::` dans les contrôleurs nommés et converti les identifiants avec `(int)`. |
| 45 min | 3 | J'ai migré les trois contrôleurs, les formulaires, les vues et les redirections. J'ai ajouté `afficher()` et `erreur()` ainsi que les gestionnaires Flight `notFound` et `error`. | Le premier formulaire POST provoquait une classe `Flight` recherchée dans le mauvais namespace. | J'ai qualifié explicitement Flight avec `\Flight::request()` et `\Flight::redirect()`. |
| 15 min | 4 | J'ai rempli le tableau de comparaison entre le routeur maison et Flight. | Il fallait compter les lignes supprimées par fonctionnalité sans gonfler les estimations. | J'ai donné des ordres de grandeur basés sur les classes `Router`, `Request`, `Controller` supprimées. |
| 20 min | 5 | J'ai lu la conversion des paramètres dans `Route.php`, puis testé les réponses 405 et 303. | Les différences avec le routeur maison ont demandé une vérification HTTP réelle, pas seulement une lecture du code. | J'ai utilisé `curl -i` sur les routes concernées. |
| 25 min | 6 | J'ai réalisé le défi A : routes JSON pour la liste des équipements et le détail d'un identifiant. | Il fallait produire un 404 JSON, sans passer par les gabarits HTML. | J'ai utilisé `Flight::json()` avec le code HTTP 404 pour un identifiant inconnu. |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> `composer.lock` contient la liste exacte des versions installées, les références, les dépendances transitives, les conditions d'intégrité et les sources des paquets. Je le versionne pour que `composer install` reconstruise le même environnement que celui utilisé pendant le développement. `vendor/` reste localement reconstruisible et ne doit pas être suivi. Avec `composer install`, Composer respecte le verrou. Avec `composer update`, il recherche de nouvelles versions compatibles puis met à jour le verrou.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> L'objet contrôleur n'est pas construit par mon code : Flight instancie la classe lors de la résolution du callback, puis lui passe les paramètres de route. Si une méthode déclare `int $id`, Flight fournit normalement la chaîne extraite de l'URL avant toute conversion typée. PHP peut alors produire une erreur de type semblable à :
>
> `TypeError: App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given`
>
> Pour éviter cela, j'ai conservé `string $id` dans les méthodes de contrôleur et réalisé la conversion en `(int) $id` moi-même.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Le tableau montre que Flight prend surtout en charge les mécanismes techniques communs : lecture de la requête, correspondance des méthodes et chemins, contraintes de route, rendu, erreurs HTTP et redirections. Il ne remplace pas les choix propres au projet. Les modèles `Equipement`, `Pret` et `Database`, les règles de validation, les gabarits HTML, les règles métier et la structure MVC restent à ma charge.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**


---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | HTTP 200, page d'accueil affichée avec les totaux des équipements | Oui |
| `GET /equipements/2` | HTTP 200, fiche de l'ordinateur portable et son historique | Oui |
| `GET /equipements/abc` | HTTP 404 après l'ajout du gestionnaire notFound et du code HTTP explicite | Oui |
| `GET /equipements/999` | HTTP 404, message « Équipement introuvable. » | Oui |
| `POST /prets/nouveau` avec des données invalides | HTTP 200, formulaire conservé avec les erreurs de validation | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | HTTP 303, `Location: /equipements/1` | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | HTTP 405, en-tête `Allow: POST, OPTIONS`, message `Method Not Allowed` | Oui |
| `php tests/modeles.php` | 15 vérifications sur les modèles réussies | Oui |

## Tableau de comparaison du code maison avec Flight

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `$SERVER`, méthode PHP, nettoyage manuel dans `Router` et `Request` | `Flight::request()->method`, `->url`, `->query` et `->data` | 35 à 45 |
| Correspondance des routes | Table PHP contenant regex `#^...$#` | `Flight::route('GET /equipements/@id:[0-9]+', ...)` | 25 à 30 |
| Paramètres d'URL | Captures de la regex puis arguments passés au contrôleur | Paramètres nommés extraits dans `Route::matchUrl()` | 15 à 20 |
| Lecture de GET et POST | Méthodes maison `get()` et `post()` | `Flight::request()->query` et `->data` | 20 à 25 |
| Rendu des vues | Méthodes `vue()` et `erreur()` du contrôleur de base | `Flight::render()` avec la vue puis le gabarit | 25 à 30 |
| Réponses 404 et 405 | Vérifications maison dans le routeur puis appels au contrôleur | `notFound`, `methodNotFound` et gestionnaire `error` intégrés | 20 à 25 |
| Redirection | Méthode `rediriger()` définie dans `Controller` | `Flight::redirect()` | 8 à 10 |
| Chargement des classes | `spl_autoload_register()` dans `app/autoload.php` | Autoload Composer PSR-4 déclaré dans `composer.json` | 12 à 15 |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : dans `vendor/flightphp/core/flight/net/Route.php`, autour de la ligne 151. La fonction `preg_replace_callback()` reconnaît `@nom:regex` et construit `(?P<nom>regex)`. Pour `@id:[0-9]+`, j'obtiens ainsi `(?P<id>[0-9]+)`.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : HTTP 405 avec `Allow: POST, OPTIONS`. `Router::route()` repère dans `vendor/flightphp/core/flight/net/Router.php` qu'une route correspond à l'URL mais pas à la méthode, puis `Engine::start()` appelle `methodNotFound()` et répond 405.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : Flight retourne HTTP 303 See Other par défaut, conformément à `Engine.php`, méthode `_redirect()` avec `$code = 303`. À la séance 4, le code observé pour le retour était 302 Found. Les deux redirigent correctement, mais le micro-framework choisit explicitement 303 pour indiquer qu'une autre requête doit suivre.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2 et 3 / niveau 2 - migration des contrôleurs vers Flight.
- **Essai seul avant le prompt (durée, résultat)** : environ 10 minutes pour lire les contrôleurs de la séance 4, les comparer à la nouvelle API de requête et repérer les anciens mécanismes à supprimer.
- **Prompt envoyé** : demander une migration complète des trois contrôleurs, des routes, des vues et du chargeur, avec vérification locale.
- **Réponse retenue (résumé)** : utiliser Composer pour PSR-4, remplacer l'héritage de contrôleur par des classes simples, lire `query` et `data`, convertir les identifiants et passer par les fonctions `afficher()` et `erreur()`.
- **Réponse rejetée ou modifiée, avec la raison** : les propositions ont été relues et testées fichier par fichier. Les accès non qualifiés à `Flight` ont été corrigés dans les contrôleurs nommés, afin d'éviter `App\Controllers\Flight`.
- **Vérification effectuée (documentation, test, relecture du code)** : `composer install`, `php init.php`, `php tests/modeles.php`, `curl -i` sur les routes principales et recherche des anciennes superglobales.
- **Apprentissage (une phrase, avec vos mots)** : un framework peut supprimer beaucoup de plomberie, mais je dois encore identifier clairement le namespace, le type des paramètres et le moment où une réponse est envoyée.

### Échange n° 2

- **Partie / niveau** : partie 5 / niveau 2 - lecture du code source de Flight.
- **Essai seul avant le prompt (durée, résultat)** : 15 minutes pour ouvrir `Router.php`, `Route.php`, `Engine.php` et tester les réponses avec `curl`.
- **Prompt envoyé** : demander quelles portions du code expliquaient la méthode 405, les contraintes d'identifiant et la redirection 303.
- **Réponse retenue (résumé)** : associer les observations HTTP aux méthodes `matchUrl()`, `matchMethod()`, `methodNotFound()` et `_redirect()`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune conclusion n'a été ajoutée sans lire les lignes concernées dans le paquet installé. J'ai vérifié les résultats directement dans l'application.
- **Vérification effectuée (documentation, test, relecture du code)** : comparaison des fichiers source avec les résultats obtenus par `curl -i`.
- **Apprentissage (une phrase, avec vos mots)** : la documentation décrit l'usage, mais le code source permet de comprendre exactement quel module décide d'un code HTTP ou d'un comportement inattendu.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Class "App\Controllers\Flight" not found` dans `PretController.php` | Dans un espace de noms, `Flight::` cherchait une classe relative à `App\Controllers`. | J'ai utilisé `\Flight::request()`, `\Flight::redirect()` et les autres appels globaux avec `\`. | Qualifier une classe globale avec `\` dès qu'un fichier appartient à un namespace. |
| Les adresses `/equipements/abc` et `/inconnue` répondaient HTTP 200 avec une page d'erreur | La réponse HTML était rendue, mais le code HTTP n'était pas fixé explicitement pour le gestionnaire `notFound`. | J'ai ajouté `http_response_code($code)` dans `erreur()` avant le rendu, avec `Flight::response()->status($code)`. | Fixer toujours l'état HTTP avant ou pendant l'envoi d'une page d'erreur. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A - API JSON
- **Démarche suivie** : J'ai ajouté `GET /api/equipements` pour retourner la liste complète et `GET /api/equipements/@id:[0-9]+` pour un détail précis. Pour un identifiant absent, j'utilise `Flight::json()` avec HTTP 404.
- **Résultat** (captures dans `journal/seance-05/captures/`) : `/api/equipements` répond 200 avec un tableau JSON. `/api/equipements/999` répond 404 avec `{"erreur":"Équipement introuvable."}`.
- **Limites constatées** : L'API utilise directement les modèles existants ; elle ne contient pas encore d'authentification, de pagination ou de format HATEOAS.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer centralise les dépendances, résout les versions compatibles, génère l'autoload PSR-4 et permet de reconstruire le projet avec `composer install`. Les bibliothèques ne sont plus copiées à la main dans le dépôt.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> Le verrou contient les versions exactes de toutes les dépendances et garantit des installations reproductibles. `vendor/` contient les fichiers installés localement : il peut être régénéré depuis les fichiers Composer et rendrait les commits inutilement lourds.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> `Flight::route()` reçoit une méthode, un chemin, un tableau `[Classe::class, 'methode']` et éventuellement une contrainte. Flight associe l'URL, extrait les paramètres nommés, instancie ou résout la classe concernée puis appelle la méthode avec les paramètres.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight a répondu 405 dès qu'une URL existait mais avec la mauvaise méthode HTTP. Il indique aussi les méthodes autorisées dans `Allow`. Mon routeur maison renvoyait plus directement ses propres branches 404 ou 405, mais sans automatisme aussi complet.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Flight ne fournit ni les règles métier ni la persistance propre à l'application. Les méthodes `Pret::valider()`, `Pret::enregistrer()`, les modèles SQL et la mise en forme des vues restent mon travail.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Flight accélère le développement d'une petite application grâce au routeur, aux objets HTTP et aux vues intégrées. Il peut devenir insuffisant si l'application demande une structure, des validations, des événements ou une intégration plus complète qu'un micro-framework ne fournit pas.

---

## 9. Bilan

- **Une notion maintenant claire** : Composer simplifie réellement le chargement des classes et Flight montre clairement comment routeur, requête, réponse et rendu peuvent être séparés.
- **Une notion encore floue** : les conteneurs d'injection restent conceptuels ; je comprends leur intérêt, mais je n'ai pas réalisé le défi D.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune ligne principale utilisée n'est laissée incomprise. Je peux expliquer l'autoload, les routes, les conversions d'identifiants, les redirections et les rendus.
- **Part du travail assistée par l'IA** (estimation en %) : environ 40 % pour la migration guidée et la rédaction. J'ai vérifié les résultats avec Composer, les tests PHP et `curl`.
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. `docker --version` n'a pas trouvé Docker dans le terminal Windows : `Le terme «docker» n'est pas reconnu comme nom d'applet de commande, fonction, fichier de script ou programme exécutable.`
  2. PHP est disponible en version 8.5.14 et Composer en version 2.11.4.
  3. Docker n'a pas pu être testé avec `docker run hello-world` tant que Docker Desktop ou Docker Engine n'est pas installé et accessible dans PATH.
- **Question à poser en début de séance 6** : comment vérifier que Docker Desktop fonctionne avec les conteneurs Linux et comment lancer une première image liée à l'application PHP ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☑ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☑ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☑ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☑ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Chargement des classes par Composer PSR-4, chargeurs maison supprimés
- [x] Les six routes principales sont déclarées avec Flight
- [x] Aucun accès direct à `$_GET`, `$_POST`, `$_SERVER` dans les contrôleurs
- [x] Modèles de la séance 4 conservés, tests réussis
- [x] Tableau de comparaison complété
- [x] Expérience de lecture du code Flight décrite
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé

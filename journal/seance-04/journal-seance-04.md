# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003229 |
| **Nom et prénom** | TINANIAINA Mario |
| **Date** | 28 décembre 2026 |
| **Durée réelle** | 2 h |
| **Dépôt public** | `Mario3229/m1-pret-materiel` |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | À compléter après le commit |
| **Système et version de PHP** | Windows - PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☑ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☑ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☑ | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | ☑ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

La séance 3 a surtout ajouté un point d'entrée unique et un routeur. Il reste trois limites importantes : les fonctions sont encore globales, les actions mélangent SQL, validation et affichage, et le code est difficile à tester sans lancer toute l'application. La séance 4 doit surtout traiter ces problèmes en introduisant des classes, une séparation modèle/vue/contrôleur et des tests ciblés sur les modèles.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10 min | 1 | J'ai préparé l'arborescence `seance-04/`, déplacé la configuration et étudié les responsabilités des futurs modèles. | Distinguer les données, les règles métier et l'affichage demandait une nouvelle façon d'organiser le code. | J'ai suivi la structure proposée : `Models`, `Controllers`, `Views`, `Core` et `config`. |
| 20 min | 2 | J'ai créé `Database`, les modèles `Equipement`/`Pret`, le chargeur automatique et le nouveau point d'entrée. | La base pouvait être initialisée plusieurs fois, selon l'emplacement de la connexion. | J'ai utilisé une propriété `static` dans `Database::connexion()` pour conserver une seule instance PDO. |
| 40 min | 3 | J'ai ajouté `Request`, `Controller`, `Router` et les trois contrôleurs. J'ai déplacé les gabarits dans `app/Views/`. | Adapter les fonctions PHP historiques aux objets sans modifier les adresses. | Les méthodes des contrôleurs ont repris uniquement les actions de coordination, tandis que le modèle a gardé les données et les règles. |
| 20 min | 4 | J'ai écrit `tests/modeles.php` avec une base SQLite temporaire et plusieurs vérifications. | Empêcher les tests de modifier la vraie base. | J'ai défini `DB_FILE` avant l'inclusion de la configuration, puis supprimé le fichier temporaire à la fin. |
| 15 min | 5 | J'ai ajouté la règle des 14 jours et effectué les audits `grep`. | Vérifier chaque couche, pas seulement le fonctionnement visible. | J'ai limité la validation au modèle `Pret` puis recherché les dépendances interdites. |
| 25 min | 6 | J'ai vérifié les routes, les contrôles HTTP et les scripts demandés. Aucun défi supplémentaire n'a été choisi. | Les dernières vérifications ont besoin d'une base propre. | J'ai relancé `php init.php` avant les tests de l'application. |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Une méthode `static` appartient à la classe et s'appelle sans créer d'objet, par exemple `Equipement::tous()`. Une propriété statique conserve sa valeur pour toutes les utilisations de la classe. La connexion est conservée ainsi pour réutiliser la même instance PDO au lieu d'en ouvrir une à chaque requête. `self::` désigne la classe courante et ses éléments statiques ; `$this->` désigne l'objet courant et ses propriétés ou méthodes d'instance.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> PHP appelle le chargeur automatiquement lorsqu'une classe connue n'a pas encore été chargée. Le chemin est construit à partir de son espace de noms : `App\Models\Pret` devient `app/Models/Pret.php`. Si le fichier porte un autre nom ou si les dossiers ne correspondent pas, PHP ne trouve pas la classe et affiche une erreur « Class not found ».

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> `erreur()` est publique parce que `Router` l'utilise sur une instance anonyme basée sur `Controller`, et plusieurs situations peuvent appeler cette méthode commune. Regrouper la validation dans `Pret` évite de dupliquer les mêmes règles dans les vues ou les contrôleurs. La règle reste donc au même endroit et les tests peuvent la vérifier directement.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Les tests de modèle vérifient surtout l'accès aux données et les règles métier. Ils ne remplacent pas les tests du navigateur pour les formulaires, les en-têtes HTTP, l'affichage Bootstrap, le JavaScript ou le comportement complet des redirections.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> La règle des 14 jours a été ajoutée dans `app/Models/Pret.php`, dans la méthode `valider()`. Aucun autre fichier n'était nécessaire, sauf les tests. Dans la séance 2, cette règle aurait dû être répétée dans plusieurs pages PHP, notamment le formulaire et son traitement. La séparation MVC permet donc une modification centralisée.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 15 vérifications écrites ; 14 validées avant l'ajout du test decompte() | À relancer |
| `grep -rn "Database" app/Controllers app/Views` | Aucun résultat | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucun résultat | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucun résultat | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | `/`, `/equipements`, `/equipements/:id`, `/prets/nouveau` et le retour préservés ; vérification HTTP à réaliser avec le serveur | À vérifier |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : ajout dans `Pret::valider()` de `app/Models/Pret.php` ; la vérification calcule l'écart en jours et refuse toute durée supérieure à 14 jours. Le test est dans `tests/modeles.php`.
- **Même modification dans la séance 2 : fichiers concernés** : il aurait fallu modifier `formulaire.php` pour récupérer les saisies, puis les anciennes pages de traitement contenant la validation et les redirections. Le nombre exact dépendrait des pages utilisées pour créer ou afficher un prêt.
- **Conclusion sur la séparation des responsabilités** : placer la règle dans le modèle centralise le contrôle. Les contrôleurs n'ont plus besoin de connaître cette durée, et tous les modes d'enregistrement passent par le même modèle.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1
- **Partie / niveau** : partie 2 / niveau 2 - chargement automatique des classes.
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes à lire l'arborescence et à comparer `App\Models\Pret` avec le chemin `app/Models/Pret.php`.
- **Prompt envoyé** : demander comment vérifier qu'une conversion espace de noms -> chemin ne charge pas une mauvaise classe.
- **Réponse retenue (résumé)** : laisser `spl_autoload_register()` associer le préfixe `App\` au dossier `app/` et vérifier l'existence du fichier avant `require`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune partie des fichiers n'a été copiée sans lecture ; les noms ont été vérifiés avec les dossiers réels.
- **Vérification effectuée (documentation, test, relecture du code)** : scripts lancés, chargement des modèles testé par `php tests/modeles.php`.
- **Apprentissage (une phrase, avec vos mots)** : le chargeur évite les `require` répétés seulement si les noms de classes, les espaces de noms et les chemins restent cohérents.

### Échange n° 2

- **Partie / niveau** : partie 4 / niveau 2 - tests des modèles.
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes à préparer une base temporaire et à prévoir les tests d'équipements, de validation, d'enregistrement et de retour.
- **Prompt envoyé** : demander comment initialiser une base temporaire sans toucher à la vraie application.
- **Réponse retenue (résumé)** : définir `DB_FILE` avant la configuration, créer la base à partir de `schema.sql`, puis supprimer le fichier temporaire.
- **Réponse rejetée ou modifiée, avec la raison** : aucune confirmation « réussie » n'a été ajoutée au journal sans exécution réelle du script.
- **Vérification effectuée (documentation, test, relecture du code)** : `php tests/modeles.php`, lecture des sorties OK/ÉCHEC et vérification du code de sortie.
- **Apprentissage (une phrase, avec vos mots)** : un test utile doit créer son environnement, vérifier un comportement précis et le nettoyer proprement.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Warning: unlink(...preB742.tmp): Resource temporarily unavailable` dans `tests/modeles.php`, ligne 86 | La classe `Database` gardait encore son instance PDO ouverte au moment de supprimer le fichier SQLite temporaire sous Windows. | J'ai ajouté `$pdo = null; gc_collect_cycles();` avant la suppression pour libérer l'ouverture. | Toujours fermer ou abandonner la connexion active avant de supprimer une base temporaire. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : aucun.
- **Démarche suivie** : le temps disponible a été consacré au cœur de séance, aux tests et à la séparation MVC.
- **Résultat** (captures dans `journal/seance-04/captures/`) : aucun défi réalisé.
- **Limites constatées** : aucune fonctionnalité supplémentaire n'a été ajoutée.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle détient les données, les requêtes SQL et les règles métier. La vue affiche uniquement les données préparées sous forme HTML. Le contrôleur reçoit la requête, sollicite les modèles, puis choisit une vue ou une redirection.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Un contrôleur peut appeler un modèle, mais un modèle ne doit pas connaître le HTML, la requête HTTP ou les contrôleurs. Une vue ne doit ni accéder à `$_GET`, `$_POST` ni appeler `Database`; elle reçoit ses variables du contrôleur.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique reçoit le nom complet d'une classe lorsqu'elle est demandée pour la première fois. Pour `App\Models\Pret`, il retire `App\`, remplace les séparateurs par des barres de dossier et charge `app/Models/Pret.php`.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Les tests évitent de passer par HTTP et permettent d'appeler directement les règles métier avec une base isolée. Ils sont plus rapides à diagnostiquer et garantissent que une modification ne touche pas la vraie base.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode `static` s'appelle sur la classe, comme `Equipement::tous()`. Une méthode d'instance s'appelle sur un objet, comme `$this->vue()` dans un contrôleur. L'application utilise surtout les modèles statiques pour ses opérations simples et les contrôleurs sous forme d'objets.

**6. Deux limites de ce MVC fait maison**

> Ce MVC fait maison ne propose pas de conteneur d'injection de dépendances ni de mécanisme de session, d'authentification ou de gestion avancée des erreurs. Le routeur reste également plus simple que celui d'un framework complet.

---

## 9. Bilan

- **Une notion maintenant claire** : la séparation entre accès aux données dans les modèles, coordination dans les contrôleurs et affichage dans les vues.
- **Une notion encore floue** : l'injection de dépendances entre plusieurs modèles ou services.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune ligne principale utilisée n'est laissée incomprise ; les effets des mises à jour SQL seront relus avant le rendu.
- **Part du travail assistée par l'IA** (estimation en %) : environ 40 % pour l'organisation et la rédaction du journal, avec vérification locale.
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routage par expressions régulières.
  2. La lecture et le nettoyage des paramètres HTTP.
  3. Le rendu des vues et des gabarits.
- **Question à poser en début de séance 5** : quelle bibliothèque simplifie le routage, la validation et le rendu tout en conservant une architecture MVC claire ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☑ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☑ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☑ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé

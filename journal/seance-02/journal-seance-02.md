# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003229 |
| **Nom et prénom** | |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows, PHP 8.5.14 (CLI), PDO SQLite activé |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☒ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| À renseigner | 1 | Le schéma SQLite et la connexion PDO ont été préparés. `php init.php` a ensuite affiché « Base créée : 4 équipements ». | Au premier essai, PDO ne trouvait pas le pilote SQLite. | Activation de `pdo_sqlite` et `sqlite3` dans le `php.ini` utilisé par PHP. |
| À renseigner | 2 | La liste dynamique affiche les équipements, leur état et une recherche par désignation. | Vérification visuelle dans le navigateur encore à faire. | Démarrer le serveur PHP et tester les liens. |
| À renseigner | 3 | Le formulaire et ses validations serveur sont en place. | Les essais du formulaire n'ont pas encore été consignés. | À vérifier dans le navigateur : champs vides, e-mail invalide, dates et prêt valide. |
| À renseigner | 4 | La page détail et l'historique des prêts sont préparés. | Le test d'un identifiant inexistant reste à faire. | La page doit renvoyer le code HTTP 404. |
| À renseigner | 5 | L'en-tête et le pied de page sont partagés avec `require`. | Aucune difficulté relevée pendant la préparation. | Les variables de titre et de navigation sont définies avant l'inclusion. |
| À renseigner | 6 | La recherche préparée et l'affichage échappé sont utilisés dans la version actuelle. | Les expériences volontairement vulnérables ne sont pas encore réalisées. | Les reproduire uniquement en local, puis rétablir les protections. |
| À renseigner | 7 | Le retour de prêt, la recherche et le tableau de bord sont présents dans le brouillon. | Ces ajouts restent à tester dans le navigateur. | Tester chaque fonction avant de décider ce qui sera présenté comme défi réalisé. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> La première exécution crée les tables et insère les quatre équipements. Le script supprime puis recrée les tables à chaque lancement : la seconde exécution repart donc des données d'exemple et efface les éventuels prêts ajoutés entre-temps. `PDO::ERRMODE_EXCEPTION` demande à PDO de signaler les erreurs sous forme d'exceptions, ce qui aide à repérer les problèmes au lieu de les ignorer. Le fichier SQLite est ignoré par Git parce qu'il est généré localement et peut contenir des données qui ne doivent pas être partagées ; le schéma et le script d'initialisation suffisent pour le recréer.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> `<?= ... ?>` est une écriture courte de l'affichage (`echo`) en PHP. Le cast `(int)` convertit l'identifiant en nombre avant de le mettre dans l'URL ; cela évite d'y insérer une valeur inattendue. Pour afficher du texte, il faut quand même l'échapper avec `e()`/`htmlspecialchars`.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Après l'enregistrement, la redirection renvoie le navigateur vers une page en GET. Si j'actualise cette page, le navigateur ne renvoie pas le formulaire : je ne crée donc pas le même prêt une deuxième fois. Sans redirection, F5 peut renvoyer le POST et le navigateur peut afficher une demande de confirmation.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Je n'ai pas compté précisément les lignes communes avant de les déplacer : il me reste à faire ce comptage dans les pages de la séance 1. `include` émet un avertissement si le fichier manque et le script peut continuer, alors que `require` arrête l'exécution avec une erreur fatale. Le partage de variables est pratique, mais fragile : le fichier inclus dépend de variables définies ailleurs et une faute de nom peut casser l'affichage.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Non. La requête préparée protège les valeurs envoyées à SQL, mais ne rend pas sûr leur affichage dans une page HTML. `htmlspecialchars` encode les caractères spéciaux pour le contexte HTML et aide à éviter une XSS. Les deux protections répondent à des problèmes différents, donc elles ne se remplacent pas.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | À tester dans le navigateur ; ne pas recopier le résultat attendu comme un résultat observé. | À confirmer |
| E-mail invalide | À tester dans le navigateur. | À confirmer |
| Retour antérieur à la sortie | À tester dans le navigateur. | À confirmer |
| Prêt valide : prêt enregistré, état de l'équipement modifié | À tester dans le navigateur, puis vérifier la page détail et la liste. | À confirmer |
| Actualisation (F5) après enregistrement | À tester après un prêt réussi. | À confirmer |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | À tester localement ; le serveur doit refuser le prêt. | À confirmer |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (exemple vulnérable à tester) : `$sql = "SELECT * FROM equipements WHERE designation = '" . $q . "'";`
- **Recherche normale** (valeur saisie et résultat) : À tester et noter.
- **Recherche `' OR '1'='1`** : avec la requête ci-dessus, la condition devient `designation = '' OR '1'='1'` et peut renvoyer toutes les lignes. À vérifier dans l'application locale ; le résultat dépend de la manière exacte dont la recherche est construite.
- **Correction appliquée** : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation = :q'); $requete->execute(['q' => $q]);`
- **Résultat après correction** : À tester. La saisie est traitée comme une valeur de recherche, pas comme une partie de la commande SQL.

### Expérience B : faille XSS

- **Ligne de code sans échappement** (version vulnérable à tester en local) : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>` (essai à faire uniquement dans l'application locale).
- **Comportement observé dans la page** : À noter après le test ; ne pas présenter un résultat prévu comme une observation réelle.
- **Explication** : sans échappement, le navigateur interprète le texte enregistré comme du HTML/JavaScript. Avec une sortie échappée, le contenu est affiché comme du texte.
- **Correction appliquée et résultat** : afficher `<?= e($pret['emprunteur']) ?>`, puis recharger la page et noter ce qui se passe.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Mise en place du projet, niveau 3 (brouillon généré puis à relire).
- **Essai seul avant le prompt** (durée, résultat) : Non chronométré ; le dossier de séance 2 n'était pas encore créé.
- **Prompt envoyé** : « creer les fichiers du sceance-002 »
- **Réponse retenue** (résumé) : Création des pages PHP, du schéma SQLite, de la connexion PDO, du formulaire, de la page détail et des fichiers communs.
- **Réponse rejetée ou modifiée**, avec la raison : J'ai gardé les tests et les réponses personnelles du journal à compléter plutôt que de prétendre les avoir faits.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : L'initialisation SQLite a été exécutée ensuite et a créé quatre équipements. Les tests navigateur restent à faire.
- **Apprentissage** (une phrase, avec vos mots) : Un code généré doit être relu et testé ; le fait qu'il soit écrit ne prouve pas qu'il fonctionne dans tous les cas.

### Échange n° 2

- **Partie / niveau** : Installation et configuration de PHP, niveau 1.
- **Essai seul avant le prompt** : La commande `php` n'était pas reconnue dans le terminal.
- **Prompt envoyé** : « j'ai deja installer php 8.5 comment le faire marcher »
- **Réponse retenue** : Recherche de l'exécutable PHP, ajout de son dossier au `PATH` utilisateur et activation des extensions SQLite dans `php.ini`.
- **Réponse rejetée ou modifiée** : L'hypothèse initiale d'une installation absente a été corrigée : PHP était bien installé, mais son pilote SQLite n'était pas chargé.
- **Vérification effectuée** : PHP 8.5.14 a été lancé par son chemin complet ; `pdo_sqlite` et `sqlite3` apparaissent dans `php -m`, puis `php init.php` a affiché `Base créée : 4 équipements`.
- **Apprentissage** : Installer PHP ne suffit pas toujours ; il faut aussi vérifier le `PATH` et les extensions nécessaires au projet.

### Échange n° 3

- **Partie / niveau** : Journal de séance, aide à la rédaction.
- **Essai seul avant le prompt** : À renseigner si un essai a été fait avant la demande.
- **Prompt envoyé** : « effectuer le journal-seance-02.md et humaniser »
- **Réponse retenue** : Réponses techniques reformulées dans un ton plus personnel, avec les informations vérifiées et les tests non réalisés clairement distingués.
- **Réponse rejetée ou modifiée** : Les informations personnelles inconnues et les observations de tests non effectués n'ont pas été inventées.
- **Vérification effectuée** : Comparaison avec le contenu du projet et le résultat réel de `php init.php`.
- **Apprentissage** : Un journal peut être rédigé clairement sans transformer une hypothèse en résultat observé.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Fatal error: Uncaught PDOException: could not find driver in C:\Users\Mario\Documents\S7\SEANCE\seance-02\inc\db.php:6` | Le PHP lancé n'avait pas chargé le pilote PDO SQLite (`pdo_sqlite`). | Création/configuration du `php.ini` de cette installation, avec `extension_dir = "ext"`, `extension=pdo_sqlite` et `extension=sqlite3`. Après activation, `php init.php` a affiché `Base créée : 4 équipements`. | Vérifier `php --ini` et `php -m` avant d'utiliser PDO avec SQLite ; la bonne installation de PHP doit charger le bon fichier `php.ini`. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : À confirmer après les essais ; le brouillon contient des éléments des défis A, B et D.
- **Démarche suivie** : Le retour de prêt utilise un POST et une transaction ; la recherche préparée filtre par désignation ; l'accueil regroupe les équipements par état.
- **Résultat** (captures dans `journal/seance-02/captures/`) : Pas encore testé dans le navigateur et aucune capture n'a été ajoutée.
- **Limites constatées** : Ces ajouts doivent être testés avant de les présenter comme des fonctionnalités validées.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> À rédiger de mémoire, sans reprendre la réponse ci-dessus : indiquez ce que vous avez compris et un exemple de GET (recherche ou identifiant dans l'URL) et de POST (envoi du formulaire).

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> À rédiger de mémoire, sans IA.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> À rédiger de mémoire, sans IA.

**4. Pourquoi rediriger après un POST réussi ?**

> À rédiger de mémoire, sans IA.

**5. Différence entre `include` et `require`**

> À rédiger de mémoire, sans IA.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> À rédiger de mémoire, sans IA.

---

## 9. Bilan

- **Une notion maintenant claire** : À compléter avec une notion que je peux expliquer sans aide.
- **Une notion encore floue** : À compléter après les tests.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : À repérer en relisant les fichiers.
- **Part du travail assistée par l'IA** (estimation en %) : Importante pour le premier brouillon des fichiers et ce journal ; à estimer honnêtement selon le code conservé et modifié.
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le SQL et le HTML sont présents dans les mêmes pages.
  2. Plusieurs pages doivent partager la connexion et les fonctions d'affichage.
  3. Les paramètres et les données de formulaire doivent être validés à plusieurs endroits.
- **Question à poser en début de séance 3** : À formuler à partir d'une difficulté réellement rencontrée.

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☒ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur (testé : 4 équipements)
- [x] Le fichier `data/pret.sqlite` est ignoré par Git
- [x] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé

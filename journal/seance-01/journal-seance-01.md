# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003229 |
| **Nom et prénom** | |
| **Date** | |
| **Durée réelle** | |
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☒ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| À renseigner | 1 | J'ai commencé par organiser le dossier du projet et préparer les pages HTML. | Le nom du dossier de départ ne correspondait pas exactement à celui demandé. | J'ai remis le dossier au nom `seance-01`. |
| À renseigner | 2 | J'ai créé les pages d'accueil, de liste, de détail et de formulaire pour le prêt de matériel. | Il fallait garder des liens cohérents entre plusieurs pages. | J'ai vérifié les liens locaux et corrigé ceux qui ne pointaient pas vers le bon fichier. |
| À renseigner | 3 | J'ai structuré le formulaire avec des champs nommés et leurs étiquettes. | Il est facile de confondre l'identifiant d'un champ et le nom envoyé avec le formulaire. | J'ai relié chaque `label` à son champ avec `for` et `id`, et donné un `name` aux champs à envoyer. |
| À renseigner | 4 | J'ai utilisé les composants et la grille Bootstrap pour organiser les pages. | Il fallait que la mise en page s'adapte aux petits écrans. | J'ai utilisé les classes responsive de Bootstrap ; les tests à plusieurs largeurs restent à refaire et à documenter. |
| À renseigner | 5 | J'ai ajouté une feuille CSS personnelle pour reprendre les couleurs de la charte ITU. | Les styles personnalisés doivent s'appliquer après ceux de Bootstrap. | La feuille `css/style.css` est chargée après Bootstrap. |
| À renseigner | 6 | J'ai préparé l'application pour une vérification sur téléphone, tablette et ordinateur. | Les essais dans le navigateur, la validation HTML et les captures ne sont pas consignés ici. | À compléter après avoir effectué ces vérifications. |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> `meta viewport` indique au navigateur d'utiliser la largeur réelle de l'appareil pour afficher la page, au lieu de réduire une page conçue pour un écran large. `thead` contient l'en-tête du tableau et `tbody` ses lignes de données ; cette séparation rend le code plus clair et aide les outils du navigateur et d'accessibilité à comprendre le tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> `id` identifie un élément précis dans la page, notamment pour relier un `label` à son champ. `name` est le nom de la donnée envoyée avec le formulaire ; côté PHP, c'est lui qui permet de la retrouver dans `$_POST`, par exemple `$_POST['emprunteur']`.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Dans ces pages, `navbar-expand-lg` contrôle le seuil : la navigation est repliée sous le point de rupture `lg` de Bootstrap, soit 992 px, et s'affiche en version développée à partir de cette largeur.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Création des premières pages, niveau 3 (brouillon généré puis relu).
- **Essai seul avant le prompt** (durée, résultat) : Durée non notée ; à compléter si je m'en souviens.
- **Prompt envoyé** : J'ai transmis les consignes du projet pour obtenir une première version des pages HTML et du CSS. Je n'ai pas conservé la formulation exacte du prompt.
- **Réponse retenue** (résumé) : Une première structure pour l'accueil, la liste, la fiche détail, le formulaire et la feuille de style.
- **Réponse rejetée ou modifiée**, avec la raison : J'ai adapté les couleurs à la charte ITU et contrôlé les liens locaux. Je n'ai pas noté d'autre modification précise.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Les liens locaux ont été contrôlés. Les essais responsive et la validation HTML restent à faire ou à consigner.
- **Apprentissage** (une phrase, avec vos mots) : L'IA m'a aidé à démarrer, mais je dois relire le HTML et tester les pages pour savoir si je comprends le résultat et s'il répond aux consignes.

Je n'ai pas consigné d'autre échange pour cette séance. Si j'ai utilisé l'IA davantage, je dois ajouter les échanges manquants avec mes propres souvenirs.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le dossier de travail avait un nom différent de celui attendu dans les consignes. | Une différence d'orthographe dans le nom du dossier rendait l'organisation moins claire. | Le dossier du projet a été renommé `seance-01`. | Vérifier les noms des dossiers et des fichiers avec l'arborescence demandée avant de commencer. |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B — reprendre la charte ITU.
- **Démarche suivie** : Dans `css/style.css`, j'ai défini le bleu `#222E76` comme couleur principale et le vert `#76B729` pour reprendre la charte. J'ai aussi adapté les couleurs des boutons et des liens.
- **Résultat** (captures dans `journal/seance-01/captures/`) : La feuille de style contient ces couleurs. Ajouter les captures demandées après avoir vérifié l'affichage dans le navigateur.
- **Limites constatées** : Les couleurs et les pages doivent encore être revérifiées sur les différentes tailles d'écran ; l'apparence seule ne confirme pas que le HTML est valide.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> J'ai utilisé `header` pour l'en-tête, `nav` pour les liens de navigation, `main` pour le contenu principal et `footer` pour le pied de page. Ces balises décrivent le rôle des différentes zones.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Relier `label` et champ avec `for` et `id` permet de sélectionner le champ en cliquant sur son étiquette. Cela aide aussi les technologies d'assistance à associer le bon texte au contrôle.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, `col-md-6` occupe toute la largeur disponible, car l'écran est sous le seuil `md` (768 px). À 900 px, deux éléments `col-md-6` peuvent se placer côte à côte, chacun prenant la moitié de la ligne.

**4. Différence entre `container` et `container-fluid`**

> `container` centre le contenu et limite sa largeur selon le point de rupture. `container-fluid` prend toute la largeur disponible.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> La priorité dépend de la cascade CSS, notamment de l'ordre de chargement, de la spécificité et de `!important`. Dans nos pages, `style.css` est chargé après Bootstrap ; à spécificité égale, une règle personnalisée peut donc remplacer une règle Bootstrap.

**6. Intérêt et coût d'un framework CSS**

> Un framework CSS comme Bootstrap permet de construire plus vite une mise en page cohérente et responsive. En contrepartie, il faut apprendre ses classes et conventions, charger son CSS et parfois adapter son code pour obtenir un style très personnalisé.

---

## 7. Bilan

- **Une notion maintenant claire** : Le rôle de `id` et de `name` dans un formulaire : l'un identifie le champ dans la page, l'autre nomme la donnée envoyée.
- **Une notion encore floue** : À compléter après avoir repris les pages et effectué les tests responsive.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : À repérer pendant la relecture personnelle du code.
- **Part du travail assistée par l'IA** (estimation en %) : L'IA a fourni une première version des pages et du CSS ; noter une estimation réaliste après avoir vérifié ce qui a été conservé ou modifié.
- **Question à poser en début de séance 2** : À formuler à partir d'une difficulté rencontrée en relisant ou en testant le projet.

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur (validation à effectuer ou à consigner)
- [x] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé

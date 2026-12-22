# Journal de séance 01

**Numéro ETU : ETU003229**

## Ce que j'ai réalisé

Pendant cette première séance, j'ai créé les différentes pages de l'application de prêt de matériel dans le dossier `seance-01`.

J'ai commencé par préparer la structure du projet, puis j'ai construit quatre pages : l'accueil, la liste des équipements, le formulaire de nouveau prêt et la fiche détaillée d'un équipement. J'ai utilisé Bootstrap pour organiser les éléments de chaque page, tout en gardant une feuille de style personnelle pour adapter les couleurs à la charte ITU.

## Captures d'écran

J'ai prévu de tester les pages à trois tailles d'écran : téléphone, tablette et ordinateur. Les captures correspondantes sont rangées dans le dossier `captures` du journal.

Lors des tests, je vérifierai que la navigation reste utilisable sur mobile, que le tableau ne déborde pas de l'écran et que les dates du formulaire sont côte à côte lorsque la largeur est suffisante.

## Ce que j'ai compris

### La page liste

La balise `meta viewport` indique au navigateur d'afficher la page à la largeur réelle de l'appareil. Sans elle, une page mobile peut être affichée avec une largeur trop grande puis réduite automatiquement.

J'ai séparé les titres du tableau avec `thead` et ses données avec `tbody`. Cette organisation rend le tableau plus lisible pour le navigateur, facilite sa mise en forme et donne une meilleure compréhension aux outils d'accessibilité.

### Le formulaire

L'attribut `id` sert à identifier un contrôle HTML précis. Avec `for`, il permet de relier un `label` à son champ : ainsi, cliquer sur le texte du label place le curseur dans le champ correspondant.

L'attribut `name`, lui, sert lors de l'envoi des informations du formulaire. En PHP, les données envoyées avec la méthode `post` pourront être récupérées grâce à ce nom, par exemple `$_POST["emprunteur"]`.

J'ai vérifié que chaque champ possède un label associé, qu'il est placé dans le formulaire avec un nom explicite et que les champs importants utilisent `required`.

### L'affichage sur petit écran

Pour la navigation, la classe `navbar-expand-lg` permet de replier le menu sous la largeur de 992 px. En dessous, le bouton représenté par les trois barres permet d'afficher les liens.

Le tableau est placé dans une zone `table-responsive` pour éviter qu'il élargisse toute la page sur un petit écran. Les champs de date prennent chacun une colonne complète sur mobile grâce à `col-12`, puis sont placés côte à côte avec `col-md-6` à partir de la taille moyenne.

## Utilisation de l'IA

J'ai utilisé un assistant IA pendant cette séance. Je lui ai donné les consignes du projet pour obtenir une première version des pages HTML et du CSS.

J'ai repris ces propositions dans mon projet. Les liens locaux entre les pages ont été contrôlés, mais je dois encore ouvrir le site dans un navigateur, tester les différentes tailles d'écran et valider le HTML. Je dois aussi relire le code pour être capable d'expliquer les balises et les classes Bootstrap utilisées.

Cette aide m'a permis d'avancer sur la structure des pages. J'ai retenu qu'il faut vérifier les propositions de l'IA, comprendre le code avant de le garder et noter clairement l'aide reçue plutôt que de présenter le travail comme entièrement réalisé sans assistance.

## Défi choisi

J'ai choisi le défi B : la charte ITU.

Dans la feuille `css/style.css`, j'ai défini le bleu `#222E76` comme couleur principale, puis j'ai utilisé le vert `#76B729` pour les éléments associés à la charte. Ces couleurs remplacent certains paramètres de Bootstrap afin que les boutons principaux et les liens correspondent à l'identité demandée.

## Auto-évaluation

1. J'ai utilisé `header` pour l'en-tête, `nav` pour la navigation, `main` pour le contenu principal et `footer` pour le pied de page.
2. Associer un `label` à un champ avec `for` et `id` permet à l'utilisateur de cliquer sur l'étiquette pour sélectionner le champ. Cela améliore aussi l'accessibilité.
3. Sur un écran de 500 px, `col-md-6` reste sur toute la largeur disponible, car la taille moyenne commence à 768 px. Sur un écran de 900 px, chaque élément occupe la moitié de la largeur.
4. `container` conserve une largeur maximale centrée et change selon les tailles d'écran. `container-fluid` prend toute la largeur disponible.
5. Quand Bootstrap et la feuille personnelle donnent une propriété différente, la priorité dépend de l'ordre de chargement et de la spécificité des règles. Ma feuille est chargée après Bootstrap, ce qui permet à mes couleurs personnalisées d'être appliquées.
6. Bootstrap facilite la création d'une interface cohérente, responsive et accessible. En contrepartie, il faut apprendre ses classes, respecter sa structure et accepter que ses composants imposent certaines conventions.

## Difficultés et solutions

Au début, le dossier existant avait une orthographe différente de celle demandée. Je l'ai donc renommé `seance-01` afin d'obtenir une structure claire et conforme aux consignes.

J'ai également vérifié les liens internes entre les pages. Ils doivent tous pointer vers un fichier existant : les liens locaux de l'accueil, de la liste, du formulaire et du détail ont été contrôlés.

# Préparation à la séance 2 - PHP

**Numéro ETU : ETU003229**

## Vérification de PHP

À effectuer avant la séance 2 :

```bash
php --version
```

PHP doit afficher sa version ainsi que les informations de compilation.

## Commande de démarrage local

Depuis la racine du dépôt :

```bash
cd seance-01
php -S localhost:8000
```

Puis ouvrir `http://localhost:8000` dans le navigateur.

## Notes utiles

- `id` sert à identifier un élément côté HTML et à le relier à son `label`.
- `name` fournit le nom envoyé au serveur.
- Le formulaire utilise `method="post"`, donc les données saisies pourront être récupérées par `$_POST["name"]` en PHP.

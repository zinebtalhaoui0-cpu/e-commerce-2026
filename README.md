# TP – Formulaire Symfony avec personnalisation Twig

**Étudiant** : Zineb Talhaoui  
**Groupe** : E

## Objectif du projet
Transformer une page HTML statique de produit en une application Symfony dynamique intégrant :
- Des formulaires Symfony personnalisés
- Des templates Twig
- Bootstrap 5.3

## Structure du projet

| Fichier | Rôle |
|---------|------|
| `src/Entity/Product.php` | Entité Produit (8 champs) |
| `src/Form/OrderType.php` | Formulaire de commande (quantité, couleur) |
| `src/Controller/ProductController.php` | Contrôleur de la page produit |
| `templates/product/index.html.twig` | Template d’affichage du produit |

## Fonctionnalités implémentées
- Mise en forme des champs de formulaire avec Bootstrap
- Messages flash de notification utilisateur
- Interface responsive
- Validation des données saisies

## Exécution du projet
1. Lancer la commande `make start`
2. Accéder à l’URL `http://localhost/product`
3. Remplir le formulaire pour ajouter le produit au panier

## Stack technique
- Symfony 7
- Doctrine ORM
- Twig
- Bootstrap 5.3
- Symfony Form Component

## Remarque
Toutes les exigences du TP ont été respectées et pleinement implémentées.
# Restau PHP 🍽️

Bienvenue dans le projet **Restau PHP**, une application de gestion de restaurant moderne construite avec le framework Symfony.

## 🚀 Fonctionnalités

L'application propose plusieurs interfaces dédiées pour une gestion fluide du restaurant :

-   **Interface Admin** : Gestion complète du menu, des utilisateurs et des paramètres du restaurant.
-   **Interface Serveur** : Prise de commandes simplifiée et suivi en temps réel.
-   **Interface Cuisine** : Affichage et gestion de la préparation des plats.
-   **Interface Propriétaire** : Statistiques et aperçu global de l'activité.

## 🛠️ Stack Technique

-   **Backend** : PHP 8.2+ & Symfony 7.4
-   **Frontend** : Twig, CSS (Vanilla), JavaScript, Stimulus & Turbo
-   **Base de données** : Doctrine ORM (MySQL/PostgreSQL)
-   **Sécurité** : Gestion des rôles et sessions Symfony

## ⚙️ Installation

1.  **Cloner le dépôt** :
    ```bash
    git clone https://github.com/sarasa2006/php-projet.git
    cd php-projet
    ```

2.  **Installer les dépendances** :
    ```bash
    composer install
    ```

3.  **Configurer la base de données** :
    Modifiez le fichier `.env` ou créez un `.env.local` pour configurer votre `DATABASE_URL`.

4.  **Créer la base de données et les migrations** :
    ```bash
    php bin/console doctrine:database:create
    php bin/console doctrine:migrations:migrate
    ```

5.  **Lancer le serveur de développement** :
    ```bash
    symfony serve
    ```

---
*Projet développé dans le cadre d'un apprentissage sur Symfony.*

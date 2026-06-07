Ce projet est un site WordPress transformé en **SPA (Single Page Application)** intégrant une API d'actualités externe via **NewsAPI**.

---

## 🚀 Objectif

- Créer un site WordPress dynamique.
- Ajouter une architecture SPA (navigation fluide sans rechargement de page).
- Afficher des actualités en temps réel via une API externe.
- Ajouter un système de filtrage performant (par catégories et par recherche textuelle).
- Utiliser **Docker** pour standardiser et isoler l'environnement de développement.

---

## ⚙️ Stack Technique

- **WordPress** (CMS Backend)
- **PHP** (Création de routes REST API custom)
- **JavaScript (ES6+)** (Moteur de la SPA + requêtes Fetch API)
- **HTML5 / CSS3** (Structure et stylisation)
- **NewsAPI** (Source de données d'actualités externes)
- **Docker** (Multi-conteneurs : MySQL, WordPress, Mailhog)

---

🌍 API externe (NewsAPI)

Ce projet utilise une API externe pour récupérer des actualités sur la Belgique.

L’API utilisée est : NewsAPI

Elle permet d’obtenir des articles de presse récents provenant de différentes sources en ligne.

⚙️ Fonctionnement
Le site WordPress envoie une requête HTTP vers NewsAPI via wp_remote_get()
La requête demande des articles contenant le mot-clé "belgium"
L’API renvoie une réponse au format JSON contenant les articles
Le projet filtre et récupère uniquement les données utiles (titre, description, lien, date)
Ces données sont exposées via une route REST WordPress :
/wp-json/custom/v1/news
📡 Exemple de requête utilisée
https://newsapi.org/v2/everything?q=belgium&pageSize=5&sortBy=publishedAt&apiKey=XXX

---

## 🐳 Lancer le projet

### 1. Démarrer les conteneurs Docker

Exécutez la commande suivante à la racine du projet pour lancer l'environnement en arrière-plan :

Résultat du codeFile README.md successfully generated.

```bash
docker compose up -d





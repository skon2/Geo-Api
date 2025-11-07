# 🌍 GeoFilter API — Filtrage géographique des annonces

## 📘 Description

**GeoFilter API** est un microservice RESTful développé avec **Symfony**. Il permet de filtrer dynamiquement des annonces selon la localisation de l’utilisateur et la zone de couverture des annonces. Grâce au calcul de distance géographique (formule de Haversine), l’API retourne uniquement les annonces situées dans le rayon de recherche de l’utilisateur.

---

## 🚀 Fonctionnalités principales

* 📍 Filtrage géographique basé sur la distance (Haversine)
* 🔑 Authentification par **API Key** ou **JWT**
* ⏱️ Limitation de requêtes (Rate Limiter)
* 📊 Pagination et tri par score de proximité
* ⚙️ Architecture microservice indépendante

---

## 🧩 Exemple de requête

**POST** `/api/filter-annonces`

### Corps JSON :

```json
{
  "user_location": {
    "latitude": 36.8065,
    "longitude": 10.1815,
    "search_radius_km": 20
  },
  "annonces": [
    {
      "id": "a123",
      "latitude": 36.8,
      "longitude": 10.1,
      "coverage_radius_km": 15
    },
    {
      "id": "a456",
      "latitude": 37.0,
      "longitude": 9.9,
      "coverage_radius_km": 5
    }
  ]
}
```

### Réponse JSON :

```json
{
  "matching_annonces": ["a123"]
}
```

---

## 🧮 Algorithme utilisé

L’API utilise la **formule de Haversine** pour calculer la distance entre deux points géographiques (latitude, longitude) :

```
d = 2 * R * asin(√(sin²((Δlat)/2) + cos(lat1) * cos(lat2) * sin²((Δlon)/2)))
```

* **R** = 6371 km (rayon moyen de la Terre)
* Le résultat est comparé à la somme des rayons de recherche et de couverture.

---

## 🧱 Architecture générale

* **Backend :** Symfony 7
* **Langage :** PHP 8+
* **Cache :** Redis ou Cache Pool Symfony
* **Sécurité :** API Key + Rate Limiter
* **Tests :** Postman / PHPUnit

---

## 🗄️ Exemple de tables de base de données

### Table `annonce`

| Champ              | Type         | Description              |
| ------------------ | ------------ | ------------------------ |
| id                 | INT (PK)     | Identifiant de l’annonce |
| titre              | VARCHAR(255) | Titre de l’annonce       |
| latitude           | FLOAT        | Latitude de l’annonce    |
| longitude          | FLOAT        | Longitude de l’annonce   |
| coverage_radius_km | FLOAT        | Rayon de couverture      |

---

## 🧰 Installation

```bash
# 1️⃣ Cloner le projet
git clone https://github.com/<username>/geo-filter-api.git
cd geo-filter-api

# 2️⃣ Installer les dépendances
composer install

# 3️⃣ Créer la base de données
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# 4️⃣ Lancer le serveur
symfony serve -d
```

---

## 🔐 Sécurité & Limitation

L’API inclut :

* Un système **Rate Limiter** configurable (`framework.rate_limiter.api_filter`)
* Un **message user-friendly** en cas de dépassement de limite :

  > “Vous avez atteint la limite de requêtes. Veuillez réessayer dans quelques secondes.”

---

## 📈 Diagrammes UML

* **Use Case** : Interaction entre l’utilisateur, l’API et la base de données.
* **Sequence Diagram** : Décrit le flux complet entre le client, le contrôleur et le service de filtrage.

---

## 💡 Auteur

👤 **Skander Bardaoui**
🎓 Étudiant ingénieur en Business Intelligence & Data Science
📍 Tunisie
💬 Passionné par l’IA, les API et le traitement géospatial.

---

## 🏁 Licence

Projet open-source distribué sous licence **MIT**.

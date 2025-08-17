# Italian Address Registry

[![Docker](https://img.shields.io/badge/Docker-2496ED?logo=docker&logoColor=white)](https://www.docker.com/)
[![Symfony](https://img.shields.io/badge/Symfony-000000?logo=symfony&logoColor=white)](https://symfony.com/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-336791?logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)
[![OpenAPI 3](https://img.shields.io/badge/OpenAPI-3.0-85EA2D?logo=openapiinitiative&logoColor=black)](openapi.json)

An **OpenAPI-compatible REST API** providing hierarchical and structured territorial data for **Italy**, built on datasets from official government sources and open data providers.

It aggregates and standardizes information about **areas, regions, provinces, cities, ZIP codes, streets, and street numbers** for nationwide coverage, in a semi-normalized Postgres database.

---

## ✨ Key Features

- **OpenAPI 3** compliant REST API
- Comprehensive hierarchical structure:
    - Areas
    - Regions
    - Provinces
    - Cities / Localities
    - ZIP codes
    - Streets
    - Street numbers
- Nationwide coverage for all of Italy
- Data sources:
    - **ISTAT** (territorial entities)
    - **ANNCSU** (streets and street maps)
    - **OpenStreetMap** (ZIP codes)
- **Automatic data updater** for keeping datasets fresh
- Built-in **Swagger UI** for API exploration

---

## 🛠 Tech Stack

- **Docker** for containerization
- **Symfony 7.3** with **Doctrine** ORM
- **PostgreSQL** as the primary database
- **Python 3 microservice** (`osm-postcodes`) for extracting ZIP codes from Geofabrik OSM data
- Optional: **pgAdmin** for database management

---

## ⚠ Note about the ZIP codes accuracy

ZIP code data is sourced from **OpenStreetMap**, which contains some inaccuracies.  
In Italy, **Poste Italiane** is the official ZIP code authority but does not release public datasets, thus a reliable dataset is not readily available.

To improve the accuracy in the API data, a **correction dataset** is planned to supplement OSM’s ZIP code information.

---

## 📦 Requirements

- **Docker**
- At least **2 GB RAM**
- **18 GB** free disk space:
    - ~8 GB for PostgreSQL database
    - ~10 GB for datasets and temporary files

---

## 🚀 Installation

```bash
git clone <repository-url>
cd italian-address-registry

# Configure environment variables
cp .env.example .env
# ...edit as needed

# Start the stack
docker compose -f docker-compose.yml up -d
# Or include pgAdmin:
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d

# Install packages
docker compose exec app composer install

# Run database migrations
docker compose exec app php bin/console doctrine:migrations:migrate
```

## 🔄 Updating & Loading Datasets

Different datasets use different synchronization strategies:

- Low-volume (territorial entities, ZIP codes): ORM-level import
- High-volume (streets, street numbers): raw Postgres import with SQL-level sync

### Commands:

```bash
# Import territorial entities
docker compose exec app php bin/console app:import:administrative-units

# Import streets (may take a while)
docker compose exec app php bin/console app:import:streets

# Import ZIP codes from OSM
docker compose exec app php bin/console app:import:zip-codes
```

## 📜 OpenAPI Specification

See [openapi.json](openapi.json)

### 🗄 Database Diagram

![diagramdb.png](docs/diagramdb.png)


Have any suggestions or have specific requirements? Feel free to open an issue.


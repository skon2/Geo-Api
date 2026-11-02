<p align="center">
  <img src="docs/banner.svg" width="100%" alt="GeoFilter API banner" />
</p>

<p align="center">
  <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=22&pause=1200&color=3B82F6&center=true&vCenter=true&width=760&lines=Find+listings+around+you;Symfony+%2B+API+Platform;Haversine+distance+filtering" alt="Typing tagline" />
</p>

<p align="center">
  <img src="https://img.shields.io/github/languages/top/Skander-Bardaoui/Geo-Api?style=flat-square&color=3B82F6" alt="" />
  <img src="https://img.shields.io/github/stars/Skander-Bardaoui/Geo-Api?style=flat-square&color=3B82F6" alt="" />
  <img src="https://img.shields.io/github/last-commit/Skander-Bardaoui/Geo-Api?style=flat-square&color=93C5FD" alt="" />
  <img src="https://img.shields.io/badge/status-Academic-3B82F6?style=flat-square" alt="" />
</p>

## Overview

A RESTful microservice built with Symfony and API Platform that filters listings by the user’s location and each listing’s coverage area. Distances are computed with the Haversine formula, so only listings inside the requested radius are returned.

## Highlights

- Distance-based filtering with the Haversine formula
- API key or JWT authentication
- REST API documented through API Platform
- Doctrine ORM and migrations
- Docker Compose development stack

## Tech stack

<p align="center">
  <img src="https://skillicons.dev/icons?i=symfony,php,postgres,docker,git&theme=dark&perline=8" alt="Tech stack" />
</p>

## Getting started

**Prerequisites:** PHP 8.2+, Composer, a database and Docker (optional).

```bash
composer install
# configure DATABASE_URL in .env
php bin/console doctrine:migrations:migrate
symfony serve -d
```

## Documentation

- [Original project documentation](docs/README_ORIGINAL.md)

---

<p align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:3B82F6,100:0A0A0C&height=110&section=footer" alt="footer" width="100%" />
</p>

<p align="center">
  Built by <a href="https://github.com/Skander-Bardaoui"><b>Skander Bardaoui</b></a> ·
  <a href="https://skander-bardaoui.netlify.app/">Portfolio</a> ·
  <a href="https://github.com/Skander-Bardaoui?tab=repositories">All repositories</a>
</p>

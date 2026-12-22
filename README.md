# IMR Digital — Site vitrine & back-office

Site de l'éditeur de logiciels **IMR Digital** (Web · Mobile · Solutions), avec une landing page dédiée à chacun des cinq logiciels — **GESKO**, **Distri**, **Rapido**, **DocuCore**, **Sahel Fuel** — et une administration complète.

- **Back-end** : Laravel 13 (PHP 8.3+), MySQL 8.4 (SQLite possible en local)
- **Administration** : Filament 5 (`/admin`)
- **Front-end** : Blade, CSS et JavaScript natifs (aucune compilation, aucune dépendance Node)
- **Déploiement** : Docker (Nginx + PHP-FPM + worker + planificateur dans une image, MySQL, Mailpit)

---

## Démarrage rapide (Docker)

```bash
cp .env.example .env
# Renseigner ADMIN_PASSWORD (sinon un mot de passe est généré et affiché dans les logs)
docker compose run --rm --no-deps app php artisan key:generate --show   # copier la clé dans APP_KEY
docker compose --profile dev up -d --build
```

| Service | URL |
|---|---|
| Site | http://localhost:8080 |
| Administration | http://localhost:8080/admin |
| Mailpit (e-mails de test, profil `dev`) | http://localhost:8025 |

Au premier lancement, le conteneur attend MySQL, applique les migrations, puis charge le contenu initial (logiciels, services, compte administrateur). Aucun contenu fictif n'est chargé, quel que soit l'environnement.

Pour remplir un environnement local avec des témoignages, versions, articles et demandes **fictifs** :

```bash
php artisan db:seed --class=DemoContentSeeder
```

Commandes utiles :

```bash
docker compose logs -f app                       # journaux (Nginx, PHP, worker, planificateur)
docker compose exec app php artisan <commande>   # artisan dans le conteneur
docker compose exec app php artisan backup:run   # sauvegarde manuelle de la base
docker compose up -d --build                     # déployer une nouvelle version
```

Volumes persistants : `mysql` (base de données) et `storage` (fichiers téléversés, sauvegardes).

### Production

1. `.env` : `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`, des mots de passe forts (`DB_PASSWORD`, `DB_ROOT_PASSWORD`, `ADMIN_PASSWORD`).
2. Configurer un vrai serveur SMTP (`MAIL_*`) et lancer sans le profil `dev` : `docker compose up -d --build`.
3. Placer un proxy TLS (Traefik, Caddy, Nginx, Cloudflare…) devant le port `APP_PORT`.

## Sans Docker (développement)

```bash
composer install
cp .env.example .env            # puis DB_CONNECTION=sqlite et MAIL_MAILER=log
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Tests (SQLite en mémoire) : `php artisan test`.

---

## Le site public

| Page | Contenu |
|---|---|
| Accueil | Hero « le cahier » (une page de crédits écrite à la main, puis la même liste dans GESKO), logiciels, logos clients (défilants à partir de 8 clients), affiches et vidéos, services |
| `/logiciels/{slug}` | **Landing page par logiciel**, à la couleur du produit : hero avec maquette d'interface générée, sous-navigation collante, chiffres, présentation et bénéfices, fonctionnalités, étapes, modules à onglets, captures (si ajoutées), intégrations, clients, témoignages, tarifs, nouveautés, FAQ, formulaire de démo |
| `/logiciels/{slug}/nouveautes` | Historique des versions publiées (journal des changements) |
| Services, À propos, Blog | Pages éditoriales (le lien « Blog » n'apparaît que s'il existe un article publié) |
| `/demo`, `/contact` | Formulaires enregistrés en base et notifiés par e-mail (anti-spam : honeypot + limitation de débit). Après l'envoi, un ticket de caisse imprime l'accusé de réception |

**Transverse** : SEO (Open Graph, données structurées `Organization` et `SoftwareApplication`, `sitemap.xml`, `robots.txt`), pages d'erreur et de maintenance à la charte, accessibilité (clavier, `prefers-reduced-motion`, contenu visible sans JavaScript), responsive.

## L'administration (`/admin`)

| Groupe | Contenu |
|---|---|
| Tableau de bord | Bannière d'accueil, indicateurs commerciaux (tendance, conversion), graphiques des demandes et de l'intérêt par logiciel, **mises à jour à faire**, dernières demandes, état du système |
| Commercial | **Demandes de démo** (pipeline : nouvelle → contactée → démo planifiée → gagnée/perdue, attribution, notes, export CSV), messages de contact |
| Catalogue | **Logiciels** (toute la landing page éditable par onglets : identité, hero, fonctionnalités, modules, tarifs, FAQ, médias, SEO), **Versions & mises à jour** (feuille de route par logiciel : planifiée → en développement → en recette → déployée, retards signalés, journal publié automatiquement), services |
| Vitrine | Clients & logos (ordre par glisser-déposer, visibilité dans le bandeau), témoignages, articles |
| Système | **Paramètres du site** (coordonnées, textes d'accueil, chiffres clés, bandeau d'annonce, réseaux, mentions légales, SEO), **Maintenance & mises à jour**, journal d'activité, utilisateurs |

**Maintenance & mises à jour** : contrôles de santé, versions (PHP, Laravel, Filament, base), migrations en attente (application avec sauvegarde préalable), **vérification des mises à jour des dépendances** (Composer), versions logicielles à déployer, mode maintenance du site public (l'admin reste accessible), vidage des caches et optimisation, **sauvegardes** de la base (quotidiennes à 2 h, 14 conservées, téléchargeables), journal d'erreurs.

**Rôles** :

| Rôle | Accès |
|---|---|
| Administrateur | Tout, y compris Système et utilisateurs |
| Éditeur | Catalogue et vitrine |
| Commercial | Demandes de démo et messages |

Chaque création, modification ou suppression, ainsi que chaque connexion, est inscrite au **journal d'activité**.

---

## Architecture

```
app/
├── Enums/                   Rôles, statuts des versions et des demandes, catégories
├── Filament/
│   ├── Pages/               Paramètres du site, Maintenance & mises à jour
│   ├── Resources/           Logiciels, versions, clients, témoignages, services, articles, demandes, messages, utilisateurs, journal
│   ├── Widgets/             Tableau de bord
│   └── Concerns/            Restrictions d'accès par rôle
├── Http/Controllers/        Un contrôleur par section du site
├── Models/Concerns/         LogsActivity (journal d'audit)
└── Support/                 Icônes, SEO, notifications, SystemInspector, BackupManager
config/company.php           Identité par défaut (surchargée par Système › Paramètres du site)
database/seeders/            Contenu initial des 5 landing pages, services ; DemoContentSeeder (fictif, tests et local)
docker/                      Nginx, PHP-FPM, Supervisor, script de démarrage
public/assets/               CSS (app, brand, home), JavaScript (app, figures), images, logos IMR Digital
resources/views/             Pages, composants (maquette produit, bandeau clients…), vues Filament
```

- **Couleurs** : palette en tête de `public/assets/css/app.css`, champ vert de la marque dans `public/assets/css/brand.css` (`--field`). Chaque logiciel a sa couleur, définie dans l'admin, qui teinte toute sa landing page.
- **Icônes** : `<x-glyph name="truck" />`, liste dans `App\Support\IconLibrary` (sélecteur avec aperçu dans l'admin).
- **Paramètres** : `setting('clé', 'défaut')` et `company('phone')` dans les vues.
- **Typographie** : `typo($texte)` ajoute les espaces insécables du français (avant `? ! : ;` et dans les guillemets).

---

## ⚠️ À valider ou compléter

- **Positionnement des logiciels** : GESKO (gestion de boutique), Distri (production et distribution) et Rapido (assistant IA branché sur le logiciel de gestion) sont décrits d'après leur code. **DocuCore** (gestion de cabinet : avocats, notaires, huissiers, comptables) est décrit d'après sa description fonctionnelle ; son hero est une fiche dossier reconstruite en code (`components/previews/docucore`), en attendant une vraie capture. **Sahel Fuel** (pilotage de stations-service) est décrit d'après son dépôt (README, architecture, journal des modifications) ; son hero est la clôture d'un poste reconstruite en code (`components/previews/sahel-fuel`), qui sert aussi de visuel sur l'accueil et la liste des logiciels.
- **Contenus fictifs** (`DemoContentSeeder`, tests et local uniquement) : témoignages, versions, articles et demandes. Aucun client inventé : seuls les trois vrais clients (La Laitière du Sahel, SOLANI, Adnane Mobile, créés par les migrations) apparaissent ; une migration retire les anciens clients fictifs s'ils sont en base.
- **Coordonnées et mentions légales** : adresse, téléphone, e-mails, RCCM/NIF, hébergeur (*Système › Paramètres du site*).
- **Chiffres clés** de l'accueil et des landing pages, **tarifs** (actuellement « Sur devis »).
- **Captures d'écran** réelles des logiciels : sans image, une maquette d'interface est générée aux couleurs du produit.

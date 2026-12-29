# Changelog

What changed for the people who use the project. Versions follow [SemVer](https://semver.org).

## Unreleased

- The repository no longer holds a `.env` file, and the `.env.example` files hold no passwords: set your own in a local `.env`.

## 3.3 (2026-12-26)

Corrected prices and photos of products, and new pictures for shared links.

- Shared links have a new picture: the page itself above a band with the logo, the name and the address.
- Six products no longer cost more than their crossed-out old price; the two prices were the wrong way round.
- The ASUS Vivobook, the Acer Chromebook and the silver Dell Inspiron show their own photos. A migration corrects a database that was seeded earlier.

## 3.2 (2026-12-25)

Search engines and shared links now see what each page is about.

- Every page of the shop and every product has its own title, description and heading.
- Shared links show a picture card.
- The support button hides while the accessibility panel is open, so the two no longer stand on each other.

## 3.1 (2026-12-07)

TechByte gets a production stack with server deployment, Laravel 12, an accessibility panel and support links, plus fixes that let employees and customers sign in.

### Highlights
- Production stack and server deployment behind the gateway.
- Laravel 12 with vulnerable Composer dependencies updated.
- Employees and customers can sign in; /sales no longer answers 500.
- Accessibility panel and GitHub Sponsors and Buy Coffee links in the footer.
- Sitemap, with account areas kept out of robots.txt.

### Added
- Production stack and server deployment.
- Accessibility panel.
- GitHub Sponsors and Buy Coffee links in the footer.
- Sitemap and the Search Console verification file.

### Changed
- Composer platform pinned to PHP 8.2 and Symfony re-resolved to 7.x.
- README rewritten in the shared format; code comments in English.

### Fixed
- Employees and customers can sign in.
- The sale foreign key is named, so /sales stops answering 500; the sitemap is served from the deployed backend.
- Orders chart uses MySQL date functions; employee and uppercase columns are read under their real names.
- Every route has a unique name so route caching works; assets are served over HTTPS behind the gateway.
- Deployment is skipped, not failed, when unconfigured, and names the missing secret.
- Entrypoint converts CRLF to LF and creates the `.env` file.

**Live demo:** https://techbyte.dawidolko.pl/

**Full changelog:** https://github.com/dawidolko/TechByte-Project-Laravel/compare/ver3.0...ver3.1

## 3.0 (2026-02-15)

Documentation and deployment release for TechByte, a Laravel store on Oracle 19c.

### Highlights
- Documentation with diagrams and a licence.
- GitHub Pages deploys only the frontend folder.
- Images and database field mapping fixed.

### Added
- Documentation (PDF) with diagrams; licence.

### Changed
- README improved and its header formatting fixed.

### Fixed
- GitHub Pages deployment publishes the frontend folder only.
- Image display and database field mapping.

**Live demo:** https://techbyte.dawidolko.pl/

**Full changelog:** https://github.com/dawidolko/TechByte-Project-Laravel/compare/ver2...ver3.0

## 2 (2024-05-19)

Finish project

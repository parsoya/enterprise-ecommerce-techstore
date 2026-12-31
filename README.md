# Enterprise eCommerce TechStore

Companion project for **Engineering Enterprise eCommerce Systems** by **Rakesh Parsoya**.

Author: **Rakesh Parsoya**

Contact: **rakeshparsoya@gmail.com**

The repository grows one fictional store from a small LAMP application into Magento-oriented enterprise modules. Every phase corresponds to a group of book chapters and preserves the same business vocabulary: products, prices, inventory, quotes, orders, integrations, and observability.

## Published companion book

**Parsoya, Rakeshkumar (2026).** *Engineering Enterprise eCommerce Systems: Building with Linux, PHP, Magento, Integrations and Production Architecture*. Zenodo. [https://doi.org/10.5281/zenodo.24693689](https://doi.org/10.5281/zenodo.24693689).

- [Publication record and reader-edition PDF](https://zenodo.org/records/24693689)
- [Author's ORCID record](https://orcid.org/0009-0005-2990-3013)
- [Citation metadata](CITATION.cff)
- [Companion publication page](https://parsoya.github.io/enterprise-ecommerce-techstore/) ([source](docs/index.html))

The book was deposited on November 30, 2026; it is a technical book. The book is available under CC BY-NC-ND 4.0; the example code in this repository is separately licensed under MIT.

## Learning path

| Phase | What you build | Book concepts |
|---|---|---|
| 01 | A containerized LAMP product catalog | Linux, Apache, MySQL, PHP, HTTP |
| 02 | A small MVC storefront | routing, controllers, services, repositories |
| 03 | A tested pricing domain | interfaces, value objects, exceptions, tests |
| 04 | `Parsoya_TechStoreCore` | Magento module anatomy and configuration |
| 05 | `Parsoya_ErpPricing` and `Parsoya_InventoryGuard` | ERP contracts, timeouts, price provenance, salability |
| 06 | `Parsoya_CheckoutObservability` | correlation IDs, latency, safe structured logging |

## Quick start

Requirements: Docker Desktop or Docker Engine with Compose.

```bash
cp .env.example .env
docker compose up --build
```

Open `http://localhost:8080`. Adminer is available at `http://localhost:8081`.

Run the PHP checks inside the container:

```bash
docker compose run --rm web composer install
docker compose run --rm web composer test
```

Run repository structure checks without Docker:

```bash
python3 tools/validate_repository.py
python3 tools/validate_book_references.py
python3 -m unittest discover -s tests -v
```

See the [Manual Test Guide](docs/manual-test-guide.md) for the complete chapter-aligned verification path.
For a clean Magento Open Source installation, follow the [Magento Open Source Test Guide](docs/magento-open-source-test-guide.md).

## Automated checks

GitHub Actions runs three independent jobs on every push and pull request:

- repository contract checks for XML, JSON, module naming, expected modules, and privacy;
- PHPUnit on PHP 8.3 for the LAMP domain model.
- isolated PHPUnit tests for ERP pricing, inventory policy, and correlation behavior.

The fast workflow can also be started manually from the repository Actions tab. A separate **Full Magento Open Source validation** workflow installs Magento 2.4.8-p4, enables all modules, upgrades the schema, compiles dependency injection, reindexes, and verifies module status. It requires `MAGENTO_PUBLIC_KEY` and `MAGENTO_PRIVATE_KEY` repository secrets.

## Book example references

Every published example uses a stable ID such as `TS-ERP-02`. The machine-readable map is `docs/examples.json`; `tools/validate_book_references.py` ensures that every mapped source and test file exists. The final book must link to a fixed release tag such as `book-v1.0`, not the moving `main` branch.

## Magento modules

The `magento/app/code/Parsoya` directory is designed for study and controlled copying into a Magento Open Source development installation. Do not copy it directly into production. Each module is small, independently named, and deliberately avoids preferences or core-file modifications.

```bash
bin/magento module:enable Parsoya_TechStoreCore Parsoya_ErpPricing \
  Parsoya_InventoryGuard Parsoya_CheckoutObservability
bin/magento setup:upgrade
bin/magento cache:flush
```

Run the fast module tests without installing Magento:

```bash
cd magento-tests
composer install
composer test
```

## Module naming rules

- Vendor namespace: `Parsoya`
- Modules express one capability, not a company or temporary project name.
- PHP namespace and Magento module name always agree.
- Interfaces live under `Api`; implementations live under `Model`.
- Integration behavior is isolated from presentation and checkout code.

## Safety and privacy

The project contains fictional products and endpoints. It includes no employer code, credentials, customer information, internal hostnames, or proprietary business rules.

## License

MIT. See [LICENSE](LICENSE).

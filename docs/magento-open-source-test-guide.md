# Magento Open Source test guide

This guide proves more than file validity: it installs the modules into a clean Magento Open Source environment and verifies registration, dependency injection, compilation, indexing, and representative behavior.

## Supported publication target

| Component | Book validation target |
|---|---|
| Magento Open Source | 2.4.8-p4 |
| PHP | 8.3 |
| MySQL | 8.0 |
| OpenSearch | 2.19.1 |
| Redis | 7 |

The matrix is a validation target, not a claim of compatibility with every patch release. Create a new Git tag and rerun the complete workflow whenever the matrix changes.

## Option A: GitHub Actions

1. Open the repository **Settings → Secrets and variables → Actions**.
2. Add `MAGENTO_PUBLIC_KEY` and `MAGENTO_PRIVATE_KEY` using Adobe Marketplace access keys.
3. Open **Actions → Full Magento Open Source validation → Run workflow**.
4. Keep the default `2.4.8-p4`, or intentionally enter another version.
5. Require a green run before creating a book release tag.

The workflow performs a clean Composer installation, copies the four modules, runs `setup:install`, enables the modules, runs `setup:upgrade`, compiles dependency injection, flushes cache, reindexes, and checks indexer status.

Never commit Marketplace keys. GitHub masks repository secrets in workflow output.

## Option B: Existing local Magento development installation

Clone this project next to a non-production Magento installation, then copy the modules:

```bash
mkdir -p <magento-root>/app/code
cp -R magento/app/code/Parsoya <magento-root>/app/code/
cd <magento-root>
```

Enable and compile:

```bash
bin/magento deploy:mode:set developer
bin/magento module:enable Parsoya_TechStoreCore Parsoya_ErpPricing \
  Parsoya_InventoryGuard Parsoya_CheckoutObservability
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
bin/magento indexer:reindex
bin/magento indexer:status
bin/magento module:status | grep Parsoya
```

Expected enabled modules:

```text
Parsoya_TechStoreCore
Parsoya_ErpPricing
Parsoya_InventoryGuard
Parsoya_CheckoutObservability
```

## Fast unit tests

These tests do not require a Magento database and run on every push:

```bash
cd magento-tests
composer install
composer test
```

They verify:

- ERP amount, currency, source, warranty behavior, and volume pricing;
- preservation of Magento's upstream non-salable decision;
- ordinary and restricted SKU behavior;
- stable, opaque correlation IDs with isolation between contexts.

## Manual behavior scenarios

Create four fictional products in the test store:

| SKU | Status | Quantity | Expected outcome |
|---|---|---:|---|
| `TS-ALLOWED-01` | Enabled | 10 | Magento's salability result is preserved |
| `TS-ZERO-01` | Enabled | 0 | Not salable |
| `TS-DISABLED-01` | Disabled | 10 | Not purchasable |
| `RESTRICTED-01` | Enabled | 10 | Rejected by the learning policy |

Run these checks:

1. Confirm the allowed SKU can be added to the cart.
2. Confirm zero quantity remains unavailable; the plugin must never turn `false` into `true`.
3. Confirm the disabled product cannot be purchased.
4. Confirm `RESTRICTED-01` is rejected even when Magento reports stock.
5. Call the stub price provider twice with identical input and confirm identical amount and source.
6. Confirm quantities 1 and 10 demonstrate normal and volume-price paths.
7. Create two correlation-context objects; confirm each object is internally stable and the two IDs differ.

## Book release gate

Before tagging `book-v1.0`, confirm all of the following:

- fast GitHub Actions workflow is green;
- full Magento workflow is green for the version printed in the book;
- `python3 tools/validate_book_references.py` passes;
- every code caption uses an ID from `docs/examples.json`;
- book links point to the release tag, not `main`;
- a second reader completes the clean-install instructions;
- the release notes record Magento, PHP, MySQL, OpenSearch, and Redis versions.

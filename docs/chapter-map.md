# Book-to-code chapter map

This file is the human-readable companion to `docs/examples.json`. The JSON manifest is checked on every push so that a book example cannot silently point to a missing source or test file.

| Book topic | Example ID | Source | Automated test | Reader verification |
|---|---|---|---|---|
| LAMP entry point | `TS-LAMP-01` | `lamp-app/public/index.php` | `tests/test_repository.py` | Open the catalog and trace one request |
| MVC application | `TS-MVC-01` | `lamp-app/src/Application.php` | `tests/test_repository.py` | Follow route, controller, service, repository, response |
| Product invariants | `TS-PHP-01` | `lamp-app/src/Catalog/Product.php` | `lamp-app/tests/ProductTest.php` | Test active, inactive, positive and zero inventory |
| Module anatomy | `TS-MAG-01` | `magento/app/code/Parsoya/TechStoreCore/registration.php` | `tests/test_repository.py` | Enable the module and run `setup:upgrade` |
| ERP result | `TS-ERP-01` | `magento/app/code/Parsoya/ErpPricing/Model/PriceResult.php` | `magento-tests/tests/ErpPricing/PriceResultTest.php` | Confirm amount, currency and source |
| ERP provider | `TS-ERP-02` | `magento/app/code/Parsoya/ErpPricing/Model/StubPriceProvider.php` | `magento-tests/tests/ErpPricing/StubPriceProviderTest.php` | Compare normal, volume and warranty prices |
| Inventory policy | `TS-INV-01` | `magento/app/code/Parsoya/InventoryGuard/Plugin/ProtectRestrictedSku.php` | `magento-tests/tests/InventoryGuard/ProtectRestrictedSkuTest.php` | Test upstream failure and restricted SKU |
| Correlation context | `TS-OBS-01` | `magento/app/code/Parsoya/CheckoutObservability/Model/CorrelationContext.php` | `magento-tests/tests/CheckoutObservability/CorrelationContextTest.php` | Confirm stable ID per object and unique IDs between objects |

For publication, link to a release tag such as `book-v1.0`, never to the moving `main` branch.

# Manual Test Guide

This guide verifies the same learning path used in *Engineering Enterprise eCommerce Systems*.

## 1. Repository checks

```bash
python3 tools/validate_repository.py
python3 tools/validate_book_references.py
python3 -m unittest discover -s tests -v
```

Expected result: every test reports `OK`, and the validator confirms the structure, JSON, XML, module names, and privacy checks.

## 2. Start the LAMP application

```bash
cp .env.example .env
docker compose up --build -d
docker compose ps
```

Expected result: `web` and `db` are running. Open `http://localhost:8080` and confirm that the catalog loads.

## 3. Verify the database boundary

```bash
docker compose exec db mysql -utechstore -ptechstore techstore \
  -e "SELECT sku, name, price, quantity, active FROM products ORDER BY sku;"
```

Expected result: fictional TechStore products appear. Change one quantity, reload the storefront, and confirm that the response reflects the authoritative database value.

## 4. Run PHP unit tests

```bash
docker compose run --rm web composer install
docker compose run --rm web composer test
```

Expected result: salability and domain-invariant tests pass. Temporarily change `quantity > 0` to `quantity >= 0`, rerun the suite, observe the failure, and restore the code.

## 5. Trace one HTTP request

```bash
curl -i http://localhost:8080/
curl -i http://localhost:8080/products/TS-1
curl -i http://localhost:8080/products/DOES-NOT-EXIST
docker compose logs --tail=100 web
```

Record the status code, route, controller, service, repository query, and response. The missing SKU must return an honest not-found response rather than an empty success page.

## 6. Inspect the Magento modules

Copy `magento/app/code/Parsoya` into a non-production Magento development installation, then run:

```bash
bin/magento module:status | grep Parsoya
bin/magento module:enable Parsoya_TechStoreCore Parsoya_ErpPricing \
  Parsoya_InventoryGuard Parsoya_CheckoutObservability
bin/magento setup:upgrade
bin/magento cache:flush
bin/magento setup:di:compile
```

For a clean Magento 2.4.8-p4 installation and the full GitHub workflow, follow [Magento Open Source Test Guide](magento-open-source-test-guide.md).

Run the fast isolated module tests:

```bash
cd magento-tests
composer install
composer test
```

## 7. Test the enterprise behaviors

- **ERP pricing:** call the stub provider twice with the same SKU, quantity, and customer reference. Confirm price and provenance are stable.
- **Inventory guard:** test an allowed SKU, a restricted SKU, zero quantity, and an inactive product.
- **Checkout observability:** confirm that one correlation ID follows a quote operation and that logs contain no tokens, addresses, or payment data.
- **Failure behavior:** simulate timeout, malformed response, and dependency unavailability. Confirm the storefront never invents price, inventory, or authorization state.

## 8. Clean up

```bash
docker compose down
```

Use `docker compose down -v` only when you intentionally want to delete the local MySQL test volume.

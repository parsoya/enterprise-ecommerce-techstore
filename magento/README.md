# Magento learning modules

These modules show how the TechStore business concepts map into Magento conventions. They are intentionally small and educational. Add integration tests and environment-specific configuration before production use.

| Module | Responsibility |
|---|---|
| `Parsoya_TechStoreCore` | Shared contracts and module foundation |
| `Parsoya_ErpPricing` | ERP price request and provenance result |
| `Parsoya_InventoryGuard` | Salability policy that composes Magento's result |
| `Parsoya_CheckoutObservability` | Correlation context for checkout diagnostics |

Run the isolated unit suite from `magento-tests`, then use `docs/magento-open-source-test-guide.md` for installation and compilation against Magento Open Source 2.4.8-p4. A passing isolated suite does not replace a passing full Magento workflow.

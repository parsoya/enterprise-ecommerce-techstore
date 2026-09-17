import json
from pathlib import Path
import unittest
import xml.etree.ElementTree as ET
import importlib.util


ROOT = Path(__file__).resolve().parents[1]
MODULE_ROOT = ROOT / "magento/app/code/Parsoya"


class RepositoryContractTest(unittest.TestCase):
    def test_expected_modules_exist(self):
        expected = {"TechStoreCore", "ErpPricing", "InventoryGuard", "CheckoutObservability"}
        actual = {path.name for path in MODULE_ROOT.iterdir() if path.is_dir()}
        self.assertEqual(expected, actual)

    def test_each_module_uses_the_same_registered_name(self):
        for module in MODULE_ROOT.iterdir():
            if not module.is_dir():
                continue
            expected = f"Parsoya_{module.name}"
            registration = (module / "registration.php").read_text()
            module_xml = (module / "etc/module.xml").read_text()
            composer = json.loads((module / "composer.json").read_text())
            self.assertIn(expected, registration, module.name)
            self.assertIn(expected, module_xml, module.name)
            self.assertEqual("magento2-module", composer["type"], module.name)

    def test_all_xml_and_json_files_parse(self):
        for path in ROOT.rglob("*.xml"):
            ET.parse(path)
        for path in ROOT.rglob("*.json"):
            json.loads(path.read_text())

    def test_book_reference_manifest(self):
        script = ROOT / "tools/validate_book_references.py"
        spec = importlib.util.spec_from_file_location("validate_book_references", script)
        module = importlib.util.module_from_spec(spec)
        spec.loader.exec_module(module)
        self.assertEqual([], module.validate())

    def test_repository_contains_no_private_or_employer_identifiers(self):
        forbidden = (
            "super" + "micro.com",
            "408" + "-767-3033",
        )
        for path in ROOT.rglob("*"):
            if (
                not path.is_file()
                or ".git" in path.parts
                or "__pycache__" in path.parts
                or path.resolve() == Path(__file__).resolve()
                or path.name == "validate_repository.py"
            ):
                continue
            text = path.read_text(errors="ignore").lower()
            for value in forbidden:
                self.assertNotIn(value.lower(), text, str(path.relative_to(ROOT)))


if __name__ == "__main__":
    unittest.main()

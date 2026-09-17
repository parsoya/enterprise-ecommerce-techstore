#!/usr/bin/env python3
from pathlib import Path
import json
import sys
import xml.etree.ElementTree as ET

root = Path(__file__).resolve().parents[1]
errors = []

for path in root.rglob('*.xml'):
    try: ET.parse(path)
    except ET.ParseError as exc: errors.append(f'{path.relative_to(root)}: {exc}')

for path in root.rglob('composer.json'):
    try: json.loads(path.read_text())
    except Exception as exc: errors.append(f'{path.relative_to(root)}: {exc}')

modules = root / 'magento/app/code/Parsoya'
for directory in modules.iterdir():
    expected = f'Parsoya_{directory.name}'
    registration = (directory / 'registration.php').read_text()
    module_xml = (directory / 'etc/module.xml').read_text()
    if expected not in registration: errors.append(f'{directory.name}: registration name mismatch')
    if expected not in module_xml: errors.append(f'{directory.name}: module.xml name mismatch')
    if not (directory / 'composer.json').exists(): errors.append(f'{directory.name}: composer.json missing')

for forbidden in ['408-767-3033', 'supermicro.com']:
    for path in root.rglob('*'):
        if path.resolve() == Path(__file__).resolve():
            continue
        if '.git' in path.parts or '__pycache__' in path.parts:
            continue
        if path.is_file() and forbidden.lower() in path.read_text(errors='ignore').lower():
            errors.append(f'{path.relative_to(root)} contains forbidden private/company identifier')

if errors:
    print('\n'.join(errors)); sys.exit(1)
print('Repository structure, JSON, XML, module names, and privacy checks passed.')

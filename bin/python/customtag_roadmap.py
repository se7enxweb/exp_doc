#!/usr/bin/env python3
"""The public roadmap of the custom tag library (share/customtags/roadmap.json) from the library's planning catalogue.

Keeps the public fields of each planned tag only: id, label, purpose, family, placement, whether it is planned for the
next release, needs JavaScript, loads a third-party service (behind the consent facade) or carries a schema.org type,
and the industry kits it serves. The status shown on the site (available, next release, planned) is worked out live
against the kernel's custom tag registry (classes/expdoccustomtags.php), so the file only changes when the plan does.

    python3 -I bin/python/customtag_roadmap.py <catalogue.json> [--next-release 6.0.15] > share/customtags/roadmap.json
"""
import argparse
import json
import re
import sys

FAMILIES = {
    'layout_text': 'Layout and text',
    'media': 'Media',
    'data_content': 'Data and content',
    'commerce_marketing': 'Commerce and marketing',
    'forms_interaction': 'Forms and interaction',
}


def purpose(text):
    text = re.sub(r'\s+', ' ', str(text or '')).strip()
    # schema.org cards carry the type's description after "JSON-LD:"; the first part says what the tag is
    if 'JSON-LD:' in text:
        text = text.split('JSON-LD:', 1)[0].strip() + ' JSON-LD'
    if len(text) > 180:
        text = text[:180].rsplit(' ', 1)[0].rstrip(',;:') + '...'
    if text and text[-1] not in '.!?':
        text += '.'
    return text[:1].upper() + text[1:]


def main():
    parser = argparse.ArgumentParser(description=__doc__.splitlines()[0])
    parser.add_argument('catalogue')
    parser.add_argument('--next-release', default='6.0.15')
    args = parser.parse_args()
    with open(args.catalogue, encoding='utf-8') as handle:
        catalogue = json.load(handle)
    tags = []
    for tag in catalogue['tags']:
        if tag.get('kind', 'tag') != 'tag' or not re.match(r'^[a-z][a-z0-9_]{1,63}$', tag.get('id', '')):
            continue
        tags.append({
            'id': tag['id'],
            'label': str(tag.get('label_en') or tag['id'].replace('_', ' ').capitalize()),
            'purpose': purpose(tag.get('purpose')),
            'family': tag['family'] if tag.get('family') in FAMILIES else 'other',
            'placement': 'inline' if tag.get('placement') == 'inline' else 'block',
            'next_release': bool(tag.get('first_wave')),
            'interactive': bool(tag.get('interactive_js')),
            'third_party': bool(tag.get('third_party')),
            'schema_org': str(tag.get('schema_org') or ''),
            'kits': sorted(str(k) for k in (tag.get('kits') or [])),
        })
    tags.sort(key=lambda t: (list(FAMILIES).index(t['family']) if t['family'] in FAMILIES else 99, t['label'].lower()))
    out = {
        'generated': str(catalogue.get('generated', ''))[:10],
        'next_release': args.next_release,
        'families': FAMILIES,
        'tags': tags,
    }
    # one tag per line: a changed plan shows as changed lines
    head = {k: v for k, v in out.items() if k != 'tags'}
    text = json.dumps(head, ensure_ascii=False)[:-1] + ', "tags": [\n'
    text += ',\n'.join(json.dumps(t, ensure_ascii=False, separators=(',', ':')) for t in tags)
    sys.stdout.write(text + '\n]}\n')
    return 0


if __name__ == '__main__':
    sys.exit(main())

#!/usr/bin/env python3
"""The public roadmap of the custom tag library (share/customtags/roadmap.json) from the library's planning catalogue.

Keeps the public fields of each planned tag only: id, label, purpose, family, placement, whether it is planned for the
next release, needs JavaScript, loads a third-party service (behind the consent facade) or carries a schema.org type,
and the industry kits it serves. The status shown on the site (available, next release, planned) is worked out live
against the kernel's custom tag registry (classes/expdoccustomtags.php), so the file only changes when the plan does.

    python3 -I bin/python/customtag_roadmap.py <catalogue.json> [--next-release 6.0.15] [--written <ids.txt>]
        > share/customtags/roadmap.json

--written names a file of the tags already written for the next release, one per line: the id, and optionally, tab
separated, the label, the description, the family of the kernel (layout, media, data, commerce ...), the placement
(inline or block), and 1/0 for JavaScript and for a third-party service (for example from the library sections of the
kernel branches about to land). Only those count as coming in the next release, the other tags of the plan as planned;
a written tag the plan does not list is added. Without it every tag of the plan's first wave counts as coming.
"""
import argparse
import json
import re
import sys

KERNEL_FAMILIES = {'layout': 'layout_text', 'text': 'layout_text', 'navigation': 'layout_text', 'media': 'media',
                   'data': 'data_content', 'content': 'data_content', 'commerce': 'commerce_marketing',
                   'marketing': 'commerce_marketing', 'form': 'forms_interaction'}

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
    parser.add_argument('--written', default='')
    args = parser.parse_args()
    with open(args.catalogue, encoding='utf-8') as handle:
        catalogue = json.load(handle)
    written = None
    if args.written:
        with open(args.written, encoding='utf-8') as handle:
            rows = [line.rstrip('\n').split('\t') for line in handle if line.strip()]
        written = {row[0].strip(): row for row in rows}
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
            'next_release': bool(tag.get('first_wave')) if written is None else tag['id'] in written,
            'interactive': bool(tag.get('interactive_js')),
            'third_party': bool(tag.get('third_party')),
            'schema_org': str(tag.get('schema_org') or ''),
            'kits': sorted(str(k) for k in (tag.get('kits') or [])),
        })
    listed = {t['id'] for t in tags}
    for tag_id, row in (written or {}).items():
        if tag_id in listed or not re.match(r'^[a-z][a-z0-9_]{1,63}$', tag_id):
            continue
        row = row + [''] * (7 - len(row))
        tags.append({'id': tag_id, 'label': row[1] or tag_id.replace('_', ' ').capitalize(), 'purpose': purpose(row[2]),
                     'family': KERNEL_FAMILIES.get(row[3], 'other'), 'placement': 'inline' if row[4] == 'inline' else 'block',
                     'next_release': True, 'interactive': row[5] == '1', 'third_party': row[6] == '1', 'schema_org': '', 'kits': []})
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

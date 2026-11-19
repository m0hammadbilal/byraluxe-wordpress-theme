#!/usr/bin/env python3
"""Zip the theme into dist/byraluxe-theme.zip (and demo/byraluxe-theme.zip for the live demo).

    python tools/pack.py
"""
import os
import shutil
import zipfile

here = os.path.dirname(os.path.abspath(__file__))
repo = os.path.normpath(os.path.join(here, '..'))
theme = os.path.join(repo, 'byraluxe')
dist = os.path.join(repo, 'dist')
os.makedirs(dist, exist_ok=True)
out = os.path.join(dist, 'byraluxe-theme.zip')

count = 0
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED, compresslevel=9) as z:
    for folder, _, files in os.walk(theme):
        for name in sorted(files):
            path = os.path.join(folder, name)
            z.write(path, 'byraluxe/' + os.path.relpath(path, theme).replace(os.sep, '/'))
            count += 1

shutil.copyfile(out, os.path.join(repo, 'demo', 'byraluxe-theme.zip'))
print('packed %d files -> %s (%.2f MB)' % (count, out, os.path.getsize(out) / 1e6))

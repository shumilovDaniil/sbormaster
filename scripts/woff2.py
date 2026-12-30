"""Generate local WOFF2 files from licensed Avenir fonts using fonttools[woff]."""
from pathlib import Path
from fontTools.ttLib import TTFont

fonts = Path(__file__).resolve().parents[1] / 'tema' / 'fonts'
for source in fonts.glob('avenirnextcyr-*.ttf'):
    with TTFont(source) as font:
        font.flavor = 'woff2'
        font.save(source.with_suffix('.woff2'))

# the-lab build notes

## v1.0.0

Starter built from STARTER.md with SAJMedia additions: research gate, rule check on every build, site manifest at /site.json, TownScore deploy report, TownScore tracker, 5 FAQs per page.

## v1.0.1

The interview and the business profile are optional now. The gate notes when they are missing but still builds.

## v1.1.0

Menu lists service categories only, plus one Locations hub (/locations/) when location pages exist. The hub reads its copy from src/content/pages/locations.md.
Homepage H1 deviation option (homeH1 and primaryHub in src/consts.ts), from the Williamsburg Kitchen & Bath example.
Rule check now also fails a menu with anything but categories and the Locations hub, and location pages that link to other location pages.

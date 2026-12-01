# lunch_blog

A Bootstrap and PHP joke blog chronicling workday lunches and reflecting on a decade of deliberate over-engineering.

There's always interest in what I have for lunch. I created this site to share and reflect on what I enjoy for lunch each workday.

View the live site at [mattclare.ca/lunch_blog/](https://mattclare.ca/lunch_blog/).

## Celebrating Over a Decade of a Joke Blog

This project doubles as a low-stakes playground for experimenting with web development and HTTP behavior.

With simple Unix-timestamp navigation (`?t=...`), the URL space was effectively infinite. Humourless crawlers and training bots happily wandered through endless timestamp permutations, creating a long tail of near-duplicate URLs and making edge/browser caching difficult.

### How Navigation & Caching Work Now

* **Deterministic daily timestamps:** Outgoing navigation links snap to a fixed daily timestamp (`12:34:56` local time) instead of raw wall-clock seconds, keeping the timestamp joke intact while reducing historical pages to one canonical URL per day.
* **Redirects for consolidation:** Arbitrary `?t=` timestamps in the past issue a `301` redirect to that day's canonical timestamp so caches and crawlers converge on a single URL; future or current timestamps issue a short-lived `302` redirect back to the homepage.
* **Cache alignment:** Canonical archive pages carry long-lived immutable cache headers (`max-age=315360000, immutable`) with deterministic per-day rendering, while the homepage uses a shorter cache window (`max-age=3600`).
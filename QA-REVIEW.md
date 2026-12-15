# BookShelf QA review
Ziad Khasawneh | 15 December 2026 | Baseline 729a6cf

## Findings before the patch
- **High** — Open a reviewed book. Three ratings appeared without names or comments. The template referenced author and content instead of reviewer_name and comment. The average of 2, 4 and 2 correctly displayed as 2.7.
- **High** — Select Books from the homepage. It stayed on / instead of opening /books. The active navigation state also disappeared on detail pages.
- **Medium** — Filtering left the same action visible without a reset. Empty Authors and Genres pages gave no feedback.
- **Low** — Backticks appeared below the footer. Price precision varied, and the genre heading did not describe its list.
- **Code review** — Author details loaded books twice. Book details queried unused suggestions. The pivot model used the wrong table name. Sample data skipped predefined genres and repeated seeding could violate unique constraints.

## Scope and verification
The original two tests passed locally. The author sample matched three titles. Screenshots showed 12 of 33 books and 12 of 15 genre results. Later pages, mobile layout and missing records still need manual checks.

The patch addresses these findings and adds seven Pest tests. Run php artisan test with the isolated SQLite test configuration. Check navigation, reviews, filter reset and pagination on the patched branch. The revised seeder uses existing genres and skips generating books in populated catalogs. It does not reassign existing books. No database reset is required.

[Original assessment and retest plan](docs/BookShelf-QA.docx)

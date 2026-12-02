# Laravel book catalog

A web-programming coursework application for creating and listing books.

## Origin and attribution

Original coursework identifier: Pemweb_W13. Built on the Laravel application skeleton; the original README contains Laravel framework documentation and attribution. Framework badges are upstream metadata, not proof that this application passed tests.

## Scope and verification

This draft is based on static inspection of the collected default-branch snapshot only, not repository history. Runtime was not tested. No installation, repository code execution, or remote changes were performed.

## Implemented in source

- A Blade form at / creates books using title, author, year, and stock.
- A table lists stored books.
- GET /api/books lists books; POST /api/books creates a book.
- Book, Member, and Loan models define relationships, but member/loan workflows are not exposed by the inspected routes.

## Installation and run status

No installation or run procedure has been verified for this snapshot. Executable setup commands are intentionally withheld from this draft. Review the requirements and known limitations first; an isolated build or preview is needed before publishing a tested procedure.

## Known limitations

- Both create handlers lack server-side input validation.
- The book API write route has no authentication or authorization middleware.
- No update/delete book endpoints or loan-management UI are implemented.
- The inspected feature test is a scaffold HTTP status check, not coverage of catalog behavior.

## Suggested next work (not implemented or promised)

Add server-side validation, define access-control policy, and write database-backed API/form tests.

## Source map

- `README.md`
- `app/Http/Controllers/BookController.php`
- `app/Http/Controllers/BookPageController.php`
- `app/Models/Book.php`
- `app/Models/Loan.php`
- `app/Models/Member.php`
- `bootstrap/app.php`
- `composer.json`
- `database/migrations/2026_01_02_035632_create_books_table.php`
- `package.json`
- `resources/views/welcome.blade.php`
- `routes/api.php`
- `routes/web.php`
- `tests/Feature/ExampleTest.php`
## Repository identity

Current repository: `sanalif/laravel-book-catalog`. Original repository identifier: `Pemweb_W13`. The original coursework context and contribution history are retained.

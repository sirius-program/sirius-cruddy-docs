# Changelog

## Unreleased

- Document the Sirius UI and Sirius Utils runtime requirements, locale-based currency display and the upgrade path for existing traits.

- Search guides, code examples and both changelogs from any page with Ctrl+K or ⌘K. Results link directly to sections.
- Add local search history, spelling suggestions, keyboard navigation and a SQLite FTS5 index rebuilt by `php artisan docs:index`.
- Queue one job per guide and replace its search results as soon as it succeeds. Failed pages keep their previous results. Prune retired routes after every page succeeds. Use `php artisan docs:index --wait` for deployments.

## 0.1.0 - Initial Release

- The quick start walks through generating a resource in your own application.
- Add installation guide, command examples and package changelog for Sirius Cruddy.
- Organize the guides, from preparing an Eloquent model to generating and testing a resource.
- Add a guide for using the Cruddy skill with Codex and Claude Code.

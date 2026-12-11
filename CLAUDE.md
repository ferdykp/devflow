# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project overview

DevFlow is a Laravel 13 project/personal-productivity workspace (projects, tasks, PRD/scope control, document-to-task import, read-only GitHub sync, calendar, routines, learning, "Smart Coach"). Server-rendered Blade + Tailwind CSS 4 + vanilla JS modules; real-time via Reverb/Echo. **The whole UI is in Indonesian** (`APP_LOCALE=id`, only `lang/id/` exists), and tests assert Indonesian copy, so new user-facing strings must be Indonesian.

## Commands

```bash
composer setup                     # install deps, .env, key, migrate, npm install + build
composer run dev                   # app + Vite (php artisan dev); or `php artisan serve` + `npm run dev`
npm run build                      # rebuild assets (needed after pulling CSS/JS changes)
php artisan db:seed --class=DevFlowDemoSeeder   # demo user demo@devflow.local / Devdemo123.

php artisan test --compact                                   # PHPUnit (in-memory SQLite, see phpunit.xml)
php artisan test --compact tests/Feature/TaskBoardWorkflowTest.php
php artisan test --compact --filter=test_method_name
npm run test:e2e                                             # Playwright (needs `npm run build` first)
npx playwright test e2e/core-workflow.spec.ts --project=desktop-chromium
python3 -m unittest discover -s tests/cli                    # tests for tools/devflow-commit.py
vendor/bin/pint --dirty --format agent                       # format changed PHP
```

CI (`.github/workflows/quality.yml`, PHP 8.5) runs PHPUnit twice (SQLite, then MySQL 8.4), then Playwright, `composer audit`, `npm audit --omit=dev` and the CLI tests. Code must work on both SQLite and MySQL.

`composer.lock` requires PHP >= 8.4. On an older local PHP, run tests in a throwaway copy with `composer config platform.php <ver> && composer update --no-scripts`, and never commit that lock file.

E2E tests are deliberately isolated: `playwright.config.ts` creates a temp `devflow-e2e-*.sqlite` database and starts `scripts/e2e-server.sh`, which refuses to run unless `DEVFLOW_E2E_ISOLATED=1`, `APP_ENV=testing` and that DB name are set. It never touches your `.env` database. Test-only routes (e.g. `/__e2e/...` in `routes/web.php`) exist only when `config('app.e2e_isolated')` is true. Projects: `desktop-chromium` and `mobile-chromium`; set `DEVFLOW_E2E_WEBKIT=1` to add WebKit for a few specs.

## Architecture

- **Access control is workspace-based, not policy-based.** A user can see a project if they own its workspace or are a member (`Workspace::accessibleTo()` scope). Controllers load projects through `App\Support\ProjectAccess::find($id)` (404 when inaccessible), and broadcast channels in `routes/channels.php` reuse the same scope. Any new project-scoped query must go through this scope.
- **Thin controllers, logic in `app/Services`.** Notable ones: `Today\TodayPlanner` (the single "Hari ini" page at `/dashboard`; `/my-day` and `/focus` only redirect there), `DocumentTaskParser` + `DocumentTaskPlanner` (Markdown/TXT PRD → draft tasks: headings become groups, items become tasks, sub-items become checklist entries; drafts are reviewed before creation), `Resume\ProjectResumeService`, `Calendar\CalendarPlanner`, `TaskRecurrenceService`, `PlanningReminderService`.
- **Task statuses vs board columns.** Tasks store fine-grained statuses (`backlog`, `todo`, `in_progress`, `in_review`, `blocked`, `done`); the board collapses them into three columns defined in `App\Support\TaskWorkflow`. Indonesian labels for statuses/priorities live in `App\Support\UiLabel`; use these rather than hard-coding labels.
- **PRD/scope.** Approved `PrdVersion`s are immutable (changes create a new version; see `PrdVersionImmutabilityTest`). Scope control uses baselines, change requests, reviews and decisions; new ideas go to `BacklogItem` rather than becoming active tasks.
- **GitHub integration is optional and read-only.** `Services/GitHub` (`GitHubAppClient`, `GitHubActivitySync`), the `SyncGitHubRepository` job, webhook deliveries stored as `GithubDelivery`, and `GitHubActivityUpdated` broadcast on `projects.{id}.github`. Setup: `docs/GITHUB-APP-SETUP.md`. Scheduled commands (`routes/console.php`): `devflow:github-reconcile`, `devflow:send-daily-commit-reminders`, `devflow:send-planning-reminders`.
- **AI features are opt-in** (`config/devflow_ai.php`, `DEVFLOW_AI_ENABLED`, OpenAI-compatible endpoint) and must degrade gracefully when disabled (E2E runs with AI off). Smart Coach recommendations are rule-based and never change user data without confirmation.
- **Commit CLI.** `tools/devflow-commit.py` is a stdlib-only Python helper that suggests commit messages via the app's API (`routes/api.php`, authenticated by `CommitHookToken` through the `auth.commit-hook` middleware).

## Frontend conventions

- `resources/js/app.js` imports one module per feature from `resources/js/modules/`. Pages are progressive enhancement: forms must still work without JS.
- Styling uses semantic design tokens defined in `resources/css/app.css` (`@theme` mapping `--df-*` variables), e.g. `bg-surface`, `bg-canvas`, `text-ink`, `text-subtle`, `border-hairline`, `bg-brand-soft`, `text-accent`. Use these instead of raw Tailwind palette colors (`zinc-*`, `blue-*`), which have no dark-mode override. Primary buttons use `df-button-primary` (ink); the burgundy accent is for emphasis only.
- Icons are Font Awesome, self-hosted from npm (`@fortawesome/fontawesome-free`).

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

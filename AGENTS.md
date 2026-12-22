# AGENTS.md — devkit

Project-level instructions for coding agents. `CLAUDE.md` is a symlink to this file, so edit `AGENTS.md`.

## Stack

Multi-version PHP library: `^7.3 || ^8.0` × Laravel 6–11 × PHPUnit 8.5/9.6/10.5/11 × Monolog 2/3 × Meta-Tags 2/3. Everything outside `Devkit\Laravel\*` is framework-agnostic (no Illuminate imports); Laravel glue lives under `Devkit\Laravel\*`. Authoritative truth: `composer.json` `require` and `.github/workflows/tests.yml` `strategy.matrix`. See `README.md` for the supported runtime table.

## Active dhpk modules

Pinned in `.claude/settings.local.json` `pluginConfigs.dhpk@dhpk.options.modules`:

```
php-7.4, php-8.x, laravel-6, laravel-7, laravel-8, laravel-9, laravel-10, laravel-11, phpunit-9, phpunit-10, phpunit-11, library-author
```

dhpk's reviewer agents are recommended after relevant edits, not fired automatically: invoke the matching `dhpk:*-reviewer` yourself. There is no post-edit php-cs-fixer hook, so run `composer lint` after PHP edits; the `php-7.4` module gates `git commit`. The `dhpk:library-author` skill covers multi-major-library work (polyfill audit, matrix-cell onboarding, testsuite map, Composer contracts).

Coverage gap: dhpk has no `php-7.3` or `phpunit-8` module. The CI matrix has PHP 7.3 cells (Laravel 6/7/8) and PHPUnit `^8.5` cells; `php-7.4` and `phpunit-9` serve as the closest proxy reviewers.

## Polyfill discipline

The library's core value is silent multi-major-version support. Every runtime version guard (`version_compare`, `class_exists`, `method_exists`, `interface_exists`, `Composer\InstalledVersions::satisfies`, `PHP_VERSION_ID`) is a fork in the execution tree. Three rules:

1. **Review every guard edit.** After any `.php` edit that adds or changes a version guard, invoke the `dhpk:library-author` skill in `polyfill-audit` mode. Nothing triggers this automatically.
2. **Both branches need test coverage.** The reviewer cross-references guards against the CI matrix and flags uncovered branches. Don't suppress its findings without an explicit "this branch is unreachable because X" note in the commit message.
3. **Symmetric edits.** A fix to one branch (e.g. `fix: polyfill laravel 6 class casts`) usually implies the symmetric branch needs verification — the new-major branch may already be correct, but the diff should explicitly mention which branch was checked and which was not.

For diff-level blast-radius questions ("which matrix cells could this change break?"), invoke the `dhpk:version-matrix-impact-reviewer` agent. For onboarding a new cell to the matrix, invoke the `dhpk:library-author` skill in `cell-onboard` mode.

## Change workflow

OpenSpec is the SSOT for non-trivial changes. The global `openspec-*` skills (`~/.agents/skills`, installed by `openspec init --scope global`) cover the lifecycle (new / continue / verify / archive). Memory `reference_openspec_workflow.md` documents the artifact-name gotcha (`specs` vs `spec-delta`). For small fixes that don't warrant a spec, follow the workflow in memory `feedback_workflow_review_first.md`.

## Composer scripts (entry points dhpk hooks consume)

```
composer test:core      # phpunit --testsuite=core
composer test:laravel   # phpunit --testsuite=laravel
composer test:unit      # both testsuites
composer lint           # php-cs-fixer --dry-run --diff
composer lint:fix       # php-cs-fixer
```

Matrix-subset helpers (reproduce a single CI cell locally; cleanup with `git checkout -- composer.json && composer update`, because `composer.lock` is git-ignored):

```
composer matrix:list                          # list every (php, laravel) cell in tests.yml
composer matrix:install -- <php> <laravel>    # install deps for one cell (e.g. 8.2 11)
composer matrix:test -- <php> <laravel>       # install + run both testsuites
```

`dhpk:precommit` calls the `test:*` / `lint*` scripts. The `php-7.4` module's `git commit` gate runs php-cs-fixer, phpstan and psalm directly when their config files are present.

## CI is authoritative

Local php-cs-fixer + a single matrix cell catches most regressions, but only `.github/workflows/tests.yml` runs the full PHP × Laravel × PHPUnit cartesian. Before tagging a release, the CI run must be green on all cells, not just the ones touched by recent diffs.

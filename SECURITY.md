# Security Policy

## Supported versions

| Version | Supported |
|---------|-----------|
| 1.x     | Yes — security fixes |
| < 1.0   | No — pre-release |

Security fixes are released as `1.x` patch versions. Public contracts remain stable within
the `1.x` line (see [CONTRIBUTING.md](./CONTRIBUTING.md) and
[`docs/v2-roadmap.md`](./docs/v2-roadmap.md)).

## PHP runtime vulnerabilities

devkit cannot fix vulnerabilities in PHP itself. Between October and December 2026 the PHP
project published critical fixes, including remote code execution (CVE-2026-109618,
CVE-2026-109619), a session serializer mismatch (CVE-2026-115560), shell escaping
(CVE-2026-128988) and MySQL escaping with `gb18030` (CVE-2026-151070). Run at least:

| PHP branch | Minimum patched release |
|------------|-------------------------|
| 8.6 (not in the devkit CI matrix) | 8.6.1 |
| 8.5 (not in the devkit CI matrix) | 8.5.14 |
| 8.4 | 8.4.29 |
| 8.3 | 8.3.38 |
| 8.2 | 8.2.37 |
| 7.3 – 8.1 | None listed in the PHP advisories |

devkit still installs on PHP 7.3 – 8.1 for compatibility. That does not make those runtimes
safe: upgrade, or use a vendor that backports PHP security fixes. The authoritative list is
the [PHP security advisories](https://github.com/php/php-src/security/advisories).

The same applies to old framework versions: several Laravel and Symfony releases that devkit
can be installed with have known advisories. Run `composer audit` in your application.

## Reporting a vulnerability

Please report suspected vulnerabilities **privately** — do not open a public issue.

- Use GitHub's [private vulnerability reporting](https://github.com/hmj1026/devkit/security/advisories/new)
  ("Report a vulnerability" under the repository's **Security** tab).

Include where possible:

- The affected module / class and version (PHP × Laravel × dependency majors).
- A minimal reproduction or proof of concept.
- The impact you foresee.

You can expect an initial acknowledgement within a few business days. Once a fix is ready it
will be released as a patch version and the advisory published. Please give us a reasonable
window to release before any public disclosure.

## Scope notes

- devkit ships **no concrete SMS provider drivers** and **no Elasticsearch query builder** by
  design; consumer-supplied driver code is out of scope for this policy.
- The file uploader hardens against executable-extension and MIME spoofing, but consumers
  remain responsible for the security configuration of their own Flysystem disks and
  Laravel filesystem settings.

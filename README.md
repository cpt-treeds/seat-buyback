# SeAT Buyback

Janice-powered corporation buyback package for SeAT 5 (Laravel 10).

## Current status

Early alpha scaffold committed to this repository. The member submission flow, Janice v1 client, quantity parser, price mapper, database migration, SeAT sidebar entry and basic admin queue are present. This has **not** yet been installed or integration-tested against a live SeAT 5 instance. Treat it as development code, not a production-ready financial workflow.

## Included

- Authenticated member buyback form at `/buyback`, linked from the SeAT sidebar.
- Member view of recent buyback requests.
- Clipboard parser for item names with optional tab/space quantity columns, and `Item x Quantity` rows.
- Janice appraisal using the v1 plain-text pricer endpoint.
- Default valuation based on `top5AveragePrices.buyPrice5DayMedian`; configurable in `config/buyback.php`.
- Configurable buyback percentage, locations and minimum payout.
- Stored appraisal snapshots and request history.
- Basic administrator queue with accepted, paid and rejected states.
- Request throttling and member ownership checks.

Not implemented: EVE contract verification/creation, ISK transfers, Discord notifications, native SeAT permission integration, item rejection/blacklists, and full API/SeAT integration test coverage.

## Requirements

- SeAT 5 / Laravel 10.
- PHP 8.2+ (current SeAT 5 releases require PHP 8.2).
- `eveseat/services ^5.1` (declared as a Composer dependency).
- A personal Janice API key.

## Configuration

Set these variables in the SeAT environment:

```dotenv
JANICE_API_KEY=
JANICE_BASE_URL=https://janice.e-351.com/api/rest/v1
JANICE_TIMEOUT=20
BUYBACK_PERCENTAGE=90
BUYBACK_DEFAULT_LOCATION=Jita 4-4
BUYBACK_MINIMUM_PAYOUT=100000
BUYBACK_ADMIN_USER_IDS=
```

Never commit a real Janice API key. Configure it only in the server environment.

## Janice pricing

The client sends a plain-text list with one item name per line to Janice v1 `/pricer?key=...`. The parser retains quantities locally and the mapper multiplies each returned unit price by the requested quantity.

The default configured price path is `top5AveragePrices.buyPrice5DayMedian`. This is a policy choice, not a universal buyback rule. Change `mapping.unit_price` in `config/buyback.php` if your corporation wants another Janice price field. Confirm the response mapping against a redacted response from your own Janice API key before accepting real member submissions.

## Installation

This GitHub repository is not published to Packagist by this scaffold. For a development installation from Git:

1. Add this VCS repository to the SeAT application's root `composer.json`:

   ```json
   {
     "repositories": [
       {
         "type": "vcs",
         "url": "https://github.com/cpt-treeds/seat-buyback"
       }
     ]
   }
   ```

2. Require the development branch in the SeAT application: `composer require cpt-treeds/seat-buyback:dev-main`.
3. Configure the environment variables above, especially `JANICE_API_KEY` and `BUYBACK_ADMIN_USER_IDS`.
4. Confirm Laravel package discovery finds `EveBuyback\\BuybackServiceProvider`.
5. Run `php artisan migrate` in the SeAT application.
6. Sign in, open `/buyback`, and check the Buyback sidebar entry. The administration page is at `/buyback/admin`.

For SeAT Docker, the package must be resolvable by Composer during the image build. Follow the SeAT 5 community-package Docker instructions and ensure the VCS repository is available to Composer; simply adding the package name to `SEAT_PLUGINS` will not make an unpublished repository discoverable by itself.

## Administrator access

The first scaffold uses a temporary comma-separated user-ID allow-list (`BUYBACK_ADMIN_USER_IDS`). It is intentionally not presented as final SeAT ACL integration. Restrict access carefully and use a staging deployment until native SeAT permissions are implemented.

## Development checks

GitHub Actions runs PHP syntax checks and the clipboard parser's PHPUnit tests on pushes to `main` and pull requests. Janice API contract tests and full SeAT integration tests still need to be added.

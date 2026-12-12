# SeAT Buyback

Janice-powered corporation buyback package for SeAT 5 / Laravel 10.

## Status

Early development scaffold. It contains the initial member submission flow, Janice HTTP client, appraisal normalization adapter, database migration, and a basic admin queue. It is **not production-ready** until the Janice payload mapping and SeAT integration are verified against a real SeAT 5 installation.

## Features in this scaffold

- Authenticated member buyback form.
- Plain-text EVE item list submission.
- Janice appraisal client.
- Configurable buyback percentage, locations, minimum offer and API key.
- Persistent appraisal snapshot and member request history.
- Basic admin queue and status changes: accepted, paid, rejected.
- Request throttling and member ownership checks.

Not implemented yet: EVE contract verification/creation, ISK transfers, Discord notifications, advanced SeAT permission integration, complete item rejection rules, and automated integration tests.

## Requirements

- SeAT 5 deployment (confirm the exact Laravel/PHP versions for your installation before deployment).
- Janice API key.
- PHP and Composer versions compatible with your SeAT installation.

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

Never commit a real Janice API key.

## Installation notes

This is an initial package scaffold. Before installing into a live SeAT deployment:

1. Check the package provider base class and plugin registration method against the exact SeAT 5 version.
2. Confirm Janice's current REST API request and response schema using the Swagger docs/API key available to your corporation.
3. Adjust `config/buyback.php` mapping to match the real Janice response fixture.
4. Add and run automated tests in a staging SeAT installation.
5. Configure administrator authorization using your installation's native SeAT permissions rather than relying solely on the temporary user-ID allow-list.
6. Review migrations, routing and UI integration with the deployed SeAT theme/version.

## Janice response mapping

Janice response formats may differ by endpoint/API revision. The normalization is isolated in `src/Services/JanicePriceMapper.php`, and its field paths are configurable. Do not rely on the default paths until they have been checked against a real, redacted response.

## Development

Run PHP syntax checks and the test suite after integrating into a SeAT 5 development environment. The repository currently ships a test plan, not a fully validated test suite.

# Test plan

Automated tests still need to be added and run in a SeAT 5 development installation.

Required coverage:
- Janice request URL, content type, timeout and API-key handling.
- Janice payload normalization using a redacted real response fixture.
- Empty/invalid item lists and missing prices.
- Offer calculation, rounding and minimum payout.
- Member isolation (a member cannot view another member's request).
- Admin allow-list and status transitions.
- Throttling, authentication and CSRF behavior.

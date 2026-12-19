# Contributing to php-whatsapp-order-link

Thank you for considering a contribution. This project is maintained by
Noor Infotech & Software Solutions, and contributions that make WhatsApp order link
building more correct are welcome.

## How to contribute

1. Fork the repository and create a branch for your change.
2. Make the change, with tests for any new or changed behaviour.
3. Run the test suite: `composer test` (or `vendor/bin/phpunit`).
4. Open a pull request against `main`, describing what changed and why.

## Rules for this project

- **Money is integer paise internally.** Never introduce float money
  arithmetic; convert rupees to paise at the boundary and back only
  for output.
- **Zero runtime dependencies.** QR rendering and framework adapters belong
  in `suggest` or separate packages, never in `require`.
- **Strict parsing.** Unknown payload parameters are rejected, not dropped.
  Loosening this needs a strong reason in the pull request.
- **No payment-confirmation claims.** This library builds and parses
  payload strings only; docs must never imply it confirms payments or is
  affiliated with NPCI or any bank.
- **No real business data.** Examples and tests must use fictional VPAs,
  names and references.

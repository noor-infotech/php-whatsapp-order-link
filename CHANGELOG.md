# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- `OrderLink::make()` fluent builder for wa.me order links: cart items
  (name, quantity, unit price in integer paise, optional variant note),
  subtotal, optional delivery charge, grand total, and optional customer
  name/address, table and note in the prefilled message.
- `ChatLink` plain chat link builder with optional prefilled message.
- `PhoneNumber` India-first normalisation (+91/91/0/spaces/dashes) with
  explicit international numbers accepted; format validation only.
- `Money` integer-paise value object with Indian digit grouping
  (₹1,25,000.00); no float money anywhere.
- Correct RFC 3986 encoding (rawurlencode) and a 1000-character message
  length guard so WhatsApp does not silently truncate orders.
- Typed exceptions: `InvalidPhoneNumber`, `InvalidOrder`, `MessageTooLong`.
- Zero runtime dependencies. Link builder only — no WhatsApp API,
  no message sending, no automation.

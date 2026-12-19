# Security Policy

## Reporting a vulnerability

If you find a security issue in php-whatsapp-order-link, please report it
privately instead of opening a public issue.

Email: **info@noorinfotech.co.in** with the subject
"Security: php-whatsapp-order-link".

Please include:

- What the issue is and where it is (file and line, if you know it).
- A small reproduction, if you have one.
- What you think the impact is.

We will acknowledge your report, investigate, and fix it before
disclosing anything publicly.

## Scope

This library builds wa.me links locally. It makes no network calls,
sends no messages and handles no credentials. Reports about links being
usable for spam or impersonation are documentation matters — see the
README's "What this does not do" section — unless validation can be
bypassed to produce a link different from what the caller specified.

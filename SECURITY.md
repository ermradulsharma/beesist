# Security Policy

## Supported Versions

The following versions of Beesist are currently receiving security updates:

| Version | Supported |
| :--- | :--- |
| 2.x (Laravel 11) | ✅ Active |
| 1.x (Laravel 10) | ❌ End of Life |

---

## Reporting a Vulnerability

**Please do not report security vulnerabilities through public GitHub Issues.**

If you discover a security vulnerability in Beesist, please report it responsibly by emailing:

📧 **security@beesist.com**

### What to include in your report

- A description of the vulnerability and its potential impact.
- The steps to reproduce the issue (proof of concept if possible).
- Any relevant affected versions, files, or endpoints.
- Your recommended fix or mitigation (optional but appreciated).

### What to expect

- **Acknowledgement**: We will acknowledge receipt of your report within **48 hours**.
- **Assessment**: We will assess the severity and impact within **5 business days**.
- **Fix & Disclosure**: We will work on a fix and coordinate a responsible disclosure timeline with you. We aim to resolve critical issues within **14 days**.
- **Credit**: With your permission, we will credit you in the CHANGELOG and release notes.

---

## Security Best Practices for Deployments

When self-hosting Beesist, please follow these practices:

1. **Environment**: Never commit `.env` to version control. Use secrets management in production.
2. **Auth**: Enable `ADMIN_REQUIRES_2FA=true` in production.
3. **Passwords**: Set `PASSWORD_EXPIRES_DAYS` and `PASSWORD_HISTORY` to enforce rotation policy.
4. **Database**: Use a dedicated non-root database user with least-privilege access.
5. **Storage**: Ensure `storage/` and `bootstrap/cache/` are not publicly accessible.
6. **Updates**: Keep PHP, Laravel, and all Composer dependencies up to date.
7. **Headers**: Deploy behind a reverse proxy (Nginx) that sets security headers (`X-Frame-Options`, `HSTS`, `CSP`).
8. **Logs**: Ensure `storage/logs/` are not accessible via HTTP.

---

## Scope

The following are **in scope** for security reports:

- Authentication bypass or privilege escalation.
- SQL injection, XSS, CSRF, RCE vulnerabilities.
- Insecure direct object references (IDOR).
- Sensitive data exposure (credentials, PII).
- Stripe/Twilio credential leaks or webhook signature bypass.

The following are **out of scope**:

- Denial of Service (DoS) attacks without a working exploit.
- Rate limiting issues without demonstrated impact.
- Security issues in third-party packages (report those upstream).
- Issues only reproducible with physical access to the server.

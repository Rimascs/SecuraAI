# Targeted security review — November 29, 2026

This follow-up is a source review and syntax validation, not a penetration test. ML scripts, datasets, CSS, historical metrics and existing screenshots are unchanged.

Changes: remove fixed recovery code; operator-issued 256-bit random code, hash-only database record, 15-minute expiry, single-use transactional reset, session-level attempt limit, CSRF on recovery/login/analysis, current user status and password fingerprint checks on protected dashboard/API; Apache rules restrict sensitive local files; clarify offline analysis and contact message claims.

Existing deployments require `migrations/password_recovery.sql` in the intended database. No email service is configured. Trusted operator must verify identity independently and deliver code privately. Old sessions need to sign in again.

Remaining: test MySQL/XAMPP integration, CSRF and recovery expiry/replay, login throttling across sessions/IPs, resource limits and concurrency, logout CSRF, session cookie configuration/HTTPS, dependency review and production deployment. Existing screenshots capture the earlier UI and should not be treated as current marketing wording. Team permission, dataset and image rights must be verified before public sharing. Public code hosting is distinct from public application deployment.

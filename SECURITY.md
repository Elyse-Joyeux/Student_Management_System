# Security Setup

## Before publishing or cloning

1. Never commit `.env`, database passwords, admin passwords, or bcrypt hashes.
2. Copy `.env.example` to `.env` and configure database credentials on each
   deployment.
3. Run `php setup.php` once. Enter a unique admin password of at least 12
   characters. The setup stores only a bcrypt hash.
4. Remove `SMS_ADMIN_EMAIL` and `SMS_ADMIN_PASSWORD` from `.env` after setup.

## Releasing a repository that previously contained credentials

Existing deployments must rotate MySQL credentials and any admin credentials
that were created using the leaked values.

The repository maintainer should purge the leaked values from Git history and
force-update all published branches and tags. For example, using
`git filter-repo`:

```bash
git filter-repo --replace-text replacements.txt
git push --force --all
git push --force --tags
```

`replacements.txt` must contain exact replacement rules for the old passwords,
hashes, and database secrets. Never commit that file or replacement file.
After force-pushing, all collaborators should recreate their local clone.

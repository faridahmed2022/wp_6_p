Title: Temporarily Relax MediaController Permission for Upload Testing

Purpose
- Temporarily allow unauthenticated or any authenticated users to POST to `/wpfd/v1/media` so we can determine whether the 403 is caused by capability checks or by nonce/cookie issues.

Planned change
- Edit `app/REST/MediaController.php` in the route registration for POST `/media` to use a permissive permission callback for testing, e.g.:

```php
// original
'permission_callback' => fn() => current_user_can('upload_files'),

// temporary for testing
'permission_callback' => '__return_true',
```

Scope and rollback
- This change affects only the permission callback for the POST create route and is temporary.
- After testing, we'll revert the change to restore proper capability checks.

Files to edit
- `app/REST/MediaController.php`

Test steps after change
1. Save the PHP change and ensure plugin files are loaded (no restart required).
2. In the browser (logged in or not), attempt to upload a file from the Media page.
3. Observe console/network logs for POST status — if 200, the issue was permission-related; if still 403, the problem is nonce/cookie or server-side blocking.

Security note
- Do not leave this change in production. Revert immediately after diagnosing.

Approval
- Reply `approve-perm` to let me apply this temporary permission relaxation. I'll open the file before editing and show the diff after making the change.

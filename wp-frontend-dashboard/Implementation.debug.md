Title: Add Debug Logging to Media Upload

Purpose
- When a file is selected the upload appears to stop; we need more client-side visibility to determine if the request is sent and what response the server returns.

Planned changes
- Add verbose console logging to `frontend/src/pages/MediaManager.tsx` in these places:
  - When file selection occurs (log filename and size).
  - Before sending the XHR (log URL and headers including nonce presence).
  - In `xhr.upload.onprogress` (log percent and loaded/total).
  - In `xhr.onreadystatechange` log `readyState`, `status`, and responseText for non-2xx.
  - On catch paths log error objects.
- Optionally show a small UI toast/alert on upload failure for immediate feedback.

Files to edit
- `frontend/src/pages/MediaManager.tsx` — add `console.log` statements and optional `alert()` on failures.

Test steps after edits
1. Run `npm run build` in the frontend directory.
2. Open browser DevTools Console and Network.
3. Select a file in the Media page and watch console logs and network requests.

Approval
- Reply `approve-debug` to let me apply these debug changes to `MediaManager.tsx` and run the build.

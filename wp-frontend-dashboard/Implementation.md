Title: Add Upload UI to Media Manager

Summary
- Problem: The Media Manager page currently shows a placeholder and lacks an upload option.
- Goal: Restore a working Media Manager UI with: upload button, drag-and-drop, upload progress, pagination, and delete.

Current state
- `frontend/src/pages/MediaManager.tsx` is a placeholder component.
- `frontend/src/pages/Dashboard.tsx` routes to `MediaManager` correctly.
- Backend REST endpoints exist under `wpfd/v1/media` (supports pagination and upload).
- `app/Core/Assets.php` localizes `WPFD.api` and `WPFD.nonce` for API use.

Analysis
- Missing upload UI is purely a frontend issue; backend endpoints are present and require authenticated users with `upload_files` capability.
- Reintroducing the MediaManager UI requires replacing the placeholder with a component that:
  - Fetches media via GET `/wp-json/wpfd/v1/media?page=&per_page=` using `credentials: 'same-origin'` and `X-WP-Nonce` header.
  - Implements file upload to POST `/wp-json/wpfd/v1/media` with FormData and sets `X-WP-Nonce`, using XHR to provide progress.
  - Provides drag-and-drop support and resets file input after upload.
  - Shows pagination controls and per-page selector and updates the grid after actions.

Files to change
- `frontend/src/pages/MediaManager.tsx` — replace placeholder with full UI implementation.

Commands to run locally (frontend)
```powershell
cd wp-content/plugins/wp-frontend-dashboard/frontend
npm install      # if not installed
npm run build
```

How I'll implement (step-by-step)
1. Create this `Implementation.md` here and wait for your approval.
2. Open and show `frontend/src/pages/MediaManager.tsx` (done).
3. Replace `MediaManager.tsx` with a React+TypeScript component that implements:
   - `fetchMedia()` with page/per_page and error handling
   - `uploadFile()` using XHR with `X-WP-Nonce` header and progress callback
   - `handleUpload()` for file input and drag-and-drop
   - `deleteMedia()` to call DELETE endpoint and refresh
   - UI: upload button, progress bar, grid, pagination
4. Run `npm run build` and fix any TypeScript errors.
5. Test in browser (log in to WP, open Dashboard → Media, upload an image, confirm it appears).
6. Commit changes if you approve.

Testing checklist
- [ ] Build completes without TypeScript errors.
- [ ] Uploading a small image succeeds and shows progress.
- [ ] Uploaded item appears in the grid after upload.
- [ ] Delete button removes an item and grid refreshes.
- [ ] Pagination works and updates properly.

Risks and notes
- Must test as a logged-in WP user with `upload_files` capability — unauthenticated requests return 401.
- Large uploads may be blocked by PHP `upload_max_filesize`/`post_max_size` settings.
- If any backend changes are needed (unlikely), we'll document them and pause for approval.

If you approve this Implementation.md, reply "approve" and I'll open `MediaManager.tsx` again and apply the changes.

-- End Implementation --

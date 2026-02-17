# Database Design & Isolation Plan (WPMU)

This document outlines the database architecture and security measures for the WordPress Multisite Frontend Dashboard.

## Strategy Summary
We leverage native WordPress Multisite (WPMU) partitioned tables for natural data isolation.

### 1. Database Schema
- **Posts/Pages**: `wp_{blog_id}_posts`
- **Media**: `wp_{blog_id}_posts` & `wp_{blog_id}_postmeta`
- **Menus**: `wp_{blog_id}_terms`
- **Settings/Logo**: `wp_{blog_id}_options`

### 2. Security Layers
1. **WP Prefix Isolation**: Each site query uses its own table prefix.
2. **Capability Scoping**: Users are restricted to their registered site via the `wp_{blog_id}_user_roles` capability check.
3. **API Nonce Validation**: Nonces are site and user-specific.

## Frontend Management
The React dashboard interacts with the REST API under the `/site-n/wp-json/` namespace, ensuring all data fetched or updated is unique to the current client's site context.

---
*Created on: 2026-01-10*

# WordPress Multisite Isolation Plan

To ensure that clients can only access their specific dashboards and remain isolated from other sites in the network, we will implement membership-based access control.

## Proposed Strategy

### 1. Membership-Aware Registration
When a user registers on a specific site (e.g., `site-01`), they must be explicitly added as a member of *that* site only.

- **Action**: Update `AuthController::createUser` to use `add_user_to_blog()` immediately after creation.
- **Default Role**: 'subscriber' or a custom 'client' role.

### 2. Multisite Authentication Guard
The login process for a specific site should verify that the user is actually a member of that site. If they exist on the network but don't belong to the current site, access should be denied.

- **Action**: Update `AuthController::login` to check `is_user_member_of_blog(user_id, get_current_blog_id())`.

### 3. Global REST API Permission Check
All dashboard-related API endpoints must verify membership before returning data or processing actions.

- **Action**: Move common permission logic to a helper or base controller.
- **Enforcement**: Ensure `permission_callback` for all routes includes a check for site membership.

### 4. Frontend Resilience
The React application already uses the injected `WPFD.base` and `WPFD.api` variables, ensuring it talks to the correct context. We will ensure error handling specifically captures membership failures.

---

## Proposed Changes

### [Backend] REST Controllers

#### [MODIFY] [AuthController.php](file:///c:/xampp/htdocs/Frontend_Dashboard_01/wp-content/plugins/wp-frontend-dashboard/app/REST/AuthController.php)
- Implement membership check in `login` method.
- Implement site-specific assignment in `createUser` method.

#### [MODIFY] [PostController.php](file:///c:/xampp/htdocs/Frontend_Dashboard_01/wp-content/plugins/wp-frontend-dashboard/app/REST/PostController.php) (and others)
- Update `permission_callback` to verify site membership.

## Verification Plan

### Automated/Manual Tests
- **Isolation Test**: Create a user on `site-01`. Try to log in to `site-02/login` with those credentials. It should fail.
- **Access Test**: Log in to `site-01/login`. It should redirect to and load `site-01/dashboard`.
- **API Leak Test**: Authenticate on `site-01`, then try to manually call `site-02/wp-json/wpfd/v1/posts`. It should return a 403 Forbidden.

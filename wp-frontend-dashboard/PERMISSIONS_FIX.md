# Media Deletion Permission Issue - Fix Guide

## Problem
You're seeing the error: "You do not have permission to delete this media."

## Root Cause
WordPress checks user capabilities when deleting media (attachments). The current user doesn't have the required capability to delete the specific attachment.

## Required Capabilities
To delete media in WordPress, users need:
1. **`delete_post`** - Checked against the specific attachment ID
2. **`upload_files`** - General capability to work with media
3. **`delete_posts`** - To delete their own uploads
4. **`delete_others_posts`** - To delete media uploaded by other users (admin feature)

## Solutions

### Solution 1: Check Your User Role (Recommended)
The logged-in user must have proper WordPress capabilities. Check what role the user has:

1. Go to **WordPress Admin → Users**
2. Check the user's role (should be Administrator, Editor, or Author)
3. **Administrator** has all permissions
4. **Editor** can delete published posts and media
5. **Author** can only delete their own media
6. **Contributor/Subscriber** cannot delete media

**Quick Fix**: Change the user's role to Administrator or Editor.

### Solution 2: Add Capabilities to Custom Roles
If you're using a custom user role or want to grant specific permissions:

Add this code to your theme's `functions.php` or create a custom plugin:

```php
function wpfd_add_media_capabilities() {
    // Get the role you want to modify (e.g., 'editor', 'author', etc.)
    $role = get_role('author'); // Change 'author' to your desired role
    
    if ($role) {
        // Add capabilities to delete media
        $role->add_cap('upload_files');
        $role->add_cap('delete_posts');
        // Uncomment the line below if you want the role to delete others' media
        // $role->add_cap('delete_others_posts');
    }
}
add_action('init', 'wpfd_add_media_capabilities');
```

### Solution 3: Temporarily Allow All Logged-In Users (Not Recommended for Production)
If you want to allow any logged-in user to delete media (use with caution):

Edit `wp-content/plugins/wp-frontend-dashboard/app/REST/MediaController.php`:

Change line ~34 from:
```php
if (!current_user_can('delete_post', $id)) {
```

To:
```php
if (!is_user_logged_in() || !current_user_can('upload_files')) {
```

⚠️ **Warning**: This allows any logged-in user to delete ANY media, which is a security risk.

### Solution 4: Check if User is Media Owner
To allow users to delete only their own media:

Edit the permission callback in `MediaController.php`:

```php
'permission_callback' => function($request) {
    $id = isset($request['id']) ? intval($request['id']) : 0;
    if (!$id) return new \WP_Error('invalid_id', 'Invalid media ID', ['status' => 400]);
    
    if (!is_user_logged_in()) {
        return new \WP_Error('rest_forbidden', 'You must be logged in.', ['status' => 401]);
    }
    
    $attachment = get_post($id);
    if (!$attachment || $attachment->post_type !== 'attachment') {
        return new \WP_Error('invalid_attachment', 'Invalid attachment ID', ['status' => 404]);
    }
    
    $current_user_id = get_current_user_id();
    
    // Allow if user is the author OR has delete_others_posts capability
    if ($attachment->post_author == $current_user_id || current_user_can('delete_others_posts')) {
        return true;
    }
    
    return new \WP_Error('rest_forbidden', 'You can only delete your own media.', ['status' => 403]);
},
```

## Debugging
To see detailed permission logs:

1. Enable WordPress debugging in `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

2. Check the debug log at: `wp-content/debug.log`
3. Look for entries starting with `[WPFD]`

## Testing
After applying a fix:
1. Log in with the appropriate user
2. Try deleting a media item
3. Check browser console and WordPress debug log for any errors

## Recommended Solution
**For most cases**: Ensure the logged-in user has the **Editor** or **Administrator** role, which includes proper media management capabilities by default.

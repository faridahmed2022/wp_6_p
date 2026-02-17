# WP Frontend Dashboard - Usage Guide

This guide explains how to set up and use the WP Frontend Dashboard plugin.

## 1. Initial Setup
*   **Multisite Activation**: This plugin is designed specifically for WordPress Multisite. Go to your **Network Admin > Plugins** and either "Network Activate" it or activate it specifically for the subsites where you want the frontend dashboard.
*   **Permalinks**: Ensure your Permalinks are set to something other than "Plain" (e.g., "Post name") in **Settings > Permalinks**. This is required for the custom `/dashboard` and `/login` routes to work.

## 2. Accessing the Frontend
The plugin automatically creates the following specialized routes:
*   **Login**: `https://your-subsite.com/login/`
*   **Registration**: `https://your-subsite.com/register/` (Requires "Anyone can register" to be enabled in WP settings).
*   **Dashboard**: `https://your-subsite.com/dashboard/`

## 3. Using the Dashboard
Once logged in, you will see a sleek, dark-themed interface with a sidebar for navigation:

*   **Overview**: View quick stats like total posts, pages, and media items.
*   **Posts & Pages**: View a modern list of your content. You can delete items directly from the list.
*   **Media**: A dedicated gallery where you can see all your uploads and add new images via the "Upload New" button.
*   **Menus**: Allows you to assign your existing WordPress navigation menus to theme locations (Primary, Footer, etc.) without going to the backend.
*   **General Settings**: Update your Site Title, Tagline, and see your current Logo and Favicon.
*   **Profile**: Update your display name and change your password in a focused, clean interface.

## 4. Technical Note for Developers
If you are developing or customizing the frontend, remember that the React application resides in the `frontend/` folder. If you modify any `.tsx` or `.css` files there, you must rebuild the project to see changes:
```bash
cd wp-content/plugins/wp-frontend-dashboard/frontend
npm install
npm run build
```
The backend automatically picks up the bundled assets from the `build/` directory for production use.

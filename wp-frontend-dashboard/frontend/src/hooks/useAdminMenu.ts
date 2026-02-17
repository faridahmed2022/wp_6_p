import { useState, useEffect } from 'react';
import { errorLogger } from '../utils/errorLogger';

export interface MenuItem {
  id: string;
  label: string;
  icon: string;
  url: string;
  position: number;
  capability: string;
  menu_slug: string;
  badge_count: number | null;
  is_current: boolean;
  submenu: SubMenuItem[];
}

export interface SubMenuItem {
  id: string;
  label: string;
  url: string;
  capability: string;
  menu_slug: string;
  badge_count: null;
}

export interface MenuCounts {
  pending_posts: number;
  pending_pages: number;
  pending_comments: number;
  pending_users: number;
  pending_updates: number;
  pending_plugin_updates: number;
}

export const useAdminMenu = (currentPage: string = '') => {
  const [menuItems, setMenuItems] = useState<MenuItem[]>([]);
  const [counts, setCounts] = useState<MenuCounts | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    const fetchMenuData = async () => {
      try {
        setLoading(true);
        setError(null);

        // Fetch main menu
        const menuResponse = await fetch(`${(window as any).WPFD.api}wpfd/v1/admin-menu?current_page=${encodeURIComponent(currentPage)}`, {
          credentials: 'include',
          headers: {
            'X-WP-Nonce': (window as any).WPFD.nonce,
          },
        });
        if (!menuResponse.ok) {
          const errorText = await menuResponse.text();
          console.error('Menu API Response:', errorText);
          throw new Error(`Failed to fetch admin menu (${menuResponse.status})`);
        }
        const menuData = await menuResponse.json();
        
        // Check if response has an error
        if (menuData.code && menuData.message) {
          throw new Error(menuData.message);
        }

        // Fetch counts
        const countsResponse = await fetch(`${(window as any).WPFD.api}wpfd/v1/admin-menu/counts`, {
          credentials: 'include',
          headers: {
            'X-WP-Nonce': (window as any).WPFD.nonce,
          },
        });
        if (!countsResponse.ok) {
          throw new Error('Failed to fetch menu counts');
        }
        const countsData = await countsResponse.json();

        // Update badge counts in menu items
        const updatedMenuItems = menuData.menu_items.map((item: MenuItem) => ({
          ...item,
          badge_count: countsData[`pending_${item.menu_slug.replace('edit.php', 'posts').replace('edit-comments.php', 'comments')}`] ?? item.badge_count,
        }));

        setMenuItems(updatedMenuItems);
        setCounts(countsData);
      } catch (err) {
        const message = err instanceof Error ? err.message : 'An error occurred';
        setError(message);
        
        // Log error to external service
        errorLogger.error('Failed to fetch admin menu', err instanceof Error ? err : new Error(message), {
          currentPage,
          timestamp: new Date().toISOString(),
        });
        
        // Fallback to empty menu instead of showing error indefinitely
        setMenuItems([]);
        setCounts(null);
      } finally {
        setLoading(false);
      }
    };

    fetchMenuData();

    // Optional: Poll for updates every 30 seconds
    const interval = setInterval(fetchMenuData, 30000);
    return () => clearInterval(interval);
  }, [currentPage]);

  return {
    menuItems,
    counts,
    loading,
    error,
    refetch: async () => {
      // Manual refetch trigger
      const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/admin-menu?current_page=${encodeURIComponent(currentPage)}`, {
        credentials: 'include',
        headers: {
          'X-WP-Nonce': (window as any).WPFD.nonce,
        },
      });
      if (response.ok) {
        const data = await response.json();
        setMenuItems(data.menu_items);
      }
    },
  };
};

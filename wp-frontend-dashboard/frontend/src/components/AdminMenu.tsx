import { useState, useMemo } from 'react';
import { Menu, X, AlertCircle, LogOut } from 'lucide-react';
import { MenuItem } from './MenuItem';
import { useAdminMenu } from '../hooks/useAdminMenu';

interface AdminMenuProps {
  isCollapsed?: boolean;
  onToggleCollapse?: () => void;
  currentPage?: string;
}

export const AdminMenu = ({
  isCollapsed = false,
  onToggleCollapse,
  currentPage = '',
}: AdminMenuProps) => {
  const { menuItems, counts, loading, error } = useAdminMenu(currentPage);
  const [expandedMenus, setExpandedMenus] = useState<Set<string>>(new Set());

  // Group menu items by position ranges
  const groupedMenuItems = useMemo(() => {
    const groups: Record<string, typeof menuItems> = {
      dashboard: [],
      content: [],
      appearance: [],
      plugins: [],
      users: [],
      tools: [],
      settings: [],
    };

    const getGroupBySlug = (menuSlug: string) => {
      const normalizedSlug = (menuSlug || '').toLowerCase();

      if (normalizedSlug === 'index.php') return 'dashboard';

      if (
        normalizedSlug === 'edit.php' ||
        normalizedSlug.startsWith('edit.php?post_type=page') ||
        normalizedSlug === 'upload.php' ||
        normalizedSlug === 'edit-comments.php'
      ) {
        return 'content';
      }

      if (
        normalizedSlug === 'themes.php' ||
        normalizedSlug === 'customize.php' ||
        normalizedSlug === 'widgets.php' ||
        normalizedSlug === 'nav-menus.php'
      ) {
        return 'appearance';
      }

      if (
        normalizedSlug === 'plugins.php' ||
        normalizedSlug === 'plugin-install.php' ||
        normalizedSlug === 'plugin-editor.php'
      ) {
        return 'plugins';
      }

      if (
        normalizedSlug === 'users.php' ||
        normalizedSlug === 'profile.php'
      ) {
        return 'users';
      }

      if (
        normalizedSlug === 'tools.php' ||
        normalizedSlug === 'import.php' ||
        normalizedSlug === 'export.php'
      ) {
        return 'tools';
      }

      if (
        normalizedSlug.startsWith('options-') ||
        normalizedSlug === 'settings.php'
      ) {
        return 'settings';
      }

      return null;
    };

    menuItems.forEach((item) => {
      const mappedGroup = getGroupBySlug(item.menu_slug);

      if (mappedGroup) {
        groups[mappedGroup].push(item);
        return;
      }

      if (item.position < 5) {
        groups.dashboard.push(item);
      } else if (item.position < 20) {
        groups.content.push(item);
      } else if (item.position < 40) {
        groups.appearance.push(item);
      } else if (item.position < 60) {
        groups.plugins.push(item);
      } else if (item.position < 70) {
        groups.users.push(item);
      } else if (item.position < 95) {
        groups.tools.push(item);
      } else {
        groups.settings.push(item);
      }
    });

    return groups;
  }, [menuItems]);

  const handleToggleExpand = (id: string) => {
    const newExpanded = new Set(expandedMenus);
    if (newExpanded.has(id)) {
      newExpanded.delete(id);
    } else {
      newExpanded.add(id);
    }
    setExpandedMenus(newExpanded);
  };

  const handleLogout = () => {
    // Redirect to the backend logout route
    window.location.href = (window as any).WPFD.base + 'logout';
  };

  // Render menu group
  const renderGroup = (items: typeof menuItems, groupName: string) => {
    if (items.length === 0) return null;

    const groupLabels = {
      dashboard: 'Dashboard',
      content: 'Content',
      appearance: 'Appearance',
      plugins: 'Plugins',
      users: 'Users & Access',
      tools: 'Tools',
      settings: 'Settings',
    };

    return (
      <div key={groupName} className="mb-6">
        {!isCollapsed && (
          <h3 className="px-4 py-2 text-xs font-bold text-slate-600 uppercase tracking-widest">
            {groupLabels[groupName as keyof typeof groupLabels]}
          </h3>
        )}
        <div className="space-y-1">
          {items.map((item) => (
            <MenuItem
              key={item.id}
              item={item}
              isExpanded={expandedMenus.has(item.id)}
              onToggleExpand={handleToggleExpand}
              isCollapsed={isCollapsed}
            />
          ))}
        </div>
      </div>
    );
  };

  if (loading) {
    return (
      <aside className={`${isCollapsed ? 'w-20' : 'w-72'} bg-slate-950 border-r border-white/5 fixed h-full z-20 transition-all duration-300 flex flex-col`}>
        <div className="p-6 space-y-4">
          {[...Array(8)].map((_, i) => (
            <div key={i} className="h-10 bg-slate-800 rounded animate-pulse"></div>
          ))}
        </div>
      </aside>
    );
  }

  if (error) {
    // Fallback menu when API fails
    const fallbackMenuItems = [
      { id: 'dashboard', label: 'Dashboard', icon: 'LayoutDashboard', url: '/dashboard', position: 2, capability: 'read', menu_slug: 'index.php', badge_count: null, is_current: false, submenu: [] },
      { id: 'posts', label: 'Posts', icon: 'FileText', url: '/dashboard/posts', position: 5, capability: 'edit_posts', menu_slug: 'edit.php', badge_count: null, is_current: false, submenu: [] },
      { id: 'pages', label: 'Pages', icon: 'FileText', url: '/dashboard/pages', position: 10, capability: 'edit_pages', menu_slug: 'edit.php?post_type=page', badge_count: null, is_current: false, submenu: [] },
      { id: 'media', label: 'Media', icon: 'Image', url: '/dashboard/media', position: 15, capability: 'upload_files', menu_slug: 'upload.php', badge_count: null, is_current: false, submenu: [] },
      { id: 'comments', label: 'Comments', icon: 'MessageSquare', url: '/dashboard/comments', position: 20, capability: 'moderate_comments', menu_slug: 'edit-comments.php', badge_count: null, is_current: false, submenu: [] },
      { id: 'themes', label: 'Themes', icon: 'Palette', url: '/dashboard/themes', position: 40, capability: 'switch_themes', menu_slug: 'themes.php', badge_count: null, is_current: false, submenu: [] },
      { id: 'plugins', label: 'Plugins', icon: 'Puzzle', url: '/dashboard/plugins', position: 50, capability: 'activate_plugins', menu_slug: 'plugins.php', badge_count: null, is_current: false, submenu: [] },
      { id: 'users', label: 'Users', icon: 'Users', url: '/dashboard/users', position: 60, capability: 'list_users', menu_slug: 'users.php', badge_count: null, is_current: false, submenu: [] },
      { id: 'settings', label: 'Settings', icon: 'Settings', url: '/dashboard/settings', position: 100, capability: 'manage_options', menu_slug: 'options-general.php', badge_count: null, is_current: false, submenu: [] },
    ];

    return (
      <aside className={`${isCollapsed ? 'w-20' : 'w-72'} bg-slate-950 border-r border-white/5 fixed h-full z-20 transition-all duration-300 flex flex-col shadow-[20px_0_40px_-15px_rgba(0,0,0,0.5)]`}>
        {/* Header */}
        <div className={`h-20 flex items-center ${isCollapsed ? 'justify-center' : 'px-6'} border-b border-white/5 bg-slate-950`}>
          {!isCollapsed && (
            <div className="flex items-center space-x-3 flex-1">
              <div className="w-10 h-10 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                <span className="text-xl font-black text-white">W</span>
              </div>
              <div className="flex flex-col">
                <span className="text-lg font-bold text-white leading-tight">WPFD</span>
                <span className="text-[10px] font-bold text-slate-500 uppercase tracking-widest -mt-0.5">Dashboard</span>
              </div>
            </div>
          )}
          <button
            onClick={onToggleCollapse}
            className="p-2 hover:bg-slate-800 rounded-lg transition-colors text-slate-400 hover:text-white"
            title={isCollapsed ? 'Expand' : 'Collapse'}
          >
            {isCollapsed ? <Menu className="w-5 h-5" /> : <X className="w-5 h-5" />}
          </button>
        </div>

        {/* Error notification */}
        {!isCollapsed && (
          <div className="mx-4 mt-4 p-3 bg-red-500/10 border border-red-500/20 rounded-lg">
            <div className="flex items-start gap-2">
              <AlertCircle className="w-4 h-4 text-red-400 flex-shrink-0 mt-0.5" />
              <div className="text-xs text-red-300">
                <p className="font-semibold">Menu API Error</p>
                <p className="mt-1 text-red-400/80">Using fallback menu</p>
              </div>
            </div>
          </div>
        )}

        {/* Fallback menu items */}
        <nav className="flex-1 overflow-y-auto p-4 space-y-2 custom-scrollbar">
          <p className="text-[10px] font-extrabold text-slate-600 uppercase tracking-[0.3em] mb-4 px-2">
            {isCollapsed ? '' : 'Menu'}
          </p>
          <div className="space-y-1">
            {fallbackMenuItems.map((item) => (
              <MenuItem
                key={item.id}
                item={item}
                isExpanded={false}
                onToggleExpand={() => {}}
                isCollapsed={isCollapsed}
              />
            ))}
          </div>
        </nav>

        {/* Footer - Logout */}
        <div className="border-t border-white/5 bg-slate-950/50 backdrop-blur-xl p-4">
          <button
            onClick={handleLogout}
            className="flex items-center space-x-3 w-full px-4 py-3 !text-slate-400 hover:bg-red-500/10 hover:!text-red-400 rounded-lg transition-all duration-300 group"
          >
            <LogOut className="w-5 h-5 flex-shrink-0" />
            {!isCollapsed && <span className="font-semibold text-sm">Sign Out</span>}
          </button>
        </div>
      </aside>
    );
  }

  return (
    <aside className={`${
      isCollapsed ? 'w-20' : 'w-72'
    } bg-slate-950 border-r border-white/5 fixed h-full z-20 flex flex-col transition-all duration-300 shadow-[20px_0_40px_-15px_rgba(0,0,0,0.5)]`}>
      {/* Header */}
      <div className={`h-20 flex items-center ${isCollapsed ? 'justify-center' : 'px-6'} border-b border-white/5 bg-slate-950`}>
        {!isCollapsed ? (
          <div className="flex items-center space-x-3 flex-1">
            <div className="w-10 h-10 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
              <span className="text-xl font-black text-white">W</span>
            </div>
            <div className="flex flex-col">
              <span className="text-lg font-bold text-white leading-tight">WPFD</span>
              <span className="text-[10px] font-bold text-slate-500 uppercase tracking-widest -mt-0.5">Dashboard</span>
            </div>
          </div>
        ) : null}
        <button
          onClick={onToggleCollapse}
          className="p-2 hover:bg-slate-800 rounded-lg transition-colors text-slate-400 hover:text-white"
          title={isCollapsed ? 'Expand' : 'Collapse'}
        >
          {isCollapsed ? <Menu className="w-5 h-5" /> : <X className="w-5 h-5" />}
        </button>
      </div>

      {/* Menu Items */}
      <nav className="flex-1 overflow-y-auto p-4 space-y-2 custom-scrollbar">
        <p className="text-[10px] font-extrabold text-slate-600 uppercase tracking-[0.3em] mb-4 px-2">
          {isCollapsed ? '' : 'Menu'}
        </p>
        {renderGroup(groupedMenuItems.dashboard, 'dashboard')}
        {renderGroup(groupedMenuItems.content, 'content')}
        {renderGroup(groupedMenuItems.appearance, 'appearance')}
        {renderGroup(groupedMenuItems.plugins, 'plugins')}
        {renderGroup(groupedMenuItems.users, 'users')}
        {renderGroup(groupedMenuItems.tools, 'tools')}
        {renderGroup(groupedMenuItems.settings, 'settings')}
      </nav>

      {/* Footer - Quick Stats and Logout */}
      <div className="border-t border-white/5 bg-slate-950/50 backdrop-blur-xl p-4">
        {!isCollapsed && counts && (
          <div className="text-xs text-slate-400 space-y-2 mb-4 pb-4 border-b border-white/5">
            {counts.pending_posts > 0 && (
              <div className="flex justify-between">
                <span>Draft Posts:</span>
                <span className="font-semibold text-blue-400">{counts.pending_posts}</span>
              </div>
            )}
            {counts.pending_comments > 0 && (
              <div className="flex justify-between">
                <span>Pending Comments:</span>
                <span className="font-semibold text-yellow-400">{counts.pending_comments}</span>
              </div>
            )}
            {counts.pending_plugin_updates > 0 && (
              <div className="flex justify-between">
                <span>Plugin Updates:</span>
                <span className="font-semibold text-red-400">{counts.pending_plugin_updates}</span>
              </div>
            )}
          </div>
        )}
        <button
          onClick={handleLogout}
          className="flex items-center space-x-3 w-full px-4 py-3 !text-slate-400 hover:bg-red-500/10 hover:!text-red-400 rounded-lg transition-all duration-300 group"
        >
          <LogOut className="w-5 h-5 flex-shrink-0" />
          {!isCollapsed && <span className="font-semibold text-sm">Sign Out</span>}
        </button>
      </div>
    </aside>
  );
};

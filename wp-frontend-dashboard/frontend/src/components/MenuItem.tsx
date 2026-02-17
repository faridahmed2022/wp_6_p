import { useState } from 'react';
import { ChevronDown } from 'lucide-react';
import { MenuBadge } from './MenuBadge';
import * as Icons from 'lucide-react';
import { useNavigate, useLocation } from 'react-router-dom';
import type { MenuItem as MenuItemType, SubMenuItem } from '../hooks/useAdminMenu';

interface MenuItemProps {
  item: MenuItemType;
  isExpanded?: boolean;
  onToggleExpand?: (id: string) => void;
  isCollapsed?: boolean;
}

export const MenuItem = ({ item, isExpanded = false, onToggleExpand, isCollapsed = false }: MenuItemProps) => {
  const navigate = useNavigate();
  const location = useLocation();
  const [isHovering, setIsHovering] = useState(false);

  // Get icon component
  const getIcon = (iconName: string) => {
    if (iconName.startsWith('http') || iconName.startsWith('data:')) {
      return (
        <img
          src={iconName}
          alt={item.label}
          className="w-5 h-5 object-contain"
        />
      );
    }

    const IconComponent = (Icons as any)[iconName];
    if (IconComponent) {
      return <IconComponent className="w-5 h-5" />;
    }

    return <Icons.Box className="w-5 h-5" />;
  };

  const handleClick = () => {
    if (item.submenu.length > 0) {
      onToggleExpand?.(item.id);
    } else {
      navigate(item.url);
    }
  };

  const handleSubmenuClick = (url: string) => {
    navigate(url);
  };

  const hasSubmenu = item.submenu.length > 0;
  const isCurrentItem = location.pathname === item.url || location.pathname.startsWith(item.url.replace(/\/$/, '') + '/');

  return (
    <div className="w-full">
      {/* Main menu item */}
      <button
        onClick={handleClick}
        onMouseEnter={() => setIsHovering(true)}
        onMouseLeave={() => setIsHovering(false)}
        className={`w-full flex items-center justify-between px-4 py-3.5 rounded-2xl transition-all duration-300 group relative overflow-hidden ${
          isCurrentItem
            ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-xl shadow-blue-500/20 ring-1 ring-white/10'
            : '!text-slate-400 hover:bg-white/[0.03] hover:!text-white hover:translate-x-1'
        }`}
        title={isCollapsed && !isHovering ? item.label : ''}
      >
        <div className="flex items-center gap-3 min-w-0 flex-1">
          <div className="flex-shrink-0">
            <div className={`transition-transform duration-300 ${
              isCurrentItem ? 'text-white scale-110' : 'text-slate-500 group-hover:text-white group-hover:scale-110'
            }`}>
              {getIcon(item.icon)}
            </div>
          </div>
          {!isCollapsed && (
            <span className={`truncate text-sm text-white tracking-wide transition-colors ${
              isCurrentItem ? 'font-bold' : 'font-medium'
            }`}>
              {item.label}
            </span>
          )}
        </div>

        <div className="flex items-center gap-2 flex-shrink-0">
          {item.badge_count && item.badge_count > 0 && !isCollapsed && (
            <MenuBadge count={item.badge_count} variant={
              item.label.includes('Comment') ? 'warning' :
              item.label.includes('Plugin') ? 'danger' :
              'default'
            } />
          )}
          {hasSubmenu && !isCollapsed && (
            <ChevronDown
              className={`w-4 h-4 transition-transform ${
                isCurrentItem ? 'text-white' : 'text-slate-400 group-hover:text-white'
              } ${
                isExpanded ? 'rotate-180' : ''
              }`}
            />
          )}
          {isCurrentItem && (
            <div className="ml-auto w-1 h-4 bg-white/30 rounded-full animate-pulse"></div>
          )}
        </div>
      </button>

      {/* Submenu items */}
      {hasSubmenu && isExpanded && !isCollapsed && (
        <div className="mt-2 ml-6 border-l-2 border-white/10 pl-4 space-y-1">
          {item.submenu.map((submenu: SubMenuItem) => {
            const isSubActive = location.pathname === submenu.url;
            return (
              <button
                key={submenu.id}
                onClick={() => handleSubmenuClick(submenu.url)}
                className={`w-full text-left px-3 py-2 rounded-lg text-sm transition-all duration-200 ${
                  isSubActive
                    ? 'bg-blue-500/20 text-white font-semibold border-l-2 border-blue-400'
                    : 'text-slate-400 hover:bg-white/[0.05] hover:text-white hover:translate-x-1'
                }`}
              >
                {submenu.label}
              </button>
            );
          })}
        </div>
      )}

      {/* Tooltip for collapsed state */}
      {isCollapsed && isHovering && (
        <div className="fixed left-24 bg-slate-800 text-white px-4 py-2.5 rounded-xl whitespace-nowrap text-sm z-50 shadow-2xl border border-white/10 backdrop-blur-xl">
          <span className="font-medium">{item.label}</span>
          {item.badge_count && item.badge_count > 0 && (
            <span className="ml-2 inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-blue-500 text-white text-xs font-bold">
              {item.badge_count > 99 ? '99+' : item.badge_count}
            </span>
          )}
        </div>
      )}
    </div>
  );
};

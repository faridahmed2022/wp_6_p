interface MenuBadgeProps {
  count: number | null | undefined;
  variant?: 'default' | 'warning' | 'danger' | 'success';
}

export const MenuBadge = ({ count, variant = 'default' }: MenuBadgeProps) => {
  if (!count || count === 0) {
    return null;
  }

  const variantClasses = {
    default: 'bg-blue-500 text-white',
    warning: 'bg-yellow-500 text-white',
    danger: 'bg-red-500 text-white',
    success: 'bg-green-500 text-white',
  };

  return (
    <span className={`inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full text-xs font-semibold ${variantClasses[variant]}`}>
      {count > 99 ? '99+' : count}
    </span>
  );
};

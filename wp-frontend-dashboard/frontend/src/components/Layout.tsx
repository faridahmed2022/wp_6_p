import { useState, useEffect } from 'react'
import { Link, useLocation, useNavigate } from 'react-router-dom'
import {
    User,
    Bell,
    Search,
    Menu,
    X
} from 'lucide-react'
import { useAuthStore } from '../store/authStore'
import { AdminMenu } from './AdminMenu'

export default function Layout({ children }: { children: React.ReactNode }) {
    const location = useLocation()
    const navigate = useNavigate()
    const { user } = useAuthStore()
    const [isCollapsed, setIsCollapsed] = useState(false)
    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false)
    const [isMobile, setIsMobile] = useState(window.innerWidth < 768)
    const [isTablet, setIsTablet] = useState(window.innerWidth < 1024)
    const [searchQuery, setSearchQuery] = useState('')

    const formatCrumbLabel = (segment: string) => {
        let decoded = segment
        try {
            decoded = decodeURIComponent(segment)
        } catch {
            decoded = segment
        }

        const cleaned = decoded
            .replace(/\?.*$/, '')
            .replace(/-?phpreturn.*$/i, '-php')

        const normalized = cleaned.replace(/^options-/, '').replace(/-php$/, '')
        if (normalized === 'dashboard') return 'Dashboard'
        return normalized
            .split('-')
            .filter(Boolean)
            .map((part) => part.charAt(0).toUpperCase() + part.slice(1))
            .join(' ')
    }

    const pathSegments = location.pathname.split('/').filter(Boolean)
    const dashboardIndex = pathSegments.indexOf('dashboard')
    const crumbs = dashboardIndex >= 0 ? pathSegments.slice(dashboardIndex + 1) : []

    // Handle responsive behavior
    useEffect(() => {
        const handleResize = () => {
            const width = window.innerWidth
            setIsMobile(width < 768)
            setIsTablet(width < 1024)
            
            // Auto-close mobile menu when resizing to desktop
            if (width >= 768) {
                setIsMobileMenuOpen(false)
            }
        }

        window.addEventListener('resize', handleResize)
        return () => window.removeEventListener('resize', handleResize)
    }, [])

    // Lock body scroll when mobile menu is open
    useEffect(() => {
        if (isMobileMenuOpen) {
            document.body.style.overflow = 'hidden'
        } else {
            document.body.style.overflow = 'unset'
        }
        return () => {
            document.body.style.overflow = 'unset'
        }
    }, [isMobileMenuOpen])

    return (
        <div className="min-h-screen bg-slate-50">
            {/* Desktop Sidebar - Fixed on left for screens >= 768px */}
            {!isMobile && (
                <div className="fixed left-0 top-0 h-full z-20">
                    <AdminMenu
                        isCollapsed={isCollapsed}
                        onToggleCollapse={() => setIsCollapsed(!isCollapsed)}
                        currentPage={location.pathname}
                    />
                </div>
            )}

            {/* Mobile Menu Overlay Backdrop */}
            {isMobile && isMobileMenuOpen && (
                <div
                    className="fixed inset-0 bg-black/50 z-30"
                    onClick={() => setIsMobileMenuOpen(false)}
                    aria-hidden="true"
                />
            )}

            {/* Mobile Drawer Menu */}
            {isMobile && isMobileMenuOpen && (
                <div className="fixed left-0 top-0 h-full z-40">
                    <AdminMenu
                        isCollapsed={false}
                        onToggleCollapse={() => setIsMobileMenuOpen(false)}
                        currentPage={location.pathname}
                    />
                </div>
            )}

            {/* Main Content */}
            <main className={`min-h-screen flex flex-col transition-all duration-300 ${
                isMobile ? 'ml-0' : (isCollapsed ? 'ml-20' : 'ml-72')
            }`}>
                {/* Header */}
                <header className="h-16 md:h-20 bg-slate-950/[0.94] backdrop-blur-xl border-b border-white/[0.05] sticky top-0 z-10 px-4 md:px-10 flex items-center justify-between shadow-[0_1px_0_0_rgba(255,255,255,0.05)]">
                    {/* Mobile Menu Toggle */}
                    {isMobile && (
                        <button
                            onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
                            className="p-2 text-slate-400 hover:text-white transition-colors"
                            aria-label="Toggle menu"
                        >
                            {isMobileMenuOpen ? (
                                <X className="w-6 h-6" />
                            ) : (
                                <Menu className="w-6 h-6" />
                            )}
                        </button>
                    )}

                    {/* Search Bar - Hidden on mobile, visible on tablet+ */}
                    <div className={`flex items-center flex-1 ${isMobile ? 'hidden' : ''} max-w-md`}>
                        <form
                            className="relative w-full"
                            onSubmit={(event) => {
                                event.preventDefault()
                                const value = searchQuery.trim()
                                navigate(value ? `/dashboard/search?q=${encodeURIComponent(value)}` : '/dashboard/search')
                            }}
                        >
                            <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                            <input
                                type="text"
                                placeholder={isTablet ? "Search..." : "Quick search..."}
                                value={searchQuery}
                                onChange={(event) => setSearchQuery(event.target.value)}
                                aria-label="Search dashboard"
                                className="w-full bg-white/[0.03] border border-white/[0.05] rounded-2xl py-2.5 pl-11 pr-5 text-xs md:text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 transition-all placeholder:text-slate-500 focus:bg-white/[0.06] hover:bg-white/[0.05]"
                            />
                        </form>
                    </div>

                    {/* Right side controls */}
                    <div className="flex items-center space-x-2 md:space-x-6 ml-auto md:ml-6">
                        <button 
                            className="relative p-2 text-slate-400 hover:text-white transition-colors group"
                            aria-label="Notifications"
                            title="Notifications"
                        >
                            <Bell className="w-5 h-5" />
                            <span className="absolute top-2 right-2 w-2 h-2 bg-blue-500 rounded-full border-2 border-slate-950 ring-2 ring-blue-500/20"></span>
                        </button>
                        
                        <div className="hidden md:block h-8 w-px bg-slate-700"></div>
                        
                        <div className="hidden md:flex items-center space-x-3">
                            <div className="text-right">
                                <p className="text-sm font-semibold text-white truncate max-w-[150px]">{user?.name || 'Guest User'}</p>
                                <p className="text-xs text-slate-500">Administrator</p>
                            </div>
                        </div>
                        
                        <div className="w-10 md:w-11 h-10 md:h-11 bg-white/5 hover:bg-white/10 p-0.5 rounded-2xl transition-all cursor-pointer flex-shrink-0">
                            <div className="w-full h-full bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-[14px] flex items-center justify-center border border-white/10 shadow-lg shadow-blue-500/20">
                                <User className="w-5 md:w-6 h-5 md:h-6 text-white" />
                            </div>
                        </div>
                    </div>
                </header>

                {/* Content Area */}
                <div className="p-4 md:p-8 flex-1 text-slate-900 overflow-y-auto">
                    <nav aria-label="Breadcrumb" className="mb-4 md:mb-6">
                        <ol className="flex items-center gap-2 text-xs md:text-sm text-slate-500">
                            <li>
                                <Link to="/dashboard" className="hover:text-slate-700 transition-colors font-medium">
                                    Dashboard
                                </Link>
                            </li>
                            {crumbs.map((segment, index) => {
                                const isLast = index === crumbs.length - 1
                                const href = '/dashboard/' + crumbs.slice(0, index + 1).join('/')

                                return (
                                    <li key={href} className="flex items-center gap-2">
                                        <span aria-hidden="true">/</span>
                                        {isLast ? (
                                            <span className="text-slate-700 font-semibold">{formatCrumbLabel(segment)}</span>
                                        ) : (
                                            <Link to={href} className="hover:text-slate-700 transition-colors font-medium">
                                                {formatCrumbLabel(segment)}
                                            </Link>
                                        )}
                                    </li>
                                )
                            })}
                        </ol>
                    </nav>
                    {children}
                </div>
            </main>
        </div>
    )
}

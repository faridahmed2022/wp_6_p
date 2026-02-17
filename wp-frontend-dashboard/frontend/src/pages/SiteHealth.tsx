import { useEffect, useState } from 'react'
import { Activity, Server, Database, HardDrive, AlertCircle, CheckCircle, RefreshCw } from 'lucide-react'

interface SiteHealth {
    site_info: {
        site_title: string
        site_url: string
        wordpress_version: string
        php_version: string
        mysql_version: string
        server_software: string
        is_multisite: boolean
        active_theme: string
        active_plugins_count: number
        memory_limit: string
        memory_usage: string
        disk_free: string
        disk_total: string
    }
    updates: {
        wordpress: any
        plugins: number
        themes: number
    }
}

interface SystemInfo {
    environment: Record<string, string>
    database: Record<string, string>
    wordpress: Record<string, string>
}

export default function SiteHealth() {
    const [health, setHealth] = useState<SiteHealth | null>(null)
    const [systemInfo, setSystemInfo] = useState<SystemInfo | null>(null)
    const [loading, setLoading] = useState(true)
    const [activeTab, setActiveTab] = useState<'health' | 'system'>('health')

    useEffect(() => {
        fetchHealth()
        fetchSystemInfo()
    }, [])

    const fetchHealth = async () => {
        setLoading(true)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/site-health`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            setHealth(data)
        } catch (error) {
            console.error('Error fetching site health:', error)
        } finally {
            setLoading(false)
        }
    }

    const fetchSystemInfo = async () => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/site-health/system`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            setSystemInfo(data)
        } catch (error) {
            console.error('Error fetching system info:', error)
        }
    }

    if (loading || !health) {
        return (
            <div className="text-center py-12">
                <RefreshCw className="w-8 h-8 animate-spin mx-auto text-blue-600 mb-2" />
                <p className="text-slate-500">Loading site health...</p>
            </div>
        )
    }

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">Site Health</h1>
                <p className="text-slate-500 text-sm">Monitor your site's status and performance</p>
            </div>

            {/* Tabs */}
            <div className="flex gap-2 border-b border-slate-200">
                <button
                    onClick={() => setActiveTab('health')}
                    className={`px-6 py-3 font-bold text-sm transition-all ${
                        activeTab === 'health'
                            ? 'text-blue-600 border-b-2 border-blue-600'
                            : 'text-slate-600 hover:text-slate-900'
                    }`}
                >
                    <Activity className="w-4 h-4 inline mr-2" />
                    Site Health
                </button>
                <button
                    onClick={() => setActiveTab('system')}
                    className={`px-6 py-3 font-bold text-sm transition-all ${
                        activeTab === 'system'
                            ? 'text-blue-600 border-b-2 border-blue-600'
                            : 'text-slate-600 hover:text-slate-900'
                    }`}
                >
                    <Server className="w-4 h-4 inline mr-2" />
                    System Info
                </button>
            </div>

            {activeTab === 'health' && (
                <div className="space-y-6">
                    {/* Updates Alert */}
                    {(health.updates.wordpress || health.updates.plugins > 0 || health.updates.themes > 0) && (
                        <div className="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                            <div className="flex items-start gap-3">
                                <AlertCircle className="w-6 h-6 text-yellow-600 flex-shrink-0 mt-1" />
                                <div>
                                    <h3 className="font-bold text-yellow-900 mb-2">Updates Available</h3>
                                    <ul className="text-sm text-yellow-800 space-y-1">
                                        {health.updates.wordpress && (
                                            <li>WordPress {health.updates.wordpress.new_version} is available</li>
                                        )}
                                        {health.updates.plugins > 0 && (
                                            <li>{health.updates.plugins} plugin update(s) available</li>
                                        )}
                                        {health.updates.themes > 0 && (
                                            <li>{health.updates.themes} theme update(s) available</li>
                                        )}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Site Info Grid */}
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div className="bg-white border border-slate-200 rounded-xl p-6">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <Server className="w-6 h-6 text-blue-600" />
                                </div>
                                <div>
                                    <h3 className="font-bold text-slate-900">WordPress</h3>
                                    <p className="text-2xl font-bold text-blue-600">{health.site_info.wordpress_version}</p>
                                </div>
                            </div>
                            <div className="text-xs text-slate-500">WordPress Version</div>
                        </div>

                        <div className="bg-white border border-slate-200 rounded-xl p-6">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                    <CheckCircle className="w-6 h-6 text-green-600" />
                                </div>
                                <div>
                                    <h3 className="font-bold text-slate-900">PHP</h3>
                                    <p className="text-2xl font-bold text-green-600">{health.site_info.php_version}</p>
                                </div>
                            </div>
                            <div className="text-xs text-slate-500">PHP Version</div>
                        </div>

                        <div className="bg-white border border-slate-200 rounded-xl p-6">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                    <Database className="w-6 h-6 text-purple-600" />
                                </div>
                                <div>
                                    <h3 className="font-bold text-slate-900">MySQL</h3>
                                    <p className="text-2xl font-bold text-purple-600">{health.site_info.mysql_version}</p>
                                </div>
                            </div>
                            <div className="text-xs text-slate-500">MySQL Version</div>
                        </div>

                        <div className="bg-white border border-slate-200 rounded-xl p-6">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                                    <HardDrive className="w-6 h-6 text-orange-600" />
                                </div>
                                <div>
                                    <h3 className="font-bold text-slate-900">Memory</h3>
                                    <p className="text-2xl font-bold text-orange-600">{health.site_info.memory_usage}</p>
                                </div>
                            </div>
                            <div className="text-xs text-slate-500">Limit: {health.site_info.memory_limit}</div>
                        </div>

                        <div className="bg-white border border-slate-200 rounded-xl p-6">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center">
                                    <HardDrive className="w-6 h-6 text-teal-600" />
                                </div>
                                <div>
                                    <h3 className="font-bold text-slate-900">Disk Space</h3>
                                    <p className="text-2xl font-bold text-teal-600">{health.site_info.disk_free}</p>
                                </div>
                            </div>
                            <div className="text-xs text-slate-500">Total: {health.site_info.disk_total}</div>
                        </div>

                        <div className="bg-white border border-slate-200 rounded-xl p-6">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center">
                                    <Activity className="w-6 h-6 text-pink-600" />
                                </div>
                                <div>
                                    <h3 className="font-bold text-slate-900">Active Plugins</h3>
                                    <p className="text-2xl font-bold text-pink-600">{health.site_info.active_plugins_count}</p>
                                </div>
                            </div>
                            <div className="text-xs text-slate-500">Currently Active</div>
                        </div>
                    </div>

                    {/* Additional Info */}
                    <div className="bg-white border border-slate-200 rounded-xl p-6">
                        <h3 className="font-bold text-slate-900 mb-4">Site Information</h3>
                        <dl className="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt className="text-slate-500 mb-1">Site Title</dt>
                                <dd className="font-bold text-slate-900">{health.site_info.site_title}</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500 mb-1">Site URL</dt>
                                <dd className="font-bold text-slate-900">{health.site_info.site_url}</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500 mb-1">Active Theme</dt>
                                <dd className="font-bold text-slate-900">{health.site_info.active_theme}</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500 mb-1">Server Software</dt>
                                <dd className="font-bold text-slate-900">{health.site_info.server_software}</dd>
                            </div>
                            <div>
                                <dt className="text-slate-500 mb-1">Multisite</dt>
                                <dd className="font-bold text-slate-900">{health.site_info.is_multisite ? 'Yes' : 'No'}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            )}

            {activeTab === 'system' && systemInfo && (
                <div className="space-y-6">
                    {Object.entries(systemInfo).map(([section, data]) => (
                        <div key={section} className="bg-white border border-slate-200 rounded-xl p-6">
                            <h3 className="font-bold text-slate-900 mb-4 capitalize">{section}</h3>
                            <dl className="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                {Object.entries(data).map(([key, value]) => (
                                    <div key={key}>
                                        <dt className="text-slate-500 mb-1">{key}</dt>
                                        <dd className="font-mono text-xs text-slate-900 bg-slate-50 px-2 py-1 rounded">{String(value)}</dd>
                                    </div>
                                ))}
                            </dl>
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
}

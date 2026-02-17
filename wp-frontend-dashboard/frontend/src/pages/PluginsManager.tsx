import { useEffect, useState } from 'react'
import { Package, Power, Loader } from 'lucide-react'
import toast from 'react-hot-toast'

interface Plugin {
    name: string
    description: string
    version: string
    author: string
    plugin_file: string
    is_active: boolean
    is_network_active: boolean
    can_deactivate: boolean
}

export default function PluginsManager() {
    const [plugins, setPlugins] = useState<Plugin[]>([])
    const [loading, setLoading] = useState(true)
    const [processing, setProcessing] = useState<string | null>(null)

    useEffect(() => {
        fetchPlugins()
    }, [])

    const fetchPlugins = async () => {
        setLoading(true)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/plugins`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            setPlugins(data)
        } catch (error) {
            console.error('Error fetching plugins:', error)
        } finally {
            setLoading(false)
        }
    }

    const togglePlugin = async (plugin: Plugin) => {
        setProcessing(plugin.plugin_file)
        try {
            const endpoint = plugin.is_active ? 'deactivate' : 'activate'
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/plugins/${endpoint}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce
                },
                body: JSON.stringify({plugin_file: plugin.plugin_file })
            })
            const data = await response.json()
            if (data.success) {
                toast.success(plugin.is_active ? 'Plugin deactivated.' : 'Plugin activated.')
                fetchPlugins()
            } else {
                toast.error(data.message || 'Operation failed')
            }
        } catch (error) {
            console.error('Error:', error)
            toast.error('Plugin operation failed')
        } finally {
            setProcessing(null)
        }
    }

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">Plugins</h1>
                <p className="text-slate-500 text-sm">Manage installed plugins</p>
            </div>

            <div className="grid grid-cols-1 gap-4">
                {loading ? (
                    <div className="text-center py-12">
                        <Loader className="w-8 h-8 animate-spin mx-auto text-blue-600 mb-2" />
                        <p className="text-slate-500">Loading plugins...</p>
                    </div>
                ) : plugins.length === 0 ? (
                    <div className="text-center py-12 bg-white rounded-2xl border border-slate-200">
                        <Package className="w-12 h-12 mx-auto text-slate-300 mb-2" />
                        <p className="text-slate-400">No plugins found</p>
                    </div>
                ) : (
                    plugins.map(plugin => (
                        <div key={plugin.plugin_file} className="bg-white border border-slate-200 rounded-xl p-6">
                            <div className="flex items-start justify-between gap-4">
                                <div className="flex-1">
                                    <div className="flex items-center gap-3 mb-2">
                                        <h3 className="text-lg font-bold text-slate-900">{plugin.name}</h3>
                                        {plugin.is_active && (
                                            <span className="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded">Active</span>
                                        )}
                                        {plugin.is_network_active && (
                                            <span className="px-2 py-1 bg-purple-100 text-purple-700 text-xs font-bold rounded">Network Active</span>
                                        )}
                                    </div>
                                    <p className="text-sm text-slate-600 mb-3" dangerouslySetInnerHTML={{ __html: plugin.description }}></p>
                                    <div className="flex items-center gap-4 text-xs text-slate-500">
                                        <span>Version {plugin.version}</span>
                                        <span>•</span>
                                        <span dangerouslySetInnerHTML={{ __html: plugin.author }}></span>
                                    </div>
                                </div>
                                <div>
                                    {plugin.can_deactivate && (
                                        <button
                                            onClick={() => togglePlugin(plugin)}
                                            disabled={processing === plugin.plugin_file}
                                            className={`px-4 py-2 rounded-lg text-sm font-bold transition-all flex items-center gap-2 ${
                                                plugin.is_active
                                                    ? 'bg-red-100 text-red-700 hover:bg-red-200'
                                                    : 'bg-blue-600 text-white hover:bg-blue-700'
                                            }`}
                                        >
                                            {processing === plugin.plugin_file ? (
                                                <Loader className="w-4 h-4 animate-spin" />
                                            ) : (
                                                <Power className="w-4 h-4" />
                                            )}
                                            {plugin.is_active ? 'Deactivate' : 'Activate'}
                                        </button>
                                    )}
                                </div>
                            </div>
                        </div>
                    ))
                )}
            </div>
        </div>
    )
}

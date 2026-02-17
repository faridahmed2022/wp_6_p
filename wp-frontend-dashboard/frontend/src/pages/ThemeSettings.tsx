import { useEffect, useState } from 'react'
import { Sparkles, Loader2, CheckCircle2, AlertCircle } from 'lucide-react'
import toast from 'react-hot-toast'

interface Theme {
    name: string
    slug: string
    description: string
    author: string
    version: string
    screenshot: string
    active: boolean
}

export default function ThemeSettings() {
    const [themes, setThemes] = useState<Theme[]>([])
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState<string | null>(null)
    const [activating, setActivating] = useState<string | null>(null)

    useEffect(() => {
        fetchThemes()
    }, [])

    const fetchThemes = async () => {
        try {
            setError(null)
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/themes', {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })

            if (!response.ok) {
                throw new Error(`Failed to fetch themes: ${response.statusText}`)
            }

            const data = await response.json()

            if (Array.isArray(data)) {
                setThemes(data)
            } else {
                console.error('API response is not an array:', data)
                throw new Error('Received unexpected data format from server.')
            }
        } catch (err: any) {
            console.error('Error fetching themes:', err)
            setError(err.message || 'An unknown error occurred while loading themes.')
        } finally {
            setLoading(false)
        }
    }

    const handleActivate = async (slug: string) => {
        setActivating(slug)
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/themes/activate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify({ slug }),
            })
            if (response.ok) {
                await fetchThemes()
                toast.success('Theme activated successfully.')
            } else {
                const errData = await response.json()
                toast.error(`Activation failed: ${errData.message || response.statusText}`)
            }
        } catch (err: any) {
            console.error('Error activating theme:', err)
            toast.error(`Error: ${err.message}`)
        } finally {
            setActivating(null)
        }
    }

    if (loading) return (
        <div className="h-96 flex flex-col items-center justify-center space-y-4">
            <Loader2 className="w-8 h-8 text-blue-600 animate-spin" />
            <p className="text-slate-500 text-sm font-medium">Loading themes...</p>
        </div>
    )

    if (error) return (
        <div className="h-96 flex flex-col items-center justify-center space-y-4 max-w-md mx-auto text-center">
            <AlertCircle className="w-12 h-12 text-red-500" />
            <h2 className="text-lg font-bold text-slate-800">Oops! Something went wrong</h2>
            <p className="text-slate-500 text-sm">{error}</p>
            <button
                onClick={fetchThemes}
                className="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-500"
            >
                Try Again
            </button>
        </div>
    )

    return (
        <div className="max-w-6xl mx-auto space-y-8 animate-in fade-in duration-500">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Themes & Appearance</h1>
                    <p className="text-slate-500 text-sm">Choose and activate your site theme</p>
                </div>
            </div>

            {themes.length === 0 ? (
                <div className="p-12 border-2 border-dashed border-slate-200 rounded-2xl text-center">
                    <Sparkles className="w-12 h-12 text-slate-200 mx-auto mb-4" />
                    <p className="text-slate-500">No themes found on your server.</p>
                </div>
            ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {themes.map((theme) => (
                        <div
                            key={theme.slug}
                            className={`group relative bg-white border rounded-2xl overflow-hidden transition-all duration-300 hover:shadow-xl ${theme.active ? 'border-blue-500 ring-1 ring-blue-500' : 'border-slate-200'
                                }`}
                        >
                            <div className="aspect-[4/3] bg-slate-100 relative overflow-hidden">
                                {theme.screenshot ? (
                                    <img src={theme.screenshot} className="w-full h-full object-cover" alt={theme.name} />
                                ) : (
                                    <div className="w-full h-full flex items-center justify-center">
                                        <Sparkles className="w-12 h-12 text-slate-300" />
                                    </div>
                                )}

                                {theme.active && (
                                    <div className="absolute top-4 left-4 bg-blue-600 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-lg flex items-center">
                                        <CheckCircle2 className="w-3 h-3 mr-1" />
                                        Active
                                    </div>
                                )}

                                {!theme.active && (
                                    <div className="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <button
                                            onClick={() => handleActivate(theme.slug)}
                                            disabled={activating !== null}
                                            className="bg-white text-slate-900 px-6 py-2 rounded-xl text-sm font-bold hover:bg-white/90 transition-all transform hover:scale-105 shadow-xl disabled:opacity-50"
                                        >
                                            {activating === theme.slug ? 'Activating...' : 'Activate'}
                                        </button>
                                    </div>
                                )}
                            </div>

                            <div className="p-6 border-t border-slate-50 flex items-center justify-between">
                                <div>
                                    <h3 className="font-bold text-slate-900 text-lg mb-0.5">{theme.name}</h3>
                                    <div className="flex items-center text-[10px] text-slate-500 font-bold uppercase tracking-wider">
                                        <span>Version {theme.version}</span>
                                        <span className="mx-2">•</span>
                                        <span>By {theme.author}</span>
                                    </div>
                                </div>
                                {theme.active && <Sparkles className="w-5 h-5 text-blue-500" />}
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    )
}

import { useEffect, useState } from 'react'
import { Palette, Check, Loader } from 'lucide-react'
import toast from 'react-hot-toast'
import ConfirmDialog from '../components/ConfirmDialog'

interface Theme {
    name: string
    slug: string
    description: string
    version: string
    author: string
    screenshot: string
    active: boolean
}

export default function ThemesManager() {
    const [themes, setThemes] = useState<Theme[]>([])
    const [loading, setLoading] = useState(true)
    const [switching, setSwitching] = useState(false)
    const [themeToActivate, setThemeToActivate] = useState<string | null>(null)

    useEffect(() => {
        fetchThemes()
    }, [])

    const fetchThemes = async () => {
        setLoading(true)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/themes`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            setThemes(data)
        } catch (error) {
            console.error('Error fetching themes:', error)
        } finally {
            setLoading(false)
        }
    }

    const activateTheme = async (slug: string) => {
        setSwitching(true)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/themes/activate`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce
                },
                body: JSON.stringify({ slug })
            })
            const data = await response.json()
            if (data.success) {
                fetchThemes()
                toast.success('Theme activated successfully!')
            } else {
                toast.error(data.message || 'Failed to activate theme')
            }
        } catch (error) {
            console.error('Error:', error)
            toast.error('Failed to activate theme')
        } finally {
            setSwitching(false)
        }
    }

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">Themes</h1>
                <p className="text-slate-500 text-sm">Manage your site's appearance</p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {loading ? (
                    <div className="col-span-full text-center py-12">
                        <Loader className="w-8 h-8 animate-spin mx-auto text-blue-600 mb-2" />
                        <p className="text-slate-500">Loading themes...</p>
                    </div>
                ) : themes.length === 0 ? (
                    <div className="col-span-full text-center py-12 bg-white rounded-2xl border border-slate-200">
                        <Palette className="w-12 h-12 mx-auto text-slate-300 mb-2" />
                        <p className="text-slate-400">No themes found</p>
                    </div>
                ) : (
                    themes.map(theme => (
                        <div key={theme.slug} className="bg-white border-2 border-slate-200 rounded-xl overflow-hidden hover:shadow-lg transition-all">
                            {theme.screenshot && (
                                <img src={theme.screenshot} alt={theme.name} className="w-full h-48 object-cover" />
                            )}
                            <div className="p-4">
                                <div className="flex items-start justify-between gap-2 mb-2">
                                    <h3 className="text-lg font-bold text-slate-900">{theme.name}</h3>
                                    {theme.active && (
                                        <span className="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded flex items-center gap-1">
                                            <Check className="w-3 h-3" />
                                            Active
                                        </span>
                                    )}
                                </div>
                                <p className="text-sm text-slate-600 mb-3 line-clamp-2">{theme.description}</p>
                                <div className="flex items-center justify-between">
                                    <div className="text-xs text-slate-500">
                                        <div>Version {theme.version}</div>
                                        <div dangerouslySetInnerHTML={{ __html: theme.author }}></div>
                                    </div>
                                    {!theme.active && (
                                        <button
                                            onClick={() => setThemeToActivate(theme.slug)}
                                            disabled={switching}
                                            className="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition-all disabled:opacity-50"
                                            aria-label={`Activate theme ${theme.name}`}
                                        >
                                            Activate
                                        </button>
                                    )}
                                </div>
                            </div>
                        </div>
                    ))
                )}
            </div>

            <ConfirmDialog
                open={themeToActivate !== null}
                title="Switch Theme?"
                message="Your site's appearance will change immediately after activation."
                confirmLabel="Activate"
                onCancel={() => setThemeToActivate(null)}
                onConfirm={() => {
                    const slug = themeToActivate
                    setThemeToActivate(null)
                    if (slug) {
                        void activateTheme(slug)
                    }
                }}
            />
        </div>
    )
}

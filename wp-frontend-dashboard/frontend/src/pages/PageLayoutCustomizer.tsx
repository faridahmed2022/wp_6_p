import { useState, useEffect } from 'react'
import { useParams, useNavigate } from 'react-router-dom'
import { ArrowLeft, Loader } from 'lucide-react'
import toast from 'react-hot-toast'
import PageLayoutBuilder from '../components/PageLayoutBuilder'
import type { PageSection } from '../components/SectionsManager'

interface PageData {
    id: number
    title: string
    content: string
    sections?: PageSection[]
}

export default function PageLayoutCustomizer() {
    const { pageId } = useParams<{ pageId: string }>()
    const navigate = useNavigate()
    const [page, setPage] = useState<PageData | null>(null)
    const [sections, setSections] = useState<PageSection[]>([])
    const [loading, setLoading] = useState(true)
    const [saving, setSaving] = useState(false)
    const [error, setError] = useState<string | null>(null)

    useEffect(() => {
        if (pageId && pageId !== 'new') {
            fetchPage()
        } else {
            setPage({ id: 0, title: 'New Page', content: '', sections: [] })
            setLoading(false)
        }
    }, [pageId])

    const fetchPage = async () => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/pages/${pageId}`, {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })

            if (!response.ok) {
                throw new Error('Failed to fetch page')
            }

            const data = await response.json()
            setPage(data)
            setSections(data.sections || [])
        } catch (err) {
            console.error('Error fetching page:', err)
            setError('Failed to load page. Please try again.')
        } finally {
            setLoading(false)
        }
    }

    const handleSave = async () => {
        setSaving(true)
        setError(null)

        try {
            const url = pageId && pageId !== 'new'
                ? `${(window as any).WPFD.api}wpfd/v1/pages/${pageId}`
                : `${(window as any).WPFD.api}wpfd/v1/pages`

            const method = pageId && pageId !== 'new' ? 'PUT' : 'POST'

            const response = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify({
                    title: page?.title || 'Untitled Page',
                    sections: sections,
                }),
            })

            if (!response.ok) {
                throw new Error('Failed to save page')
            }

            const savedPage = await response.json()

            toast.success('Page layout saved successfully!')

            // If it was a new page, redirect to edit mode
            if (pageId === 'new' && savedPage.id) {
                navigate(`/dashboard/pages/customize/${savedPage.id}`)
            }
        } catch (err) {
            console.error('Error saving page:', err)
            setError('Failed to save page. Please try again.')
        } finally {
            setSaving(false)
        }
    }

    if (loading) {
        return (
            <div className="flex items-center justify-center h-screen bg-slate-50">
                <div className="text-center">
                    <Loader className="w-12 h-12 text-blue-600 animate-spin mx-auto mb-4" />
                    <p className="text-slate-600 font-medium">Loading page...</p>
                </div>
            </div>
        )
    }

    if (error && !page) {
        return (
            <div className="flex items-center justify-center h-screen bg-slate-50">
                <div className="text-center max-w-md">
                    <div className="text-red-500 text-6xl mb-4">⚠️</div>
                    <h2 className="text-2xl font-bold text-slate-900 mb-2">Error Loading Page</h2>
                    <p className="text-slate-600 mb-6">{error}</p>
                    <button
                        onClick={() => navigate('/dashboard/pages')}
                        className="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold transition-all"
                    >
                        <ArrowLeft className="w-4 h-4 inline mr-2" />
                        Back to Pages
                    </button>
                </div>
            </div>
        )
    }

    return (
        <div className="h-screen flex flex-col">
            {/* Error Banner */}
            {error && (
                <div className="bg-red-50 border-b border-red-200 px-6 py-3">
                    <p className="text-sm text-red-600 font-medium">
                        ⚠️ {error}
                    </p>
                </div>
            )}

            {/* Page Layout Builder */}
            <PageLayoutBuilder
                pageId={page?.id}
                pageTitle={page?.title || 'New Page'}
                sections={sections}
                onSectionsChange={setSections}
                onSave={saving ? undefined : handleSave}
            />
        </div>
    )
}

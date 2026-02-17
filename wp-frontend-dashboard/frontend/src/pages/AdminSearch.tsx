import { useEffect, useMemo, useState } from 'react'
import { Search, FileText, File, Image, User, Loader2 } from 'lucide-react'
import { Link, useSearchParams } from 'react-router-dom'
import toast from 'react-hot-toast'

interface SearchResultItem {
    id: number
    title?: string
    name?: string
    status?: string
    mime_type?: string
    email?: string
    date?: string
    url: string
}

interface SearchResponse {
    query: string
    posts: SearchResultItem[]
    pages: SearchResultItem[]
    media: SearchResultItem[]
    users: SearchResultItem[]
}

export default function AdminSearch() {
    const [searchParams, setSearchParams] = useSearchParams()
    const initialQuery = useMemo(() => searchParams.get('q') || '', [searchParams])

    const [query, setQuery] = useState(initialQuery)
    const [results, setResults] = useState<SearchResponse | null>(null)
    const [loading, setLoading] = useState(false)

    useEffect(() => {
        setQuery(initialQuery)
        void fetchResults(initialQuery)
    }, [initialQuery])

    const fetchResults = async (value: string) => {
        if (!value.trim()) {
            setResults({ query: '', posts: [], pages: [], media: [], users: [] })
            return
        }

        setLoading(true)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/dashboard/search?q=${encodeURIComponent(value.trim())}`, {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (!response.ok) {
                throw new Error(data?.message || 'Search failed')
            }
            setResults(data)
        } catch (error: any) {
            toast.error(error?.message || 'Search failed')
            setResults({ query: value, posts: [], pages: [], media: [], users: [] })
        } finally {
            setLoading(false)
        }
    }

    const onSubmit = (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault()
        const value = query.trim()
        setSearchParams(value ? { q: value } : {})
    }

    const total = (results?.posts.length || 0) + (results?.pages.length || 0) + (results?.media.length || 0) + (results?.users.length || 0)

    const renderCard = (
        title: string,
        items: SearchResultItem[],
        icon: React.ReactNode,
        emptyLabel: string,
        itemLabel: (item: SearchResultItem) => string,
        itemMeta: (item: SearchResultItem) => string,
    ) => (
        <section className="bg-white border border-slate-200 rounded-2xl p-5">
            <div className="flex items-center gap-2 mb-4">
                {icon}
                <h2 className="text-lg font-bold text-slate-900">{title}</h2>
                <span className="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">{items.length}</span>
            </div>

            {items.length === 0 ? (
                <p className="text-sm text-slate-500">{emptyLabel}</p>
            ) : (
                <div className="space-y-2">
                    {items.map((item) => (
                        <Link
                            key={`${title}-${item.id}`}
                            to={item.url}
                            className="block p-3 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/40 transition-all"
                        >
                            <p className="text-sm font-bold text-slate-900">{itemLabel(item)}</p>
                            <p className="text-xs text-slate-500 mt-0.5">{itemMeta(item)}</p>
                        </Link>
                    ))}
                </div>
            )}
        </section>
    )

    return (
        <div className="space-y-6 animate-in fade-in duration-500">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">Search Dashboard</h1>
                <p className="text-sm text-slate-500">Search across posts, pages, media, and users.</p>
            </div>

            <form onSubmit={onSubmit} className="bg-white border border-slate-200 rounded-2xl p-4 flex items-center gap-3">
                <Search className="w-4 h-4 text-slate-400" />
                <input
                    value={query}
                    onChange={(event) => setQuery(event.target.value)}
                    type="search"
                    placeholder="Search admin content..."
                    className="w-full outline-none text-sm text-slate-900 placeholder:text-slate-400"
                    aria-label="Search query"
                />
                <button
                    type="submit"
                    className="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-lg transition-colors"
                >
                    Search
                </button>
            </form>

            {loading ? (
                <div className="bg-white border border-slate-200 rounded-2xl p-12 text-center">
                    <Loader2 className="w-7 h-7 animate-spin text-blue-600 mx-auto mb-2" />
                    <p className="text-sm text-slate-500">Searching...</p>
                </div>
            ) : (
                <>
                    <div className="text-sm text-slate-600">{results?.query ? `${total} result(s) for "${results.query}"` : 'Enter a query to search.'}</div>
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        {renderCard('Posts', results?.posts || [], <FileText className="w-4 h-4 text-blue-600" />, 'No matching posts found.', (item) => item.title || '(no title)', (item) => `${item.status || 'unknown'} • ${item.date ? new Date(item.date).toLocaleDateString() : 'n/a'}`)}
                        {renderCard('Pages', results?.pages || [], <File className="w-4 h-4 text-indigo-600" />, 'No matching pages found.', (item) => item.title || '(no title)', (item) => `${item.status || 'unknown'} • ${item.date ? new Date(item.date).toLocaleDateString() : 'n/a'}`)}
                        {renderCard('Media', results?.media || [], <Image className="w-4 h-4 text-emerald-600" />, 'No matching media found.', (item) => item.title || '(no title)', (item) => `${item.mime_type || 'unknown'} • ${item.date ? new Date(item.date).toLocaleDateString() : 'n/a'}`)}
                        {renderCard('Users', results?.users || [], <User className="w-4 h-4 text-amber-600" />, 'No matching users found.', (item) => item.name || '(no name)', (item) => item.email || 'no email')}
                    </div>
                </>
            )}
        </div>
    )
}

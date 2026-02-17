import { useEffect, useMemo, useState } from 'react'
import { useLocation } from 'react-router-dom'
import { Plus, Edit, Trash2, Loader2, Tag } from 'lucide-react'
import toast from 'react-hot-toast'
import ConfirmDialog from '../components/ConfirmDialog'

interface TaxonomyItem {
    id: number
    name: string
    slug: string
    description: string
    count: number
}

export default function TaxonomyManager() {
    const location = useLocation()
    const taxonomy = useMemo<'category' | 'post_tag'>(() => (location.pathname.includes('/tags') ? 'post_tag' : 'category'), [location.pathname])
    const label = taxonomy === 'post_tag' ? 'Tags' : 'Categories'

    const [items, setItems] = useState<TaxonomyItem[]>([])
    const [loading, setLoading] = useState(true)
    const [search, setSearch] = useState('')
    const [saving, setSaving] = useState(false)
    const [editing, setEditing] = useState<TaxonomyItem | null>(null)
    const [itemToDelete, setItemToDelete] = useState<TaxonomyItem | null>(null)
    const [form, setForm] = useState({ name: '', slug: '', description: '' })

    useEffect(() => {
        setEditing(null)
        setForm({ name: '', slug: '', description: '' })
        void fetchItems('')
    }, [taxonomy])

    const fetchItems = async (searchValue: string) => {
        setLoading(true)
        try {
            const query = searchValue.trim() ? `?search=${encodeURIComponent(searchValue.trim())}` : ''
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/taxonomies/${taxonomy}${query}`, {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (!response.ok) {
                throw new Error(data?.message || `Failed to load ${label.toLowerCase()}`)
            }
            setItems(Array.isArray(data) ? data : [])
        } catch (error: any) {
            toast.error(error?.message || `Failed to load ${label.toLowerCase()}`)
            setItems([])
        } finally {
            setLoading(false)
        }
    }

    const resetForm = () => {
        setEditing(null)
        setForm({ name: '', slug: '', description: '' })
    }

    const onSave = async () => {
        if (!form.name.trim()) {
            toast.error('Name is required.')
            return
        }

        setSaving(true)
        try {
            const endpoint = editing ? `${(window as any).WPFD.api}wpfd/v1/taxonomies/${taxonomy}/${editing.id}` : `${(window as any).WPFD.api}wpfd/v1/taxonomies/${taxonomy}`
            const response = await fetch(endpoint, {
                method: editing ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify(form),
            })
            const data = await response.json()
            if (!response.ok) {
                throw new Error(data?.message || 'Save failed')
            }

            toast.success(editing ? `${label.slice(0, -1)} updated.` : `${label.slice(0, -1)} created.`)
            resetForm()
            void fetchItems(search)
        } catch (error: any) {
            toast.error(error?.message || 'Save failed')
        } finally {
            setSaving(false)
        }
    }

    const onDelete = async (item: TaxonomyItem) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/taxonomies/${taxonomy}/${item.id}`, {
                method: 'DELETE',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (!response.ok) {
                throw new Error(data?.message || 'Delete failed')
            }
            toast.success(`${label.slice(0, -1)} deleted.`)
            void fetchItems(search)
        } catch (error: any) {
            toast.error(error?.message || 'Delete failed')
        }
    }

    return (
        <div className="space-y-6 animate-in fade-in duration-500">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">{label}</h1>
                <p className="text-sm text-slate-500">Manage post {label.toLowerCase()}.</p>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div className="bg-white border border-slate-200 rounded-2xl p-5 space-y-3">
                    <h2 className="text-lg font-bold text-slate-900">{editing ? `Edit ${label.slice(0, -1)}` : `Add ${label.slice(0, -1)}`}</h2>

                    <input
                        value={form.name}
                        onChange={(event) => setForm((prev) => ({ ...prev, name: event.target.value }))}
                        placeholder="Name"
                        className="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"
                    />
                    <input
                        value={form.slug}
                        onChange={(event) => setForm((prev) => ({ ...prev, slug: event.target.value }))}
                        placeholder="Slug"
                        className="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"
                    />
                    <textarea
                        value={form.description}
                        onChange={(event) => setForm((prev) => ({ ...prev, description: event.target.value }))}
                        placeholder="Description"
                        rows={4}
                        className="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"
                    />

                    <div className="flex gap-2">
                        <button
                            onClick={onSave}
                            disabled={saving}
                            className="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-lg transition-colors disabled:opacity-50"
                        >
                            {saving ? <Loader2 className="w-4 h-4 animate-spin" /> : <Plus className="w-4 h-4 mr-1" />}
                            {editing ? 'Update' : 'Add'}
                        </button>
                        {editing && (
                            <button
                                onClick={resetForm}
                                className="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-lg transition-colors"
                            >
                                Cancel
                            </button>
                        )}
                    </div>
                </div>

                <div className="lg:col-span-2 bg-white border border-slate-200 rounded-2xl overflow-hidden">
                    <div className="p-4 border-b border-slate-200 bg-slate-50/60 flex gap-3 items-center">
                        <input
                            value={search}
                            onChange={(event) => {
                                const value = event.target.value
                                setSearch(value)
                                void fetchItems(value)
                            }}
                            placeholder={`Search ${label.toLowerCase()}...`}
                            className="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"
                        />
                    </div>

                    {loading ? (
                        <div className="p-10 text-center text-slate-500 text-sm">
                            <Loader2 className="w-5 h-5 animate-spin mx-auto mb-2" />
                            Loading...
                        </div>
                    ) : items.length === 0 ? (
                        <div className="p-10 text-center text-slate-500 text-sm">No {label.toLowerCase()} found.</div>
                    ) : (
                        <table className="w-full text-left">
                            <thead className="bg-slate-50">
                                <tr>
                                    <th className="px-4 py-3 text-xs uppercase tracking-wider text-slate-500">Name</th>
                                    <th className="px-4 py-3 text-xs uppercase tracking-wider text-slate-500">Slug</th>
                                    <th className="px-4 py-3 text-xs uppercase tracking-wider text-slate-500">Count</th>
                                    <th className="px-4 py-3 text-xs uppercase tracking-wider text-slate-500 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {items.map((item) => (
                                    <tr key={item.id} className="hover:bg-slate-50">
                                        <td className="px-4 py-3">
                                            <div className="font-bold text-slate-900 flex items-center gap-2">
                                                <Tag className="w-3.5 h-3.5 text-slate-400" />
                                                {item.name}
                                            </div>
                                            <div className="text-xs text-slate-500 mt-0.5">{item.description || 'No description'}</div>
                                        </td>
                                        <td className="px-4 py-3 text-sm text-slate-700">{item.slug}</td>
                                        <td className="px-4 py-3 text-sm text-slate-700">{item.count}</td>
                                        <td className="px-4 py-3">
                                            <div className="flex justify-end gap-2">
                                                <button
                                                    onClick={() => {
                                                        setEditing(item)
                                                        setForm({ name: item.name, slug: item.slug, description: item.description || '' })
                                                    }}
                                                    className="p-2 rounded-md hover:bg-blue-50 text-slate-500 hover:text-blue-600"
                                                    aria-label={`Edit ${item.name}`}
                                                >
                                                    <Edit className="w-4 h-4" />
                                                </button>
                                                <button
                                                    onClick={() => setItemToDelete(item)}
                                                    className="p-2 rounded-md hover:bg-red-50 text-slate-500 hover:text-red-600"
                                                    aria-label={`Delete ${item.name}`}
                                                >
                                                    <Trash2 className="w-4 h-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    )}
                </div>
            </div>

            <ConfirmDialog
                open={itemToDelete !== null}
                title={`Delete ${label.slice(0, -1)}`}
                message={itemToDelete ? `Delete "${itemToDelete.name}"? This action cannot be undone.` : ''}
                confirmLabel="Delete"
                cancelLabel="Cancel"
                isDangerous
                onConfirm={() => {
                    if (itemToDelete) {
                        void onDelete(itemToDelete)
                    }
                    setItemToDelete(null)
                }}
                onCancel={() => setItemToDelete(null)}
            />
        </div>
    )
}

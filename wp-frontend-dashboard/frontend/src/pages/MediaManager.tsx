import React, { useEffect, useRef, useState } from 'react'
import { Trash2, Image as ImageIcon, Plus } from 'lucide-react'
import toast from 'react-hot-toast'
import ConfirmDialog from '../components/ConfirmDialog'

export default function MediaManager() {
    const [media, setMedia] = useState<any[]>([])
    const [loading, setLoading] = useState(true)
    const [uploading, setUploading] = useState(false)
    const [uploadProgress, setUploadProgress] = useState<number | null>(null)
    const [page, setPage] = useState(1)
    const [perPage, setPerPage] = useState(20)
    const [total, setTotal] = useState(0)
    const [mediaToDelete, setMediaToDelete] = useState<number | null>(null)
    const fileInputRef = useRef<HTMLInputElement | null>(null)

    useEffect(() => {
        fetchMedia()
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [page, perPage])

    const fetchMedia = async () => {
        setLoading(true)
        try {
            const qs = new URLSearchParams({ page: String(page), per_page: String(perPage) })
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/media?' + qs.toString(), {
                credentials: 'same-origin',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            if (!response.ok) throw response
            const data = await response.json()
            if (data && Array.isArray(data.items)) {
                setMedia(data.items)
                setTotal(data.total || 0)
            } else if (Array.isArray(data)) {
                setMedia(data)
                setTotal(data.length)
            } else {
                setMedia([])
                setTotal(0)
            }
        } catch (err) {
            console.error('Error fetching media:', err)
            setMedia([])
            setTotal(0)
        } finally {
            setLoading(false)
        }
    }

    const uploadFile = (file: File) => {
        return new Promise<void>((resolve, reject) => {
            const xhr = new XMLHttpRequest()
            const url = (window as any).WPFD.api + 'wpfd/v1/media'
            console.log('[MediaManager] uploadFile: url=', url, 'noncePresent=', !!(window as any).WPFD?.nonce)
            xhr.open('POST', url, true)
            xhr.withCredentials = true
            xhr.setRequestHeader('X-WP-Nonce', (window as any).WPFD.nonce)

            xhr.upload.onprogress = function (e) {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100)
                    console.log('[MediaManager] upload progress', percent, 'loaded=', e.loaded, 'total=', e.total)
                    setUploadProgress(percent)
                }
            }

            xhr.onreadystatechange = function () {
                console.log('[MediaManager] xhr readyState=', xhr.readyState, 'status=', xhr.status)
                if (xhr.readyState === 4) {
                    setUploadProgress(null)
                    if (xhr.status >= 200 && xhr.status < 300) {
                        console.log('[MediaManager] upload success response=', xhr.responseText)
                        resolve()
                    } else {
                        console.error('[MediaManager] upload failed status=', xhr.status, 'response=', xhr.responseText)
                        try {
                            const json = JSON.parse(xhr.responseText)
                            reject(json)
                        } catch (e) {
                            reject({ status: xhr.status, body: xhr.responseText })
                        }
                    }
                }
            }

            const fd = new FormData()
            fd.append('file', file)
            console.log('[MediaManager] sending XHR with file=', file.name, file.size)
            try {
                xhr.send(fd)
            } catch (err) {
                console.error('[MediaManager] xhr.send error', err)
                reject(err)
            }
        })
    }

    const handleUpload = async (ev: React.ChangeEvent<HTMLInputElement> | File) => {
        let file: File | undefined
        if (ev instanceof File) file = ev
        else file = (ev as React.ChangeEvent<HTMLInputElement>).target.files?.[0]
        if (!file) return

        console.log('[MediaManager] handleUpload file selected=', file.name, file.size)

        setUploading(true)
        try {
            await uploadFile(file)
            console.log('[MediaManager] uploadFile resolved, refreshing media list')
            await fetchMedia()
            toast.success('Media uploaded successfully.')
        } catch (err) {
            console.error('[MediaManager] Upload failed:', err)
            toast.error('Upload failed. Check console for details.')
        } finally {
            try { if (fileInputRef.current) fileInputRef.current.value = '' } catch {}
            setUploading(false)
        }
    }

    const deleteMedia = async (id: number) => {
        try {
            const url = (window as any).WPFD.api + 'wpfd/v1/media/' + id
            console.log('[MediaManager] deleteMedia: url=', url, 'nonce=', (window as any).WPFD?.nonce)

            const res = await fetch(url, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                    'Content-Type': 'application/json',
                },
            })

            const text = await res.text()
            let body: any = text
            try { body = JSON.parse(text) } catch (e) {}

            if (!res.ok) {
                console.error('[MediaManager] delete failed', res.status, body)
                const msg = (body && body.message) ? body.message : ('Delete failed: ' + res.status)
                toast.error(msg)
                return
            }

            console.log('[MediaManager] delete success', body)
            await fetchMedia()
            toast.success('Media item deleted successfully.')
        } catch (err) {
            console.error('Delete failed:', err)
            toast.error('Delete failed. Check console for details.')
        }
    }

    const totalPages = Math.max(1, Math.ceil(total / perPage))

    return (
        <div className="space-y-6 animate-in fade-in slide-in-from-bottom-2 duration-500">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Media Library</h1>
                    <p className="text-slate-500 text-sm">Manage your images and documents</p>
                </div>

                <div className="flex items-center gap-4">
                    <div
                        onDrop={(e) => { e.preventDefault(); if (e.dataTransfer?.files?.[0]) handleUpload(e.dataTransfer.files[0]) }}
                        onDragOver={(e) => e.preventDefault()}
                    >
                        <label className="cursor-pointer inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20">
                            <Plus className="w-4 h-4 mr-2" />
                            {uploading ? 'Uploading...' : 'Upload New'}
                            <input ref={fileInputRef} type="file" className="hidden" onChange={handleUpload as any} disabled={uploading} aria-label="Upload media file" />
                        </label>
                    </div>

                    {uploadProgress !== null && (
                        <div className="ml-2 w-48" role="status" aria-live="polite" aria-label={`Upload progress ${uploadProgress}%`}>
                            <div className="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                <div style={{ width: `${uploadProgress}%` }} className="h-2 bg-blue-500"></div>
                            </div>
                            <div className="text-xs text-slate-500 mt-1">{uploadProgress}%</div>
                        </div>
                    )}

                    <div className="flex items-center gap-2 text-sm text-slate-600">
                        <div>Total: <strong className="ml-1">{total}</strong></div>
                        <select value={perPage} onChange={(e) => { setPerPage(Number(e.target.value)); setPage(1) }} className="ml-2 p-1 border rounded" aria-label="Media items per page">
                            <option value={10}>10</option>
                            <option value={20}>20</option>
                            <option value={50}>50</option>
                        </select>
                        <div className="ml-2 flex items-center gap-1">
                            <button className="px-2 py-1 bg-slate-200 rounded" onClick={() => setPage((p) => Math.max(1, p - 1))} disabled={page <= 1} aria-label="Go to previous media page">Prev</button>
                            <div className="px-2">{page} / {totalPages}</div>
                            <button className="px-2 py-1 bg-slate-200 rounded" onClick={() => setPage((p) => Math.min(totalPages, p + 1))} disabled={page >= totalPages} aria-label="Go to next media page">Next</button>
                        </div>
                    </div>
                </div>
            </div>

            <div className="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    {loading ? (
                        [1, 2, 3, 4, 5].map((i) => (
                            <div key={i} className="aspect-square bg-slate-100 rounded-xl animate-pulse"></div>
                        ))
                    ) : !Array.isArray(media) || media.length === 0 ? (
                        <div className="col-span-full py-20 text-center text-slate-400 font-medium">
                            <ImageIcon className="w-12 h-12 mx-auto mb-4 opacity-20" />
                            {!Array.isArray(media) ? 'Error loading media. Please check your permissions.' : 'Your media library is empty.'}
                        </div>
                    ) : (
                        media.map((item) => (
                            <div key={item.id} className="group relative aspect-square bg-slate-50 rounded-xl overflow-hidden border border-slate-200 hover:border-blue-500 transition-all shadow-sm">
                                <img src={item.url} alt={item.title} className="w-full h-full object-cover transition-transform group-hover:scale-105" />
                                <div className="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center space-x-2">
                                    <button
                                        onClick={() => setMediaToDelete(item.id)}
                                        className="p-2 bg-red-500/20 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-all"
                                        aria-label={`Delete media item ${item.title}`}
                                        title="Delete media item"
                                    >
                                        <Trash2 className="w-4 h-4" />
                                    </button>
                                </div>
                                <div className="absolute bottom-0 inset-x-0 p-2 bg-gradient-to-t from-slate-900/80 to-transparent">
                                    <p className="text-[10px] text-white font-medium truncate">{item.title}</p>
                                </div>
                            </div>
                        ))
                    )}
                </div>
            </div>

            <ConfirmDialog
                open={mediaToDelete !== null}
                title="Delete Media Item?"
                message="This will permanently delete the selected media item. This action cannot be undone."
                confirmLabel="Delete"
                isDangerous
                onCancel={() => setMediaToDelete(null)}
                onConfirm={() => {
                    const id = mediaToDelete
                    setMediaToDelete(null)
                    if (id !== null) {
                        void deleteMedia(id)
                    }
                }}
            />
        </div>
    )
}

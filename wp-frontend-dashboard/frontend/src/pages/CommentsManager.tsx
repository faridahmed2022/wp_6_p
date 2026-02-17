import { useEffect, useState } from 'react'
import { Check, X, Trash2, ThumbsDown } from 'lucide-react'
import toast from 'react-hot-toast'
import ConfirmDialog from '../components/ConfirmDialog'

interface Comment {
    id: number
    post_id: number
    post_title: string
    author_name: string
    author_email: string
    content: string
    date: string
    status: string
    parent: number
}

export default function CommentsManager() {
    const [comments, setComments] = useState<Comment[]>([])
    const [loading, setLoading] = useState(true)
    const [statusFilter, setStatusFilter] = useState('all')
    const [currentPage, setCurrentPage] = useState(1)
    const [totalPages, setTotalPages] = useState(1)
    const [commentToDelete, setCommentToDelete] = useState<number | null>(null)

    useEffect(() => {
        fetchComments()
    }, [currentPage, statusFilter])

    const fetchComments = async () => {
        setLoading(true)
        try {
            const params = new URLSearchParams({
                page: currentPage.toString(),
                per_page: '20',
                status: statusFilter
            })

            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/comments?${params}`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            setComments(data.items || [])
            setTotalPages(data.total_pages || 1)
        } catch (error) {
            console.error('Error fetching comments:', error)
            toast.error('Failed to load comments.')
        } finally {
            setLoading(false)
        }
    }

    const approveComment = async (id: number) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/comments/${id}/approve`, {
method: 'POST',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            if (data.success) {
                toast.success('Comment approved.')
                fetchComments()
            } else {
                toast.error(data.message || 'Failed to approve comment.')
            }
        } catch (error) {
            console.error('Error:', error)
            toast.error('Failed to approve comment.')
        }
    }

    const spamComment = async (id: number) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/comments/${id}/spam`, {
                method: 'POST',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            if (data.success) {
                toast.success('Comment marked as spam.')
                fetchComments()
            } else {
                toast.error(data.message || 'Failed to mark comment as spam.')
            }
        } catch (error) {
            console.error('Error:', error)
            toast.error('Failed to mark comment as spam.')
        }
    }

    const trashComment = async (id: number) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/comments/${id}/trash`, {
                method: 'POST',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            if (data.success) {
                toast.success('Comment moved to trash.')
                fetchComments()
            } else {
                toast.error(data.message || 'Failed to move comment to trash.')
            }
        } catch (error) {
            console.error('Error:', error)
            toast.error('Failed to move comment to trash.')
        }
    }

    const deleteComment = async (id: number) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/comments/${id}?force=true`, {
                method: 'DELETE',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            if (data.success) {
                toast.success('Comment deleted permanently.')
                fetchComments()
            } else {
                toast.error(data.message || 'Failed to delete comment.')
            }
        } catch (error) {
            console.error('Error:', error)
            toast.error('Failed to delete comment.')
        }
    }

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">Comments</h1>
                <p className="text-slate-500 text-sm">Moderate and manage comments</p>
            </div>

            <div className="bg-white border border-slate-200 rounded-2xl p-4">
                <div className="flex gap-4">
                    <select
                        value={statusFilter}
                        onChange={(e) => setStatusFilter(e.target.value)}
                        className="px-4 py-2 border border-slate-200 rounded-lg text-sm"
                        aria-label="Filter comments by status"
                    >
                        <option value="all">All Comments</option>
                        <option value="approved">Approved</option>
                        <option value="hold">Pending</option>
                        <option value="spam">Spam</option>
                        <option value="trash">Trash</option>
                    </select>
                </div>
            </div>

            <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <table className="w-full">
                    <caption className="sr-only">Comments moderation table with author, content, post, and actions</caption>
                    <thead className="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Author</th>
                            <th className="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Comment</th>
                            <th className="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Post</th>
                            <th className="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr>
                                <td colSpan={4} className="px-6 py-12 text-center text-slate-400">
                                    Loading comments...
                                </td>
                            </tr>
                        ) : comments.length === 0 ? (
                            <tr>
                                <td colSpan={4} className="px-6 py-12 text-center text-slate-400">
                                    No comments found
                                </td>
                            </tr>
                        ) : (
                            comments.map(comment => (
                                <tr key={comment.id} className="border-b border-slate-100 hover:bg-slate-50">
                                    <td className="px-6 py-4">
                                        <div>
                                            <div className="font-bold text-slate-900">{comment.author_name}</div>
                                            <div className="text-xs text-slate-500">{comment.author_email}</div>
                                            <div className="text-xs text-slate-400">{new Date(comment.date).toLocaleString()}</div>
                                        </div>
                                    </td>
                                    <td className="px-6 py-4">
                                        <p className="text-sm text-slate-600 line-clamp-2">{comment.content}</p>
                                        <span className={`inline-block mt-2 px-2 py-0.5 rounded text-[10px] font-bold ${
                                            comment.status === 'approved' ? 'bg-green-100 text-green-700' :
                                            comment.status === 'spam' ? 'bg-red-100 text-red-700' :
                                            'bg-yellow-100 text-yellow-700'
                                        }`}>
                                            {comment.status}
                                        </span>
                                    </td>
                                    <td className="px-6 py-4">
                                        <div className="text-sm text-slate-600">{comment.post_title}</div>
                                    </td>
                                    <td className="px-6 py-4 text-right">
                                        <div className="flex items-center justify-end gap-2">
                                            {comment.status !== 'approved' && (
                                                <button
                                                    onClick={() => approveComment(comment.id)}
                                                    className="p-2 text-slate-500 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all"
                                                    title="Approve"
                                                    aria-label={`Approve comment by ${comment.author_name}`}
                                                >
                                                    <Check className="w-4 h-4" />
                                                </button>
                                            )}
                                            <button
                                                onClick={() => spamComment(comment.id)}
                                                className="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                                title="Mark as Spam"
                                                aria-label={`Mark comment by ${comment.author_name} as spam`}
                                            >
                                                <ThumbsDown className="w-4 h-4" />
                                            </button>
                                            <button
                                                onClick={() => trashComment(comment.id)}
                                                className="p-2 text-slate-500 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-all"
                                                title="Move to Trash"
                                                aria-label={`Move comment by ${comment.author_name} to trash`}
                                            >
                                                <Trash2 className="w-4 h-4" />
                                            </button>
                                            <button
                                                onClick={() => setCommentToDelete(comment.id)}
                                                className="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                                title="Delete Permanently"
                                                aria-label={`Delete comment by ${comment.author_name} permanently`}
                                            >
                                                <X className="w-4 h-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>

                {totalPages > 1 && (
                    <div className="px-6 py-4 border-t border-slate-200 flex items-center justify-between">
                        <div className="text-sm text-slate-500">Page {currentPage} of {totalPages}</div>
                        <div className="flex gap-2">
                            <button
                                onClick={() => setCurrentPage(p => Math.max(1, p - 1))}
                                disabled={currentPage === 1}
                                className="px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium disabled:opacity-50"
                                aria-label="Go to previous comments page"
                            >
                                Previous
                            </button>
                            <button
                                onClick={() => setCurrentPage(p => Math.min(totalPages, p + 1))}
                                disabled={currentPage === totalPages}
                                className="px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium disabled:opacity-50"
                                aria-label="Go to next comments page"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                )}
            </div>

            <ConfirmDialog
                open={commentToDelete !== null}
                title="Delete Comment Permanently?"
                message="This will permanently delete the selected comment. This action cannot be undone."
                confirmLabel="Delete"
                isDangerous
                onCancel={() => setCommentToDelete(null)}
                onConfirm={() => {
                    const id = commentToDelete
                    setCommentToDelete(null)
                    if (id !== null) {
                        void deleteComment(id)
                    }
                }}
            />
        </div>
    )
}

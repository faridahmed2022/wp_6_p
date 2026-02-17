import { useEffect, useState } from 'react'
import { Plus, Search, Filter, Edit, Trash2 } from 'lucide-react'
import toast from 'react-hot-toast'
import ConfirmDialog from '../components/ConfirmDialog'

export default function PostList() {
    const [posts, setPosts] = useState<any[]>([])
    const [loading, setLoading] = useState(true)
    const [currentPage, setCurrentPage] = useState(1)
    const [perPage, setPerPage] = useState(20)
    const [totalPages, setTotalPages] = useState(1)
    const [totalItems, setTotalItems] = useState(0)
    const [searchQuery, setSearchQuery] = useState('')
    const [statusFilter, setStatusFilter] = useState('all')
    const [isModalOpen, setIsModalOpen] = useState(false)
    const [editingPost, setEditingPost] = useState<any>(null)
    const [newPost, setNewPost] = useState({ title: '', content: '', excerpt: '', slug: '', status: 'draft' })
    const [isProcessing, setIsProcessing] = useState(false)
    const [errorMessage, setErrorMessage] = useState<string | null>(null)
    const [postToDelete, setPostToDelete] = useState<number | null>(null)

    useEffect(() => {
        fetchPosts()
    }, [currentPage, perPage, searchQuery, statusFilter])

    const fetchPosts = async () => {
        setLoading(true)
        try {
            const query = new URLSearchParams({
                page: String(currentPage),
                per_page: String(perPage),
                status: statusFilter,
            })

            if (searchQuery.trim()) {
                query.set('search', searchQuery.trim())
            }

            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/posts?' + query.toString(), {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (Array.isArray(data)) {
                setPosts(data)
                setTotalItems(data.length)
                setTotalPages(1)
            } else {
                setPosts(Array.isArray(data.items) ? data.items : [])
                setTotalItems(Number(data.total || 0))
                setTotalPages(Math.max(1, Number(data.total_pages || 1)))
            }
        } catch (err) {
            console.error('Error fetching posts:', err)
            setPosts([])
            setTotalItems(0)
            setTotalPages(1)
        } finally {
            setLoading(false)
        }
    }

    const openCreateModal = () => {
        setEditingPost(null)
        setNewPost({ title: '', content: '', excerpt: '', slug: '', status: 'draft' })
        setErrorMessage(null)
        setIsModalOpen(true)
    }

    const openEditModal = async (post: any) => {
        setErrorMessage(null)
        setLoading(true)
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/posts/' + post.id, {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (response.ok) {
                setEditingPost(data)
                setNewPost({
                    title: data.title || '',
                    content: data.content || '',
                    excerpt: data.excerpt || '',
                    slug: data.slug || '',
                    status: data.status || 'draft',
                })
                setIsModalOpen(true)
            } else {
                toast.error('Error fetching post details: ' + (data.message || 'Unknown error'))
            }
        } catch (err) {
            console.error('Error fetching post:', err)
            toast.error('Failed to fetch post details.')
        } finally {
            setLoading(false)
        }
    }

    const savePost = async () => {
        if (!newPost.title.trim()) return
        setIsProcessing(true)
        setErrorMessage(null)

        const url = editingPost
            ? (window as any).WPFD.api + 'wpfd/v1/posts/' + editingPost.id
            : (window as any).WPFD.api + 'wpfd/v1/posts'

        const method = editingPost ? 'PUT' : 'POST'

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify(newPost),
            })

            const result = await response.json()

            if (response.ok) {
                setIsModalOpen(false)
                setNewPost({ title: '', content: '', excerpt: '', slug: '', status: 'draft' })
                setEditingPost(null)
                toast.success(editingPost ? 'Post updated successfully.' : 'Post created successfully.')
                fetchPosts()
            } else {
                setErrorMessage(result.message || 'Failed to save post. Please check your permissions.')
                toast.error(result.message || 'Failed to save post. Please check your permissions.')
            }
        } catch (err: any) {
            console.error('Error saving post:', err)
            setErrorMessage('A network error occurred. Please try again.')
            toast.error('A network error occurred. Please try again.')
        } finally {
            setIsProcessing(false)
        }
    }

    const deletePost = async (id: number) => {
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/posts/' + id, {
                method: 'DELETE',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })

            if (response.ok) {
                toast.success('Post deleted successfully.')
                fetchPosts()
            } else {
                const data = await response.json()
                toast.error('Error deleting post: ' + (data.message || 'Unknown error'))
            }
        } catch (err) {
            console.error('Error deleting post:', err)
            toast.error('Failed to delete post.')
        }
    }

    return (
        <div className="space-y-6 animate-in fade-in slide-in-from-bottom-2 duration-500">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Posts</h1>
                    <p className="text-slate-500 text-sm">Manage your blog content and articles</p>
                </div>
                <button
                    onClick={openCreateModal}
                    className="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20"
                >
                    <Plus className="w-4 h-4 mr-2" />
                    Add New Post
                </button>
            </div>

            <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                {/* Table Header / Toolbar */}
                <div className="p-4 border-b border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row gap-4 items-center justify-between">
                    <div className="relative w-full sm:w-64">
                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                        <input
                            type="text"
                            placeholder="Filter posts..."
                            value={searchQuery}
                            onChange={(e) => {
                                setCurrentPage(1)
                                setSearchQuery(e.target.value)
                            }}
                            className="w-full bg-white border border-slate-200 rounded-lg py-2 pl-9 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all font-medium text-slate-900"
                        />
                    </div>
                    <div className="flex items-center space-x-2 w-full sm:w-auto">
                        <div className="relative flex-1 sm:flex-none">
                            <Filter className="w-4 h-4 mr-2" />
                            <select
                                value={statusFilter}
                                onChange={(e) => {
                                    setCurrentPage(1)
                                    setStatusFilter(e.target.value)
                                }}
                                className="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-bold rounded-lg hover:bg-slate-50 transition-all"
                                aria-label="Filter posts by status"
                            >
                                <option value="all">All</option>
                                <option value="publish">Published</option>
                                <option value="draft">Draft</option>
                                <option value="pending">Pending</option>
                                <option value="private">Private</option>
                                <option value="trash">Trash</option>
                            </select>
                        </div>
                    </div>
                </div>

                {/* Table */}
                <div className="overflow-x-auto">
                    <table className="w-full text-left border-collapse">
                        <caption className="sr-only">Posts table with title, status, author, date, and row actions</caption>
                        <thead>
                            <tr className="bg-slate-50">
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Title</th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Author</th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Date</th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {loading ? (
                                [1, 2, 3].map((i) => (
                                    <tr key={i} className="animate-pulse">
                                        <td colSpan={5} className="px-6 py-8">
                                            <div className="h-4 bg-slate-700 rounded w-1/3 mb-2"></div>
                                            <div className="h-3 bg-slate-700 rounded w-1/4"></div>
                                        </td>
                                    </tr>
                                ))
                            ) : !Array.isArray(posts) || posts.length === 0 ? (
                                <tr>
                                    <td colSpan={5} className="px-6 py-20 text-center text-slate-500 font-medium tracking-wide Italics">
                                        {!Array.isArray(posts) ? 'Error loading posts. Please check your permissions.' : 'No posts found. Start by creating one!'}
                                    </td>
                                </tr>
                            ) : (
                                posts.map((post) => (
                                    <tr key={post.id} className="hover:bg-slate-50 transition-colors group">
                                        <td className="px-6 py-4">
                                            <div className="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{post.title}</div>
                                            <div className="text-xs text-slate-400 mt-0.5">ID: {post.id}</div>
                                        </td>
                                        <td className="px-6 py-4">
                                            <span className={`inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider ${post.status === 'publish' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-amber-500/10 text-amber-500'
                                                }`}>
                                                {post.status}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 mt-1">
                                            <div className="text-sm font-medium text-slate-700">{post.author}</div>
                                        </td>
                                        <td className="px-6 py-4">
                                            <div className="text-sm text-slate-500 font-medium">
                                                {new Date(post.date).toLocaleDateString()}
                                            </div>
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            <div className="flex items-center justify-end space-x-2">
                                                <button
                                                    onClick={() => openEditModal(post)}
                                                    className="p-2 text-slate-500 hover:text-blue-400 hover:bg-blue-400/10 rounded-lg transition-all"
                                                    aria-label={`Edit post ${post.title}`}
                                                    title="Edit post"
                                                >
                                                    <Edit className="w-4 h-4" />
                                                </button>
                                                <button
                                                    onClick={() => setPostToDelete(post.id)}
                                                    className="p-2 text-slate-500 hover:text-red-400 hover:bg-red-400/10 rounded-lg transition-all"
                                                    aria-label={`Delete post ${post.title}`}
                                                    title="Delete post"
                                                >
                                                    <Trash2 className="w-4 h-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Pagination */}
                <div className="p-4 border-t border-slate-200 bg-slate-50/50 flex items-center justify-between text-sm text-slate-500">
                    <p>Showing {posts.length} of {totalItems} posts</p>
                    <div className="flex items-center space-x-2 font-bold">
                        <select
                            value={perPage}
                            onChange={(e) => {
                                setPerPage(Number(e.target.value))
                                setCurrentPage(1)
                            }}
                            className="px-2 py-1 bg-white border border-slate-200 rounded-md"
                            aria-label="Posts per page"
                        >
                            <option value={10}>10</option>
                            <option value={20}>20</option>
                            <option value={50}>50</option>
                        </select>
                        <span>Page {currentPage} / {totalPages}</span>
                        <button
                            className="px-3 py-1 bg-white border border-slate-200 rounded-md hover:bg-slate-50 disabled:opacity-50"
                            disabled={currentPage <= 1}
                            onClick={() => setCurrentPage((prev) => Math.max(1, prev - 1))}
                            aria-label="Go to previous posts page"
                        >
                            Previous
                        </button>
                        <button
                            className="px-3 py-1 bg-white border border-slate-200 rounded-md hover:bg-slate-50 disabled:opacity-50"
                            disabled={currentPage >= totalPages}
                            onClick={() => setCurrentPage((prev) => Math.min(totalPages, prev + 1))}
                            aria-label="Go to next posts page"
                        >
                            Next
                        </button>
                    </div>
                </div>
            </div>

            {/* Create Post Modal */}
            {isModalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="post-modal-title">
                    <div className="absolute inset-0 bg-slate-950/40 backdrop-blur-sm" onClick={() => setIsModalOpen(false)}></div>
                    <div className="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in-95 duration-200">
                        <div className="p-8">
                            <h2 id="post-modal-title" className="text-2xl font-bold text-slate-900 mb-1">
                                {editingPost ? 'Edit Post' : 'Create New Post'}
                            </h2>
                            <p className="text-slate-500 text-sm mb-6">
                                {editingPost ? 'Update the details for your blog post' : 'Enter the details for your new blog post'}
                            </p>

                            <div className="space-y-4">
                                {errorMessage && (
                                    <div className="p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm font-medium animate-in fade-in slide-in-from-top-1">
                                        {errorMessage}
                                    </div>
                                )}
                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Title</label>
                                    <input
                                        type="text"
                                        value={newPost.title}
                                        onChange={(e) => setNewPost({ ...newPost, title: e.target.value })}
                                        placeholder="Enter post title..."
                                        className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium"
                                    />
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Slug</label>
                                    <input
                                        type="text"
                                        value={newPost.slug}
                                        onChange={(e) => setNewPost({ ...newPost, slug: e.target.value })}
                                        placeholder="my-post-url"
                                        className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium"
                                    />
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Content</label>
                                    <textarea
                                        rows={4}
                                        value={newPost.content}
                                        onChange={(e) => setNewPost({ ...newPost, content: e.target.value })}
                                        placeholder="Start writing..."
                                        className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium resize-none"
                                    ></textarea>
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Excerpt</label>
                                    <textarea
                                        rows={3}
                                        value={newPost.excerpt}
                                        onChange={(e) => setNewPost({ ...newPost, excerpt: e.target.value })}
                                        placeholder="Short summary for listings and previews..."
                                        className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium resize-none"
                                    ></textarea>
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Status</label>
                                    <select
                                        value={newPost.status}
                                        onChange={(e) => setNewPost({ ...newPost, status: e.target.value })}
                                        className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-bold appearance-none cursor-pointer"
                                    >
                                        <option value="draft">Draft</option>
                                        <option value="publish">Published</option>
                                    </select>
                                </div>
                            </div>

                            <div className="mt-8 flex items-center gap-3">
                                <button
                                    onClick={() => setIsModalOpen(false)}
                                    className="flex-1 px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-all"
                                >
                                    Cancel
                                </button>
                                <button
                                    onClick={savePost}
                                    disabled={isProcessing || !newPost.title.trim()}
                                    className="flex-[2] px-4 py-3 bg-blue-600 hover:bg-blue-500 disabled:bg-blue-300 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20 flex items-center justify-center"
                                >
                                    {isProcessing ? (
                                        <div className="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                                    ) : (
                                        editingPost ? 'Update Post' : 'Create Post'
                                    )}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            <ConfirmDialog
                open={postToDelete !== null}
                title="Delete Post?"
                message="This will permanently delete the selected post. This action cannot be undone."
                confirmLabel="Delete"
                isDangerous
                onCancel={() => setPostToDelete(null)}
                onConfirm={() => {
                    const id = postToDelete
                    setPostToDelete(null)
                    if (id !== null) {
                        void deletePost(id)
                    }
                }}
            />
        </div>
    )
}

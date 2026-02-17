import { useEffect, useState } from 'react'
import { useLocation } from 'react-router-dom'
import { Plus, Search, Edit, Trash2, User, Mail, Shield, Calendar, X } from 'lucide-react'
import toast from 'react-hot-toast'
import ConfirmDialog from '../components/ConfirmDialog'

interface UserData {
    id: number
    username: string
    email: string
    display_name: string
    roles: string[]
    registered: string
    first_name?: string
    last_name?: string
}

interface Role {
    value: string
    label: string
}

export default function UsersManager() {
    const location = useLocation()
    const [users, setUsers] = useState<UserData[]>([])
    const [roles, setRoles] = useState<Role[]>([])
    const [loading, setLoading] = useState(true)
    const [isModalOpen, setIsModalOpen] = useState(false)
    const [editingUser, setEditingUser] = useState<UserData | null>(null)
    const [searchQuery, setSearchQuery] = useState('')
    const [roleFilter, setRoleFilter] = useState('')
    const [currentPage, setCurrentPage] = useState(1)
    const [totalPages, setTotalPages] = useState(1)
    const [userToDelete, setUserToDelete] = useState<number | null>(null)
    const [formData, setFormData] = useState({
        username: '',
        email: '',
        password: '',
        display_name: '',
        first_name: '',
        last_name: '',
        role: 'subscriber'
    })

    useEffect(() => {
        fetchUsers()
        fetchRoles()
    }, [currentPage, roleFilter, searchQuery])

    useEffect(() => {
        const path = location.pathname.toLowerCase()
        if (path.endsWith('/users/new') || path.endsWith('/user-new-php') || path.endsWith('/user-new.php')) {
            openCreateModal()
        }
    }, [location.pathname])

    const fetchUsers = async () => {
        setLoading(true)
        try {
            const params = new URLSearchParams({
                page: currentPage.toString(),
                per_page: '20'
            })
            if (roleFilter) params.append('role', roleFilter)
            if (searchQuery) params.append('search', searchQuery)

            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/users?${params}`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            setUsers(data.items || [])
            setTotalPages(data.total_pages || 1)
        } catch (error) {
            console.error('Error fetching users:', error)
        } finally {
            setLoading(false)
        }
    }

    const fetchRoles = async () => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/users/roles`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            setRoles(data)
        } catch (error) {
            console.error('Error fetching roles:', error)
        }
    }

    const openCreateModal = () => {
        setEditingUser(null)
        setFormData({
            username: '',
            email: '',
            password: '',
            display_name: '',
            first_name: '',
            last_name: '',
            role: 'subscriber'
        })
        setIsModalOpen(true)
    }

    const openEditModal = (user: UserData) => {
        setEditingUser(user)
        setFormData({
            username: user.username,
            email: user.email,
            password: '',
            display_name: user.display_name,
            first_name: user.first_name || '',
            last_name: user.last_name || '',
            role: user.roles[0] || 'subscriber'
        })
        setIsModalOpen(true)
    }

    const saveUser = async () => {
        try {
            const url = editingUser
                ? `${(window as any).WPFD.api}wpfd/v1/users/${editingUser.id}`
                : `${(window as any).WPFD.api}wpfd/v1/users`

            const response = await fetch(url, {
                method: editingUser ? 'PUT' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce
                },
                body: JSON.stringify(formData)
            })

            const data = await response.json()
            if (data.success) {
                setIsModalOpen(false)
                fetchUsers()
                toast.success(data.message || 'User saved successfully.')
            } else {
                toast.error(data.message || 'Failed to save user')
            }
        } catch (error) {
            console.error('Error saving user:', error)
            toast.error('An error occurred while saving user')
        }
    }

    const deleteUser = async (id: number) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/users/${id}`, {
                method: 'DELETE',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })

            const data = await response.json()
            if (data.success) {
                fetchUsers()
                toast.success(data.message || 'User removed successfully.')
            } else {
                toast.error(data.message || 'Failed to remove user')
            }
        } catch (error) {
            console.error('Error deleting user:', error)
            toast.error('An error occurred while deleting user')
        }
    }

    return (
        <div className="space-y-6">
            {/* Header */}
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Users</h1>
                    <p className="text-slate-500 text-sm">Manage website users and their roles</p>
                </div>
                <button
                    onClick={openCreateModal}
                    className="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold transition-all shadow-lg shadow-blue-600/20"
                >
                    <Plus className="w-4 h-4 inline mr-1" />
                    Add User
                </button>
            </div>

            {/* Filters */}
            <div className="bg-white border border-slate-200 rounded-2xl p-4">
                <div className="flex flex-wrap gap-4">
                    <div className="flex-1 min-w-[200px] relative">
                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                        <input
                            type="text"
                            placeholder="Search users..."
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            className="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg text-sm"
                            aria-label="Search users"
                        />
                    </div>
                    <select
                        value={roleFilter}
                        onChange={(e) => setRoleFilter(e.target.value)}
                        className="px-4 py-2 border border-slate-200 rounded-lg text-sm"
                        aria-label="Filter users by role"
                    >
                        <option value="">All Roles</option>
                        {roles.map(role => (
                            <option key={role.value} value={role.value}>{role.label}</option>
                        ))}
                    </select>
                </div>
            </div>

            {/* Users Table */}
            <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <table className="w-full">
                    <caption className="sr-only">Users table with role and management actions</caption>
                    <thead className="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">User</th>
                            <th className="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Email</th>
                            <th className="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Role</th>
                            <th className="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Since</th>
                            <th className="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {loading ? (
                            <tr>
                                <td colSpan={5} className="px-6 py-12 text-center text-slate-400">
                                    Loading users...
                                </td>
                            </tr>
                        ) : users.length === 0 ? (
                            <tr>
                                <td colSpan={5} className="px-6 py-12 text-center text-slate-400">
                                    No users found
                                </td>
                            </tr>
                        ) : (
                            users.map(user => (
                                <tr key={user.id} className="border-b border-slate-100 hover:bg-slate-50">
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                <User className="w-5 h-5 text-blue-600" />
                                            </div>
                                            <div>
                                                <div className="font-bold text-slate-900">{user.display_name}</div>
                                                <div className="text-xs text-slate-500">@{user.username}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-2 text-sm text-slate-600">
                                            <Mail className="w-4 h-4" />
                                            {user.email}
                                        </div>
                                    </td>
                                    <td className="px-6 py-4">
                                        <span className="inline-flex items-center px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs font-bold">
                                            <Shield className="w-3 h-3 mr-1" />
                                            {user.roles[0]}
                                        </span>
                                    </td>
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-2 text-sm text-slate-500">
                                            <Calendar className="w-4 h-4" />
                                            {new Date(user.registered).toLocaleDateString()}
                                        </div>
                                    </td>
                                    <td className="px-6 py-4 text-right">
                                        <div className="flex items-center justify-end gap-2">
                                            <button
                                                onClick={() => openEditModal(user)}
                                                className="p-2 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all"
                                                aria-label={`Edit user ${user.display_name}`}
                                                title="Edit user"
                                            >
                                                <Edit className="w-4 h-4" />
                                            </button>
                                            <button
                                                onClick={() => setUserToDelete(user.id)}
                                                className="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                                aria-label={`Remove user ${user.display_name}`}
                                                title="Remove user"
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

                {/* Pagination */}
                {totalPages > 1 && (
                    <div className="px-6 py-4 border-t border-slate-200 flex items-center justify-between">
                        <div className="text-sm text-slate-500">
                            Page {currentPage} of {totalPages}
                        </div>
                        <div className="flex gap-2">
                            <button
                                onClick={() => setCurrentPage(p => Math.max(1, p - 1))}
                                disabled={currentPage === 1}
                                className="px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium disabled:opacity-50"
                                aria-label="Go to previous users page"
                            >
                                Previous
                            </button>
                            <button
                                onClick={() => setCurrentPage(p => Math.min(totalPages, p + 1))}
                                disabled={currentPage === totalPages}
                                className="px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium disabled:opacity-50"
                                aria-label="Go to next users page"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                )}
            </div>

            {/* User Modal */}
            {isModalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/40 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="user-modal-title">
                    <div className="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                        <div className="p-6 border-b border-slate-200 flex items-center justify-between">
                            <h2 id="user-modal-title" className="text-xl font-bold text-slate-900">
                                {editingUser ? 'Edit User' : 'Add New User'}
                            </h2>
                            <button onClick={() => setIsModalOpen(false)} className="p-2 hover:bg-slate-100 rounded-lg" aria-label="Close user modal" title="Close">
                                <X className="w-5 h-5" />
                            </button>
                        </div>

                        <div className="p-6 space-y-4">
                            {!editingUser && (
                                <div>
                                    <label className="block text-sm font-bold text-slate-700 mb-2">Username *</label>
                                    <input
                                        type="text"
                                        value={formData.username}
                                        onChange={(e) => setFormData({ ...formData, username: e.target.value })}
                                        className="w-full px-4 py-2 border border-slate-200 rounded-lg"
                                        required
                                    />
                                </div>
                            )}

                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">Email *</label>
                                <input
                                    type="email"
                                    value={formData.email}
                                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                                    className="w-full px-4 py-2 border border-slate-200 rounded-lg"
                                    required
                                />
                            </div>

                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">
                                    Password {!editingUser && '*'}
                                </label>
                                <input
                                    type="password"
                                    value={formData.password}
                                    onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                                    className="w-full px-4 py-2 border border-slate-200 rounded-lg"
                                    placeholder={editingUser ? 'Leave blank to keep current' : ''}
                                />
                            </div>

                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-bold text-slate-700 mb-2">First Name</label>
                                    <input
                                        type="text"
                                        value={formData.first_name}
                                        onChange={(e) => setFormData({ ...formData, first_name: e.target.value })}
                                        className="w-full px-4 py-2 border border-slate-200 rounded-lg"
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-bold text-slate-700 mb-2">Last Name</label>
                                    <input
                                        type="text"
                                        value={formData.last_name}
                                        onChange={(e) => setFormData({ ...formData, last_name: e.target.value })}
                                        className="w-full px-4 py-2 border border-slate-200 rounded-lg"
                                    />
                                </div>
                            </div>

                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">Display Name</label>
                                <input
                                    type="text"
                                    value={formData.display_name}
                                    onChange={(e) => setFormData({ ...formData, display_name: e.target.value })}
                                    className="w-full px-4 py-2 border border-slate-200 rounded-lg"
                                />
                            </div>

                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">Role</label>
                                <select
                                    value={formData.role}
                                    onChange={(e) => setFormData({ ...formData, role: e.target.value })}
                                    className="w-full px-4 py-2 border border-slate-200 rounded-lg"
                                >
                                    {roles.map(role => (
                                        <option key={role.value} value={role.value}>{role.label}</option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        <div className="p-6 border-t border-slate-200 flex gap-3">
                            <button
                                onClick={() => setIsModalOpen(false)}
                                className="flex-1 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold"
                            >
                                Cancel
                            </button>
                            <button
                                onClick={saveUser}
                                className="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold"
                            >
                                {editingUser ? 'Update User' : 'Create User'}
                            </button>
                        </div>
                    </div>
                </div>
            )}

            <ConfirmDialog
                open={userToDelete !== null}
                title="Remove User?"
                message="This will permanently remove the selected user from this site."
                confirmLabel="Remove"
                isDangerous
                onCancel={() => setUserToDelete(null)}
                onConfirm={() => {
                    const id = userToDelete
                    setUserToDelete(null)
                    if (id !== null) {
                        void deleteUser(id)
                    }
                }}
            />
        </div>
    )
}

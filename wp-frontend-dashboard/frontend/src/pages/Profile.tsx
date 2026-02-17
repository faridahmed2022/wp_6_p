import { useEffect, useState } from 'react'
import { User, Mail, Shield, Save, Loader2 } from 'lucide-react'
import { useAuthStore } from '../store/authStore'
import toast from 'react-hot-toast'

interface ProfileData {
    id: number
    username: string
    email: string
    display_name: string
    roles: string[]
    registered: string
    first_name?: string
    last_name?: string
}

export default function Profile() {
    const { user } = useAuthStore()
    const [profile, setProfile] = useState<ProfileData | null>(null)
    const [name, setName] = useState(user?.name || '')
    const [email, setEmail] = useState('')
    const [firstName, setFirstName] = useState('')
    const [lastName, setLastName] = useState('')
    const [password, setPassword] = useState('')
    const [confirmPassword, setConfirmPassword] = useState('')
    const [loading, setLoading] = useState(true)
    const [saving, setSaving] = useState(false)

    useEffect(() => {
        const fetchProfile = async () => {
            setLoading(true)
            try {
                const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/users/me`, {
                    headers: {
                        'X-WP-Nonce': (window as any).WPFD.nonce,
                    },
                })

                const data = await response.json()
                if (!response.ok) {
                    throw new Error(data?.message || 'Failed to load profile data')
                }

                setProfile(data)
                setName(data.display_name || '')
                setEmail(data.email || '')
                setFirstName(data.first_name || '')
                setLastName(data.last_name || '')
            } catch (error: any) {
                toast.error(error?.message || 'Failed to load profile data')
            } finally {
                setLoading(false)
            }
        }

        fetchProfile()
    }, [])

    const saveProfile = async () => {
        if (password && password !== confirmPassword) {
            toast.error('Password and confirmation do not match.')
            return
        }

        setSaving(true)
        try {
            const payload: Record<string, string> = {
                display_name: name,
                email,
                first_name: firstName,
                last_name: lastName,
            }

            if (password) {
                payload.password = password
            }

            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/users/me`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify(payload),
            })

            const result = await response.json()
            if (!response.ok || !result.success) {
                throw new Error(result?.message || 'Failed to save profile')
            }

            if (result.user) {
                setProfile(result.user)
            }

            setPassword('')
            setConfirmPassword('')
            toast.success(result.message || 'Profile updated successfully.')
        } catch (error: any) {
            toast.error(error?.message || 'Failed to save profile')
        } finally {
            setSaving(false)
        }
    }

    if (loading) {
        return (
            <div className="text-center py-12">
                <Loader2 className="w-8 h-8 animate-spin mx-auto text-blue-600 mb-2" />
                <p className="text-slate-500">Loading profile...</p>
            </div>
        )
    }

    return (
        <div className="max-w-4xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-2 duration-500">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">Profile Settings</h1>
                <p className="text-slate-500 text-sm">Update your personal information and account security</p>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {/* Profile Card */}
                <div className="lg:col-span-1 bg-white border border-slate-200 rounded-2xl p-6 text-center space-y-4 shadow-sm">
                    <div className="relative inline-block mt-4">
                        <div className="w-24 h-24 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center border-4 border-white shadow-xl">
                            <User className="w-12 h-12 text-white" />
                        </div>
                    </div>
                    <div>
                        <h2 className="text-xl font-bold text-slate-900">{name || user?.name}</h2>
                        <p className="text-blue-600 text-sm font-semibold uppercase tracking-wider">{profile?.roles?.[0] || 'User'}</p>
                    </div>
                    <div className="pt-4 space-y-2">
                        <div className="flex items-center justify-between text-xs text-slate-500 font-bold uppercase tracking-widest px-4">
                            <span>Member Since</span>
                            <span className="text-slate-900">{profile?.registered ? new Date(profile.registered).toLocaleDateString() : '-'}</span>
                        </div>
                    </div>
                </div>

                {/* Edit Form */}
                <div className="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
                    <form className="space-y-6">
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div className="space-y-1">
                                <label className="text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">First Name</label>
                                <div className="relative">
                                    <User className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                                    <input
                                        type="text"
                                        value={firstName}
                                        onChange={(e) => setFirstName(e.target.value)}
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 pl-10 pr-4 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    />
                                </div>
                            </div>
                            <div className="space-y-1">
                                <label className="text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Last Name</label>
                                <div className="relative">
                                    <User className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                                    <input
                                        type="text"
                                        value={lastName}
                                        onChange={(e) => setLastName(e.target.value)}
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 pl-10 pr-4 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    />
                                </div>
                            </div>
                            <div className="space-y-1">
                                <label className="text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Display Name</label>
                                <div className="relative">
                                    <User className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                                    <input
                                        type="text"
                                        value={name}
                                        onChange={(e) => setName(e.target.value)}
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 pl-10 pr-4 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    />
                                </div>
                            </div>
                            <div className="space-y-1">
                                <label className="text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Email Address</label>
                                <div className="relative">
                                    <Mail className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                                    <input
                                        type="email"
                                        value={email}
                                        onChange={(e) => setEmail(e.target.value)}
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 pl-10 pr-4 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all font-medium"
                                        placeholder="Enter your email"
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="pt-4 border-t border-slate-100">
                            <h3 className="text-sm font-bold text-slate-900 mb-4 uppercase tracking-widest flex items-center">
                                <Shield className="w-4 h-4 mr-2 text-blue-600" />
                                Change Password
                            </h3>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div className="space-y-1">
                                    <input
                                        type="password"
                                        value={password}
                                        onChange={(e) => setPassword(e.target.value)}
                                        placeholder="New Password"
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    />
                                </div>
                                <div className="space-y-1">
                                    <input
                                        type="password"
                                        value={confirmPassword}
                                        onChange={(e) => setConfirmPassword(e.target.value)}
                                        placeholder="Confirm Password"
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    />
                                </div>
                            </div>
                        </div>

                        <div className="flex justify-end pt-4">
                            <button
                                type="button"
                                onClick={saveProfile}
                                disabled={saving}
                                className="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl shadow-lg shadow-blue-600/20 transition-all transform hover:-translate-y-0.5"
                            >
                                {saving ? <Loader2 className="w-4 h-4 mr-2 animate-spin" /> : <Save className="w-4 h-4 mr-2" />}
                                {saving ? 'Saving...' : 'Save Changes'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    )
}

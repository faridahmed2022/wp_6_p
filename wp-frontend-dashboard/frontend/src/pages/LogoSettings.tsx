import { useEffect, useState, useRef } from 'react'
import { ImageIcon, Sparkles, Upload, X, Loader, AlertCircle } from 'lucide-react'
import toast from 'react-hot-toast'
import ConfirmDialog from '../components/ConfirmDialog'

interface LogoData {
    id: number
    url: string
}

interface Settings {
    site_title: string
    site_description: string
    logo: LogoData | null
    icon: LogoData | null
}

interface Permissions {
    can_manage_branding: boolean
    logged_in: boolean
    error?: string
    is_multisite?: boolean
    current_blog_id?: number
    user_roles?: string[]
}

export default function LogoSettings() {
    const [settings, setSettings] = useState<Settings>({
        site_title: '',
        site_description: '',
        logo: null,
        icon: null,
    })
    const [permissions, setPermissions] = useState<Permissions | null>(null)
    const [loading, setLoading] = useState(true)
    const [uploadingLogo, setUploadingLogo] = useState(false)
    const [uploadingIcon, setUploadingIcon] = useState(false)
    const [logoProgress, setLogoProgress] = useState(0)
    const [iconProgress, setIconProgress] = useState(0)
    const [removeTarget, setRemoveTarget] = useState<'logo' | 'icon' | null>(null)
    
    const logoInputRef = useRef<HTMLInputElement>(null)
    const iconInputRef = useRef<HTMLInputElement>(null)

    useEffect(() => {
        fetchPermissions()
        fetchSettings()
    }, [])

    const fetchPermissions = async () => {
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/settings/permissions', {
                credentials: 'same-origin',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            if (response.ok) {
                const data = await response.json()
                setPermissions(data)
            }
        } catch (err) {
            console.error('Error fetching permissions:', err)
        }
    }

    const fetchSettings = async () => {
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/settings', {
                credentials: 'same-origin',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            if (!response.ok) {
                const errorData = await response.json().catch(() => null)
                const errorMsg = errorData?.message || 'Failed to fetch settings'
                throw new Error(errorMsg)
            }
            const data = await response.json()
            setSettings(data)
        } catch (err: any) {
            console.error('Error fetching settings:', err)
            toast.error(err.message || 'Failed to load settings. Please refresh the page.')
        } finally {
            setLoading(false)
        }
    }

    const uploadLogo = async (file: File) => {
        setUploadingLogo(true)
        setLogoProgress(0)

        return new Promise<void>((resolve, reject) => {
            const xhr = new XMLHttpRequest()
            const url = (window as any).WPFD.api + 'wpfd/v1/settings/logo'

            xhr.open('POST', url, true)
            xhr.withCredentials = true
            xhr.setRequestHeader('X-WP-Nonce', (window as any).WPFD.nonce)

            xhr.upload.onprogress = (e) => {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100)
                    setLogoProgress(percent)
                }
            }

            xhr.onload = function () {
                setUploadingLogo(false)
                setLogoProgress(0)
                
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const data = JSON.parse(xhr.responseText)
                        setSettings(prev => ({ ...prev, logo: { id: data.id, url: data.url } }))
                        resolve()
                    } catch (e) {
                        reject(new Error('Invalid response'))
                    }
                } else {
                    try {
                        const error = JSON.parse(xhr.responseText)
                        const errorMsg = error.message || error.code || 'Upload failed'
                        reject(new Error(errorMsg))
                    } catch (e) {
                        reject(new Error(`Upload failed with status ${xhr.status}`))
                    }
                }
            }

            xhr.onerror = () => {
                setUploadingLogo(false)
                setLogoProgress(0)
                reject(new Error('Network error'))
            }

            const formData = new FormData()
            formData.append('file', file)
            xhr.send(formData)
        })
    }

    const uploadIcon = async (file: File) => {
        setUploadingIcon(true)
        setIconProgress(0)

        return new Promise<void>((resolve, reject) => {
            const xhr = new XMLHttpRequest()
            const url = (window as any).WPFD.api + 'wpfd/v1/settings/icon'

            xhr.open('POST', url, true)
            xhr.withCredentials = true
            xhr.setRequestHeader('X-WP-Nonce', (window as any).WPFD.nonce)

            xhr.upload.onprogress = (e) => {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100)
                    setIconProgress(percent)
                }
            }

            xhr.onload = function () {
                setUploadingIcon(false)
                setIconProgress(0)
                
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const data = JSON.parse(xhr.responseText)
                        setSettings(prev => ({ ...prev, icon: { id: data.id, url: data.url } }))
                        resolve()
                    } catch (e) {
                        reject(new Error('Invalid response'))
                    }
                } else {
                    try {
                        const error = JSON.parse(xhr.responseText)
                        const errorMsg = error.message || error.code || 'Upload failed'
                        reject(new Error(errorMsg))
                    } catch (e) {
                        reject(new Error(`Upload failed with status ${xhr.status}`))
                    }
                }
            }

            xhr.onerror = () => {
                setUploadingIcon(false)
                setIconProgress(0)
                reject(new Error('Network error'))
            }

            const formData = new FormData()
            formData.append('file', file)
            xhr.send(formData)
        })
    }

    const handleLogoUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
        const file = e.target.files?.[0]
        if (!file) return

        // Validate file type
        if (!file.type.startsWith('image/')) {
            toast.error('Please select an image file')
            return
        }

        // Validate file size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            toast.error('File size must be less than 5MB')
            return
        }

        try {
            await uploadLogo(file)
            toast.success('Logo uploaded successfully.')
        } catch (err: any) {
            console.error('Logo upload failed:', err)
            toast.error(err.message || 'Failed to upload logo')
        } finally {
            if (logoInputRef.current) logoInputRef.current.value = ''
        }
    }

    const handleIconUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
        const file = e.target.files?.[0]
        if (!file) return

        // Validate file type
        if (!file.type.startsWith('image/')) {
            toast.error('Please select an image file')
            return
        }

        // Validate file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            toast.error('File size must be less than 2MB')
            return
        }

        try {
            await uploadIcon(file)
            toast.success('Site icon uploaded successfully.')
        } catch (err: any) {
            console.error('Icon upload failed:', err)
            toast.error(err.message || 'Failed to upload icon')
        } finally {
            if (iconInputRef.current) iconInputRef.current.value = ''
        }
    }

    const removeLogo = async () => {
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/settings/logo', {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })

            if (!response.ok) throw new Error('Failed to remove logo')
            
            setSettings(prev => ({ ...prev, logo: null }))
            toast.success('Logo removed successfully.')
        } catch (err) {
            console.error('Failed to remove logo:', err)
            toast.error('Failed to remove logo')
        }
    }

    const removeIcon = async () => {
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/settings/icon', {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })

            if (!response.ok) throw new Error('Failed to remove icon')
            
            setSettings(prev => ({ ...prev, icon: null }))
            toast.success('Site icon removed successfully.')
        } catch (err) {
            console.error('Failed to remove icon:', err)
            toast.error('Failed to remove icon')
        }
    }

    const handleLogoDrop = async (e: React.DragEvent) => {
        e.preventDefault()
        const file = e.dataTransfer?.files?.[0]
        if (!file) return

        if (!file.type.startsWith('image/')) {
            toast.error('Please drop an image file')
            return
        }

        if (file.size > 5 * 1024 * 1024) {
            toast.error('File size must be less than 5MB')
            return
        }

        try {
            await uploadLogo(file)
            toast.success('Logo uploaded successfully.')
        } catch (err: any) {
            console.error('Logo upload failed:', err)
            toast.error(err.message || 'Failed to upload logo')
        }
    }

    const handleIconDrop = async (e: React.DragEvent) => {
        e.preventDefault()
        const file = e.dataTransfer?.files?.[0]
        if (!file) return

        if (!file.type.startsWith('image/')) {
            toast.error('Please drop an image file')
            return
        }

        if (file.size > 2 * 1024 * 1024) {
            toast.error('File size must be less than 2MB')
            return
        }

        try {
            await uploadIcon(file)
            toast.success('Site icon uploaded successfully.')
        } catch (err: any) {
            console.error('Icon upload failed:', err)
            toast.error(err.message || 'Failed to upload icon')
        }
    }

    if (loading) {
        return (
            <div className="h-96 flex items-center justify-center">
                <Sparkles className="w-8 h-8 text-blue-500 animate-pulse" />
            </div>
        )
    }

    // Show permission error if user cannot manage branding
    const canManage = permissions?.can_manage_branding !== false

    return (
        <div className="max-w-4xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-2 duration-500">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Logo & Branding</h1>
                    <p className="text-slate-500 text-sm">Upload and manage your site logo and favicon</p>
                    {permissions?.is_multisite && (
                        <p className="text-xs text-slate-400 mt-1">
                            Site ID: {permissions.current_blog_id} • Role: {permissions.user_roles?.join(', ') || 'Unknown'}
                        </p>
                    )}
                </div>
            </div>

            {/* Permission Notice */}
            {!canManage && permissions?.error && (
                <div className="bg-amber-50 border-l-4 border-amber-500 p-6 rounded-xl shadow-sm">
                    <div className="flex items-start">
                        <div className="flex-shrink-0">
                            <AlertCircle className="h-6 w-6 text-amber-600" />
                        </div>
                        <div className="ml-4">
                            <h3 className="text-sm font-bold text-amber-900">Access Restricted</h3>
                            <p className="mt-2 text-sm text-amber-700">{permissions.error}</p>
                            <p className="mt-2 text-xs text-amber-600">
                                You can view branding assets but cannot modify them. Contact your site administrator for access.
                            </p>
                        </div>
                    </div>
                </div>
            )}

            <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <div className="p-6 border-b border-slate-200 bg-slate-50/50">
                    <h3 className="text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center">
                        <ImageIcon className="w-4 h-4 mr-2 text-blue-600" />
                        Branding Assets
                    </h3>
                </div>
                <div className="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    {/* Logo Section */}
                    <div className="space-y-4">
                        <label className="text-xs font-semibold text-slate-500 uppercase tracking-wider block">
                            Site Logo
                        </label>
                        <div
                            className={`aspect-video bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 ${canManage ? 'hover:border-blue-400 cursor-pointer' : 'opacity-60'} transition-all flex flex-col items-center justify-center p-4 relative group`}
                            onDrop={canManage ? handleLogoDrop : undefined}
                            onDragOver={canManage ? (e) => e.preventDefault() : undefined}
                        >
                            {uploadingLogo ? (
                                <div className="absolute inset-0 bg-white/90 backdrop-blur-sm rounded-xl flex flex-col items-center justify-center z-10">
                                    <Loader className="w-8 h-8 text-blue-600 animate-spin mb-3" />
                                    <p className="text-sm font-bold text-slate-700">Uploading...</p>
                                    <div className="w-48 h-2 bg-slate-200 rounded-full mt-3 overflow-hidden">
                                        <div
                                            className="h-full bg-blue-600 transition-all duration-300"
                                            style={{ width: `${logoProgress}%` }}
                                        />
                                    </div>
                                    <p className="text-xs text-slate-500 mt-2">{logoProgress}%</p>
                                </div>
                            ) : settings.logo?.url ? (
                                <>
                                    <img
                                        src={settings.logo.url}
                                        className="w-full h-full object-contain"
                                        alt="Logo"
                                    />
                                    {canManage && (
                                        <div className="absolute inset-0 bg-slate-900/70 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center gap-3 rounded-xl">
                                            <button
                                                onClick={() => logoInputRef.current?.click()}
                                                className="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-lg transition-all flex items-center gap-2"
                                            >
                                                <Upload className="w-4 h-4" />
                                                Replace
                                            </button>
                                            <button
                                                onClick={() => setRemoveTarget('logo')}
                                                className="px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-bold rounded-lg transition-all flex items-center gap-2"
                                            >
                                                <X className="w-4 h-4" />
                                                Remove
                                            </button>
                                        </div>
                                    )}
                                </>
                            ) : (
                                <div className="text-center space-y-3">
                                    <ImageIcon className="w-12 h-12 text-slate-300 mx-auto" />
                                    <div>
                                        <p className="text-sm text-slate-600 font-medium mb-1">
                                            {canManage ? 'Drag & drop or click to upload' : 'No logo set'}
                                        </p>
                                        {canManage && <p className="text-xs text-slate-400">PNG, JPG, SVG • Max 5MB</p>}
                                    </div>
                                    {canManage && (
                                        <button
                                            onClick={() => logoInputRef.current?.click()}
                                            className="mt-3 px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-lg transition-all inline-flex items-center gap-2"
                                        >
                                            <Upload className="w-4 h-4" />
                                            Choose File
                                        </button>
                                    )}
                                </div>
                            )}
                        </div>
                        {canManage && (
                            <input
                                ref={logoInputRef}
                                type="file"
                                accept="image/*"
                                onChange={handleLogoUpload}
                                className="hidden"
                            />
                        )}
                    </div>

                    {/* Icon Section */}
                    <div className="space-y-4">
                        <label className="text-xs font-semibold text-slate-500 uppercase tracking-wider block">
                            Site Icon (Favicon)
                        </label>
                        <div
                            className={`w-32 h-32 bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 ${canManage ? 'hover:border-blue-400 cursor-pointer' : 'opacity-60'} transition-all flex items-center justify-center relative group`}
                            onDrop={canManage ? handleIconDrop : undefined}
                            onDragOver={canManage ? (e) => e.preventDefault() : undefined}
                        >
                            {uploadingIcon ? (
                                <div className="absolute inset-0 bg-white/90 backdrop-blur-sm rounded-xl flex flex-col items-center justify-center z-10">
                                    <Loader className="w-6 h-6 text-blue-600 animate-spin mb-2" />
                                    <p className="text-xs font-bold text-slate-700">{iconProgress}%</p>
                                </div>
                            ) : settings.icon?.url ? (
                                <>
                                    <img
                                        src={settings.icon.url}
                                        className="w-full h-full object-contain p-2"
                                        alt="Icon"
                                    />
                                    {canManage && (
                                        <div className="absolute inset-0 bg-slate-900/70 opacity-0 group-hover:opacity-100 transition-all flex flex-col items-center justify-center gap-2 rounded-xl">
                                            <button
                                                onClick={() => iconInputRef.current?.click()}
                                                className="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded transition-all"
                                            >
                                                Replace
                                            </button>
                                            <button
                                                onClick={() => setRemoveTarget('icon')}
                                                className="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-xs font-bold rounded transition-all"
                                            >
                                                Remove
                                            </button>
                                        </div>
                                    )}
                                </>
                            ) : (
                                <div className="text-center p-2">
                                    <Sparkles className="w-8 h-8 text-slate-300 mx-auto mb-2" />
                                    {canManage && (
                                        <button
                                            onClick={() => iconInputRef.current?.click()}
                                            className="text-xs font-bold text-blue-600 hover:text-blue-500 transition-colors"
                                        >
                                            Upload
                                        </button>
                                    )}
                                </div>
                            )}
                        </div>
                        {canManage && (
                            <input
                                ref={iconInputRef}
                                type="file"
                                accept="image/*"
                                onChange={handleIconUpload}
                                className="hidden"
                            />
                        )}
                        <p className="text-[10px] text-slate-400 leading-relaxed uppercase tracking-tighter">
                            Square image, at least 512×512 pixels • Max 2MB
                        </p>
                    </div>
                </div>
            </div>

            <ConfirmDialog
                open={removeTarget !== null}
                title={removeTarget === 'logo' ? 'Remove Logo?' : 'Remove Site Icon?'}
                message={removeTarget === 'logo' ? 'This will remove your current site logo.' : 'This will remove your current site icon (favicon).'}
                confirmLabel="Remove"
                isDangerous
                onCancel={() => setRemoveTarget(null)}
                onConfirm={() => {
                    const target = removeTarget
                    setRemoveTarget(null)
                    if (target === 'logo') {
                        void removeLogo()
                    }
                    if (target === 'icon') {
                        void removeIcon()
                    }
                }}
            />
        </div>
    )
}

import { useEffect, useState } from 'react'
import { Shield, Mail, Trash2, Download, RefreshCw } from 'lucide-react'
import toast from 'react-hot-toast'

interface PrivacyStatus {
    privacy_policy_page: { id: number; title: string } | null
    export_requests: number
    erase_requests: number
}

export default function ToolsPrivacy() {
    const [status, setStatus] = useState<PrivacyStatus | null>(null)
    const [loading, setLoading] = useState(true)
    const [email, setEmail] = useState('')
    const [processing, setProcessing] = useState<'export' | 'erase' | 'flush' | null>(null)

    const fetchStatus = async () => {
        setLoading(true)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/tools/privacy`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
            })
            const data = await response.json()
            if (!response.ok) {
                throw new Error(data?.message || 'Failed to load tools status')
            }
            setStatus(data)
        } catch (error: any) {
            toast.error(error?.message || 'Failed to load tools status')
            setStatus(null)
        } finally {
            setLoading(false)
        }
    }

    useEffect(() => {
        void fetchStatus()
    }, [])

    const createRequest = async (type: 'export' | 'erase') => {
        if (!email.trim()) {
            toast.error('Email is required.')
            return
        }

        setProcessing(type)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/tools/privacy/${type}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify({ email: email.trim() }),
            })
            const data = await response.json()
            if (!response.ok) {
                throw new Error(data?.message || 'Request failed')
            }
            toast.success(type === 'export' ? 'Export request created.' : 'Erase request created.')
            setEmail('')
            void fetchStatus()
        } catch (error: any) {
            toast.error(error?.message || 'Request failed')
        } finally {
            setProcessing(null)
        }
    }

    const flushRewrite = async () => {
        setProcessing('flush')
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/tools/flush-rewrite`, {
                method: 'POST',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
            })
            const data = await response.json()
            if (!response.ok) {
                throw new Error(data?.message || 'Flush failed')
            }
            toast.success('Rewrite rules flushed.')
        } catch (error: any) {
            toast.error(error?.message || 'Flush failed')
        } finally {
            setProcessing(null)
        }
    }

    return (
        <div className="space-y-6 animate-in fade-in duration-500">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">Tools & Privacy</h1>
                <p className="text-sm text-slate-500">Run maintenance actions and privacy requests.</p>
            </div>

            {loading ? (
                <div className="bg-white border border-slate-200 rounded-2xl p-10 text-center text-slate-500 text-sm">
                    <RefreshCw className="w-5 h-5 animate-spin mx-auto mb-2" />
                    Loading tools status...
                </div>
            ) : (
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div className="bg-white border border-slate-200 rounded-2xl p-5">
                        <p className="text-xs uppercase tracking-wider font-bold text-slate-500">Privacy policy</p>
                        <p className="text-lg font-bold text-slate-900 mt-1">{status?.privacy_policy_page?.title || 'Not configured'}</p>
                    </div>
                    <div className="bg-white border border-slate-200 rounded-2xl p-5">
                        <p className="text-xs uppercase tracking-wider font-bold text-slate-500">Export requests</p>
                        <p className="text-2xl font-black text-slate-900 mt-1">{status?.export_requests ?? 0}</p>
                    </div>
                    <div className="bg-white border border-slate-200 rounded-2xl p-5">
                        <p className="text-xs uppercase tracking-wider font-bold text-slate-500">Erase requests</p>
                        <p className="text-2xl font-black text-slate-900 mt-1">{status?.erase_requests ?? 0}</p>
                    </div>
                </div>
            )}

            <div className="bg-white border border-slate-200 rounded-2xl p-5 space-y-4">
                <div className="flex items-center gap-2">
                    <Shield className="w-4 h-4 text-blue-600" />
                    <h2 className="text-lg font-bold text-slate-900">Create privacy request</h2>
                </div>

                <div className="flex flex-col sm:flex-row gap-3">
                    <div className="relative flex-1">
                        <Mail className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                            type="email"
                            value={email}
                            onChange={(event) => setEmail(event.target.value)}
                            placeholder="user@example.com"
                            className="w-full border border-slate-200 rounded-lg pl-10 pr-3 py-2 text-sm"
                        />
                    </div>
                    <button
                        onClick={() => void createRequest('export')}
                        disabled={processing !== null}
                        className="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold disabled:opacity-50"
                    >
                        <Download className="w-4 h-4 mr-1" />
                        Request Export
                    </button>
                    <button
                        onClick={() => void createRequest('erase')}
                        disabled={processing !== null}
                        className="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white text-sm font-bold disabled:opacity-50"
                    >
                        <Trash2 className="w-4 h-4 mr-1" />
                        Request Erase
                    </button>
                </div>
            </div>

            <div className="bg-white border border-slate-200 rounded-2xl p-5">
                <h2 className="text-lg font-bold text-slate-900 mb-3">Maintenance</h2>
                <button
                    onClick={() => void flushRewrite()}
                    disabled={processing !== null}
                    className="inline-flex items-center px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold disabled:opacity-50"
                >
                    <RefreshCw className={`w-4 h-4 mr-1 ${processing === 'flush' ? 'animate-spin' : ''}`} />
                    Flush Rewrite Rules
                </button>
            </div>
        </div>
    )
}

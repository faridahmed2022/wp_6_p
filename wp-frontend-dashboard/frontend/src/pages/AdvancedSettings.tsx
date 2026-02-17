import { useEffect, useState } from 'react'
import { Globe, BookOpen, MessageSquare, Link, Save, RefreshCw } from 'lucide-react'

interface SiteSettings {
    general: {
        site_title: string
        tagline: string
        timezone: string
        date_format: string
        time_format: string
    }
    reading: {
        show_on_front: string
        page_on_front: number
        page_for_posts: number
        posts_per_page: number
    }
    discussion: {
        default_comment_status: string
        comment_moderation: string
        comment_registration: string
        thread_comments: string
        thread_comments_depth: number
        page_comments: string
        comments_per_page: number
    }
    permalinks: {
        permalink_structure: string
    }
}

export default function AdvancedSettings() {
    const [settings, setSettings] = useState<SiteSettings | null>(null)
    const [loading, setLoading] = useState(true)
    const [saving, setSaving] = useState(false)
    const [activeTab, setActiveTab] = useState<'general' | 'reading' | 'discussion' | 'permalinks'>('general')
    const [message, setMessage] = useState<{ type: 'success' | 'error', text: string } | null>(null)

    useEffect(() => {
        fetchSettings()
    }, [])

    const fetchSettings = async () => {
        setLoading(true)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/site-settings`, {
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
            })
            const data = await response.json()
            setSettings(data)
        } catch (error) {
            console.error('Error fetching settings:', error)
        } finally {
            setLoading(false)
        }
    }

    const updateSetting = (section: keyof SiteSettings, key: string, value: any) => {
        if (!settings) return
        setSettings({
            ...settings,
            [section]: {
                ...settings[section],
                [key]: value
            }
        })
    }

    const saveSettings = async () => {
        if (!settings) return
        setSaving(true)
        setMessage(null)
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/site-settings`, {
                method: 'PUT',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(settings)
            })
            
            if (response.ok) {
                setMessage({ type: 'success', text: 'Settings saved successfully!' })
                setTimeout(() => setMessage(null), 3000)
            } else {
                throw new Error('Failed to save settings')
            }
        } catch (error) {
            setMessage({ type: 'error', text: 'Failed to save settings' })
        } finally {
            setSaving(false)
        }
    }

    if (loading || !settings) {
        return (
            <div className="text-center py-12">
                <RefreshCw className="w-8 h-8 animate-spin mx-auto text-blue-600 mb-2" />
                <p className="text-slate-500">Loading settings...</p>
            </div>
        )
    }

    return (
        <div className="space-y-6">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Advanced Settings</h1>
                    <p className="text-slate-500 text-sm">Configure your site settings</p>
                </div>
                <button
                    onClick={saveSettings}
                    disabled={saving}
                    className="flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50"
                >
                    {saving ? <RefreshCw className="w-4 h-4 animate-spin" /> : <Save className="w-4 h-4" />}
                    {saving ? 'Saving...' : 'Save Changes'}
                </button>
            </div>

            {message && (
                <div className={`p-4 rounded-lg ${
                    message.type === 'success' ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800'
                }`}>
                    {message.text}
                </div>
            )}

            {/* Tabs */}
            <div className="flex gap-2 border-b border-slate-200 overflow-x-auto">
                <button
                    onClick={() => setActiveTab('general')}
                    className={`px-6 py-3 font-bold text-sm transition-all whitespace-nowrap ${
                        activeTab === 'general'
                            ? 'text-blue-600 border-b-2 border-blue-600'
                            : 'text-slate-600 hover:text-slate-900'
                    }`}
                >
                    <Globe className="w-4 h-4 inline mr-2" />
                    General
                </button>
                <button
                    onClick={() => setActiveTab('reading')}
                    className={`px-6 py-3 font-bold text-sm transition-all whitespace-nowrap ${
                        activeTab === 'reading'
                            ? 'text-blue-600 border-b-2 border-blue-600'
                            : 'text-slate-600 hover:text-slate-900'
                    }`}
                >
                    <BookOpen className="w-4 h-4 inline mr-2" />
                    Reading
                </button>
                <button
                    onClick={() => setActiveTab('discussion')}
                    className={`px-6 py-3 font-bold text-sm transition-all whitespace-nowrap ${
                        activeTab === 'discussion'
                            ? 'text-blue-600 border-b-2 border-blue-600'
                            : 'text-slate-600 hover:text-slate-900'
                    }`}
                >
                    <MessageSquare className="w-4 h-4 inline mr-2" />
                    Discussion
                </button>
                <button
                    onClick={() => setActiveTab('permalinks')}
                    className={`px-6 py-3 font-bold text-sm transition-all whitespace-nowrap ${
                        activeTab === 'permalinks'
                            ? 'text-blue-600 border-b-2 border-blue-600'
                            : 'text-slate-600 hover:text-slate-900'
                    }`}
                >
                    <Link className="w-4 h-4 inline mr-2" />
                    Permalinks
                </button>
            </div>

            {/* General Settings */}
            {activeTab === 'general' && (
                <div className="bg-white border border-slate-200 rounded-xl p-6 space-y-6">
                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-2">
                            Site Title
                        </label>
                        <input
                            type="text"
                            value={settings.general.site_title}
                            onChange={(e) => updateSetting('general', 'site_title', e.target.value)}
                            className="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-2">
                            Tagline
                        </label>
                        <input
                            type="text"
                            value={settings.general.tagline}
                            onChange={(e) => updateSetting('general', 'tagline', e.target.value)}
                            className="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <p className="text-xs text-slate-500 mt-1">In a few words, explain what this site is about.</p>
                    </div>

                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-2">
                            Timezone
                        </label>
                        <input
                            type="text"
                            value={settings.general.timezone}
                            onChange={(e) => updateSetting('general', 'timezone', e.target.value)}
                            className="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-2">
                            Date Format
                        </label>
                        <input
                            type="text"
                            value={settings.general.date_format}
                            onChange={(e) => updateSetting('general', 'date_format', e.target.value)}
                            className="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                    </div>

                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-2">
                            Time Format
                        </label>
                        <input
                            type="text"
                            value={settings.general.time_format}
                            onChange={(e) => updateSetting('general', 'time_format', e.target.value)}
                            className="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                    </div>
                </div>
            )}

            {/* Reading Settings */}
            {activeTab === 'reading' && (
                <div className="bg-white border border-slate-200 rounded-xl p-6 space-y-6">
                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-2">
                            Your homepage displays
                        </label>
                        <div className="space-y-2">
                            <label className="flex items-center gap-2">
                                <input
                                    type="radio"
                                    checked={settings.reading.show_on_front === 'posts'}
                                    onChange={() => updateSetting('reading', 'show_on_front', 'posts')}
                                    className="text-blue-600"
                                />
                                <span className="text-sm text-slate-700">Your latest posts</span>
                            </label>
                            <label className="flex items-center gap-2">
                                <input
                                    type="radio"
                                    checked={settings.reading.show_on_front === 'page'}
                                    onChange={() => updateSetting('reading', 'show_on_front', 'page')}
                                    className="text-blue-600"
                                />
                                <span className="text-sm text-slate-700">A static page</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-2">
                            Blog pages show at most
                        </label>
                        <input
                            type="number"
                            value={settings.reading.posts_per_page}
                            onChange={(e) => updateSetting('reading', 'posts_per_page', parseInt(e.target.value))}
                            className="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <p className="text-xs text-slate-500 mt-1">Number of posts per page</p>
                    </div>
                </div>
            )}

            {/* Discussion Settings */}
            {activeTab === 'discussion' && (
                <div className="bg-white border border-slate-200 rounded-xl p-6 space-y-6">
                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-3">
                            Default article settings
                        </label>
                        <label className="flex items-center gap-2">
                            <input
                                type="checkbox"
                                checked={settings.discussion.default_comment_status === 'open'}
                                onChange={(e) => updateSetting('discussion', 'default_comment_status', e.target.checked ? 'open' : 'closed')}
                                className="text-blue-600 rounded"
                            />
                            <span className="text-sm text-slate-700">Allow people to submit comments on new posts</span>
                        </label>
                    </div>

                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-3">
                            Other comment settings
                        </label>
                        <div className="space-y-2">
                            <label className="flex items-center gap-2">
                                <input
                                    type="checkbox"
                                    checked={settings.discussion.comment_moderation === '1'}
                                    onChange={(e) => updateSetting('discussion', 'comment_moderation', e.target.checked ? '1' : '0')}
                                    className="text-blue-600 rounded"
                                />
                                <span className="text-sm text-slate-700">Comments must be manually approved</span>
                            </label>
                            <label className="flex items-center gap-2">
                                <input
                                    type="checkbox"
                                    checked={settings.discussion.comment_registration === '1'}
                                    onChange={(e) => updateSetting('discussion', 'comment_registration', e.target.checked ? '1' : '0')}
                                    className="text-blue-600 rounded"
                                />
                                <span className="text-sm text-slate-700">Users must be registered and logged in to comment</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label className="flex items-center gap-2 mb-3">
                            <input
                                type="checkbox"
                                checked={settings.discussion.thread_comments === '1'}
                                onChange={(e) => updateSetting('discussion', 'thread_comments', e.target.checked ? '1' : '0')}
                                className="text-blue-600 rounded"
                            />
                            <span className="text-sm font-bold text-slate-900">Enable threaded (nested) comments</span>
                        </label>
                        {settings.discussion.thread_comments === '1' && (
                            <input
                                type="number"
                                value={settings.discussion.thread_comments_depth}
                                onChange={(e) => updateSetting('discussion', 'thread_comments_depth', parseInt(e.target.value))}
                                className="w-32 px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                min="2"
                                max="10"
                            />
                        )}
                    </div>

                    <div>
                        <label className="flex items-center gap-2 mb-3">
                            <input
                                type="checkbox"
                                checked={settings.discussion.page_comments === '1'}
                                onChange={(e) => updateSetting('discussion', 'page_comments', e.target.checked ? '1' : '0')}
                                className="text-blue-600 rounded"
                            />
                            <span className="text-sm font-bold text-slate-900">Break comments into pages</span>
                        </label>
                        {settings.discussion.page_comments === '1' && (
                            <input
                                type="number"
                                value={settings.discussion.comments_per_page}
                                onChange={(e) => updateSetting('discussion', 'comments_per_page', parseInt(e.target.value))}
                                className="w-32 px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            />
                        )}
                    </div>
                </div>
            )}

            {/* Permalinks Settings */}
            {activeTab === 'permalinks' && (
                <div className="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
                    <div>
                        <label className="block text-sm font-bold text-slate-900 mb-3">
                            Permalink Structure
                        </label>
                        <div className="space-y-2">
                            <label className="flex items-center gap-2">
                                <input
                                    type="radio"
                                    checked={settings.permalinks.permalink_structure === ''}
                                    onChange={() => updateSetting('permalinks', 'permalink_structure', '')}
                                    className="text-blue-600"
                                />
                                <span className="text-sm text-slate-700">Plain: <code className="text-xs bg-slate-100 px-2 py-1 rounded">?p=123</code></span>
                            </label>
                            <label className="flex items-center gap-2">
                                <input
                                    type="radio"
                                    checked={settings.permalinks.permalink_structure === '/%year%/%monthnum%/%day%/%postname%/'}
                                    onChange={() => updateSetting('permalinks', 'permalink_structure', '/%year%/%monthnum%/%day%/%postname%/')}
                                    className="text-blue-600"
                                />
                                <span className="text-sm text-slate-700">Day and name: <code className="text-xs bg-slate-100 px-2 py-1 rounded">/2024/01/15/sample-post/</code></span>
                            </label>
                            <label className="flex items-center gap-2">
                                <input
                                    type="radio"
                                    checked={settings.permalinks.permalink_structure === '/%year%/%monthnum%/%postname%/'}
                                    onChange={() => updateSetting('permalinks', 'permalink_structure', '/%year%/%monthnum%/%postname%/')}
                                    className="text-blue-600"
                                />
                                <span className="text-sm text-slate-700">Month and name: <code className="text-xs bg-slate-100 px-2 py-1 rounded">/2024/01/sample-post/</code></span>
                            </label>
                            <label className="flex items-center gap-2">
                                <input
                                    type="radio"
                                    checked={settings.permalinks.permalink_structure === '/%postname%/'}
                                    onChange={() => updateSetting('permalinks', 'permalink_structure', '/%postname%/')}
                                    className="text-blue-600"
                                />
                                <span className="text-sm text-slate-700">Post name: <code className="text-xs bg-slate-100 px-2 py-1 rounded">/sample-post/</code></span>
                            </label>
                        </div>
                    </div>
                </div>
            )}
        </div>
    )
}

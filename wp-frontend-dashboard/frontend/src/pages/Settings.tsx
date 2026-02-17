import { useEffect, useMemo, useRef, useState, type ChangeEvent } from 'react'
import { Save, Globe, Image as ImageIcon, Sparkles } from 'lucide-react'
import { useLocation, useParams } from 'react-router-dom'

interface MediaAsset {
    id?: number
    url: string
}

interface OptionItem {
    value: string | number
    label: string
}

interface GeneralSettings {
    site_title: string
    tagline: string
    wordpress_address: string
    site_address: string
    admin_email: string
    users_can_register: number
    default_role: string
    site_language: string
    timezone: string
    date_format: string
    time_format: string
    start_of_week: number
    timezone_options: string[]
    date_format_options: string[]
    time_format_options: string[]
    week_starts_options: OptionItem[]
    role_options: OptionItem[]
    language_options: OptionItem[]
}

interface BrandingSettings {
    logo: MediaAsset | null
    icon: MediaAsset | null
}

interface WritingSettings {
    default_category: number
    default_post_format: string
    use_smilies: number
    use_balanceTags: number
    mailserver_url: string
    mailserver_login: string
    mailserver_pass: string
    mailserver_port: number
    default_email_category: number
    ping_sites: string
    category_options: OptionItem[]
    post_format_options: OptionItem[]
}

interface ReadingSettings {
    show_on_front: string
    page_on_front: number
    page_for_posts: number
    posts_per_page: number
    posts_per_rss: number
    rss_use_excerpt: number
    blog_public: number
}

interface MediaSettings {
    thumbnail_size_w: number
    thumbnail_size_h: number
    thumbnail_crop: number
    medium_size_w: number
    medium_size_h: number
    large_size_w: number
    large_size_h: number
    uploads_use_yearmonth_folders: number
}

interface DiscussionSettings {
    default_comment_status: string
    default_ping_status: string
    comment_registration: number
    close_comments_for_old_posts: number
    close_comments_days_old: number
    thread_comments: number
    thread_comments_depth: number
    page_comments: number
    comments_per_page: number
    comment_moderation: number
    comment_previously_approved: number
}

interface PermalinkSettings {
    permalink_structure: string
    category_base: string
    tag_base: string
}

const defaultGeneralSettings: GeneralSettings = {
    site_title: '',
    tagline: '',
    wordpress_address: '',
    site_address: '',
    admin_email: '',
    users_can_register: 0,
    default_role: 'subscriber',
    site_language: 'en_US',
    timezone: '0',
    date_format: 'F j, Y',
    time_format: 'g:i a',
    start_of_week: 0,
    timezone_options: [],
    date_format_options: ['F j, Y', 'Y-m-d', 'm/d/Y', 'd/m/Y'],
    time_format_options: ['g:i a', 'g:i A', 'H:i'],
    week_starts_options: [
        { value: 0, label: 'Sunday' },
        { value: 1, label: 'Monday' },
        { value: 2, label: 'Tuesday' },
        { value: 3, label: 'Wednesday' },
        { value: 4, label: 'Thursday' },
        { value: 5, label: 'Friday' },
        { value: 6, label: 'Saturday' },
    ],
    role_options: [],
    language_options: [],
}

const defaultWritingSettings: WritingSettings = {
    default_category: 1,
    default_post_format: '0',
    use_smilies: 1,
    use_balanceTags: 0,
    mailserver_url: 'mail.example.com',
    mailserver_login: '',
    mailserver_pass: '',
    mailserver_port: 110,
    default_email_category: 1,
    ping_sites: '',
    category_options: [],
    post_format_options: [
        { value: '0', label: 'Standard' },
    ],
}

const defaultReadingSettings: ReadingSettings = {
    show_on_front: 'posts',
    page_on_front: 0,
    page_for_posts: 0,
    posts_per_page: 10,
    posts_per_rss: 10,
    rss_use_excerpt: 0,
    blog_public: 1,
}

const defaultMediaSettings: MediaSettings = {
    thumbnail_size_w: 150,
    thumbnail_size_h: 150,
    thumbnail_crop: 1,
    medium_size_w: 300,
    medium_size_h: 300,
    large_size_w: 1024,
    large_size_h: 1024,
    uploads_use_yearmonth_folders: 1,
}

const defaultDiscussionSettings: DiscussionSettings = {
    default_comment_status: 'open',
    default_ping_status: 'open',
    comment_registration: 0,
    close_comments_for_old_posts: 0,
    close_comments_days_old: 14,
    thread_comments: 1,
    thread_comments_depth: 5,
    page_comments: 1,
    comments_per_page: 50,
    comment_moderation: 0,
    comment_previously_approved: 1,
}

const defaultPermalinkSettings: PermalinkSettings = {
    permalink_structure: '',
    category_base: '',
    tag_base: '',
}

export default function Settings() {
    const { section } = useParams()
    const location = useLocation()
    const [general, setGeneral] = useState<GeneralSettings>(defaultGeneralSettings)
    const [writing, setWriting] = useState<WritingSettings>(defaultWritingSettings)
    const [reading, setReading] = useState<ReadingSettings>(defaultReadingSettings)
    const [media, setMedia] = useState<MediaSettings>(defaultMediaSettings)
    const [discussion, setDiscussion] = useState<DiscussionSettings>(defaultDiscussionSettings)
    const [permalinks, setPermalinks] = useState<PermalinkSettings>(defaultPermalinkSettings)
    const [branding, setBranding] = useState<BrandingSettings>({ logo: null, icon: null })
    const [loading, setLoading] = useState(true)
    const [saving, setSaving] = useState(false)
    const [uploading, setUploading] = useState<'logo' | 'icon' | null>(null)
    const [message, setMessage] = useState<{ type: 'success' | 'error'; text: string } | null>(null)
    const logoInputRef = useRef<HTMLInputElement | null>(null)
    const iconInputRef = useRef<HTMLInputElement | null>(null)

    const currentSection = useMemo(() => {
        if (section) return section
        if (location.pathname.endsWith('/options-writing-php')) return 'writing'
        if (location.pathname.endsWith('/options-reading-php')) return 'reading'
        if (location.pathname.endsWith('/options-media-php')) return 'media'
        if (location.pathname.endsWith('/options-discussion-php')) return 'discussion'
        if (location.pathname.endsWith('/options-permalink-php')) return 'permalinks'
        return 'general'
    }, [section, location.pathname])

    const isGeneralSection = currentSection === 'general'
    const isWritingSection = currentSection === 'writing'
    const isReadingSection = currentSection === 'reading'
    const isMediaSection = currentSection === 'media'
    const isDiscussionSection = currentSection === 'discussion'
    const isPermalinksSection = currentSection === 'permalinks'
    const isKnownSection = isGeneralSection || isWritingSection || isReadingSection || isMediaSection || isDiscussionSection || isPermalinksSection

    useEffect(() => {
        fetchSettings()
    }, [])

    const fetchSettings = async () => {
        setLoading(true)
        setMessage(null)

        try {
            const [generalResponse, brandingResponse] = await Promise.all([
                fetch(`${(window as any).WPFD.api}wpfd/v1/site-settings`, {
                    headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
                }),
                fetch(`${(window as any).WPFD.api}wpfd/v1/settings`, {
                    headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
                }),
            ])

            const generalData = await generalResponse.json()
            const brandingData = await brandingResponse.json()

            if (!generalResponse.ok) {
                throw new Error(generalData?.message || 'Failed to load general settings')
            }

            if (!brandingResponse.ok) {
                throw new Error(brandingData?.message || 'Failed to load branding settings')
            }

            setGeneral({
                ...defaultGeneralSettings,
                ...(generalData.general || {}),
                users_can_register: Number(generalData.general?.users_can_register || 0),
                start_of_week: Number(generalData.general?.start_of_week || 0),
                timezone: String(generalData.general?.timezone ?? '0'),
                timezone_options: Array.isArray(generalData.general?.timezone_options) ? generalData.general.timezone_options : defaultGeneralSettings.timezone_options,
                date_format_options: Array.isArray(generalData.general?.date_format_options) ? generalData.general.date_format_options : defaultGeneralSettings.date_format_options,
                time_format_options: Array.isArray(generalData.general?.time_format_options) ? generalData.general.time_format_options : defaultGeneralSettings.time_format_options,
                week_starts_options: Array.isArray(generalData.general?.week_starts_options) ? generalData.general.week_starts_options : defaultGeneralSettings.week_starts_options,
                role_options: Array.isArray(generalData.general?.role_options) ? generalData.general.role_options : defaultGeneralSettings.role_options,
                language_options: Array.isArray(generalData.general?.language_options) ? generalData.general.language_options : defaultGeneralSettings.language_options,
            })

            setWriting({
                ...defaultWritingSettings,
                ...(generalData.writing || {}),
                default_category: Number(generalData.writing?.default_category || defaultWritingSettings.default_category),
                default_email_category: Number(generalData.writing?.default_email_category || defaultWritingSettings.default_email_category),
                use_smilies: Number(generalData.writing?.use_smilies || 0),
                use_balanceTags: Number(generalData.writing?.use_balanceTags || 0),
                mailserver_port: Number(generalData.writing?.mailserver_port || defaultWritingSettings.mailserver_port),
                category_options: Array.isArray(generalData.writing?.category_options) ? generalData.writing.category_options : defaultWritingSettings.category_options,
                post_format_options: Array.isArray(generalData.writing?.post_format_options) ? generalData.writing.post_format_options : defaultWritingSettings.post_format_options,
            })

            setReading({
                ...defaultReadingSettings,
                ...(generalData.reading || {}),
                page_on_front: Number(generalData.reading?.page_on_front || 0),
                page_for_posts: Number(generalData.reading?.page_for_posts || 0),
                posts_per_page: Number(generalData.reading?.posts_per_page || defaultReadingSettings.posts_per_page),
                posts_per_rss: Number(generalData.reading?.posts_per_rss || defaultReadingSettings.posts_per_rss),
                rss_use_excerpt: Number(generalData.reading?.rss_use_excerpt || 0),
                blog_public: Number(generalData.reading?.blog_public ?? 1),
            })

            setMedia({
                ...defaultMediaSettings,
                ...(generalData.media || {}),
                thumbnail_size_w: Number(generalData.media?.thumbnail_size_w || defaultMediaSettings.thumbnail_size_w),
                thumbnail_size_h: Number(generalData.media?.thumbnail_size_h || defaultMediaSettings.thumbnail_size_h),
                thumbnail_crop: Number(generalData.media?.thumbnail_crop || 0),
                medium_size_w: Number(generalData.media?.medium_size_w || defaultMediaSettings.medium_size_w),
                medium_size_h: Number(generalData.media?.medium_size_h || defaultMediaSettings.medium_size_h),
                large_size_w: Number(generalData.media?.large_size_w || defaultMediaSettings.large_size_w),
                large_size_h: Number(generalData.media?.large_size_h || defaultMediaSettings.large_size_h),
                uploads_use_yearmonth_folders: Number(generalData.media?.uploads_use_yearmonth_folders ?? 1),
            })

            setDiscussion({
                ...defaultDiscussionSettings,
                ...(generalData.discussion || {}),
                comment_registration: Number(generalData.discussion?.comment_registration || 0),
                close_comments_for_old_posts: Number(generalData.discussion?.close_comments_for_old_posts || 0),
                close_comments_days_old: Number(generalData.discussion?.close_comments_days_old || defaultDiscussionSettings.close_comments_days_old),
                thread_comments: Number(generalData.discussion?.thread_comments || 0),
                thread_comments_depth: Number(generalData.discussion?.thread_comments_depth || defaultDiscussionSettings.thread_comments_depth),
                page_comments: Number(generalData.discussion?.page_comments || 0),
                comments_per_page: Number(generalData.discussion?.comments_per_page || defaultDiscussionSettings.comments_per_page),
                comment_moderation: Number(generalData.discussion?.comment_moderation || 0),
                comment_previously_approved: Number(generalData.discussion?.comment_previously_approved || 0),
            })

            setPermalinks({
                ...defaultPermalinkSettings,
                ...(generalData.permalinks || {}),
            })

            setBranding({
                logo: brandingData.logo?.url ? { id: brandingData.logo.id, url: brandingData.logo.url } : null,
                icon: brandingData.icon?.url ? { id: brandingData.icon.id, url: brandingData.icon.url } : null,
            })
        } catch (error) {
            console.error('Error fetching settings:', error)
            setMessage({ type: 'error', text: 'Failed to load settings.' })
        } finally {
            setLoading(false)
        }
    }

    const handleSaveSettings = async () => {
        setSaving(true)
        setMessage(null)

        try {
            const payload = isWritingSection
                ? {
                    writing: {
                        default_category: writing.default_category,
                        default_post_format: writing.default_post_format,
                        use_smilies: writing.use_smilies,
                        use_balanceTags: writing.use_balanceTags,
                        mailserver_url: writing.mailserver_url,
                        mailserver_login: writing.mailserver_login,
                        mailserver_pass: writing.mailserver_pass,
                        mailserver_port: writing.mailserver_port,
                        default_email_category: writing.default_email_category,
                        ping_sites: writing.ping_sites,
                    },
                }
                : isReadingSection
                    ? {
                        reading: {
                            show_on_front: reading.show_on_front,
                            page_on_front: reading.page_on_front,
                            page_for_posts: reading.page_for_posts,
                            posts_per_page: reading.posts_per_page,
                            posts_per_rss: reading.posts_per_rss,
                            rss_use_excerpt: reading.rss_use_excerpt,
                            blog_public: reading.blog_public,
                        },
                    }
                    : isMediaSection
                        ? {
                            media: {
                                thumbnail_size_w: media.thumbnail_size_w,
                                thumbnail_size_h: media.thumbnail_size_h,
                                thumbnail_crop: media.thumbnail_crop,
                                medium_size_w: media.medium_size_w,
                                medium_size_h: media.medium_size_h,
                                large_size_w: media.large_size_w,
                                large_size_h: media.large_size_h,
                                uploads_use_yearmonth_folders: media.uploads_use_yearmonth_folders,
                            },
                        }
                        : isDiscussionSection
                            ? {
                                discussion: {
                                    default_comment_status: discussion.default_comment_status,
                                    default_ping_status: discussion.default_ping_status,
                                    comment_registration: discussion.comment_registration,
                                    close_comments_for_old_posts: discussion.close_comments_for_old_posts,
                                    close_comments_days_old: discussion.close_comments_days_old,
                                    thread_comments: discussion.thread_comments,
                                    thread_comments_depth: discussion.thread_comments_depth,
                                    page_comments: discussion.page_comments,
                                    comments_per_page: discussion.comments_per_page,
                                    comment_moderation: discussion.comment_moderation,
                                    comment_previously_approved: discussion.comment_previously_approved,
                                },
                            }
                            : isPermalinksSection
                                ? {
                                    permalinks: {
                                        permalink_structure: permalinks.permalink_structure,
                                        category_base: permalinks.category_base,
                                        tag_base: permalinks.tag_base,
                                    },
                                }
                                : {
                                    general: {
                                        site_title: general.site_title,
                                        tagline: general.tagline,
                                        wordpress_address: general.wordpress_address,
                                        site_address: general.site_address,
                                        admin_email: general.admin_email,
                                        users_can_register: general.users_can_register,
                                        default_role: general.default_role,
                                        site_language: general.site_language,
                                        timezone: general.timezone,
                                        date_format: general.date_format,
                                        time_format: general.time_format,
                                        start_of_week: general.start_of_week,
                                    },
                                }

            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/site-settings`, {
                method: 'PUT',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(payload),
            })

            if (!response.ok) {
                const result = await response.json()
                throw new Error(result?.message || 'Failed to save settings')
            }

            setMessage({
                type: 'success',
                text: isWritingSection
                    ? 'Writing settings saved successfully.'
                    : isReadingSection
                        ? 'Reading settings saved successfully.'
                        : isMediaSection
                            ? 'Media settings saved successfully.'
                            : isDiscussionSection
                                ? 'Discussion settings saved successfully.'
                                : isPermalinksSection
                                    ? 'Permalink settings saved successfully.'
                                    : 'General settings saved successfully.',
            })
        } catch (error) {
            console.error('Error saving settings:', error)
            setMessage({
                type: 'error',
                text: isWritingSection
                    ? 'Failed to save writing settings.'
                    : isReadingSection
                        ? 'Failed to save reading settings.'
                        : isMediaSection
                            ? 'Failed to save media settings.'
                            : isDiscussionSection
                                ? 'Failed to save discussion settings.'
                                : isPermalinksSection
                                    ? 'Failed to save permalink settings.'
                                    : 'Failed to save general settings.',
            })
        } finally {
            setSaving(false)
        }
    }

    const uploadBrandingAsset = async (type: 'logo' | 'icon', file: File) => {
        setUploading(type)
        setMessage(null)

        const formData = new FormData()
        formData.append('file', file)

        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/settings/${type}`, {
                method: 'POST',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: formData,
            })

            const result = await response.json()
            if (!response.ok) {
                throw new Error(result?.message || `Failed to upload ${type}`)
            }

            const asset: MediaAsset = { id: result.id, url: result.url }
            setBranding((previous) => ({
                ...previous,
                [type]: asset,
            }))
            setMessage({ type: 'success', text: `${type === 'logo' ? 'Logo' : 'Icon'} uploaded successfully.` })
        } catch (error) {
            console.error(`Error uploading ${type}:`, error)
            setMessage({ type: 'error', text: `Failed to upload ${type}.` })
        } finally {
            setUploading(null)
            if (type === 'logo' && logoInputRef.current) logoInputRef.current.value = ''
            if (type === 'icon' && iconInputRef.current) iconInputRef.current.value = ''
        }
    }

    const removeBrandingAsset = async (type: 'logo' | 'icon') => {
        setUploading(type)
        setMessage(null)

        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/settings/${type}`, {
                method: 'DELETE',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })

            if (!response.ok) {
                throw new Error(`Failed to remove ${type}`)
            }

            setBranding((previous) => ({
                ...previous,
                [type]: null,
            }))
            setMessage({ type: 'success', text: `${type === 'logo' ? 'Logo' : 'Icon'} removed successfully.` })
        } catch (error) {
            console.error(`Error removing ${type}:`, error)
            setMessage({ type: 'error', text: `Failed to remove ${type}.` })
        } finally {
            setUploading(null)
        }
    }

    const onLogoSelected = (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0]
        if (!file) return
        uploadBrandingAsset('logo', file)
    }

    const onIconSelected = (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0]
        if (!file) return
        uploadBrandingAsset('icon', file)
    }

    const dateFormatIsCustom = useMemo(
        () => !general.date_format_options.includes(general.date_format),
        [general.date_format, general.date_format_options]
    )

    const timeFormatIsCustom = useMemo(
        () => !general.time_format_options.includes(general.time_format),
        [general.time_format, general.time_format_options]
    )

    const pageTitle = isWritingSection
        ? 'Writing Settings'
        : isReadingSection
            ? 'Reading Settings'
            : isMediaSection
                ? 'Media Settings'
                : isDiscussionSection
                    ? 'Discussion Settings'
                    : isPermalinksSection
                        ? 'Permalink Settings'
                        : 'General Settings'

    const pageDescription = isWritingSection
        ? 'Configure writing defaults and Post via Email options like wp-admin Writing Settings.'
        : isReadingSection
            ? 'Control homepage, feed, and search engine visibility options.'
            : isMediaSection
                ? 'Configure image sizes and upload organization.'
                : isDiscussionSection
                    ? 'Configure comment and discussion defaults.'
                    : isPermalinksSection
                        ? 'Set URL structure, category base, and tag base.'
                        : 'Manage the same core options available in WordPress General Settings.'

    if (loading) {
        return (
            <div className="h-96 flex items-center justify-center">
                <Sparkles className="w-8 h-8 text-blue-500 animate-pulse" />
            </div>
        )
    }

    return (
        <div className="max-w-5xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-2 duration-500">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">{pageTitle}</h1>
                    <p className="text-slate-500 text-sm">{pageDescription}</p>
                </div>
                <button
                    onClick={handleSaveSettings}
                    disabled={saving}
                    className="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl shadow-lg shadow-blue-600/20 transition-all transform hover:-translate-y-0.5 disabled:opacity-50"
                >
                    <Save className="w-4 h-4 mr-2" />
                    {saving ? 'Saving...' : 'Save Changes'}
                </button>
            </div>

            {!isKnownSection && (
                <div className="p-4 rounded-xl border text-sm font-medium bg-amber-50 border-amber-200 text-amber-700">
                    This section is not implemented yet. Showing General Settings for now.
                </div>
            )}

            {message && (
                <div className={`p-4 rounded-xl border text-sm font-medium ${message.type === 'success'
                    ? 'bg-emerald-50 border-emerald-200 text-emerald-700'
                    : 'bg-red-50 border-red-200 text-red-700'
                    }`}>
                    {message.text}
                </div>
            )}

            {(isGeneralSection || !isKnownSection) && (
                <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <div className="p-6 border-b border-slate-200 bg-slate-50/50">
                    <h3 className="text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center">
                        <Globe className="w-4 h-4 mr-2 text-blue-600" />
                        WordPress General Options
                    </h3>
                </div>

                <div className="p-8 space-y-6">
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-2">Site Title</label>
                        <div className="md:col-span-2">
                            <input
                                type="text"
                                value={general.site_title}
                                onChange={(event) => setGeneral({ ...general, site_title: event.target.value })}
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-2">Tagline</label>
                        <div className="md:col-span-2">
                            <input
                                type="text"
                                value={general.tagline}
                                onChange={(event) => setGeneral({ ...general, tagline: event.target.value })}
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            />
                            <p className="text-xs text-slate-500 mt-2">In a few words, explain what this site is about.</p>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-2">WordPress Address (URL)</label>
                        <div className="md:col-span-2">
                            <input
                                type="url"
                                value={general.wordpress_address}
                                onChange={(event) => setGeneral({ ...general, wordpress_address: event.target.value })}
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-2">Site Address (URL)</label>
                        <div className="md:col-span-2">
                            <input
                                type="url"
                                value={general.site_address}
                                onChange={(event) => setGeneral({ ...general, site_address: event.target.value })}
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-2">Administration Email Address</label>
                        <div className="md:col-span-2">
                            <input
                                type="email"
                                value={general.admin_email}
                                onChange={(event) => setGeneral({ ...general, admin_email: event.target.value })}
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-1">Membership</label>
                        <div className="md:col-span-2 space-y-3">
                            <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input
                                    type="checkbox"
                                    checked={general.users_can_register === 1}
                                    onChange={(event) => setGeneral({ ...general, users_can_register: event.target.checked ? 1 : 0 })}
                                    className="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                />
                                Anyone can register
                            </label>

                            <div>
                                <label className="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">New User Default Role</label>
                                <select
                                    value={general.default_role}
                                    onChange={(event) => setGeneral({ ...general, default_role: event.target.value })}
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                >
                                    {general.role_options.map((role) => (
                                        <option key={String(role.value)} value={String(role.value)}>{role.label}</option>
                                    ))}
                                </select>
                            </div>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-2">Site Language</label>
                        <div className="md:col-span-2">
                            <select
                                value={general.site_language}
                                onChange={(event) => setGeneral({ ...general, site_language: event.target.value })}
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            >
                                {general.language_options.map((language) => (
                                    <option key={String(language.value)} value={String(language.value)}>{language.label}</option>
                                ))}
                            </select>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-2">Timezone</label>
                        <div className="md:col-span-2">
                            <select
                                value={general.timezone}
                                onChange={(event) => setGeneral({ ...general, timezone: event.target.value })}
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            >
                                <option value="0">UTC+0</option>
                                {general.timezone_options.map((timezone) => (
                                    <option key={timezone} value={timezone}>{timezone}</option>
                                ))}
                            </select>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-1">Date Format</label>
                        <div className="md:col-span-2 space-y-2">
                            {general.date_format_options.map((format) => (
                                <label key={format} className="flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="radio"
                                        name="date_format"
                                        checked={general.date_format === format}
                                        onChange={() => setGeneral({ ...general, date_format: format })}
                                        className="text-blue-600 focus:ring-blue-500"
                                    />
                                    {format}
                                </label>
                            ))}
                            <label className="flex items-center gap-2 text-sm text-slate-700">
                                <input
                                    type="radio"
                                    name="date_format"
                                    checked={dateFormatIsCustom}
                                    onChange={() => {
                                        if (!dateFormatIsCustom) {
                                            setGeneral({ ...general, date_format: '' })
                                        }
                                    }}
                                    className="text-blue-600 focus:ring-blue-500"
                                />
                                Custom
                            </label>
                            <input
                                type="text"
                                value={dateFormatIsCustom ? general.date_format : ''}
                                onChange={(event) => setGeneral({ ...general, date_format: event.target.value })}
                                placeholder="Custom date format"
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-1">Time Format</label>
                        <div className="md:col-span-2 space-y-2">
                            {general.time_format_options.map((format) => (
                                <label key={format} className="flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="radio"
                                        name="time_format"
                                        checked={general.time_format === format}
                                        onChange={() => setGeneral({ ...general, time_format: format })}
                                        className="text-blue-600 focus:ring-blue-500"
                                    />
                                    {format}
                                </label>
                            ))}
                            <label className="flex items-center gap-2 text-sm text-slate-700">
                                <input
                                    type="radio"
                                    name="time_format"
                                    checked={timeFormatIsCustom}
                                    onChange={() => {
                                        if (!timeFormatIsCustom) {
                                            setGeneral({ ...general, time_format: '' })
                                        }
                                    }}
                                    className="text-blue-600 focus:ring-blue-500"
                                />
                                Custom
                            </label>
                            <input
                                type="text"
                                value={timeFormatIsCustom ? general.time_format : ''}
                                onChange={(event) => setGeneral({ ...general, time_format: event.target.value })}
                                placeholder="Custom time format"
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                        <label className="text-sm font-semibold text-slate-700 md:pt-2">Week Starts On</label>
                        <div className="md:col-span-2">
                            <select
                                value={general.start_of_week}
                                onChange={(event) => setGeneral({ ...general, start_of_week: Number(event.target.value) })}
                                className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                            >
                                {general.week_starts_options.map((option) => (
                                    <option key={String(option.value)} value={Number(option.value)}>{option.label}</option>
                                ))}
                            </select>
                        </div>
                    </div>
                </div>
                </div>
            )}

            {isWritingSection && (
                <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                    <div className="p-6 border-b border-slate-200 bg-slate-50/50">
                        <h3 className="text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center">
                            <Globe className="w-4 h-4 mr-2 text-blue-600" />
                            WordPress Writing Options
                        </h3>
                    </div>

                    <div className="p-8 space-y-6">
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Default Post Category</label>
                            <div className="md:col-span-2">
                                <select
                                    value={writing.default_category}
                                    onChange={(event) => setWriting({ ...writing, default_category: Number(event.target.value) })}
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                >
                                    {writing.category_options.map((category) => (
                                        <option key={String(category.value)} value={Number(category.value)}>{category.label}</option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Default Post Format</label>
                            <div className="md:col-span-2">
                                <select
                                    value={writing.default_post_format}
                                    onChange={(event) => setWriting({ ...writing, default_post_format: event.target.value })}
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                >
                                    {writing.post_format_options.map((format) => (
                                        <option key={String(format.value)} value={String(format.value)}>{format.label}</option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Formatting</label>
                            <div className="md:col-span-2 space-y-3">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="checkbox"
                                        checked={writing.use_smilies === 1}
                                        onChange={(event) => setWriting({ ...writing, use_smilies: event.target.checked ? 1 : 0 })}
                                        className="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                    />
                                    Convert emoticons like :-) and :-P to graphics on display
                                </label>
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="checkbox"
                                        checked={writing.use_balanceTags === 1}
                                        onChange={(event) => setWriting({ ...writing, use_balanceTags: event.target.checked ? 1 : 0 })}
                                        className="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                    />
                                    WordPress should correct invalidly nested XHTML automatically
                                </label>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Post via Email</label>
                            <div className="md:col-span-2 space-y-3">
                                <input
                                    type="text"
                                    value={writing.mailserver_url}
                                    onChange={(event) => setWriting({ ...writing, mailserver_url: event.target.value })}
                                    placeholder="Mail Server"
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                />
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <input
                                        type="text"
                                        value={writing.mailserver_login}
                                        onChange={(event) => setWriting({ ...writing, mailserver_login: event.target.value })}
                                        placeholder="Login Name"
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    />
                                    <input
                                        type="password"
                                        value={writing.mailserver_pass}
                                        onChange={(event) => setWriting({ ...writing, mailserver_pass: event.target.value })}
                                        placeholder="Password"
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    />
                                </div>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <input
                                        type="number"
                                        min={1}
                                        value={writing.mailserver_port}
                                        onChange={(event) => setWriting({ ...writing, mailserver_port: Number(event.target.value || 0) })}
                                        placeholder="Port"
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    />
                                    <select
                                        value={writing.default_email_category}
                                        onChange={(event) => setWriting({ ...writing, default_email_category: Number(event.target.value) })}
                                        className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                    >
                                        {writing.category_options.map((category) => (
                                            <option key={`mail-${String(category.value)}`} value={Number(category.value)}>{category.label}</option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Update Services</label>
                            <div className="md:col-span-2">
                                <textarea
                                    rows={5}
                                    value={writing.ping_sites}
                                    onChange={(event) => setWriting({ ...writing, ping_sites: event.target.value })}
                                    placeholder="Enter one update service URL per line"
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                />
                                <p className="text-xs text-slate-500 mt-2">Separate multiple service URLs with line breaks.</p>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {isReadingSection && (
                <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                    <div className="p-6 border-b border-slate-200 bg-slate-50/50">
                        <h3 className="text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center">
                            <Globe className="w-4 h-4 mr-2 text-blue-600" />
                            WordPress Reading Options
                        </h3>
                    </div>

                    <div className="p-8 space-y-6">
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Your homepage displays</label>
                            <div className="md:col-span-2 space-y-3">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="radio"
                                        name="show_on_front"
                                        checked={reading.show_on_front === 'posts'}
                                        onChange={() => setReading({ ...reading, show_on_front: 'posts' })}
                                        className="text-blue-600 focus:ring-blue-500"
                                    />
                                    Your latest posts
                                </label>
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="radio"
                                        name="show_on_front"
                                        checked={reading.show_on_front === 'page'}
                                        onChange={() => setReading({ ...reading, show_on_front: 'page' })}
                                        className="text-blue-600 focus:ring-blue-500"
                                    />
                                    A static page
                                </label>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Blog pages show at most</label>
                            <div className="md:col-span-2">
                                <input
                                    type="number"
                                    min={1}
                                    value={reading.posts_per_page}
                                    onChange={(event) => setReading({ ...reading, posts_per_page: Number(event.target.value || 1) })}
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Syndication feeds show the most recent</label>
                            <div className="md:col-span-2">
                                <input
                                    type="number"
                                    min={1}
                                    value={reading.posts_per_rss}
                                    onChange={(event) => setReading({ ...reading, posts_per_rss: Number(event.target.value || 1) })}
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">For each post in a feed, include</label>
                            <div className="md:col-span-2 space-y-3">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="radio"
                                        name="rss_use_excerpt"
                                        checked={reading.rss_use_excerpt === 0}
                                        onChange={() => setReading({ ...reading, rss_use_excerpt: 0 })}
                                        className="text-blue-600 focus:ring-blue-500"
                                    />
                                    Full text
                                </label>
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="radio"
                                        name="rss_use_excerpt"
                                        checked={reading.rss_use_excerpt === 1}
                                        onChange={() => setReading({ ...reading, rss_use_excerpt: 1 })}
                                        className="text-blue-600 focus:ring-blue-500"
                                    />
                                    Excerpt
                                </label>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Search engine visibility</label>
                            <div className="md:col-span-2">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input
                                        type="checkbox"
                                        checked={reading.blog_public === 0}
                                        onChange={(event) => setReading({ ...reading, blog_public: event.target.checked ? 0 : 1 })}
                                        className="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                    />
                                    Discourage search engines from indexing this site
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {isMediaSection && (
                <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                    <div className="p-6 border-b border-slate-200 bg-slate-50/50">
                        <h3 className="text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center">
                            <ImageIcon className="w-4 h-4 mr-2 text-indigo-600" />
                            WordPress Media Options
                        </h3>
                    </div>

                    <div className="p-8 space-y-6">
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Thumbnail size</label>
                            <div className="md:col-span-2 grid grid-cols-2 gap-3">
                                <input type="number" min={0} value={media.thumbnail_size_w} onChange={(e) => setMedia({ ...media, thumbnail_size_w: Number(e.target.value || 0) })} placeholder="Width" className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" />
                                <input type="number" min={0} value={media.thumbnail_size_h} onChange={(e) => setMedia({ ...media, thumbnail_size_h: Number(e.target.value || 0) })} placeholder="Height" className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" />
                                <label className="col-span-2 inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={media.thumbnail_crop === 1} onChange={(e) => setMedia({ ...media, thumbnail_crop: e.target.checked ? 1 : 0 })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Crop thumbnail to exact dimensions
                                </label>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Medium size</label>
                            <div className="md:col-span-2 grid grid-cols-2 gap-3">
                                <input type="number" min={0} value={media.medium_size_w} onChange={(e) => setMedia({ ...media, medium_size_w: Number(e.target.value || 0) })} placeholder="Max Width" className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" />
                                <input type="number" min={0} value={media.medium_size_h} onChange={(e) => setMedia({ ...media, medium_size_h: Number(e.target.value || 0) })} placeholder="Max Height" className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Large size</label>
                            <div className="md:col-span-2 grid grid-cols-2 gap-3">
                                <input type="number" min={0} value={media.large_size_w} onChange={(e) => setMedia({ ...media, large_size_w: Number(e.target.value || 0) })} placeholder="Max Width" className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" />
                                <input type="number" min={0} value={media.large_size_h} onChange={(e) => setMedia({ ...media, large_size_h: Number(e.target.value || 0) })} placeholder="Max Height" className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Uploading Files</label>
                            <div className="md:col-span-2">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={media.uploads_use_yearmonth_folders === 1} onChange={(e) => setMedia({ ...media, uploads_use_yearmonth_folders: e.target.checked ? 1 : 0 })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Organize my uploads into month- and year-based folders
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {isDiscussionSection && (
                <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                    <div className="p-6 border-b border-slate-200 bg-slate-50/50">
                        <h3 className="text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center">
                            <Globe className="w-4 h-4 mr-2 text-blue-600" />
                            WordPress Discussion Options
                        </h3>
                    </div>

                    <div className="p-8 space-y-6">
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Default post settings</label>
                            <div className="md:col-span-2 space-y-3">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={discussion.default_ping_status === 'open'} onChange={(e) => setDiscussion({ ...discussion, default_ping_status: e.target.checked ? 'open' : 'closed' })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Attempt to notify any blogs linked to from the post
                                </label>
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={discussion.default_comment_status === 'open'} onChange={(e) => setDiscussion({ ...discussion, default_comment_status: e.target.checked ? 'open' : 'closed' })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Allow people to submit comments on new posts
                                </label>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Other comment settings</label>
                            <div className="md:col-span-2 space-y-3">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={discussion.comment_registration === 1} onChange={(e) => setDiscussion({ ...discussion, comment_registration: e.target.checked ? 1 : 0 })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Users must be registered and logged in to comment
                                </label>
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={discussion.close_comments_for_old_posts === 1} onChange={(e) => setDiscussion({ ...discussion, close_comments_for_old_posts: e.target.checked ? 1 : 0 })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Automatically close comments on posts older than
                                </label>
                                <input type="number" min={1} value={discussion.close_comments_days_old} onChange={(e) => setDiscussion({ ...discussion, close_comments_days_old: Number(e.target.value || 1) })} className="w-full md:w-48 bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" />

                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={discussion.thread_comments === 1} onChange={(e) => setDiscussion({ ...discussion, thread_comments: e.target.checked ? 1 : 0 })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Enable threaded (nested) comments up to
                                </label>
                                <input type="number" min={2} max={10} value={discussion.thread_comments_depth} onChange={(e) => setDiscussion({ ...discussion, thread_comments_depth: Number(e.target.value || 2) })} className="w-full md:w-48 bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all" />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Before a comment appears</label>
                            <div className="md:col-span-2 space-y-3">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={discussion.comment_moderation === 1} onChange={(e) => setDiscussion({ ...discussion, comment_moderation: e.target.checked ? 1 : 0 })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Comment must be manually approved
                                </label>
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" checked={discussion.comment_previously_approved === 1} onChange={(e) => setDiscussion({ ...discussion, comment_previously_approved: e.target.checked ? 1 : 0 })} className="rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                                    Comment author must have a previously approved comment
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {isPermalinksSection && (
                <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                    <div className="p-6 border-b border-slate-200 bg-slate-50/50">
                        <h3 className="text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center">
                            <Globe className="w-4 h-4 mr-2 text-blue-600" />
                            WordPress Permalink Options
                        </h3>
                    </div>

                    <div className="p-8 space-y-6">
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-1">Common Settings</label>
                            <div className="md:col-span-2 space-y-3">
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="radio" name="permalink_structure" checked={permalinks.permalink_structure === ''} onChange={() => setPermalinks({ ...permalinks, permalink_structure: '' })} className="text-blue-600 focus:ring-blue-500" />
                                    Plain
                                </label>
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="radio" name="permalink_structure" checked={permalinks.permalink_structure === '/%postname%/'} onChange={() => setPermalinks({ ...permalinks, permalink_structure: '/%postname%/' })} className="text-blue-600 focus:ring-blue-500" />
                                    Post name
                                </label>
                                <label className="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="radio" name="permalink_structure" checked={permalinks.permalink_structure !== '' && permalinks.permalink_structure !== '/%postname%/'} onChange={() => setPermalinks({ ...permalinks, permalink_structure: '/%year%/%monthnum%/%postname%/' })} className="text-blue-600 focus:ring-blue-500" />
                                    Custom Structure
                                </label>
                                <input
                                    type="text"
                                    value={permalinks.permalink_structure}
                                    onChange={(event) => setPermalinks({ ...permalinks, permalink_structure: event.target.value })}
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 items-start">
                            <label className="text-sm font-semibold text-slate-700 md:pt-2">Optional</label>
                            <div className="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-3">
                                <input
                                    type="text"
                                    value={permalinks.category_base}
                                    onChange={(event) => setPermalinks({ ...permalinks, category_base: event.target.value })}
                                    placeholder="Category base"
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                />
                                <input
                                    type="text"
                                    value={permalinks.tag_base}
                                    onChange={(event) => setPermalinks({ ...permalinks, tag_base: event.target.value })}
                                    placeholder="Tag base"
                                    className="w-full bg-white border border-slate-200 rounded-xl py-3 px-4 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {(isGeneralSection || !isKnownSection) && (
                <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <div className="p-6 border-b border-slate-200 bg-slate-50/50">
                    <h3 className="text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center">
                        <ImageIcon className="w-4 h-4 mr-2 text-indigo-600" />
                        Branding Assets
                    </h3>
                </div>

                <div className="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div className="space-y-4">
                        <label className="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Site Logo</label>
                        <input ref={logoInputRef} type="file" accept="image/*" className="hidden" onChange={onLogoSelected} />
                        <div className="aspect-video bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 flex p-4">
                            {branding.logo?.url ? (
                                <img src={branding.logo.url} className="w-full h-full object-contain" alt="Logo" />
                            ) : (
                                <div className="m-auto text-center space-y-2">
                                    <ImageIcon className="w-8 h-8 text-slate-300 mx-auto" />
                                    <p className="text-xs text-slate-400">No logo selected</p>
                                </div>
                            )}
                        </div>
                        <div className="flex items-center gap-2">
                            <button
                                type="button"
                                onClick={() => logoInputRef.current?.click()}
                                disabled={uploading === 'logo'}
                                className="px-3 py-2 text-xs font-bold rounded-lg bg-blue-600 hover:bg-blue-500 text-white disabled:opacity-50"
                            >
                                {uploading === 'logo' ? 'Uploading...' : branding.logo ? 'Replace Logo' : 'Upload Logo'}
                            </button>
                            {branding.logo && (
                                <button
                                    type="button"
                                    onClick={() => removeBrandingAsset('logo')}
                                    disabled={uploading === 'logo'}
                                    className="px-3 py-2 text-xs font-bold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 disabled:opacity-50"
                                >
                                    Remove
                                </button>
                            )}
                        </div>
                    </div>

                    <div className="space-y-4">
                        <label className="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Site Icon (Favicon)</label>
                        <input ref={iconInputRef} type="file" accept="image/*" className="hidden" onChange={onIconSelected} />
                        <div className="w-24 h-24 bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 flex p-2">
                            {branding.icon?.url ? (
                                <img src={branding.icon.url} className="w-full h-full object-contain" alt="Icon" />
                            ) : (
                                <div className="m-auto text-center">
                                    <Sparkles className="w-6 h-6 text-slate-300 mx-auto" />
                                </div>
                            )}
                        </div>
                        <div className="flex items-center gap-2">
                            <button
                                type="button"
                                onClick={() => iconInputRef.current?.click()}
                                disabled={uploading === 'icon'}
                                className="px-3 py-2 text-xs font-bold rounded-lg bg-blue-600 hover:bg-blue-500 text-white disabled:opacity-50"
                            >
                                {uploading === 'icon' ? 'Uploading...' : branding.icon ? 'Replace Icon' : 'Upload Icon'}
                            </button>
                            {branding.icon && (
                                <button
                                    type="button"
                                    onClick={() => removeBrandingAsset('icon')}
                                    disabled={uploading === 'icon'}
                                    className="px-3 py-2 text-xs font-bold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 disabled:opacity-50"
                                >
                                    Remove
                                </button>
                            )}
                        </div>
                        <p className="text-[10px] text-slate-400 leading-relaxed uppercase tracking-tighter">Square image, at least 512x512 pixels</p>
                    </div>
                </div>
                </div>
            )}
        </div>
    )
}

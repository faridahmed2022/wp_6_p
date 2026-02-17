import { useEffect, useState, useRef } from 'react'
import { Plus, Search, Edit, Trash2, Image as ImageIcon, User, Calendar, Link as LinkIcon, Eye, X, Layout, Copy, RotateCcw, ExternalLink as PreviewIcon } from 'lucide-react'
import { useNavigate, useParams } from 'react-router-dom'
import toast from 'react-hot-toast'
import ConfirmDialog from '../components/ConfirmDialog'
import { PageModalTabs } from '../components/PageModalTabs'
import RichTextEditor from '../components/RichTextEditor'
import GalleryManager from '../components/GalleryManager'
import SectionsManager from '../components/SectionsManager'
import { SectionTemplates } from '../components/SectionTemplates'
import type { GalleryItem } from '../components/GalleryManager'
import type { PageSection } from '../components/SectionsManager'

interface PageData {
    id: number
    title: string
    status: string
    date: string
    modified?: string
    author?: string
    author_id?: number
    parent?: number
    menu_order?: number
    featured_image?: string | null
    permalink?: string
}

interface AuthorOption {
    id: number
    name: string
}

interface PageFormData {
    title: string
    content: string
    excerpt: string
    status: string
    slug: string
    parent_id: number
    menu_order: number
    template: string
    featured_image_id: number | null
    publish_date?: string
    visibility?: 'publish' | 'draft' | 'private' | 'password'
    post_password?: string
    meta_title?: string
    meta_description?: string
    meta_keywords?: string
    page_bg_color?: string
    page_text_color?: string
    gallery_ids?: number[]
    sections?: PageSection[]
    comment_status?: 'open' | 'closed'
}

export default function PageList() {
    const navigate = useNavigate()
    const { action, id } = useParams<{ action?: string; id?: string }>()
    const [pages, setPages] = useState<PageData[]>([])
    const [allPages, setAllPages] = useState<PageData[]>([])
    const [templates, setTemplates] = useState<any[]>([])
    const [authors, setAuthors] = useState<AuthorOption[]>([])
    const [loading, setLoading] = useState(true)
    const [isModalOpen, setIsModalOpen] = useState(false)
    const [editingPage, setEditingPage] = useState<any>(null)
    const [newPage, setNewPage] = useState<PageFormData>({
        title: '',
        content: '',
        excerpt: '',
        status: 'draft',
        slug: '',
        parent_id: 0,
        menu_order: 0,
        template: 'default',
        featured_image_id: null,
        publish_date: new Date().toISOString().slice(0, 16),
        visibility: 'publish',
        post_password: '',
        meta_title: '',
        meta_description: '',
        meta_keywords: '',
        page_bg_color: '#ffffff',
        page_text_color: '#000000',
        gallery_ids: [],
        sections: [],
        comment_status: 'closed'
    })
    const [isProcessing, setIsProcessing] = useState(false)
    const [errorMessage, setErrorMessage] = useState<string | null>(null)
    const [listError, setListError] = useState<string | null>(null)
    
    // Pagination state
    const [currentPage, setCurrentPage] = useState(1)
    const [perPage, setPerPage] = useState(20)
    const [totalPages, setTotalPages] = useState(1)
    const [totalItems, setTotalItems] = useState(0)
    
    // Search state
    const [searchQuery, setSearchQuery] = useState('')
    const [searchInput, setSearchInput] = useState('')

    // Filter & sorting state
    const [statusFilter, setStatusFilter] = useState('any')
    const [authorFilter, setAuthorFilter] = useState(0)
    const [sortField, setSortField] = useState('date')
    const [sortOrder, setSortOrder] = useState<'ASC' | 'DESC'>('DESC')
    const [viewTrash, setViewTrash] = useState(false)

    // Bulk actions state
    const [selectedIds, setSelectedIds] = useState<number[]>([])
    const [bulkAction, setBulkAction] = useState('')
    const [bulkStatus, setBulkStatus] = useState('draft')

    // Modal close confirmation
    const [confirmCloseOpen, setConfirmCloseOpen] = useState(false)
    const [initialPageSnapshot, setInitialPageSnapshot] = useState<PageFormData | null>(null)

    // Delete confirmation
    const [deleteDialogOpen, setDeleteDialogOpen] = useState(false)
    const [deleteIds, setDeleteIds] = useState<number[]>([])
    const [deleteLabel, setDeleteLabel] = useState('')
    const [deleteError, setDeleteError] = useState<string | null>(null)
    const [pendingTrash, setPendingTrash] = useState<{ id: number; label: string } | null>(null)
    const [pendingRevisionRestore, setPendingRevisionRestore] = useState<number | null>(null)

    // Slug validation
    const [slugCheck, setSlugCheck] = useState<{ checking: boolean; message: string | null; isUnique: boolean | null; suggested?: string }>(
        { checking: false, message: null, isUnique: null }
    )

    const [validationErrors, setValidationErrors] = useState<Record<string, string>>({})

    const [previewDevice, setPreviewDevice] = useState<'desktop' | 'tablet' | 'mobile'>('desktop')
    const [showHtmlSource, setShowHtmlSource] = useState(false)

    // Modal tabs
    const [modalTab, setModalTab] = useState<'content' | 'seo' | 'design' | 'sections' | 'media' | 'publish'>('content')
    
    // Featured image upload
    const fileInputRef = useRef<HTMLInputElement>(null)
    const [uploadingImage, setUploadingImage] = useState(false)
    const [featuredImageUrl, setFeaturedImageUrl] = useState<string | null>(null)

    const galleryInputRef = useRef<HTMLInputElement>(null)
    const [galleryItems, setGalleryItems] = useState<GalleryItem[]>([])
    const [galleryUploading, setGalleryUploading] = useState(false)

    const autosaveTimerRef = useRef<ReturnType<typeof setTimeout> | null>(null)
    const [autosaveStatus, setAutosaveStatus] = useState<'idle' | 'saving' | 'saved' | 'error'>('idle')

    const [revisions, setRevisions] = useState<any[]>([])
    const [loadingRevisions, setLoadingRevisions] = useState(false)

    // Sections management
    const [sections, setSections] = useState<PageSection[]>([])
    const [editingSectionId, setEditingSectionId] = useState<string | null>(null)
    const [sectionTitle, setSectionTitle] = useState('')
    const [sectionContent, setSectionContent] = useState('')
    const [sectionBgColor, setSectionBgColor] = useState('#ffffff')
    const [sectionTextColor, setSectionTextColor] = useState('#000000')
    const [sectionPadding, setSectionPadding] = useState('20')
    const [sectionEditModalOpen, setSectionEditModalOpen] = useState(false)

    useEffect(() => {
        fetchPages()
    }, [currentPage, perPage, searchQuery, statusFilter, authorFilter, sortField, sortOrder, viewTrash])

    useEffect(() => {
        fetchAllPages()
        fetchTemplates()
        fetchAuthors()
    }, [])

    // Handle URL-based modal opening
    useEffect(() => {
        if (action === 'new') {
            openCreateModal()
        } else if (action === 'edit' && id) {
            const pageId = parseInt(id, 10)
            if (!isNaN(pageId)) {
                // Find the page and open edit modal
                const page = pages.find(p => p.id === pageId)
                if (page) {
                    openEditModal(page)
                } else {
                    // Page not in current list, fetch all pages and try again
                    fetch((window as any).WPFD.api + 'wpfd/v1/pages/' + pageId, {
                        headers: { 'X-WP-Nonce': (window as any).WPFD.nonce }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.id) {
                            openEditModal(data)
                        }
                    })
                    .catch(err => console.error('Failed to load page:', err))
                }
            }
        }
    }, [action, id, pages])

    const fetchPages = async () => {
        setLoading(true)
        setListError(null)
        try {
            const params = new URLSearchParams({
                page: currentPage.toString(),
                per_page: perPage.toString(),
            })
            if (searchQuery) {
                params.append('search', searchQuery)
            }
            if (viewTrash) {
                params.append('status', 'trash')
            } else if (statusFilter && statusFilter !== 'any') {
                params.append('status', statusFilter)
            }
            if (authorFilter) {
                params.append('author', authorFilter.toString())
            }
            if (sortField) {
                params.append('orderby', sortField)
            }
            if (sortOrder) {
                params.append('order', sortOrder)
            }
            
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages?' + params.toString(), {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()

            if (!response.ok) {
                setListError(data?.message || 'Failed to load pages. Please try again.')
                setPages([])
                setTotalPages(1)
                setTotalItems(0)
                return
            }

            if (data.items) {
                setPages(data.items)
                setTotalPages(data.total_pages || 1)
                setTotalItems(data.total || 0)
                setSelectedIds([])
            } else {
                setPages([])
            }
        } catch (err) {
            console.error('Error fetching pages:', err)
            setListError('A network error occurred while loading pages.')
        } finally {
            setLoading(false)
        }
    }
    
    const fetchAllPages = async () => {
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages/parents', {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (Array.isArray(data)) {
                setAllPages(data)
            }
        } catch (err) {
            console.error('Error fetching all pages:', err)
        }
    }

    const fetchAuthors = async () => {
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages/authors', {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (Array.isArray(data)) {
                setAuthors(data)
            }
        } catch (err) {
            console.error('Error fetching authors:', err)
        }
    }
    
    const fetchTemplates = async () => {
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages/templates', {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            setTemplates(data)
        } catch (err) {
            console.error('Error fetching templates:', err)
        }
    }

    const fetchRevisions = async (pageId: number) => {
        setLoadingRevisions(true)
        try {
            const response = await fetch(`${(window as any).WPFD.base}wp-json/wp/v2/pages/${pageId}/revisions?per_page=10`, {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (response.ok && Array.isArray(data)) {
                setRevisions(data)
            } else {
                setRevisions([])
            }
        } catch (err) {
            console.error('Error fetching revisions:', err)
            setRevisions([])
        } finally {
            setLoadingRevisions(false)
        }
    }

    const validatePage = () => {
        const nextErrors: Record<string, string> = {}

        if (!newPage.title.trim()) {
            nextErrors.title = 'Title is required.'
        }

        if (newPage.visibility === 'password' && !newPage.post_password?.trim()) {
            nextErrors.post_password = 'Password is required for protected pages.'
        }

        if ((newPage.meta_title || '').length > 60) {
            nextErrors.meta_title = 'Meta title should be 60 characters or less.'
        }

        if ((newPage.meta_description || '').length > 160) {
            nextErrors.meta_description = 'Meta description should be 160 characters or less.'
        }

        if (newPage.slug && slugCheck.isUnique === false) {
            nextErrors.slug = 'Slug is already in use.'
        }

        setValidationErrors(nextErrors)
        return Object.keys(nextErrors).length === 0
    }

    const clearFieldError = (field: string) => {
        setValidationErrors(prev => {
            if (!prev[field]) return prev
            const next = { ...prev }
            delete next[field]
            return next
        })
    }

    const handleUseSuggestedSlug = () => {
        if (!slugCheck.suggested) return
        setNewPage({ ...newPage, slug: slugCheck.suggested })
        setSlugCheck({ checking: false, message: 'Slug is available.', isUnique: true })
        setValidationErrors(prev => {
            const next = { ...prev }
            delete next.slug
            return next
        })
    }

    const handleGalleryUpload = async (files: FileList | null) => {
        if (!files || files.length === 0) return
        setGalleryUploading(true)
        const uploadedItems: GalleryItem[] = []

        try {
            for (const file of Array.from(files)) {
                const formData = new FormData()
                formData.append('file', file)

                const response = await fetch((window as any).WPFD.api + 'wpfd/v1/media', {
                    method: 'POST',
                    headers: {
                        'X-WP-Nonce': (window as any).WPFD.nonce,
                    },
                    body: formData,
                })

                const data = await response.json()
                if (response.ok && data.id && data.url) {
                    uploadedItems.push({ id: data.id, url: data.url })
                }
            }

            if (uploadedItems.length) {
                const nextItems = [...galleryItems, ...uploadedItems]
                setGalleryItems(nextItems)
                setNewPage({
                    ...newPage,
                    gallery_ids: nextItems.map(item => item.id)
                })
            }
        } catch (err) {
            console.error('Error uploading gallery images:', err)
        } finally {
            setGalleryUploading(false)
        }
    }

    const handleGalleryRemove = (id: number) => {
        const nextItems = galleryItems.filter(item => item.id !== id)
        setGalleryItems(nextItems)
        setNewPage({
            ...newPage,
            gallery_ids: nextItems.map(item => item.id)
        })
    }

    const handleGalleryReorder = (items: GalleryItem[]) => {
        setGalleryItems(items)
        setNewPage({
            ...newPage,
            gallery_ids: items.map(item => item.id)
        })
    }

    const handleAddSection = () => {
        const newSection: PageSection = {
            id: `section-${Date.now()}`,
            title: 'New Section',
            content: '',
            styling: { backgroundColor: '#ffffff', textColor: '#000000', padding: '20' },
            visible: true
        }
        const updatedSections = [...sections, newSection]
        setSections(updatedSections)
        setNewPage({
            ...newPage,
            sections: updatedSections
        })
    }

    const handleEditSection = (id: string) => {
        const section = sections.find(s => s.id === id)
        if (section) {
            setEditingSectionId(id)
            setSectionTitle(section.title)
            setSectionContent(section.content)
            setSectionBgColor(section.styling?.backgroundColor || '#ffffff')
            setSectionTextColor(section.styling?.textColor || '#000000')
            setSectionPadding(section.styling?.padding || '20')
            setSectionEditModalOpen(true)
        }
    }

    const handleSaveSection = () => {
        if (!editingSectionId) return
        
        const updatedSections = sections.map(s =>
            s.id === editingSectionId
                ? { ...s, title: sectionTitle, content: sectionContent, styling: { backgroundColor: sectionBgColor, textColor: sectionTextColor, padding: sectionPadding } }
                : s
        )
        setSections(updatedSections)
        setNewPage({
            ...newPage,
            sections: updatedSections
        })
        setSectionEditModalOpen(false)
        setEditingSectionId(null)
        setSectionTitle('')
        setSectionContent('')
        setSectionBgColor('#ffffff')
        setSectionTextColor('#000000')
        setSectionPadding('20')
    }

    const handleDuplicateSection = (id: string) => {
        const section = sections.find(s => s.id === id)
        if (section) {
            const duplicated: PageSection = {
                ...section,
                id: `section-${Date.now()}`,
                title: `${section.title} (Copy)`
            }
            const updatedSections = [...sections, duplicated]
            setSections(updatedSections)
            setNewPage({
                ...newPage,
                sections: updatedSections
            })
        }
    }

    const handleToggleSectionVisibility = (id: string) => {
        const updatedSections = sections.map(s =>
            s.id === id
                ? { ...s, visible: !s.visible }
                : s
        )
        setSections(updatedSections)
        setNewPage({
            ...newPage,
            sections: updatedSections
        })
    }

    const handleRemoveSection = (id: string) => {
        const updatedSections = sections.filter(s => s.id !== id)
        setSections(updatedSections)
        setNewPage({
            ...newPage,
            sections: updatedSections
        })
    }

    const handleReorderSections = (items: PageSection[]) => {
        setSections(items)
        setNewPage({
            ...newPage,
            sections: items
        })
    }

    const handleAddSectionFromTemplate = (section: PageSection) => {
        const updatedSections = [...sections, section]
        setSections(updatedSections)
        setNewPage({
            ...newPage,
            sections: updatedSections
        })
    }

    const handleSearch = () => {
        setSearchQuery(searchInput)
        setCurrentPage(1)
    }

    const openCreateModal = () => {
        setEditingPage(null)
        const draft: PageFormData = {
            title: '',
            content: '',
            excerpt: '',
            status: 'draft',
            slug: '',
            parent_id: 0,
            menu_order: 0,
            template: 'default',
            featured_image_id: null,
            publish_date: new Date().toISOString().slice(0, 16),
            visibility: 'publish',
            post_password: '',
            meta_title: '',
            meta_description: '',
            meta_keywords: '',
            page_bg_color: '#ffffff',
            page_text_color: '#000000',
            gallery_ids: [],
            sections: []
        }
        setNewPage(draft)
        setInitialPageSnapshot(draft)
        setFeaturedImageUrl(null)
        setErrorMessage(null)
        setSlugCheck({ checking: false, message: null, isUnique: null })
        setValidationErrors({})
        setGalleryItems([])
        setSections([])
        setRevisions([])
        setAutosaveStatus('idle')
        setShowHtmlSource(false)
        setPreviewDevice('desktop')
        setModalTab('content')
        setIsModalOpen(true)
    }

    const openEditModal = async (page: any) => {
        setErrorMessage(null)
        setLoading(true)
        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages/' + page.id, {
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
            })
            const data = await response.json()
            if (response.ok) {
                setEditingPage(data)
                const draft: PageFormData = {
                    title: data.title,
                    content: data.content,
                    excerpt: data.excerpt || '',
                    status: data.status,
                    slug: data.slug || '',
                    parent_id: data.parent_id || 0,
                    menu_order: data.menu_order || 0,
                    template: data.template || 'default',
                    featured_image_id: data.featured_image_id || null,
                    publish_date: data.publish_date || new Date().toISOString().slice(0, 16),
                    visibility: data.visibility || 'publish',
                    post_password: data.post_password || '',
                    meta_title: data.meta_title || '',
                    meta_description: data.meta_description || '',
                    meta_keywords: data.meta_keywords || '',
                    page_bg_color: data.page_bg_color || '#ffffff',
                    page_text_color: data.page_text_color || '#000000',
                    gallery_ids: data.gallery_ids || [],
                    sections: data.sections || []
                }
                setNewPage(draft)
                setInitialPageSnapshot(draft)
                setFeaturedImageUrl(data.featured_image_url || null)
                setSlugCheck({ checking: false, message: null, isUnique: null })
                setValidationErrors({})
                setGalleryItems(
                    (data.gallery_ids || [])
                        .map((id: number, idx: number) => ({
                            id,
                            url: (data.gallery_urls || [])[idx] || ''
                        }))
                        .filter((item: GalleryItem) => item.url)
                )
                setSections(data.sections || [])
                setAutosaveStatus('idle')
                setShowHtmlSource(false)
                setPreviewDevice('desktop')
                setModalTab('content')
                setIsModalOpen(true)
                fetchRevisions(data.id)
            } else {
                toast.error('Error fetching page details: ' + (data.message || 'Unknown error'))
            }
        } catch (err) {
            console.error('Error fetching page:', err)
            toast.error('Failed to fetch page details.')
        } finally {
            setLoading(false)
        }
    }

    const uploadFeaturedImage = async (file: File) => {
        setUploadingImage(true)
        try {
            const formData = new FormData()
            formData.append('file', file)
            
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/media', {
                method: 'POST',
                headers: {
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: formData,
            })
            
            const data = await response.json()
            if (response.ok && data.id) {
                setNewPage({ ...newPage, featured_image_id: data.id })
                setFeaturedImageUrl(data.url)
                toast.success('Featured image uploaded successfully.')
            } else {
                toast.error('Failed to upload image')
            }
        } catch (err) {
            console.error('Error uploading image:', err)
            toast.error('Error uploading image')
        } finally {
            setUploadingImage(false)
        }
    }

    const handleImageUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
        const file = e.target.files?.[0]
        if (file) {
            uploadFeaturedImage(file)
        }
    }

    const savePage = async () => {
        if (!validatePage()) return
        setIsProcessing(true)
        setErrorMessage(null)

        const url = editingPage
            ? (window as any).WPFD.api + 'wpfd/v1/pages/' + editingPage.id
            : (window as any).WPFD.api + 'wpfd/v1/pages'

        const method = editingPage ? 'PUT' : 'POST'

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify(newPage),
            })

            const result = await response.json()

            if (response.ok) {
                setIsModalOpen(false)
                const cleared: PageFormData = {
                    title: '',
                    content: '',
                    excerpt: '',
                    status: 'draft',
                    slug: '',
                    parent_id: 0,
                    menu_order: 0,
                    template: 'default',
                    featured_image_id: null,
                    publish_date: new Date().toISOString().slice(0, 16),
                    visibility: 'publish',
                    post_password: '',
                    meta_title: '',
                    meta_description: '',
                    meta_keywords: '',
                    page_bg_color: '#ffffff',
                    page_text_color: '#000000',
                    gallery_ids: []
                }
                setNewPage(cleared)
                setInitialPageSnapshot(cleared)
                setFeaturedImageUrl(null)
                setEditingPage(null)
                setAutosaveStatus('idle')
                fetchPages()
                fetchAllPages()
                // Navigate back to pages list if we came from a URL route
                if (action === 'new' || action === 'edit') {
                    navigate('/dashboard/pages', { replace: true })
                }
            } else {
                setErrorMessage(result.message || 'Failed to save page. Please check your permissions.')
            }
        } catch (err: any) {
            console.error('Error saving page:', err)
            setErrorMessage('A network error occurred. Please try again.')
        } finally {
            setIsProcessing(false)
        }
    }

    const openDeleteDialog = (ids: number[], label: string) => {
        setDeleteIds(ids)
        setDeleteLabel(label)
        setDeleteError(null)
        setDeleteDialogOpen(true)
    }

    const confirmDelete = async () => {
        if (!deleteIds.length) return
        setIsProcessing(true)
        setDeleteError(null)

        try {
            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages/bulk', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify({ action: 'delete', ids: deleteIds }),
            })

            const data = await response.json()
            if (!response.ok) {
                setDeleteError(data?.message || 'Failed to delete pages.')
                return
            }

            const failures = (data?.results || []).filter((r: any) => r.status !== 'success')
            if (failures.length) {
                setDeleteError('Some items could not be deleted. Please check permissions.')
                return
            }

            setDeleteDialogOpen(false)
            setSelectedIds([])
            fetchPages()
            fetchAllPages()
        } catch (err) {
            console.error('Error deleting pages:', err)
            setDeleteError('A network error occurred while deleting pages.')
        } finally {
            setIsProcessing(false)
        }
    }

    const applyBulkAction = async () => {
        if (!selectedIds.length || !bulkAction) return
        if (bulkAction === 'delete') {
            openDeleteDialog(selectedIds, `${selectedIds.length} selected page(s)`)
            return
        }

        setIsProcessing(true)
        try {
            let bodyData: any = { action: bulkAction, ids: selectedIds }
            if (bulkAction === 'status') {
                bodyData.status = bulkStatus
            }

            const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages/bulk', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': (window as any).WPFD.nonce,
                },
                body: JSON.stringify(bodyData),
            })

            const data = await response.json()
            if (!response.ok) {
                toast.error(data?.message || 'Bulk action failed.')
                return
            }

            const failures = (data?.results || []).filter((r: any) => r.status !== 'success')
            if (failures.length) {
                toast.error(`${failures.length} item(s) could not be processed. Please check permissions.`)
            } else {
                const actionText = bulkAction === 'duplicate' ? 'duplicated' : bulkAction === 'trash' ? 'moved to trash' : 'updated'
                toast.success(`${selectedIds.length} page(s) ${actionText}.`)
            }

            setBulkAction('')
            setSelectedIds([])
            fetchPages()
            fetchAllPages()
        } catch (err) {
            console.error('Error applying bulk action:', err)
            toast.error('A network error occurred while applying bulk action.')
        } finally {
            setIsProcessing(false)
        }
    }

    const duplicatePage = async (pageId: number) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/pages/${pageId}/duplicate`, {
                method: 'POST',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
            })
            const data = await response.json()
            if (response.ok) {
                toast.success(`Page duplicated. New page: ${data.title} (ID: ${data.id})`)
                fetchPages()
                fetchAllPages()
            } else {
                toast.error(`Failed to duplicate: ${data.message || 'Unknown error'}`)
            }
        } catch (err) {
            console.error('Duplication failed:', err)
            toast.error('Failed to duplicate page. Please try again.')
        }
    }

    const trashPage = async (pageId: number) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/pages/${pageId}/trash`, {
                method: 'POST',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
            })
            const data = await response.json()
            if (response.ok) {
                fetchPages()
                fetchAllPages()
                toast.success('Page moved to trash.')
            } else {
                toast.error(`Failed to trash: ${data.message}`)
            }
        } catch (err) {
            console.error('Trash failed:', err)
            toast.error('Failed to move page to trash.')
        }
    }

    const restorePage = async (pageId: number) => {
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/pages/${pageId}/restore`, {
                method: 'POST',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
            })
            const data = await response.json()
            if (response.ok) {
                toast.success('Page restored.')
                setViewTrash(false)
                fetchPages()
                fetchAllPages()
            } else {
                toast.error(`Failed to restore: ${data.message}`)
            }
        } catch (err) {
            console.error('Restore failed:', err)
            toast.error('Failed to restore page.')
        }
    }

    const previewPage = (pageId: number) => {
        window.open(`${(window as any).WPFD.api}../wp-json/wpfd/v1/pages/${pageId}/preview`, '_blank')
    }

    const restoreRevision = async (revisionId: number) => {
        if (!editingPage) return
        try {
            const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/pages/${editingPage.id}/revisions/${revisionId}/restore`, {
                method: 'POST',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
            })
            const data = await response.json()
            if (response.ok) {
                toast.success('Revision restored.')
                // Reload the page data
                const pageRes = await fetch(`${(window as any).WPFD.api}wpfd/v1/pages/${editingPage.id}`, {
                    headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
                })
                const pageData = await pageRes.json()
                if (pageRes.ok) {
                    setNewPage({
                        title: pageData.title,
                        content: pageData.content,
                        excerpt: pageData.excerpt,
                        status: pageData.status,
                        slug: pageData.slug,
                        parent_id: pageData.parent_id,
                        menu_order: pageData.menu_order,
                        template: pageData.template,
                        featured_image_id: pageData.featured_image_id,
                        publish_date: pageData.publish_date,
                        visibility: pageData.visibility,
                        post_password: pageData.post_password,
                        meta_title: pageData.meta_title,
                        meta_description: pageData.meta_description,
                        meta_keywords: pageData.meta_keywords,
                        page_bg_color: pageData.page_bg_color,
                        page_text_color: pageData.page_text_color,
                        gallery_ids: pageData.gallery_ids,
                        sections: pageData.sections,
                        comment_status: pageData.comment_status,
                    })
                    fetchRevisions(editingPage.id)
                }
            } else {
                toast.error(`Failed to restore revision: ${data.message}`)
            }
        } catch (err) {
            console.error('Revision restore failed:', err)
            toast.error('Failed to restore revision.')
        }
    }

    const toggleSelectAll = () => {
        if (selectedIds.length === pages.length) {
            setSelectedIds([])
        } else {
            setSelectedIds(pages.map(p => p.id))
        }
    }

    const toggleSelectOne = (id: number) => {
        setSelectedIds(prev => prev.includes(id) ? prev.filter(i => i !== id) : [...prev, id])
    }

    const requestCloseModal = () => {
        const hasChanges = initialPageSnapshot && JSON.stringify(initialPageSnapshot) !== JSON.stringify(newPage)
        if (hasChanges) {
            setConfirmCloseOpen(true)
            return
        }
        setIsModalOpen(false)
        // Navigate back to pages list if we came from a URL route
        if (action === 'new' || action === 'edit') {
            navigate('/dashboard/pages', { replace: true })
        }
    }

    useEffect(() => {
        if (!isModalOpen) return
        if (!newPage.slug) {
            setSlugCheck({ checking: false, message: 'Slug will be generated from the title if left empty.', isUnique: null })
            return
        }

        const handle = setTimeout(async () => {
            setSlugCheck({ checking: true, message: null, isUnique: null })
            try {
                const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages/validate-slug', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': (window as any).WPFD.nonce,
                    },
                    body: JSON.stringify({ slug: newPage.slug, id: editingPage?.id || 0 }),
                })
                const data = await response.json()
                if (!response.ok) {
                    setSlugCheck({ checking: false, message: 'Slug could not be validated.', isUnique: null })
                    return
                }
                if (data.is_unique) {
                    setSlugCheck({ checking: false, message: 'Slug is available.', isUnique: true })
                } else {
                    setSlugCheck({ checking: false, message: 'Slug already exists.', isUnique: false, suggested: data.unique_slug })
                }
            } catch (err) {
                console.error('Error validating slug:', err)
                setSlugCheck({ checking: false, message: 'Slug validation failed.', isUnique: null })
            }
        }, 400)

        return () => clearTimeout(handle)
    }, [newPage.slug, isModalOpen, editingPage?.id])

    useEffect(() => {
        if (!isModalOpen || !editingPage) return

        if (autosaveTimerRef.current) {
            clearTimeout(autosaveTimerRef.current)
        }

        autosaveTimerRef.current = setTimeout(async () => {
            setAutosaveStatus('saving')
            try {
                const response = await fetch((window as any).WPFD.api + 'wpfd/v1/pages/' + editingPage.id, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-WP-Nonce': (window as any).WPFD.nonce,
                    },
                    body: JSON.stringify(newPage),
                })

                if (response.ok) {
                    setAutosaveStatus('saved')
                } else {
                    setAutosaveStatus('error')
                }
            } catch (err) {
                console.error('Autosave failed:', err)
                setAutosaveStatus('error')
            }
        }, 1500)

        return () => {
            if (autosaveTimerRef.current) {
                clearTimeout(autosaveTimerRef.current)
            }
        }
    }, [newPage, isModalOpen, editingPage])

    return (
        <div className="space-y-6 animate-in fade-in slide-in-from-bottom-2 duration-500">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div className="flex items-center gap-3">
                        <h1 className="text-2xl font-bold text-slate-900">Pages</h1>
                        {viewTrash && (
                            <span className="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded">🗑️ TRASH</span>
                        )}
                    </div>
                    <p className="text-slate-500 text-sm">Manage your website's static pages</p>
                </div>
                <div className="flex items-center gap-3">
                    <button
                        onClick={() => setViewTrash(!viewTrash)}
                        className={`inline-flex items-center px-4 py-2 text-sm font-bold rounded-xl transition-all ${
                            viewTrash
                                ? 'bg-red-600 hover:bg-red-700 text-white'
                                : 'bg-slate-200 hover:bg-slate-300 text-slate-700'
                        }`}
                    >
                        🗑️ Trash
                    </button>
                    <button
                        onClick={() => navigate('/dashboard/pages/customize/new')}
                        className="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-purple-600/20"
                    >
                        <Layout className="w-4 h-4 mr-2" />
                        Visual Builder
                    </button>
                    <button
                        onClick={() => navigate('/dashboard/pages/new')}
                        className="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20"
                    >
                        <Plus className="w-4 h-4 mr-2" />
                        Add New Page
                    </button>
                </div>
            </div>

            <div className="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                <div className="p-4 border-b border-slate-200 bg-slate-50/50 flex flex-col gap-4">
                    <div className="flex flex-col sm:flex-row gap-4 items-center justify-between">
                        <div className="relative w-full sm:w-64 flex gap-2">
                        <div className="relative flex-1">
                            <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                            <input
                                type="text"
                                placeholder="Search pages..."
                                value={searchInput}
                                onChange={(e) => setSearchInput(e.target.value)}
                                onKeyDown={(e) => e.key === 'Enter' && handleSearch()}
                                className="w-full bg-white border border-slate-200 rounded-lg py-2 pl-9 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all font-medium text-slate-900"
                            />
                        </div>
                        <button
                            onClick={handleSearch}
                            className="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-500 transition-all"
                        >
                            Search
                        </button>
                        </div>
                        <div className="flex flex-wrap items-center gap-3">
                            <div className="flex items-center gap-2">
                                <span className="text-sm text-slate-600">Status:</span>
                                <select
                                    value={statusFilter}
                                    onChange={(e) => {
                                        setStatusFilter(e.target.value)
                                        setCurrentPage(1)
                                    }}
                                    className="border border-slate-200 rounded-lg px-3 py-1 text-sm font-medium"
                                >
                                    <option value="any">Any</option>
                                    <option value="publish">Published</option>
                                    <option value="draft">Draft</option>
                                    <option value="private">Private</option>
                                </select>
                            </div>
                            <div className="flex items-center gap-2">
                                <span className="text-sm text-slate-600">Author:</span>
                                <select
                                    value={authorFilter}
                                    onChange={(e) => {
                                        setAuthorFilter(Number(e.target.value))
                                        setCurrentPage(1)
                                    }}
                                    className="border border-slate-200 rounded-lg px-3 py-1 text-sm font-medium"
                                >
                                    <option value={0}>All</option>
                                    {authors.map(author => (
                                        <option key={author.id} value={author.id}>{author.name}</option>
                                    ))}
                                </select>
                            </div>
                            <div className="flex items-center gap-2">
                                <span className="text-sm text-slate-600">Sort:</span>
                                <select
                                    value={sortField}
                                    onChange={(e) => setSortField(e.target.value)}
                                    className="border border-slate-200 rounded-lg px-3 py-1 text-sm font-medium"
                                >
                                    <option value="date">Date</option>
                                    <option value="title">Title</option>
                                    <option value="modified">Modified</option>
                                </select>
                                <select
                                    value={sortOrder}
                                    onChange={(e) => setSortOrder(e.target.value as 'ASC' | 'DESC')}
                                    className="border border-slate-200 rounded-lg px-3 py-1 text-sm font-medium"
                                >
                                    <option value="DESC">Desc</option>
                                    <option value="ASC">Asc</option>
                                </select>
                            </div>
                            <div className="flex items-center gap-2">
                                <span className="text-sm text-slate-600">Per page:</span>
                                <select
                                    value={perPage}
                                    onChange={(e) => {
                                        setPerPage(Number(e.target.value))
                                        setCurrentPage(1)
                                    }}
                                    className="border border-slate-200 rounded-lg px-3 py-1 text-sm font-medium"
                                >
                                    <option value={10}>10</option>
                                    <option value={20}>20</option>
                                    <option value={50}>50</option>
                                    <option value={100}>100</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div className="flex flex-wrap items-center gap-3">
                        <div className="text-sm text-slate-600">
                            {selectedIds.length ? `${selectedIds.length} selected` : 'No selection'}
                        </div>
                        <select
                            value={bulkAction}
                            onChange={(e) => setBulkAction(e.target.value)}
                            className="border border-slate-200 rounded-lg px-3 py-2 text-sm font-medium"
                        >
                            <option value="">Bulk actions</option>
                            <option value="duplicate">Duplicate</option>
                            <option value="trash">Move to Trash</option>
                            <option value="status">Change status</option>
                        </select>
                        {bulkAction === 'status' && (
                            <select
                                value={bulkStatus}
                                onChange={(e) => setBulkStatus(e.target.value)}
                                className="border border-slate-200 rounded-lg px-3 py-2 text-sm font-medium"
                            >
                                <option value="draft">Draft</option>
                                <option value="publish">Published</option>
                                <option value="private">Private</option>
                            </select>
                        )}
                        <button
                            onClick={applyBulkAction}
                            disabled={!selectedIds.length || !bulkAction || isProcessing}
                            className="px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-bold hover:bg-slate-800 disabled:opacity-50"
                        >
                            Apply
                        </button>
                    </div>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-left border-collapse">
                        <caption className="sr-only">Pages table with bulk actions and row-level management controls</caption>
                        <thead>
                            <tr className="bg-slate-50">
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">
                                    <input
                                        type="checkbox"
                                        checked={pages.length > 0 && selectedIds.length === pages.length}
                                        onChange={toggleSelectAll}
                                        aria-label="Select all pages"
                                    />
                                </th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Title</th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Author</th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Date</th>
                                <th className="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {loading ? (
                                [1, 2].map((i) => (
                                    <tr key={i} className="animate-pulse">
                                        <td colSpan={6} className="px-6 py-8">
                                            <div className="h-4 bg-slate-200 rounded w-1/3 mb-2"></div>
                                        </td>
                                    </tr>
                                ))
                            ) : listError ? (
                                <tr>
                                    <td colSpan={6} className="px-6 py-20 text-center text-slate-500 font-medium">
                                        <div className="mb-3">{listError}</div>
                                        <button
                                            onClick={fetchPages}
                                            className="px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-bold hover:bg-slate-800"
                                        >
                                            Retry
                                        </button>
                                    </td>
                                </tr>
                            ) : !Array.isArray(pages) || pages.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="px-6 py-20 text-center text-slate-500 font-medium tracking-wide italic">
                                        {!Array.isArray(pages) ? 'Error loading pages. Please check your permissions.' : searchQuery ? 'No pages found matching your search.' : 'No pages found.'}
                                    </td>
                                </tr>
                            ) : (
                                pages.map((page) => (
                                    <tr key={page.id} className="hover:bg-slate-50 transition-colors group">
                                        <td className="px-6 py-4">
                                            <input
                                                type="checkbox"
                                                checked={selectedIds.includes(page.id)}
                                                onChange={() => toggleSelectOne(page.id)}
                                                aria-label={`Select page ${page.title || 'Untitled'}`}
                                            />
                                        </td>
                                        <td className="px-6 py-4">
                                            <div className="flex items-center gap-3">
                                                {page.featured_image && (
                                                    <img src={page.featured_image} alt="" className="w-10 h-10 rounded object-cover" />
                                                )}
                                                <div>
                                                    <div className="font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{page.title || '(No title)'}</div>
                                                    <div className="text-xs text-slate-400 mt-0.5">ID: {page.id}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-6 py-4">
                                            <div className="flex items-center gap-2 text-sm text-slate-600">
                                                <User className="w-4 h-4" />
                                                {page.author || 'Unknown'}
                                            </div>
                                        </td>
                                        <td className="px-6 py-4">
                                            <span className={`inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider ${
                                                page.status === 'publish' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-amber-500/10 text-amber-500'
                                            }`}>
                                                {page.status}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4">
                                            <div className="text-sm text-slate-500 font-medium flex items-center gap-2">
                                                <Calendar className="w-4 h-4" />
                                                {new Date(page.date).toLocaleDateString()}
                                            </div>
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            <div className="flex items-center justify-end space-x-2">
                                                {page.permalink && (
                                                    <a
                                                        href={page.permalink}
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className="p-2 text-slate-500 hover:text-emerald-500 hover:bg-emerald-500/10 rounded-lg transition-all"
                                                        title="View Page"
                                                        aria-label={`View page ${page.title || 'Untitled'} in new tab`}
                                                    >
                                                        <Eye className="w-4 h-4" />
                                                    </a>
                                                )}
                                                <button
                                                    onClick={() => navigate(`/dashboard/pages/customize/${page.id}`)}
                                                    className="p-2 text-slate-500 hover:text-purple-500 hover:bg-purple-500/10 rounded-lg transition-all"
                                                    title="Customize Layout"
                                                    aria-label={`Customize layout for ${page.title || 'Untitled'}`}
                                                >
                                                    <Layout className="w-4 h-4" />
                                                </button>
                                                <button
                                                    onClick={() => previewPage(page.id)}
                                                    className="p-2 text-slate-500 hover:text-amber-500 hover:bg-amber-500/10 rounded-lg transition-all"
                                                    title="Preview Page"
                                                    aria-label={`Preview page ${page.title || 'Untitled'}`}
                                                >
                                                    <PreviewIcon className="w-4 h-4" />
                                                </button>
                                                <button
                                                    onClick={() => navigate(`/dashboard/pages/edit/${page.id}`)}
                                                    className="p-2 text-slate-500 hover:text-blue-400 hover:bg-blue-400/10 rounded-lg transition-all"
                                                    title="Edit Page"
                                                    aria-label={`Edit page ${page.title || 'Untitled'}`}
                                                >
                                                    <Edit className="w-4 h-4" />
                                                </button>
                                                <button
                                                    onClick={() => duplicatePage(page.id)}
                                                    className="p-2 text-slate-500 hover:text-cyan-500 hover:bg-cyan-500/10 rounded-lg transition-all"
                                                    title="Duplicate Page"
                                                    aria-label={`Duplicate page ${page.title || 'Untitled'}`}
                                                >
                                                    <Copy className="w-4 h-4" />
                                                </button>
                                                {page.status === 'trash' ? (
                                                    <>
                                                        <button
                                                            onClick={() => restorePage(page.id)}
                                                            className="p-2 text-slate-500 hover:text-green-500 hover:bg-green-500/10 rounded-lg transition-all"
                                                            title="Restore from Trash"
                                                            aria-label={`Restore page ${page.title || 'Untitled'} from trash`}
                                                        >
                                                            <RotateCcw className="w-4 h-4" />
                                                        </button>
                                                        <button
                                                            onClick={() => openDeleteDialog([page.id], page.title || 'Untitled')}
                                                            className="p-2 text-slate-500 hover:text-red-600 hover:bg-red-600/10 rounded-lg transition-all"
                                                            title="Delete Permanently"
                                                            aria-label={`Delete page ${page.title || 'Untitled'} permanently`}
                                                        >
                                                            <Trash2 className="w-4 h-4" />
                                                        </button>
                                                    </>
                                                ) : (
                                                    <button
                                                        onClick={() => setPendingTrash({ id: page.id, label: page.title || 'Untitled' })}
                                                        className="p-2 text-slate-500 hover:text-red-400 hover:bg-red-400/10 rounded-lg transition-all"
                                                        title="Move to Trash"
                                                        aria-label={`Move page ${page.title || 'Untitled'} to trash`}
                                                    >
                                                        <Trash2 className="w-4 h-4" />
                                                    </button>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
                
                {/* Pagination */}
                {totalPages > 1 && (
                    <div className="p-4 border-t border-slate-200 bg-slate-50/50 flex items-center justify-between">
                        <div className="text-sm text-slate-500">
                            Showing {((currentPage - 1) * perPage) + 1} - {Math.min(currentPage * perPage, totalItems)} of {totalItems} pages
                        </div>
                        <div className="flex items-center gap-2">
                            <button
                                onClick={() => setCurrentPage(p => Math.max(1, p - 1))}
                                disabled={currentPage === 1}
                                className="px-3 py-1 bg-white border border-slate-200 rounded-md hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed font-bold text-sm"
                            >
                                Previous
                            </button>
                            <span className="text-sm font-medium text-slate-700">
                                Page {currentPage} of {totalPages}
                            </span>
                            <button
                                onClick={() => setCurrentPage(p => Math.min(totalPages, p + 1))}
                                disabled={currentPage === totalPages}
                                className="px-3 py-1 bg-white border border-slate-200 rounded-md hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed font-bold text-sm"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                )}
            </div>

            {/* Modal */}
            {isModalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="page-modal-title">
                    <div className="absolute inset-0 bg-slate-950/40 backdrop-blur-sm" onClick={requestCloseModal}></div>
                    <div className="relative bg-white rounded-3xl shadow-2xl w-full max-w-3xl overflow-hidden animate-in fade-in zoom-in-95 duration-200 my-8">
                        <div className="p-8 max-h-[80vh] overflow-y-auto">
                            <h2 id="page-modal-title" className="text-2xl font-bold text-slate-900 mb-1">
                                {editingPage ? 'Edit Page' : 'Create New Page'}
                            </h2>
                            <p className="text-slate-500 text-sm mb-6">
                                {editingPage ? 'Update the details for your page' : 'Enter the details for your new static page'}
                            </p>

                            <PageModalTabs activeTab={modalTab} setActiveTab={setModalTab} />

                            {editingPage && (
                                <div className="text-xs text-slate-400 mb-3">
                                    Autosave: {autosaveStatus === 'saving' ? 'Saving...' : autosaveStatus === 'saved' ? 'Saved' : autosaveStatus === 'error' ? 'Error' : 'Idle'}
                                </div>
                            )}

                            {errorMessage && (
                                <div className="p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm font-medium">
                                    {errorMessage}
                                </div>
                            )}

                            <div className="space-y-4 min-h-72">
                                {/* CONTENT TAB */}
                                {modalTab === 'content' && (
                                    <div className="space-y-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Title *</label>
                                            <input
                                                type="text"
                                                value={newPage.title}
                                                onChange={(e) => {
                                                    setNewPage({ ...newPage, title: e.target.value })
                                                    clearFieldError('title')
                                                }}
                                                placeholder="Enter page title..."
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium"
                                            />
                                            {validationErrors.title && (
                                                <div className="text-xs text-red-600 mt-1 ml-1">{validationErrors.title}</div>
                                            )}
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">
                                                <LinkIcon className="w-3 h-3 inline mr-1" />
                                                Slug (URL)
                                            </label>
                                            <input
                                                type="text"
                                                value={newPage.slug}
                                                onChange={(e) => {
                                                    setNewPage({ ...newPage, slug: e.target.value })
                                                    clearFieldError('slug')
                                                }}
                                                placeholder="page-url-slug"
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-mono text-sm"
                                            />
                                            <div className="flex flex-wrap items-center gap-2 mt-2 ml-1 text-xs">
                                                <span className={`${slugCheck.isUnique === false ? 'text-red-500' : 'text-slate-400'}`}>
                                                    {slugCheck.checking ? 'Checking slug...' : slugCheck.message}
                                                </span>
                                                {slugCheck.isUnique === true && (
                                                    <span className="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-semibold">Unique</span>
                                                )}
                                                {slugCheck.isUnique === false && (
                                                    <span className="px-2 py-0.5 rounded-full bg-red-100 text-red-700 font-semibold">Conflict</span>
                                                )}
                                                {slugCheck.isUnique === false && slugCheck.suggested && (
                                                    <button
                                                        type="button"
                                                        onClick={handleUseSuggestedSlug}
                                                        className="px-2 py-0.5 rounded-full bg-blue-600 text-white font-semibold hover:bg-blue-500"
                                                    >
                                                        Use {slugCheck.suggested}
                                                    </button>
                                                )}
                                            </div>
                                            {validationErrors.slug && (
                                                <div className="text-xs text-red-600 mt-1 ml-1">{validationErrors.slug}</div>
                                            )}
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Content</label>
                                            <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                                <div className="space-y-2">
                                                    <div className="flex items-center justify-between">
                                                        <p className="text-xs text-slate-400">Rich text editor with HTML support</p>
                                                        <button
                                                            type="button"
                                                            onClick={() => setShowHtmlSource(prev => !prev)}
                                                            className="text-xs font-semibold text-blue-600 hover:text-blue-500"
                                                        >
                                                            {showHtmlSource ? 'Hide HTML' : 'Show HTML'}
                                                        </button>
                                                    </div>
                                                    <div className="bg-white border border-slate-200 rounded-xl p-2">
                                                        <RichTextEditor
                                                            value={newPage.content}
                                                            onChange={(content) => setNewPage({ ...newPage, content })}
                                                        />
                                                    </div>
                                                    {showHtmlSource && (
                                                        <textarea
                                                            rows={6}
                                                            value={newPage.content}
                                                            onChange={(e) => setNewPage({ ...newPage, content: e.target.value })}
                                                            className="w-full bg-slate-900 text-slate-100 font-mono text-xs rounded-xl p-3 border border-slate-800"
                                                        ></textarea>
                                                    )}
                                                </div>
                                                <div className="space-y-2">
                                                    <div className="flex items-center justify-between">
                                                        <p className="text-xs text-slate-400">Live preview</p>
                                                        <div className="inline-flex rounded-lg border border-slate-200 overflow-hidden">
                                                            {(['desktop', 'tablet', 'mobile'] as const).map(device => (
                                                                <button
                                                                    key={device}
                                                                    type="button"
                                                                    onClick={() => setPreviewDevice(device)}
                                                                    className={`px-3 py-1 text-xs font-semibold ${previewDevice === device ? 'bg-slate-900 text-white' : 'bg-white text-slate-600'}`}
                                                                >
                                                                    {device}
                                                                </button>
                                                            ))}
                                                        </div>
                                                    </div>
                                                    <div className="bg-slate-50 border border-slate-200 rounded-xl p-4 overflow-auto">
                                                        <div
                                                            className="bg-white border border-slate-200 rounded-lg p-4 mx-auto"
                                                            style={{
                                                                maxWidth: previewDevice === 'mobile' ? '380px' : previewDevice === 'tablet' ? '820px' : '100%',
                                                                minHeight: '240px',
                                                                backgroundColor: newPage.page_bg_color || '#ffffff',
                                                                color: newPage.page_text_color || '#000000'
                                                            }}
                                                        >
                                                            {newPage.content ? (
                                                                <div dangerouslySetInnerHTML={{ __html: newPage.content }} />
                                                            ) : (
                                                                <p className="text-sm text-slate-400">Start writing to see a preview.</p>
                                                            )}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Excerpt (Summary)</label>
                                            <textarea
                                                rows={3}
                                                value={newPage.excerpt}
                                                onChange={(e) => setNewPage({ ...newPage, excerpt: e.target.value })}
                                                placeholder="Brief summary for search engines and listings..."
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium resize-none"
                                            ></textarea>
                                        </div>
                                    </div>
                                )}

                                {/* SEO TAB */}
                                {modalTab === 'seo' && (
                                    <div className="space-y-4">
                                        <div className="bg-blue-50 border border-blue-100 p-4 rounded-xl mb-4">
                                            <p className="text-xs text-blue-700 font-medium">💡 Tip: Add SEO metadata to improve search engine visibility and click-through rates</p>
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Meta Title (Page Title for SEO)</label>
                                            <input
                                                type="text"
                                                value={newPage.meta_title || ''}
                                                onChange={(e) => {
                                                    setNewPage({ ...newPage, meta_title: e.target.value })
                                                    clearFieldError('meta_title')
                                                }}
                                                placeholder={newPage.title || 'Auto-filled from Title'}
                                                maxLength={60}
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium"
                                            />
                                            <p className="text-xs text-slate-400 mt-1 ml-1">Optimal: 30-60 characters (Current: {(newPage.meta_title || '').length})</p>
                                            {validationErrors.meta_title && (
                                                <div className="text-xs text-red-600 mt-1 ml-1">{validationErrors.meta_title}</div>
                                            )}
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Meta Description</label>
                                            <textarea
                                                rows={2}
                                                value={newPage.meta_description || ''}
                                                onChange={(e) => {
                                                    setNewPage({ ...newPage, meta_description: e.target.value })
                                                    clearFieldError('meta_description')
                                                }}
                                                placeholder="Brief description that appears in search results..."
                                                maxLength={160}
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium resize-none"
                                            ></textarea>
                                            <p className="text-xs text-slate-400 mt-1 ml-1">Optimal: 50-160 characters (Current: {(newPage.meta_description || '').length})</p>
                                            {validationErrors.meta_description && (
                                                <div className="text-xs text-red-600 mt-1 ml-1">{validationErrors.meta_description}</div>
                                            )}
                                        </div>

                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Meta Keywords</label>
                                            <input
                                                type="text"
                                                value={newPage.meta_keywords || ''}
                                                onChange={(e) => setNewPage({ ...newPage, meta_keywords: e.target.value })}
                                                placeholder="keyword1, keyword2, keyword3"
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium"
                                            />
                                            <p className="text-xs text-slate-400 mt-1 ml-1">Separate keywords with commas</p>
                                        </div>
                                    </div>
                                )}

                                {/* DESIGN TAB */}
                                {modalTab === 'design' && (
                                    <div className="space-y-4">
                                        <div className="bg-purple-50 border border-purple-100 p-4 rounded-xl mb-4">
                                            <p className="text-xs text-purple-700 font-medium">🎨 Customize page appearance with colors</p>
                                        </div>

                                        <div className="grid grid-cols-2 gap-4">
                                            <div>
                                                <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Background Color</label>
                                                <div className="flex items-center gap-3">
                                                    <input
                                                        type="color"
                                                        value={newPage.page_bg_color || '#ffffff'}
                                                        onChange={(e) => setNewPage({ ...newPage, page_bg_color: e.target.value })}
                                                        className="w-20 h-12 cursor-pointer border border-slate-200 rounded-xl"
                                                    />
                                                    <input
                                                        type="text"
                                                        value={newPage.page_bg_color || '#ffffff'}
                                                        onChange={(e) => setNewPage({ ...newPage, page_bg_color: e.target.value })}
                                                        className="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-900 font-mono text-sm"
                                                    />
                                                </div>
                                            </div>

                                            <div>
                                                <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Text Color</label>
                                                <div className="flex items-center gap-3">
                                                    <input
                                                        type="color"
                                                        value={newPage.page_text_color || '#000000'}
                                                        onChange={(e) => setNewPage({ ...newPage, page_text_color: e.target.value })}
                                                        className="w-20 h-12 cursor-pointer border border-slate-200 rounded-xl"
                                                    />
                                                    <input
                                                        type="text"
                                                        value={newPage.page_text_color || '#000000'}
                                                        onChange={(e) => setNewPage({ ...newPage, page_text_color: e.target.value })}
                                                        className="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-900 font-mono text-sm"
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <div className="mt-6 p-8 rounded-xl border-2 border-dashed border-slate-200" style={{ backgroundColor: newPage.page_bg_color, color: newPage.page_text_color }}>
                                            <h3 className="font-bold text-lg mb-2">Page Title</h3>
                                            <p>This is how your page content will look with these colors.</p>
                                        </div>
                                    </div>
                                )}

                                {/* MEDIA TAB */}
                                {modalTab === 'media' && (
                                    <div className="space-y-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">
                                                <ImageIcon className="w-3 h-3 inline mr-1" />
                                                Featured Image
                                            </label>
                                            <div className="flex items-center gap-4">
                                                {featuredImageUrl ? (
                                                    <div className="relative">
                                                        <img src={featuredImageUrl} alt="Featured" className="w-40 h-40 object-cover rounded-xl border-2 border-slate-200" />
                                                        <button
                                                            onClick={() => {
                                                                setNewPage({ ...newPage, featured_image_id: null })
                                                                setFeaturedImageUrl(null)
                                                            }}
                                                            className="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1.5 hover:bg-red-600 shadow-lg"
                                                            aria-label="Remove featured image"
                                                            title="Remove featured image"
                                                        >
                                                            <Trash2 className="w-4 h-4" />
                                                        </button>
                                                    </div>
                                                ) : (
                                                    <div className="w-40 h-40 bg-slate-100 rounded-xl border-2 border-dashed border-slate-300 flex items-center justify-center">
                                                        <ImageIcon className="w-12 h-12 text-slate-300" />
                                                    </div>
                                                )}
                                                <div>
                                                    <input
                                                        ref={fileInputRef}
                                                        type="file"
                                                        accept="image/*"
                                                        onChange={handleImageUpload}
                                                        className="hidden"
                                                    />
                                                    <button
                                                        type="button"
                                                        onClick={() => fileInputRef.current?.click()}
                                                        disabled={uploadingImage}
                                                        className="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-xl transition-all disabled:opacity-50"
                                                    >
                                                        {uploadingImage ? 'Uploading...' : 'Choose Image'}
                                                    </button>
                                                    <p className="text-xs text-slate-400 mt-2">Recommended: 1200x800px</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div className="border-t border-slate-200 pt-4">
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Gallery</label>
                                            <div className="flex items-center gap-3 mb-4">
                                                <input
                                                    ref={galleryInputRef}
                                                    type="file"
                                                    accept="image/*"
                                                    multiple
                                                    onChange={(e) => handleGalleryUpload(e.target.files)}
                                                    className="hidden"
                                                />
                                                <button
                                                    type="button"
                                                    onClick={() => galleryInputRef.current?.click()}
                                                    disabled={galleryUploading}
                                                    className="px-4 py-2 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-slate-800 disabled:opacity-50"
                                                >
                                                    {galleryUploading ? 'Uploading...' : 'Add Images'}
                                                </button>
                                                <p className="text-xs text-slate-400">Drag to reorder</p>
                                            </div>
                                            {galleryItems.length ? (
                                                <GalleryManager
                                                    items={galleryItems}
                                                    onReorder={handleGalleryReorder}
                                                    onRemove={handleGalleryRemove}
                                                />
                                            ) : (
                                                <div className="text-sm text-slate-400">No gallery images yet.</div>
                                            )}
                                        </div>
                                    </div>
                                )}

                                {/* SECTIONS TAB */}
                                {modalTab === 'sections' && (
                                    <div className="space-y-4">
                                        <div className="space-y-3">
                                            <div>
                                                <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Quick Create from Template</label>
                                                <SectionTemplates onSelectTemplate={handleAddSectionFromTemplate} />
                                            </div>

                                            <div>
                                                <div className="flex items-center justify-between mb-3">
                                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest">Your Sections</label>
                                                    <button
                                                        type="button"
                                                        onClick={handleAddSection}
                                                        className="px-3 py-2 bg-green-600 hover:bg-green-500 text-white text-xs font-bold rounded-lg transition-all"
                                                    >
                                                        + Blank Section
                                                    </button>
                                                </div>

                                                {sections.length > 0 ? (
                                                    <SectionsManager
                                                        items={sections}
                                                        onReorder={handleReorderSections}
                                                        onRemove={handleRemoveSection}
                                                        onEdit={handleEditSection}
                                                        onDuplicate={handleDuplicateSection}
                                                        onToggleVisibility={handleToggleSectionVisibility}
                                                    />
                                                ) : (
                                                    <div className="text-center py-8 bg-slate-50 border border-dashed border-slate-300 rounded-xl">
                                                        <p className="text-sm text-slate-400">No sections yet</p>
                                                        <p className="text-xs text-slate-400 mt-1">Click "+ Blank Section" or choose a template to get started</p>
                                                    </div>
                                                )}

                                                <p className="text-xs text-slate-500 mt-3">💡 Drag sections to reorder • Click edit to customize • Use templates for faster creation</p>
                                            </div>
                                        </div>
                                    </div>
                                )}

                                {/* PUBLISHING TAB */}
                                {modalTab === 'publish' && (
                                    <div className="space-y-4">
                                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Status</label>
                                                <select
                                                    value={newPage.status}
                                                    onChange={(e) => setNewPage({ ...newPage, status: e.target.value })}
                                                    className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-bold"
                                                >
                                                    <option value="draft">Draft</option>
                                                    <option value="publish">Published</option>
                                                    <option value="private">Private</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Visibility</label>
                                                <select
                                                    value={newPage.visibility || 'publish'}
                                                    onChange={(e) => setNewPage({ ...newPage, visibility: e.target.value as any })}
                                                    className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-bold"
                                                >
                                                    <option value="publish">Public</option>
                                                    <option value="password">Password Protected</option>
                                                </select>
                                            </div>
                                        </div>

                                        {newPage.visibility === 'password' && (
                                            <div>
                                                <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Page Password</label>
                                                <input
                                                    type="password"
                                                    value={newPage.post_password || ''}
                                                    onChange={(e) => {
                                                        setNewPage({ ...newPage, post_password: e.target.value })
                                                        clearFieldError('post_password')
                                                    }}
                                                    placeholder="Enter password to protect this page"
                                                    className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-medium"
                                                />
                                                {validationErrors.post_password && (
                                                    <div className="text-xs text-red-600 mt-1 ml-1">{validationErrors.post_password}</div>
                                                )}
                                            </div>
                                        )}

                                        <div>
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-1.5 ml-1">Publish Date & Time</label>
                                            <input
                                                type="datetime-local"
                                                value={newPage.publish_date ? newPage.publish_date.slice(0, 16) : ''}
                                                onChange={(e) => setNewPage({ ...newPage, publish_date: e.target.value })}
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all"
                                            />
                                            <p className="text-xs text-slate-400 mt-1 ml-1">Leave blank to publish immediately</p>
                                        </div>

                                        <div className="border-t border-slate-200 pt-4">
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Comments</label>
                                            <label className="flex items-center gap-3 cursor-pointer">
                                                <input
                                                    type="checkbox"
                                                    checked={newPage.comment_status === 'open'}
                                                    onChange={(e) => setNewPage({ ...newPage, comment_status: e.target.checked ? 'open' : 'closed' })}
                                                    className="w-4 h-4 rounded cursor-pointer"
                                                />
                                                <span className="text-sm text-slate-700 font-medium">Allow comments on this page</span>
                                            </label>
                                        </div>

                                        <div className="border-t border-slate-200 pt-4">
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Page Hierarchy</label>
                                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label className="block text-xs font-bold text-slate-400 mb-1.5">Parent Page</label>
                                                    <select
                                                        value={newPage.parent_id}
                                                        onChange={(e) => setNewPage({ ...newPage, parent_id: Number(e.target.value) })}
                                                        className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                                                    >
                                                        <option value={0}>— No Parent —</option>
                                                        {allPages.filter(p => editingPage ? p.id !== editingPage.id : true).map(page => (
                                                            <option key={page.id} value={page.id}>{page.title}</option>
                                                        ))}
                                                    </select>
                                                </div>

                                                <div>
                                                    <label className="block text-xs font-bold text-slate-400 mb-1.5">Menu Order</label>
                                                    <input
                                                        type="number"
                                                        value={newPage.menu_order}
                                                        onChange={(e) => setNewPage({ ...newPage, menu_order: Number(e.target.value) })}
                                                        className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm"
                                                    />
                                                    <p className="text-xs text-slate-400 mt-1">Lower numbers appear first</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div className="border-t border-slate-200 pt-4">
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Template</label>
                                            <select
                                                value={newPage.template}
                                                onChange={(e) => setNewPage({ ...newPage, template: e.target.value })}
                                                className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                                            >
                                                {templates.map(tpl => (
                                                    <option key={tpl.value} value={tpl.value}>{tpl.label}</option>
                                                ))}
                                            </select>
                                        </div>

                                        <div className="border-t border-slate-200 pt-4">
                                            <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Revision History</label>
                                            {loadingRevisions ? (
                                                <div className="text-sm text-slate-400">Loading revisions...</div>
                                            ) : revisions.length ? (
                                                <div className="space-y-2">
                                                    {revisions.slice(0, 5).map(rev => (
                                                        <div key={rev.id} className="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                                                            <div>
                                                                <div className="text-sm font-semibold text-slate-700">{rev.author_name || (rev.author ? `User #${rev.author}` : 'Revision')}</div>
                                                                <div className="text-xs text-slate-400">{rev.date ? new Date(rev.date).toLocaleString() : 'Unknown date'}</div>
                                                            </div>
                                                            <div className="flex items-center gap-2">
                                                                <button
                                                                    onClick={() => setPendingRevisionRestore(rev.id)}
                                                                    className="text-xs font-semibold text-green-600 hover:text-green-500 px-2 py-1 bg-green-50 rounded hover:bg-green-100 transition-colors"
                                                                    aria-label={`Restore revision from ${rev.date ? new Date(rev.date).toLocaleString() : 'unknown date'}`}
                                                                >
                                                                    Restore
                                                                </button>
                                                                {rev.link && (
                                                                    <a
                                                                        href={rev.link}
                                                                        target="_blank"
                                                                        rel="noreferrer"
                                                                        className="text-xs font-semibold text-blue-600 hover:text-blue-500 px-2 py-1 bg-blue-50 rounded hover:bg-blue-100 transition-colors"
                                                                        aria-label={`View revision from ${rev.date ? new Date(rev.date).toLocaleString() : 'unknown date'} in new tab`}
                                                                    >
                                                                        View
                                                                    </a>
                                                                )}
                                                            </div>
                                                        </div>
                                                    ))}
                                                </div>
                                            ) : (
                                                <div className="text-sm text-slate-400">No revisions found.</div>
                                            )}
                                        </div>
                                    </div>
                                )}
                            </div>

                            <div className="mt-8 flex items-center gap-3">
                                <button
                                    onClick={requestCloseModal}
                                    className="flex-1 px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-all"
                                >
                                    Cancel
                                </button>
                                <button
                                    onClick={savePage}
                                    disabled={isProcessing || !newPage.title.trim()}
                                    className="flex-[2] px-4 py-3 bg-blue-600 hover:bg-blue-500 disabled:bg-blue-300 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20 flex items-center justify-center"
                                >
                                    {isProcessing ? (
                                        <div className="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                                    ) : (
                                        editingPage ? 'Update Page' : 'Create Page'
                                    )}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {confirmCloseOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="discard-modal-title">
                    <div className="absolute inset-0 bg-slate-950/40 backdrop-blur-sm" onClick={() => setConfirmCloseOpen(false)}></div>
                    <div className="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
                        <h3 id="discard-modal-title" className="text-lg font-bold text-slate-900">Discard changes?</h3>
                        <p className="text-sm text-slate-500 mt-2">You have unsaved changes. Are you sure you want to close this modal?</p>
                        <div className="mt-6 flex items-center gap-3">
                            <button
                                onClick={() => setConfirmCloseOpen(false)}
                                className="flex-1 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl"
                            >
                                Continue Editing
                            </button>
                            <button
                                onClick={() => {
                                    setConfirmCloseOpen(false)
                                    setIsModalOpen(false)
                                    // Navigate back to pages list if we came from a URL route
                                    if (action === 'new' || action === 'edit') {
                                        navigate('/dashboard/pages', { replace: true })
                                    }
                                }}
                                className="flex-1 px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-bold rounded-xl"
                            >
                                Discard
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {deleteDialogOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4" role="alertdialog" aria-modal="true" aria-labelledby="delete-modal-title">
                    <div className="absolute inset-0 bg-slate-950/40 backdrop-blur-sm" onClick={() => setDeleteDialogOpen(false)}></div>
                    <div className="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
                        <h3 id="delete-modal-title" className="text-lg font-bold text-slate-900">Delete page(s)?</h3>
                        <p className="text-sm text-slate-500 mt-2">You are about to delete: {deleteLabel}. This cannot be undone.</p>
                        {deleteError && (
                            <div className="mt-3 text-sm text-red-600 bg-red-50 border border-red-100 rounded-lg p-3">
                                {deleteError}
                            </div>
                        )}
                        <div className="mt-6 flex items-center gap-3">
                            <button
                                onClick={() => setDeleteDialogOpen(false)}
                                className="flex-1 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl"
                            >
                                Cancel
                            </button>
                            <button
                                onClick={confirmDelete}
                                disabled={isProcessing}
                                className="flex-1 px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-bold rounded-xl disabled:opacity-50"
                            >
                                {isProcessing ? 'Deleting...' : 'Delete'}
                            </button>
                        </div>
                    </div>
                </div>
            )}

            <ConfirmDialog
                open={pendingTrash !== null}
                title="Move Page to Trash?"
                message={pendingTrash ? `Move "${pendingTrash.label}" to trash?` : 'Move this page to trash?'}
                confirmLabel="Move to Trash"
                isDangerous
                onCancel={() => setPendingTrash(null)}
                onConfirm={() => {
                    const target = pendingTrash
                    setPendingTrash(null)
                    if (target) {
                        void trashPage(target.id)
                    }
                }}
            />

            <ConfirmDialog
                open={pendingRevisionRestore !== null}
                title="Restore Revision?"
                message="Current changes will be replaced by the selected revision."
                confirmLabel="Restore"
                onCancel={() => setPendingRevisionRestore(null)}
                onConfirm={() => {
                    const revisionId = pendingRevisionRestore
                    setPendingRevisionRestore(null)
                    if (revisionId !== null) {
                        void restoreRevision(revisionId)
                    }
                }}
            />

            {sectionEditModalOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="section-modal-title">
                    <div className="absolute inset-0 bg-slate-950/40 backdrop-blur-sm" onClick={() => setSectionEditModalOpen(false)}></div>
                    <div className="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto p-8">
                        <div className="flex items-center justify-between mb-6">
                            <h3 id="section-modal-title" className="text-lg font-bold text-slate-900">Edit Section</h3>
                            <button
                                onClick={() => setSectionEditModalOpen(false)}
                                className="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-all"
                                aria-label="Close section editor"
                                title="Close"
                            >
                                <X className="w-5 h-5" />
                            </button>
                        </div>

                        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            {/* Content Editor */}
                            <div className="lg:col-span-2 space-y-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Section Title</label>
                                    <input
                                        type="text"
                                        value={sectionTitle}
                                        onChange={(e) => setSectionTitle(e.target.value)}
                                        placeholder="Enter section title"
                                        className="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:bg-white transition-all font-bold"
                                    />
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Content</label>
                                    <RichTextEditor
                                        value={sectionContent}
                                        onChange={setSectionContent}
                                    />
                                </div>
                            </div>

                            {/* Styling Options */}
                            <div className="space-y-4 lg:border-l lg:border-slate-200 lg:pl-6">
                                <h4 className="font-bold text-slate-900">Styling</h4>

                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Background Color</label>
                                    <div className="flex items-center gap-3">
                                        <input
                                            type="color"
                                            value={sectionBgColor}
                                            onChange={(e) => setSectionBgColor(e.target.value)}
                                            className="w-16 h-12 cursor-pointer border border-slate-200 rounded-xl"
                                        />
                                        <input
                                            type="text"
                                            value={sectionBgColor}
                                            onChange={(e) => setSectionBgColor(e.target.value)}
                                            className="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-900 font-mono text-sm"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Text Color</label>
                                    <div className="flex items-center gap-3">
                                        <input
                                            type="color"
                                            value={sectionTextColor}
                                            onChange={(e) => setSectionTextColor(e.target.value)}
                                            className="w-16 h-12 cursor-pointer border border-slate-200 rounded-xl"
                                        />
                                        <input
                                            type="text"
                                            value={sectionTextColor}
                                            onChange={(e) => setSectionTextColor(e.target.value)}
                                            className="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-900 font-mono text-sm"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Padding</label>
                                    <div className="flex items-center gap-3">
                                        <input
                                            type="range"
                                            min="0"
                                            max="60"
                                            value={sectionPadding}
                                            onChange={(e) => setSectionPadding(e.target.value)}
                                            className="flex-1 cursor-pointer"
                                        />
                                        <input
                                            type="number"
                                            min="0"
                                            max="60"
                                            value={sectionPadding}
                                            onChange={(e) => setSectionPadding(e.target.value)}
                                            className="w-16 bg-slate-50 border border-slate-200 rounded-xl px-2 py-2 text-slate-900 text-sm"
                                        />
                                        <span className="text-xs text-slate-500">px</span>
                                    </div>
                                </div>

                                {/* Preview */}
                                <div className="border-t border-slate-200 pt-4">
                                    <label className="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Preview</label>
                                    <div
                                        style={{
                                            backgroundColor: sectionBgColor,
                                            color: sectionTextColor,
                                            padding: `${sectionPadding}px`
                                        }}
                                        className="rounded-lg border border-slate-200 min-h-[120px]"
                                    >
                                        <h5 className="font-bold mb-2">{sectionTitle || 'Section Title'}</h5>
                                        <p className="text-sm line-clamp-3">
                                            {sectionContent.replace(/<[^>]*>/g, '').substring(0, 80) || 'Section content preview...'}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="mt-6 flex items-center gap-3">
                            <button
                                onClick={() => setSectionEditModalOpen(false)}
                                className="flex-1 px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-all"
                            >
                                Cancel
                            </button>
                            <button
                                onClick={handleSaveSection}
                                className="flex-[2] px-4 py-3 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20"
                            >
                                Save Section
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    )
}

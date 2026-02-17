import { useEffect, useState } from 'react'
import {
    Menu as MenuIcon, Check, Layout as LayoutIcon, Trash2,
    ExternalLink, FileText, Globe, Loader2, Save, ChevronDown, List, Zap,
    Copy, Sparkles, AlertCircle, Tag, Eye, Search, GripVertical, Smile,
    AlertTriangle, CheckCircle, XCircle, Undo2
} from 'lucide-react'
import EmojiPicker from 'emoji-picker-react'
import { Toaster, toast } from 'react-hot-toast'
import type { DragEndEvent } from '@dnd-kit/core'
import {
    DndContext,
    closestCenter,
    KeyboardSensor,
    PointerSensor,
    useSensor,
    useSensors,
} from '@dnd-kit/core'
import {
    arrayMove,
    SortableContext,
    sortableKeyboardCoordinates,
    verticalListSortingStrategy,
} from '@dnd-kit/sortable'
import { useSortable } from '@dnd-kit/sortable'
import { CSS } from '@dnd-kit/utilities'

// Draggable MenuItem Component
function DraggableMenuItem({ item, onEdit, onRemove }: any) {
    const {
        attributes,
        listeners,
        setNodeRef,
        transform,
        transition,
        isDragging,
    } = useSortable({ id: item.id })

    const style = {
        transform: CSS.Transform.toString(transform),
        transition,
        opacity: isDragging ? 0.5 : 1,
    }

    return (
        <div
            ref={setNodeRef}
            style={style}
            className={`group flex items-center bg-white border-2 border-slate-100 rounded-[1.5rem] p-4 pr-6 transition-all hover:border-blue-200 hover:shadow-lg hover:shadow-blue-500/5 animate-in slide-in-from-left-4 duration-500 ${
                isDragging ? 'ring-2 ring-blue-500 ring-offset-2' : ''
            }`}
        >
            {/* Drag Handle */}
            <div
                {...attributes}
                {...listeners}
                className="cursor-grab active:cursor-grabbing p-2 text-slate-300 hover:text-blue-600 mr-2"
                title="Drag to reorder"
            >
                <GripVertical className="w-5 h-5" />
            </div>

            {/* Content */}
            <div className="flex-1 flex items-center gap-5 min-w-0">
                <div
                    className={`
                        w-12 h-12 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110 shadow-sm flex-shrink-0
                        ${item.object === 'page' ? 'bg-indigo-50 text-indigo-500' :
                            item.object === 'post' ? 'bg-emerald-50 text-emerald-500' :
                                'bg-amber-50 text-amber-500'}
                    `}
                >
                    {item.icon ? (
                        <span className="text-lg">{item.icon}</span>
                    ) : (
                        <>
                            {item.object === 'page' ? <LayoutIcon className="w-6 h-6" /> :
                                item.object === 'post' ? <FileText className="w-6 h-6" /> :
                                    <ExternalLink className="w-6 h-6" />}
                        </>
                    )}
                </div>
                <div className="min-w-0 flex-1">
                    <span className="text-base font-black text-slate-800 block truncate leading-tight">{item.title}</span>
                    <div className="flex items-center gap-2 mt-1 flex-wrap">
                        <span className="text-[10px] font-black text-slate-300 uppercase tracking-widest">{item.type}</span>
                        {item.visibility !== 'public' && (
                            <span className="px-2 py-0.5 bg-amber-100 text-amber-600 rounded-md text-[9px] font-black uppercase flex items-center gap-1">
                                <Eye className="w-3 h-3" /> {item.visibility}
                            </span>
                        )}
                        {item.isNew && (
                            <span className="px-2 py-0.5 bg-blue-100 text-blue-600 rounded-md text-[9px] font-black uppercase">Pending</span>
                        )}
                    </div>
                </div>
            </div>

            {/* Actions */}
            <div className="flex items-center gap-2">
                <button
                    onClick={() => onEdit(item)}
                    className="p-2 text-slate-300 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all"
                    title="Edit item properties"
                >
                    <Tag className="w-4 h-4" />
                </button>
                <button
                    onClick={() => onRemove(item.id)}
                    className="p-2 text-slate-300 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all"
                    title="Remove item"
                >
                    <Trash2 className="w-4 h-4" />
                </button>
            </div>
        </div>
    )
}

// Toast Notification Handler
const showToast = (message: string, type: 'success' | 'error' | 'info' = 'info') => {
    const icon = type === 'success' ? <CheckCircle className="w-5 h-5" /> :
        type === 'error' ? <XCircle className="w-5 h-5" /> :
            <AlertCircle className="w-5 h-5" />

    toast.custom(() => (
        <div className={`
            flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-white font-bold
            ${type === 'success' ? 'bg-emerald-500' :
                type === 'error' ? 'bg-red-500' :
                    'bg-blue-500'}
            animate-in slide-in-from-right duration-300
        `}>
            {icon}
            {message}
        </div>
    ))
}

// Confirmation Dialog Component
function ConfirmDialog({ title, message, onConfirm, onCancel, isDangerous = false }: any) {
    return (
        <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-[9999] animate-in fade-in duration-300">
            <div className="bg-white rounded-3xl p-8 max-w-md w-full animate-in zoom-in-95 duration-300">
                <div className="flex items-start gap-4 mb-6">
                    {isDangerous ? (
                        <AlertTriangle className="w-6 h-6 text-red-500 flex-shrink-0 mt-1" />
                    ) : (
                        <AlertCircle className="w-6 h-6 text-blue-500 flex-shrink-0 mt-1" />
                    )}
                    <div>
                        <h3 className={`text-xl font-black ${isDangerous ? 'text-red-900' : 'text-slate-900'}`}>{title}</h3>
                        <p className="text-sm text-slate-600 mt-2">{message}</p>
                    </div>
                </div>
                <div className="flex gap-3">
                    <button
                        onClick={onCancel}
                        className="flex-1 px-6 py-3 border border-slate-200 rounded-2xl font-bold text-slate-700 hover:bg-slate-50 transition-all"
                    >
                        Cancel
                    </button>
                    <button
                        onClick={onConfirm}
                        className={`flex-1 px-6 py-3 text-white rounded-2xl font-bold transition-all ${
                            isDangerous ? 'bg-red-600 hover:bg-red-700' : 'bg-blue-600 hover:bg-blue-700'
                        }`}
                    >
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    )
}

// Menu Preview Modal
function MenuPreviewModal({ menu, items, onClose }: any) {
    return (
        <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 animate-in fade-in duration-300">
            <div className="bg-white rounded-3xl p-8 max-w-2xl w-full max-h-96 overflow-y-auto animate-in zoom-in-95 duration-300">
                <h3 className="text-2xl font-black text-slate-900 mb-6">Menu Preview: {menu.name}</h3>
                <nav className="space-y-2 bg-slate-50 p-6 rounded-2xl mb-6">
                    <ul className="space-y-1">
                        {items.length === 0 ? (
                            <li className="text-slate-500 italic">This menu has no items</li>
                        ) : (
                            items.map((item: any) => (
                                <li
                                    key={item.id}
                                    className={`flex items-center gap-3 px-4 py-2 rounded-lg transition-all ${
                                        item.visibility === 'public' ? 'hover:bg-slate-200' : 'opacity-50 cursor-not-allowed'
                                    }`}
                                >
                                    {item.icon && <span>{item.icon}</span>}
                                    <span className="font-bold text-slate-800">{item.title}</span>
                                    {item.visibility !== 'public' && (
                                        <span className="ml-auto text-[10px] px-2 py-1 bg-amber-100 text-amber-700 rounded font-bold">
                                            {item.visibility}
                                        </span>
                                    )}
                                </li>
                            ))
                        )}
                    </ul>
                </nav>
                <button
                    onClick={onClose}
                    className="w-full px-6 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 transition-all"
                >
                    Close
                </button>
            </div>
        </div>
    )
}

export default function MenuManager() {
    // Data state
    const [menus, setMenus] = useState<any[]>([])
    const [availablePages, setAvailablePages] = useState<any[]>([])
    const [availablePosts, setAvailablePosts] = useState<any[]>([])
    const [themeLocations, setThemeLocations] = useState<any[]>([])
    const [presets, setPresets] = useState<any[]>([])
    const [currentBlogId, setCurrentBlogId] = useState<number>(0)

    // UI state
    const [loading, setLoading] = useState(true)
    const [loadError, setLoadError] = useState<string | null>(null)
    const [selectedMenuId, setSelectedMenuId] = useState<number | 'new'>(0)
    const [menuData, setMenuData] = useState<any>(null)
    const [items, setItems] = useState<any[]>([])
    const [itemsLoading, setItemsLoading] = useState(false)
    const [removedItemIds, setRemovedItemIds] = useState<number[]>([])

    // New state
    const [searchPages, setSearchPages] = useState('')
    const [searchPosts, setSearchPosts] = useState('')
    const [showEmojiPicker, setShowEmojiPicker] = useState(false)
    const [emojiPickerFor, setEmojiPickerFor] = useState<'custom' | 'edit' | null>(null)
    const [showConfirm, setShowConfirm] = useState<{ type: string; data: any } | null>(null)
    const [showPreview, setShowPreview] = useState(false)
    const [undoStack, setUndoStack] = useState<{ items: any[]; removedItemIds: number[] }[]>([])

    // Accordion state
    const [openAccordion, setOpenAccordion] = useState<string | null>('pages')
    const [showPresetsModal, setShowPresetsModal] = useState(false)
    const [showCloneModal, setShowCloneModal] = useState(false)

    // Add item form state
    const [customLink, setCustomLink] = useState({ title: '', url: 'https://', icon: '', target: '' })
    const [selectedPages, setSelectedPages] = useState<number[]>([])
    const [selectedPosts, setSelectedPosts] = useState<number[]>([])
    const [editingItem, setEditingItem] = useState<any>(null)
    const [showItemEditor, setShowItemEditor] = useState(false)

    // Locations assignment state
    const [selectedLocations, setSelectedLocations] = useState<string[]>([])
    const [isAutoAddEnabled, setIsAutoAddEnabled] = useState(false)

    // Clone state
    const [cloneName, setCloneName] = useState('')
    const [cloning, setCloning] = useState(false)

    // DnD Sensors
    const sensors = useSensors(
        useSensor(PointerSensor),
        useSensor(KeyboardSensor, { coordinateGetter: sortableKeyboardCoordinates })
    )

    useEffect(() => {
        init()
    }, [])

    // Keyboard shortcuts
    useEffect(() => {
        const handleKeyPress = (e: KeyboardEvent) => {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault()
                if (menuData?.name && selectedMenuId !== 0) {
                    saveMenu()
                    showToast('Menu saved with keyboard shortcut!', 'success')
                }
            }
            // Ctrl/Cmd + Z to undo
            if ((e.ctrlKey || e.metaKey) && e.key === 'z' && undoStack.length > 0) {
                e.preventDefault()
                undoLastAction()
            }
        }

        window.addEventListener('keydown', handleKeyPress)
        return () => window.removeEventListener('keydown', handleKeyPress)
    }, [menuData, selectedMenuId, undoStack, items, removedItemIds])

    useEffect(() => {
        if (selectedMenuId && selectedMenuId !== 'new') {
            fetchMenuDetails(selectedMenuId as number)
        } else if (selectedMenuId === 'new') {
            setMenuData({ name: '', term_id: 'new' })
            setItems([])
            setSelectedLocations([])
            setIsAutoAddEnabled(false)
            setRemovedItemIds([])
            setUndoStack([])
        }
    }, [selectedMenuId])

    const init = async () => {
        setLoading(true)
        setLoadError(null)
        try {
            const [menusRes, pagesRes, postsRes, locsRes, presetsRes] = await Promise.all([
                fetch((window as any).WPFD.api + 'wpfd/v1/menus', { headers: { 'X-WP-Nonce': (window as any).WPFD.nonce } }),
                fetch((window as any).WPFD.api + 'wpfd/v1/pages', { headers: { 'X-WP-Nonce': (window as any).WPFD.nonce } }),
                fetch((window as any).WPFD.api + 'wpfd/v1/posts', { headers: { 'X-WP-Nonce': (window as any).WPFD.nonce } }),
                fetch((window as any).WPFD.api + 'wpfd/v1/menus/locations', { headers: { 'X-WP-Nonce': (window as any).WPFD.nonce } }),
                fetch((window as any).WPFD.api + 'wpfd/v1/menus/presets', { headers: { 'X-WP-Nonce': (window as any).WPFD.nonce } })
            ])

            // Check for permission errors
            if (!menusRes.ok) {
                const error = await menusRes.json()
                throw new Error(error.message || `Failed to fetch menus (Status: ${menusRes.status})`)
            }

            const menusData = await menusRes.json()
            const menusArr = Array.isArray(menusData) ? menusData : []
            setMenus(menusArr)

            const pagesData = await pagesRes.json()
            console.log('📄 Pages API response:', pagesData)
            const pagesArray = Array.isArray(pagesData) ? pagesData : (pagesData?.items || [])
            console.log(`✅ Loaded ${pagesArray.length} pages`)
            setAvailablePages(pagesArray)

            const postsData = await postsRes.json()
            console.log('📝 Posts API response:', postsData)
            const postsArray = Array.isArray(postsData) ? postsData : (postsData?.items || [])
            console.log(`✅ Loaded ${postsArray.length} posts`)
            setAvailablePosts(postsArray)

            const locsResponse = await locsRes.json()
            setThemeLocations(Array.isArray(locsResponse.locations) ? locsResponse.locations : [])
            setCurrentBlogId(locsResponse.current_blog_id || 0)

            const presetsData = await presetsRes.json()
            setPresets(Array.isArray(presetsData) ? presetsData : [])

            if (menusArr.length > 0 && selectedMenuId === 0) {
                setSelectedMenuId(menusArr[0].term_id)
            }
            showToast('Menu data loaded', 'success')
        } catch (err: any) {
            console.error('Error initializing menu manager:', err)
            setLoadError(err.message || 'Failed to load menu data. Please check your permissions and try again.')
            showToast(err.message || 'Failed to load menu data', 'error')
        } finally {
            setLoading(false)
        }
    }

    const fetchMenuDetails = async (menuId: number) => {
        setItemsLoading(true)
        try {
            const [itemsRes, locsRes] = await Promise.all([
                fetch((window as any).WPFD.api + `wpfd/v1/menus/${menuId}/items`, { headers: { 'X-WP-Nonce': (window as any).WPFD.nonce } }),
                fetch((window as any).WPFD.api + 'wpfd/v1/menus/locations', { headers: { 'X-WP-Nonce': (window as any).WPFD.nonce } })
            ])

            const data = await itemsRes.json()
            const locsResponse = await locsRes.json()

            // Enhanced error handling with detailed logging
            if (data.code || !itemsRes.ok) {
                console.error('Failed to load menu items:', {
                    menuId,
                    status: itemsRes.status,
                    error: data,
                    url: (window as any).WPFD.api + `wpfd/v1/menus/${menuId}/items`
                })
                
                if (data.code === 'menu_not_found') {
                    showToast('⚠️ Menu exists but items cannot be loaded. Check console for details.', 'error')
                } else {
                    showToast(data.message || 'Failed to load menu', 'error')
                }
                
                // Still set empty items so user can add new ones
                setItems([])
                setRemovedItemIds([])
                setUndoStack([])
            } else {
                const itemsArray = Array.isArray(data) ? data : []
                console.log(`✅ Loaded ${itemsArray.length} menu items for menu ${menuId}`)
                setItems(itemsArray)
                setRemovedItemIds([])
                setUndoStack([])
            }

            const locs = Array.isArray(locsResponse.locations) ? locsResponse.locations : []
            const autoAdds = Array.isArray(locsResponse.auto_add_menus) ? locsResponse.auto_add_menus : []

            setThemeLocations(locs)

            const currentMenu = menus.find(m => m.term_id === menuId)
            setMenuData(currentMenu || { name: 'Unknown Menu', term_id: menuId })

            const assignedLocs = locs
                .filter((loc: any) => loc.menu_id === menuId)
                .map((loc: any) => loc.slug)

            setSelectedLocations(assignedLocs)
            setIsAutoAddEnabled(autoAdds.includes(menuId))
        } catch (err) {
            console.error('Error fetching menu items:', err)
            showToast('Failed to fetch menu items', 'error')
            // Set empty items so user can still work with the menu
            setItems([])
        } finally {
            setItemsLoading(false)
        }
    }

    const handleAddCustomLink = () => {
        if (!customLink.title || !customLink.url) {
            showToast('Please enter both title and URL', 'error')
            return
        }
        const tempId = 'new-' + Date.now()
        const newItem = {
            title: customLink.title,
            url: customLink.url,
            id: tempId,
            isNew: true,
            object: 'custom',
            type: 'Custom Link',
            icon: customLink.icon,
            target: customLink.target,
            visibility: 'public'
        }
        setUndoStack([...undoStack, { items: [...items], removedItemIds: [...removedItemIds] }])
        setItems([...items, newItem])
        setCustomLink({ title: '', url: 'https://', icon: '', target: '' })
        showToast('Custom link added', 'success')
    }

    const handleAddSelectedItems = (type: 'page' | 'post') => {
        const selectedIds = type === 'page' ? selectedPages : selectedPosts
        const sourceData = type === 'page' ? availablePages : availablePosts

        if (selectedIds.length === 0) {
            showToast(`Please select at least one ${type}`, 'error')
            return
        }

        const newItems = sourceData
            .filter(item => selectedIds.includes(item.id))
            .map(item => ({
                id: 'new-' + Date.now() + Math.random(),
                title: item.title,
                url: '',
                type: type === 'page' ? 'Page' : 'Post',
                object: type,
                object_id: item.id,
                isNew: true,
                icon: '',
                target: '',
                visibility: 'public'
            }))

        setUndoStack([...undoStack, { items: [...items], removedItemIds: [...removedItemIds] }])
        setItems([...items, ...newItems])
        if (type === 'page') setSelectedPages([])
        else setSelectedPosts([])
        showToast(`${newItems.length} ${type}(s) added to menu`, 'success')
    }

    const removeItem = (id: any) => {
        const target = items.find(item => item.id === id)
        if (target && !target.isNew && typeof target.id === 'number') {
            setRemovedItemIds((prev) => prev.includes(target.id) ? prev : [...prev, target.id])
        }
        setUndoStack([...undoStack, { items: [...items], removedItemIds: [...removedItemIds] }])
        setItems(items.filter(item => item.id !== id))
        showToast('Item removed', 'success')
    }

    const undoLastAction = () => {
        if (undoStack.length === 0) return
        const previousState = undoStack[undoStack.length - 1]
        setItems(previousState.items)
        setRemovedItemIds(previousState.removedItemIds)
        setUndoStack(undoStack.slice(0, -1))
        showToast('Action undone', 'info')
    }

    const editItem = (item: any) => {
        setEditingItem({ ...item })
        setShowItemEditor(true)
    }

    const saveItemEdits = () => {
        if (!editingItem) return
        const updatedItems = items.map(item =>
            item.id === editingItem.id ? editingItem : item
        )
        setUndoStack([...undoStack, { items: [...items], removedItemIds: [...removedItemIds] }])
        setItems(updatedItems)
        setShowItemEditor(false)
        setEditingItem(null)
        showToast('Item updated', 'success')
    }

    const handleDragEnd = (event: DragEndEvent) => {
        const { active, over } = event

        if (over && active.id !== over.id) {
            const oldIndex = items.findIndex(item => item.id === active.id)
            const newIndex = items.findIndex(item => item.id === over.id)

            setUndoStack([...undoStack, { items: [...items], removedItemIds: [...removedItemIds] }])
            const newItems = arrayMove(items, oldIndex, newIndex)
            setItems(newItems)
            showToast('Items reordered', 'success')
        }
    }

    const deleteMenu = async () => {
        if (typeof selectedMenuId !== 'number') return
        try {
            await fetch((window as any).WPFD.api + `wpfd/v1/menus/${selectedMenuId}`, {
                method: 'DELETE',
                headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
            })
            showToast('Menu deleted successfully', 'success')
            init()
        } catch (err) {
            console.error('Error deleting menu:', err)
            showToast('Failed to delete menu', 'error')
        }
    }

    const cloneMenu = async () => {
        if (!cloneName || typeof selectedMenuId !== 'number') return
        setCloning(true)
        try {
            const res = await fetch((window as any).WPFD.api + `wpfd/v1/menus/${selectedMenuId}/clone`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                body: JSON.stringify({ name: cloneName }),
            })
            const data = await res.json()
            if (data.id) {
                showToast(`Menu cloned successfully with ${data.items_count} items!`, 'success')
                setCloneName('')
                setShowCloneModal(false)
                init()
            } else {
                showToast(data.message || 'Failed to clone menu', 'error')
            }
        } catch (err) {
            console.error('Error cloning menu:', err)
            showToast('Failed to clone menu', 'error')
        } finally {
            setCloning(false)
        }
    }

    const applyPreset = async (presetId: string) => {
        const menuName = prompt('Enter name for new menu:', 'New Menu')
        if (!menuName) return

        try {
            const res = await fetch((window as any).WPFD.api + 'wpfd/v1/menus/apply-preset', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                body: JSON.stringify({ preset_id: presetId, menu_name: menuName }),
            })
            const data = await res.json()
            if (data.id) {
                showToast(`Menu created from preset with ${data.items_count} items!`, 'success')
                setShowPresetsModal(false)
                init()
            } else {
                showToast(data.message || 'Failed to create menu from preset', 'error')
            }
        } catch (err) {
            console.error('Error applying preset:', err)
            showToast('Failed to apply preset', 'error')
        }
    }

    const saveMenu = async () => {
        if (!menuData?.name) {
            showToast('Please enter a menu name', 'error')
            return
        }

        try {
            let menuId = selectedMenuId

            if (menuId === 'new') {
                const res = await fetch((window as any).WPFD.api + 'wpfd/v1/menus', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                    body: JSON.stringify({ name: menuData.name }),
                })
                const data = await res.json()
                if (data.id) {
                    menuId = data.id
                } else {
                    throw new Error('Failed to create menu')
                }
            }

            // Delete removed items from the database
            // Note: 404 errors are expected and handled gracefully when:
            // - Items were deleted in a previous operation
            // - Items were removed before being saved (temporary IDs)
            // - Items were deleted by another user/session
            // Track deletion results for better feedback
            let deletedCount = 0
            let skippedCount = 0
            
            for (const removedId of removedItemIds) {
                // Skip if not a valid number (safety check)
                if (!removedId || isNaN(Number(removedId))) {
                    continue
                }
                
                try {
                    const response = await fetch((window as any).WPFD.api + `wpfd/v1/menus/${menuId}/items/${removedId}`, {
                        method: 'DELETE',
                        headers: { 'X-WP-Nonce': (window as any).WPFD.nonce },
                    })
                    
                    if (response.ok) {
                        deletedCount++
                    } else if (response.status === 404) {
                        // Item already deleted or never existed - this is fine
                        skippedCount++
                    } else {
                        // Actual error that needs attention
                        console.error(`Failed to delete menu item ${removedId}:`, response.status)
                    }
                } catch (err) {
                    console.error(`Network error deleting menu item ${removedId}:`, err)
                }
            }
            
            // Provide feedback on deletions if any occurred
            if (deletedCount > 0) {
                console.log(`✅ Deleted ${deletedCount} menu item(s)`)
            }
            if (skippedCount > 0) {
                // Silent - these are expected when items were already removed
                // Only log in development for debugging
                if (process.env.NODE_ENV === 'development') {
                    console.debug(`ℹ️ Skipped ${skippedCount} already-deleted item(s)`)
                }
            }

            // Create new items and collect their real IDs
            const itemIdMap = new Map()
            for (const item of items) {
                const payload = {
                    title: item.title,
                    url: item.url,
                    type: item.object === 'custom' ? 'custom' : 'post_type',
                    object: item.object,
                    object_id: item.object_id,
                    parent_id: item.parent ? Number(item.parent) : 0,
                    icon: item.icon || '',
                    visibility: item.visibility || 'public',
                    target: item.target || '',
                    classes: item.classes || ''
                }

                if (item.isNew) {
                    const res = await fetch((window as any).WPFD.api + `wpfd/v1/menus/${menuId}/items`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                        body: JSON.stringify(payload),
                    })
                    const data = await res.json()
                    if (data.id) {
                        itemIdMap.set(item.id, data.id)
                    }
                } else {
                    const res = await fetch((window as any).WPFD.api + `wpfd/v1/menus/${menuId}/items`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                        body: JSON.stringify({ ...payload, item_id: item.id }),
                    })
                    const data = await res.json()
                    if (data.id || item.id) {
                        itemIdMap.set(item.id, data.id || item.id)
                    }
                }
            }

            // Reorder items using real database IDs
            const orders = items.map((item, i) => ({ 
                id: itemIdMap.get(item.id), 
                order: i + 1 
            })).filter(o => o.id) // Only include items with valid IDs
            
            if (orders.length > 0) {
                await fetch((window as any).WPFD.api + `wpfd/v1/menus/${menuId}/items/reorder`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                    body: JSON.stringify({ orders }),
                })
            }

            // Assign/unassign menu to/from theme locations
            // This ensures proper toggle behavior - unchecking a location will remove the menu from it
            for (const loc of themeLocations) {
                const isSelected = selectedLocations.includes(loc.slug)
                const isCurrentlyAssigned = loc.menu_id === menuId
                
                // Only make API call if state needs to change
                if (isSelected && !isCurrentlyAssigned) {
                    // Assign menu to this location
                    await fetch((window as any).WPFD.api + 'wpfd/v1/menus/assign', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                        body: JSON.stringify({ location: loc.slug, menu_id: menuId }),
                    })
                } else if (!isSelected && isCurrentlyAssigned) {
                    // Unassign menu from this location (set to 0)
                    await fetch((window as any).WPFD.api + 'wpfd/v1/menus/assign', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                        body: JSON.stringify({ location: loc.slug, menu_id: 0 }),
                    })
                }
            }

            await fetch((window as any).WPFD.api + `wpfd/v1/menus/${menuId}/auto-add`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': (window as any).WPFD.nonce },
                body: JSON.stringify({ enabled: isAutoAddEnabled }),
            })

            showToast('Menu saved successfully!', 'success')
            setRemovedItemIds([])
            init()
            setSelectedMenuId(menuId as number)

        } catch (err) {
            console.error('Error saving menu:', err)
            showToast('Failed to save menu. Check console for details.', 'error')
        }
    }

    const filteredPages = availablePages.filter(p =>
        p.title.toLowerCase().includes(searchPages.toLowerCase())
    )

    const filteredPosts = availablePosts.filter(p =>
        p.title.toLowerCase().includes(searchPosts.toLowerCase())
    )

    if (loading) return (
        <div className="flex flex-col items-center justify-center min-h-[500px] space-y-4">
            <Loader2 className="w-12 h-12 text-blue-600 animate-spin" />
            <p className="text-slate-500 font-bold animate-pulse">Loading Menu Builder...</p>
        </div>
    )

    if (loadError) return (
        <div className="flex flex-col items-center justify-center min-h-[500px] space-y-4 p-8">
            <div className="bg-red-50 border-2 border-red-200 rounded-2xl p-8 max-w-2xl w-full">
                <div className="flex items-start gap-4 mb-4">
                    <AlertCircle className="w-8 h-8 text-red-600 flex-shrink-0" />
                    <div>
                        <h2 className="text-xl font-bold text-red-900 mb-2">Failed to Load Menu Manager</h2>
                        <p className="text-red-700 mb-4">{loadError}</p>
                        <div className="space-y-2 text-sm text-red-600">
                            <p><strong>Possible reasons:</strong></p>
                            <ul className="list-disc pl-5 space-y-1">
                                <li>You don't have permission to manage menus</li>
                                <li>Your session may have expired</li>
                                <li>API endpoint may be unavailable</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div className="flex gap-3">
                    <button
                        onClick={() => init()}
                        className="px-6 py-3 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700 transition-all"
                    >
                        Retry
                    </button>
                    <button
                        onClick={() => window.location.href = (window as any).WPFD.base}
                        className="px-6 py-3 bg-slate-200 text-slate-700 rounded-xl font-bold hover:bg-slate-300 transition-all"
                    >
                        Back to Dashboard
                    </button>
                </div>
            </div>
        </div>
    )

    return (
        <>
            <Toaster position="top-right" />

            <div className="max-w-7xl mx-auto space-y-8 p-1 sm:p-4 animate-in fade-in duration-700">
                {/* Info Banner for Multisite */}
                {currentBlogId > 1 && (
                    <div className="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-start gap-3">
                        <AlertCircle className="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" />
                        <div>
                            <p className="text-sm font-bold text-blue-900">Subsite Menu Manager</p>
                            <p className="text-xs text-blue-700 mt-1">You are managing menus for your site only (Blog ID: {currentBlogId}). Each subsite has independent menus.</p>
                        </div>
                    </div>
                )}

                {/* Top Selection Area */}
                <div className="bg-white border border-slate-200 p-6 rounded-[2.5rem] shadow-sm flex flex-wrap items-center gap-6">
                    <div className="flex items-center gap-3">
                        <div className="w-10 h-10 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-600/20">
                            <MenuIcon className="w-5 h-5" />
                        </div>
                        <div>
                            <h1 className="text-xl font-black text-slate-900 tracking-tight">Menu Builder</h1>
                            <p className="text-[10px] uppercase font-black text-slate-400 tracking-widest">Navigation Management</p>
                        </div>
                    </div>

                    <div className="h-10 w-px bg-slate-100 hidden md:block"></div>

                    <div className="flex-1 flex flex-wrap items-center gap-4">
                        <span className="text-sm font-bold text-slate-600">Select menu:</span>
                        <select
                            value={selectedMenuId}
                            onChange={(e) => setSelectedMenuId(e.target.value === 'new' ? 'new' : Number(e.target.value))}
                            className="bg-slate-50 border border-slate-200 rounded-2xl px-6 py-2.5 text-sm font-bold text-slate-700 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all min-w-[200px]"
                        >
                            <option value="0" disabled>-- Choose a Menu --</option>
                            {menus.map(m => (
                                <option key={m.term_id} value={m.term_id}>
                                    {m.name}
                                </option>
                            ))}
                            <option value="new">+ Create New Menu</option>
                        </select>

                        {selectedMenuId !== 0 && selectedMenuId !== 'new' && (
                            <>
                                <button
                                    onClick={() => setShowPreview(true)}
                                    className="flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm rounded-2xl transition-all"
                                    title="Preview menu"
                                >
                                    <Eye className="w-4 h-4" />
                                    Preview
                                </button>
                                <button
                                    onClick={() => setShowCloneModal(true)}
                                    className="flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm rounded-2xl transition-all"
                                    title="Clone this menu"
                                >
                                    <Copy className="w-4 h-4" />
                                    Clone
                                </button>
                                <button
                                    onClick={() => setShowPresetsModal(true)}
                                    className="flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm rounded-2xl transition-all"
                                    title="Create menu from preset"
                                >
                                    <Sparkles className="w-4 h-4" />
                                    Presets
                                </button>
                            </>
                        )}
                    </div>
                </div>

                {/* Keyboard Shortcuts Hint */}
                {selectedMenuId !== 0 && selectedMenuId !== 'new' && (
                    <div className="bg-gradient-to-r from-slate-50 to-blue-50 border border-slate-200 rounded-2xl p-4 flex items-center gap-3">
                        <Zap className="w-4 h-4 text-blue-600 flex-shrink-0" />
                        <div className="flex-1 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-bold text-slate-600">
                            <span className="flex items-center gap-2">
                                <kbd className="px-2 py-1 bg-white rounded border border-slate-200 text-[10px] font-black">Ctrl+S</kbd>
                                <span>Save Menu</span>
                            </span>
                            <span className="flex items-center gap-2">
                                <kbd className="px-2 py-1 bg-white rounded border border-slate-200 text-[10px] font-black">Ctrl+Z</kbd>
                                <span>Undo ({undoStack.length})</span>
                            </span>
                            <span className="flex items-center gap-2">
                                <GripVertical className="w-3 h-3 text-slate-400" />
                                <span>Drag to reorder</span>
                            </span>
                        </div>
                    </div>
                )}

                <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    {/* Left Column: Add Items */}
                    <div className="lg:col-span-4 xl:col-span-3 space-y-4">
                        <h2 className="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] pl-4 mb-4">Add Menu Items</h2>

                        {/* Undo Button */}
                        {undoStack.length > 0 && (
                            <button
                                onClick={undoLastAction}
                                className="w-full flex items-center justify-center gap-2 px-4 py-3 bg-amber-50 border-2 border-amber-200 hover:bg-amber-100 text-amber-700 font-bold rounded-2xl transition-all text-sm"
                            >
                                <Undo2 className="w-4 h-4" />
                                Undo Last Change ({undoStack.length})
                            </button>
                        )}

                        {/* Pages */}
                        <div className="bg-white border border-slate-200 rounded-[2rem] overflow-hidden shadow-sm transition-all hover:shadow-md">
                            <button
                                onClick={() => setOpenAccordion(openAccordion === 'pages' ? null : 'pages')}
                                className="w-full flex items-center justify-between p-5 hover:bg-slate-50 transition-colors"
                            >
                                <span className="text-sm font-black text-slate-800 flex items-center">
                                    <LayoutIcon className="w-4 h-4 mr-3 text-indigo-500" /> 
                                    Pages
                                    <span className="ml-2 px-2 py-0.5 bg-indigo-100 text-indigo-600 rounded-full text-[10px] font-black">
                                        {filteredPages.length}
                                    </span>
                                </span>
                                <ChevronDown className={`w-4 h-4 text-slate-400 transition-transform duration-300 ${openAccordion === 'pages' ? 'rotate-180 text-blue-600' : ''}`} />
                            </button>
                            {openAccordion === 'pages' && (
                                <div className="p-5 pt-0 space-y-4 animate-in slide-in-from-top-4 duration-300">
                                    {/* Search Pages */}
                                    <div className="relative">
                                        <Search className="absolute left-3 top-2.5 w-4 h-4 text-slate-300" />
                                        <input
                                            type="text"
                                            placeholder="Search pages..."
                                            value={searchPages}
                                            onChange={e => setSearchPages(e.target.value)}
                                            className="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl pl-10 pr-4 py-2.5 text-sm font-bold text-slate-700 focus:bg-white focus:border-blue-500 outline-none transition-all"
                                        />
                                    </div>
                                    <div className="max-h-60 overflow-y-auto space-y-1 pr-1 custom-scrollbar">
                                        {filteredPages.map(page => (
                                            <label key={page.id} className="flex items-center p-3 rounded-2xl hover:bg-blue-50/50 cursor-pointer group transition-colors">
                                                <div className="relative flex items-center">
                                                    <input
                                                        type="checkbox"
                                                        checked={selectedPages.includes(page.id)}
                                                        onChange={(e) => {
                                                            if (e.target.checked) setSelectedPages([...selectedPages, page.id])
                                                            else setSelectedPages(selectedPages.filter(id => id !== page.id))
                                                        }}
                                                        className="peer h-5 w-5 cursor-pointer appearance-none rounded-lg border-2 border-slate-200 checked:bg-blue-600 checked:border-blue-600 transition-all"
                                                    />
                                                    <Check className="w-3 h-3 text-white absolute left-1 opacity-0 peer-checked:opacity-100 transition-opacity" />
                                                </div>
                                                <span className="ml-3 text-sm font-bold text-slate-600 group-hover:text-slate-900 truncate">{page.title}</span>
                                            </label>
                                        ))}
                                    </div>
                                    <button
                                        onClick={() => handleAddSelectedItems('page')}
                                        disabled={selectedPages.length === 0}
                                        className="w-full py-3 bg-slate-900 text-white rounded-[1.2rem] text-xs font-black uppercase tracking-widest disabled:opacity-30 transition-all active:scale-95 shadow-lg shadow-slate-900/10"
                                    >
                                        Add to Menu
                                    </button>
                                </div>
                            )}
                        </div>

                        {/* Posts */}
                        <div className="bg-white border border-slate-200 rounded-[2rem] overflow-hidden shadow-sm transition-all hover:shadow-md">
                            <button
                                onClick={() => setOpenAccordion(openAccordion === 'posts' ? null : 'posts')}
                                className="w-full flex items-center justify-between p-5 hover:bg-slate-50 transition-colors"
                            >
                                <span className="text-sm font-black text-slate-800 flex items-center">
                                    <FileText className="w-4 h-4 mr-3 text-emerald-500" /> 
                                    Posts
                                    <span className="ml-2 px-2 py-0.5 bg-emerald-100 text-emerald-600 rounded-full text-[10px] font-black">
                                        {filteredPosts.length}
                                    </span>
                                </span>
                                <ChevronDown className={`w-4 h-4 text-slate-400 transition-transform duration-300 ${openAccordion === 'posts' ? 'rotate-180 text-blue-600' : ''}`} />
                            </button>
                            {openAccordion === 'posts' && (
                                <div className="p-5 pt-0 space-y-4 animate-in slide-in-from-top-4 duration-300">
                                    {/* Search Posts */}
                                    <div className="relative">
                                        <Search className="absolute left-3 top-2.5 w-4 h-4 text-slate-300" />
                                        <input
                                            type="text"
                                            placeholder="Search posts..."
                                            value={searchPosts}
                                            onChange={e => setSearchPosts(e.target.value)}
                                            className="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl pl-10 pr-4 py-2.5 text-sm font-bold text-slate-700 focus:bg-white focus:border-blue-500 outline-none transition-all"
                                        />
                                    </div>
                                    <div className="max-h-60 overflow-y-auto space-y-1 pr-1 custom-scrollbar">
                                        {filteredPosts.map(post => (
                                            <label key={post.id} className="flex items-center p-3 rounded-2xl hover:bg-emerald-50/50 cursor-pointer group transition-colors">
                                                <div className="relative flex items-center">
                                                    <input
                                                        type="checkbox"
                                                        checked={selectedPosts.includes(post.id)}
                                                        onChange={(e) => {
                                                            if (e.target.checked) setSelectedPosts([...selectedPosts, post.id])
                                                            else setSelectedPosts(selectedPosts.filter(id => id !== post.id))
                                                        }}
                                                        className="peer h-5 w-5 cursor-pointer appearance-none rounded-lg border-2 border-slate-200 checked:bg-emerald-600 checked:border-emerald-600 transition-all"
                                                    />
                                                    <Check className="w-3 h-3 text-white absolute left-1 opacity-0 peer-checked:opacity-100 transition-opacity" />
                                                </div>
                                                <span className="ml-3 text-sm font-bold text-slate-600 group-hover:text-slate-900 truncate">{post.title}</span>
                                            </label>
                                        ))}
                                    </div>
                                    <button
                                        onClick={() => handleAddSelectedItems('post')}
                                        disabled={selectedPosts.length === 0}
                                        className="w-full py-3 bg-slate-900 text-white rounded-[1.2rem] text-xs font-black uppercase tracking-widest disabled:opacity-30 transition-all hover:bg-emerald-950 shadow-lg shadow-emerald-900/10"
                                    >
                                        Add to Menu
                                    </button>
                                </div>
                            )}
                        </div>

                        {/* Custom Links */}
                        <div className="bg-white border border-slate-200 rounded-[2rem] overflow-hidden shadow-sm transition-all hover:shadow-md">
                            <button
                                onClick={() => setOpenAccordion(openAccordion === 'custom' ? null : 'custom')}
                                className="w-full flex items-center justify-between p-5 hover:bg-slate-50 transition-colors"
                            >
                                <span className="text-sm font-black text-slate-800 flex items-center"><ExternalLink className="w-4 h-4 mr-3 text-amber-500" /> Custom Links</span>
                                <ChevronDown className={`w-4 h-4 text-slate-400 transition-transform duration-300 ${openAccordion === 'custom' ? 'rotate-180 text-blue-600' : ''}`} />
                            </button>
                            {openAccordion === 'custom' && (
                                <div className="p-6 pt-0 space-y-5 animate-in slide-in-from-top-4 duration-300">
                                    <div className="space-y-4">
                                        <div>
                                            <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">URL</label>
                                            <input
                                                type="text"
                                                value={customLink.url}
                                                onChange={e => setCustomLink({ ...customLink, url: e.target.value })}
                                                className="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-slate-700 focus:bg-white focus:border-blue-500 outline-none transition-all"
                                            />
                                        </div>
                                        <div>
                                            <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Link Text</label>
                                            <input
                                                type="text"
                                                value={customLink.title}
                                                onChange={e => setCustomLink({ ...customLink, title: e.target.value })}
                                                className="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-slate-700 focus:bg-white focus:border-blue-500 outline-none transition-all"
                                            />
                                        </div>
                                        <div>
                                            <label className="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Icon/Emoji</label>
                                            <div className="flex gap-2">
                                                <input
                                                    type="text"
                                                    value={customLink.icon}
                                                    readOnly
                                                    className="flex-1 bg-slate-50 border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm font-bold text-slate-700 outline-none"
                                                    placeholder="Click picker →"
                                                />
                                                <button
                                                    onClick={() => {
                                                        setEmojiPickerFor('custom')
                                                        setShowEmojiPicker(true)
                                                    }}
                                                    className="p-3 bg-blue-600 text-white rounded-2xl hover:bg-blue-700 transition-all"
                                                    title="Pick emoji"
                                                >
                                                    <Smile className="w-5 h-5" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <button
                                        onClick={handleAddCustomLink}
                                        className="w-full py-3 bg-slate-900 text-white rounded-[1.2rem] text-xs font-black uppercase tracking-widest active:scale-95 transition-all shadow-lg shadow-amber-900/10"
                                    >
                                        Add Custom Link
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>

                    {/* Main Structure Column */}
                    <div className="lg:col-span-8 xl:col-span-9 space-y-6">
                        <div className="bg-white border border-slate-200 rounded-[2.5rem] shadow-xl overflow-hidden flex flex-col min-h-[650px]">

                            {/* Editor Header */}
                            <div className="px-8 py-8 border-b border-slate-100 bg-slate-50/50 flex flex-wrap items-end justify-between gap-6">
                                <div className="flex-1 min-w-[300px] space-y-2">
                                    <label className="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Menu Name</label>
                                    <div className="flex items-center gap-4">
                                        <input
                                            type="text"
                                            value={menuData?.name || ''}
                                            onChange={e => setMenuData({ ...menuData, name: e.target.value })}
                                            placeholder="Enter menu identity..."
                                            className="text-2xl font-black text-slate-900 bg-transparent border-b-2 border-transparent hover:border-slate-200 focus:border-blue-500 outline-none w-full transition-all pb-2"
                                        />
                                        {selectedMenuId !== 'new' && selectedMenuId !== 0 && (
                                            <button
                                                onClick={() => setShowConfirm({ type: 'deleteMenu', data: null })}
                                                className="p-3 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-2xl transition-all"
                                                title="Delete Menu"
                                            >
                                                <Trash2 className="w-5 h-5" />
                                            </button>
                                        )}
                                    </div>
                                </div>

                                <button
                                    onClick={saveMenu}
                                    disabled={!menuData?.name || selectedMenuId === 0}
                                    className="
                                        relative flex items-center gap-3 px-10 py-4 rounded-[1.5rem] font-black text-sm uppercase tracking-widest transition-all
                                        bg-blue-600 text-white hover:bg-blue-700 hover:-translate-y-1 active:translate-y-0 shadow-2xl shadow-blue-600/30
                                        disabled:opacity-50 disabled:translate-y-0
                                    "
                                >
                                    <Save className="w-5 h-5" />
                                    <span>Save Full Menu</span>
                                </button>
                            </div>

                            {/* Menu Items Area */}
                            <div className="flex-1 p-8 space-y-8">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <h3 className="text-lg font-black text-slate-900 tracking-tight">Menu Structure</h3>
                                        <p className="text-xs font-bold text-slate-400 mt-1">Drag items to reorder or use buttons to manage.</p>
                                    </div>
                                    <div className="px-4 py-1.5 bg-slate-100 rounded-full text-[10px] font-black text-slate-500 uppercase tracking-widest">
                                        {items.length} Items Total
                                    </div>
                                </div>

                                <div className="space-y-3 min-h-[300px]">
                                    {itemsLoading ? (
                                        <div className="flex flex-col items-center justify-center p-20 space-y-4">
                                            <Loader2 className="w-8 h-8 text-blue-200 animate-spin" />
                                            <span className="text-xs font-bold text-slate-300 uppercase tracking-widest">Loading items...</span>
                                        </div>
                                    ) : items.length === 0 ? (
                                        <div className="flex flex-col items-center justify-center p-12 border-4 border-dashed border-slate-100 rounded-[3rem] bg-gradient-to-br from-slate-50/50 to-blue-50/30">
                                            <div className="w-20 h-20 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-full flex items-center justify-center mb-6 shadow-lg">
                                                <List className="w-10 h-10 text-blue-500" />
                                            </div>
                                            <h3 className="text-lg font-black text-slate-700 mb-2">Your menu is empty</h3>
                                            <p className="text-sm text-slate-500 text-center max-w-md mb-6">
                                                Start building your navigation by adding items from the left sidebar.
                                            </p>
                                            <div className="flex flex-wrap gap-3 justify-center">
                                                <button
                                                    onClick={() => setOpenAccordion('pages')}
                                                    className="flex items-center gap-2 px-4 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-xl font-bold text-sm transition-all"
                                                >
                                                    <LayoutIcon className="w-4 h-4" />
                                                    Add Pages
                                                </button>
                                                <button
                                                    onClick={() => setOpenAccordion('posts')}
                                                    className="flex items-center gap-2 px-4 py-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 rounded-xl font-bold text-sm transition-all"
                                                >
                                                    <FileText className="w-4 h-4" />
                                                    Add Posts
                                                </button>
                                                <button
                                                    onClick={() => setOpenAccordion('custom')}
                                                    className="flex items-center gap-2 px-4 py-2 bg-amber-100 hover:bg-amber-200 text-amber-700 rounded-xl font-bold text-sm transition-all"
                                                >
                                                    <ExternalLink className="w-4 h-4" />
                                                    Custom Link
                                                </button>
                                            </div>
                                        </div>
                                    ) : (
                                        <DndContext
                                            sensors={sensors}
                                            collisionDetection={closestCenter}
                                            onDragEnd={handleDragEnd}
                                        >
                                            <SortableContext
                                                items={items.map(i => i.id)}
                                                strategy={verticalListSortingStrategy}
                                            >
                                                {items.map((item) => (
                                                    <DraggableMenuItem
                                                        key={item.id}
                                                        item={item}
                                                        onEdit={editItem}
                                                        onRemove={removeItem}
                                                    />
                                                ))}
                                            </SortableContext>
                                        </DndContext>
                                    )}
                                </div>
                            </div>

                            {/* Settings Footer */}
                            <div className="p-8 border-t-2 border-slate-50 bg-slate-50/30">
                                <h3 className="text-sm font-black text-slate-900 uppercase tracking-widest mb-6 border-l-4 border-blue-600 pl-4">Menu Settings</h3>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
                                    <div className="space-y-6">
                                        <h4 className="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Menu Options</h4>

                                        <div className="space-y-4">
                                            <label className="flex items-center p-4 bg-white border-2 border-slate-100 rounded-2xl cursor-pointer group hover:border-blue-400 transition-all">
                                                <div className="relative flex items-center">
                                                    <input
                                                        type="checkbox"
                                                        checked={isAutoAddEnabled}
                                                        onChange={(e) => setIsAutoAddEnabled(e.target.checked)}
                                                        className="peer h-6 w-6 cursor-pointer appearance-none rounded-xl border-2 border-slate-200 checked:bg-blue-600 checked:border-blue-600 transition-all"
                                                    />
                                                    <Zap className={`w-3.5 h-3.5 text-white absolute left-1.5 opacity-0 peer-checked:opacity-100 transition-opacity`} />
                                                </div>
                                                <div className="ml-4">
                                                    <span className="text-sm font-black text-slate-600 group-hover:text-slate-900 transition-colors">Auto-add pages</span>
                                                    <p className="text-[9px] text-slate-400 font-bold leading-tight mt-0.5">Automatically add new top-level pages to this menu.</p>
                                                </div>
                                            </label>
                                        </div>

                                        <h4 className="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] pt-4">Display Locations</h4>
                                        <p className="text-[10px] text-slate-500 font-semibold mb-3 leading-relaxed">
                                            Select where this menu should appear on your website
                                        </p>
                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            {themeLocations.length > 0 ? (
                                                themeLocations.map(loc => {
                                                    const otherMenuAssigned = loc.menu_id > 0 && loc.menu_id !== selectedMenuId
                                                    const otherMenuName = otherMenuAssigned 
                                                        ? menus.find(m => m.term_id === loc.menu_id)?.name 
                                                        : null
                                                    
                                                    // Determine location description
                                                    const getLocationHint = (slug: string) => {
                                                        if (slug.includes('primary') || slug.includes('main') || slug.includes('header')) {
                                                            return '📍 Main navigation bar'
                                                        } else if (slug.includes('secondary') || slug.includes('top')) {
                                                            return '📍 Secondary navigation'
                                                        } else if (slug.includes('footer')) {
                                                            return '📍 Footer navigation'
                                                        } else if (slug.includes('mobile')) {
                                                            return '📍 Mobile menu'
                                                        }
                                                        return ''
                                                    }
                                                    
                                                    const locationHint = getLocationHint(loc.slug)
                                                    
                                                    return (
                                                        <label key={loc.slug} className={`flex flex-col p-4 bg-white border-2 rounded-2xl cursor-pointer group transition-all ${
                                                            selectedLocations.includes(loc.slug) 
                                                                ? 'border-blue-400 bg-blue-50/30' 
                                                                : otherMenuAssigned
                                                                    ? 'border-amber-200 bg-amber-50/20'
                                                                    : 'border-slate-100 hover:border-blue-200'
                                                        }`}>
                                                            <div className="flex items-center">
                                                                <div className="relative flex items-center">
                                                                    <input
                                                                        type="checkbox"
                                                                        checked={selectedLocations.includes(loc.slug)}
                                                                        onChange={(e) => {
                                                                            if (e.target.checked) setSelectedLocations([...selectedLocations, loc.slug])
                                                                            else setSelectedLocations(selectedLocations.filter(l => l !== loc.slug))
                                                                        }}
                                                                        className="peer h-6 w-6 cursor-pointer appearance-none rounded-xl border-2 border-slate-200 checked:bg-blue-600 checked:border-blue-600 transition-all"
                                                                    />
                                                                    <Check className="w-4 h-4 text-white absolute left-1 opacity-0 peer-checked:opacity-100 transition-opacity" />
                                                                </div>
                                                                <div className="ml-4 flex-1">
                                                                    <span className="text-sm font-black text-slate-600 group-hover:text-slate-900 transition-colors block">{loc.name}</span>
                                                                    {locationHint && (
                                                                        <span className="text-[10px] text-slate-400 font-semibold">{locationHint}</span>
                                                                    )}
                                                                </div>
                                                            </div>
                                                            {otherMenuAssigned && (
                                                                <div className="mt-2 ml-10 px-2 py-1 bg-amber-100 rounded-lg">
                                                                    <p className="text-[9px] font-bold text-amber-700">
                                                                        Currently: <span className="font-black">{otherMenuName || `Menu #${loc.menu_id}`}</span>
                                                                    </p>
                                                                </div>
                                                            )}
                                                        </label>
                                                    )
                                                })
                                            ) : (
                                                <p className="text-xs text-slate-400 italic">No menu locations registered in current theme.</p>
                                            )}
                                        </div>
                                    </div>
                                    <div className="p-6 bg-blue-50/50 rounded-3xl border border-blue-100 flex items-start gap-4">
                                        <div className="w-10 h-10 shrink-0 bg-blue-100 rounded-2xl flex items-center justify-center">
                                            <Globe className="w-5 h-5 text-blue-600" />
                                        </div>
                                        <p className="text-xs font-bold text-blue-800/60 leading-relaxed italic">
                                            "Assigning a location will map this builder structure to the specified navigation area on your website. Use Auto-Add to keep your menu updated with new content."
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Clone Modal */}
                {showCloneModal && (
                    <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 animate-in fade-in duration-300">
                        <div className="bg-white rounded-3xl p-8 max-w-md w-full animate-in zoom-in-95 duration-300">
                            <h3 className="text-2xl font-black text-slate-900 mb-4">Clone Menu</h3>
                            <p className="text-sm text-slate-600 mb-6">Enter a name for the cloned menu with all items:</p>
                            <input
                                type="text"
                                value={cloneName}
                                onChange={e => setCloneName(e.target.value)}
                                placeholder="New menu name..."
                                className="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 mb-6 focus:border-blue-500 outline-none"
                            />
                            <div className="flex gap-3">
                                <button
                                    onClick={() => setShowCloneModal(false)}
                                    className="flex-1 px-6 py-3 border border-slate-200 rounded-2xl font-bold text-slate-700 hover:bg-slate-50 transition-all"
                                >
                                    Cancel
                                </button>
                                <button
                                    onClick={cloneMenu}
                                    disabled={!cloneName || cloning}
                                    className="flex-1 px-6 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 disabled:opacity-50 transition-all flex items-center justify-center gap-2"
                                >
                                    {cloning ? <Loader2 className="w-4 h-4 animate-spin" /> : <Copy className="w-4 h-4" />}
                                    Clone Menu
                                </button>
                            </div>
                        </div>
                    </div>
                )}

                {/* Presets Modal */}
                {showPresetsModal && (
                    <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 animate-in fade-in duration-300">
                        <div className="bg-white rounded-3xl p-8 max-w-2xl w-full max-h-96 overflow-y-auto animate-in zoom-in-95 duration-300">
                            <h3 className="text-2xl font-black text-slate-900 mb-6 sticky top-0 bg-white pb-4">Menu Presets</h3>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {presets.map(preset => (
                                    <div key={preset.id} className="border-2 border-slate-200 rounded-2xl p-4 hover:border-blue-500 hover:shadow-lg transition-all cursor-pointer">
                                        <h4 className="font-black text-slate-900 mb-2">{preset.name}</h4>
                                        <p className="text-sm text-slate-600 mb-4">{preset.description}</p>
                                        <button
                                            onClick={() => applyPreset(preset.id)}
                                            className="w-full px-4 py-2 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all"
                                        >
                                            Use Template
                                        </button>
                                    </div>
                                ))}
                            </div>
                            <button
                                onClick={() => setShowPresetsModal(false)}
                                className="w-full mt-6 px-6 py-3 border border-slate-200 rounded-2xl font-bold text-slate-700 hover:bg-slate-50 transition-all"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                )}

                {/* Item Editor Modal */}
                {showItemEditor && editingItem && (
                    <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50 animate-in fade-in duration-300">
                        <div className="bg-white rounded-3xl p-8 max-w-md w-full animate-in zoom-in-95 duration-300 max-h-96 overflow-y-auto">
                            <h3 className="text-2xl font-black text-slate-900 mb-6">Edit Menu Item</h3>
                            <div className="space-y-4">
                                <div>
                                    <label className="text-sm font-bold text-slate-600 block mb-2">Title</label>
                                    <input
                                        type="text"
                                        value={editingItem.title}
                                        onChange={e => setEditingItem({ ...editingItem, title: e.target.value })}
                                        className="w-full border-2 border-slate-200 rounded-2xl px-4 py-2 focus:border-blue-500 outline-none"
                                    />
                                </div>
                                {editingItem.object === 'custom' && (
                                    <div>
                                        <label className="text-sm font-bold text-slate-600 block mb-2">URL</label>
                                        <input
                                            type="text"
                                            value={editingItem.url}
                                            onChange={e => setEditingItem({ ...editingItem, url: e.target.value })}
                                            className="w-full border-2 border-slate-200 rounded-2xl px-4 py-2 focus:border-blue-500 outline-none"
                                        />
                                    </div>
                                )}
                                <div>
                                    <label className="text-sm font-bold text-slate-600 block mb-2">Icon/Emoji</label>
                                    <div className="flex gap-2">
                                        <input
                                            type="text"
                                            value={editingItem.icon || ''}
                                            readOnly
                                            className="flex-1 border-2 border-slate-200 rounded-2xl px-4 py-2 focus:border-blue-500 outline-none"
                                            placeholder="Click picker →"
                                        />
                                        <button
                                            onClick={() => {
                                                setEmojiPickerFor('edit')
                                                setShowEmojiPicker(true)
                                            }}
                                            className="p-2.5 bg-blue-600 text-white rounded-2xl hover:bg-blue-700 transition-all"
                                        >
                                            <Smile className="w-5 h-5" />
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label className="text-sm font-bold text-slate-600 block mb-2">Visibility</label>
                                    <select
                                        value={editingItem.visibility || 'public'}
                                        onChange={e => setEditingItem({ ...editingItem, visibility: e.target.value })}
                                        className="w-full border-2 border-slate-200 rounded-2xl px-4 py-2 focus:border-blue-500 outline-none"
                                    >
                                        <option value="public">Public (Everyone)</option>
                                        <option value="logged-in">Logged In Only</option>
                                        <option value="admin">Admin Only</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="text-sm font-bold text-slate-600 block mb-2">Target</label>
                                    <select
                                        value={editingItem.target || ''}
                                        onChange={e => setEditingItem({ ...editingItem, target: e.target.value })}
                                        className="w-full border-2 border-slate-200 rounded-2xl px-4 py-2 focus:border-blue-500 outline-none"
                                    >
                                        <option value="">Same Tab</option>
                                        <option value="_blank">New Tab/Window</option>
                                    </select>
                                </div>
                            </div>
                            <div className="flex gap-3 mt-6">
                                <button
                                    onClick={() => setShowItemEditor(false)}
                                    className="flex-1 px-6 py-3 border border-slate-200 rounded-2xl font-bold text-slate-700 hover:bg-slate-50 transition-all"
                                >
                                    Cancel
                                </button>
                                <button
                                    onClick={saveItemEdits}
                                    className="flex-1 px-6 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 transition-all"
                                >
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                )}

                {/* Emoji Picker Modal */}
                {showEmojiPicker && (
                    <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-[9998] animate-in fade-in duration-300">
                        <div className="bg-white rounded-3xl p-6 w-full max-w-sm animate-in zoom-in-95 duration-300">
                            <h3 className="text-lg font-black text-slate-900 mb-4">Choose Emoji</h3>
                            <EmojiPicker
                                onEmojiClick={(emojiObject: any) => {
                                    const emoji = emojiObject.emoji
                                    if (emojiPickerFor === 'custom') {
                                        setCustomLink({ ...customLink, icon: emoji })
                                    } else if (emojiPickerFor === 'edit' && editingItem) {
                                        setEditingItem({ ...editingItem, icon: emoji })
                                    }
                                    setShowEmojiPicker(false)
                                }}
                                theme={'light' as any}
                                height={300}
                            />
                            <button
                                onClick={() => setShowEmojiPicker(false)}
                                className="w-full mt-4 px-6 py-3 border border-slate-200 rounded-2xl font-bold text-slate-700 hover:bg-slate-50 transition-all"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                )}

                {/* Menu Preview Modal */}
                {showPreview && menuData && (
                    <MenuPreviewModal
                        menu={menuData}
                        items={items}
                        onClose={() => setShowPreview(false)}
                    />
                )}

                {/* Confirmation Dialog */}
                {showConfirm && (
                    <ConfirmDialog
                        title={showConfirm.type === 'deleteMenu' ? 'Delete Menu?' : 'Confirm Action'}
                        message={showConfirm.type === 'deleteMenu' ? 'This will permanently delete this menu and all its items. This action cannot be undone.' : 'Are you sure?'}
                        isDangerous={true}
                        onConfirm={() => {
                            if (showConfirm.type === 'deleteMenu') {
                                deleteMenu()
                            }
                            setShowConfirm(null)
                        }}
                        onCancel={() => setShowConfirm(null)}
                    />
                )}
            </div>
        </>
    )
}

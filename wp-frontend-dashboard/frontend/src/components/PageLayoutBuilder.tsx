import { useState } from 'react'
import { DndContext, closestCenter, DragOverlay } from '@dnd-kit/core'
import { arrayMove, SortableContext, verticalListSortingStrategy } from '@dnd-kit/sortable'
import type { DragEndEvent, DragStartEvent } from '@dnd-kit/core'
import { Smartphone, Tablet, Monitor, Save, Eye, Plus, Grid, Layers } from 'lucide-react'
import SortableSection from './SortableSection.tsx'
import ComponentLibrary from './ComponentLibrary.tsx'
import VisualPagePreview from './VisualPagePreview.tsx'
import SectionEditorModal from './SectionEditorModal.tsx'
import type { PageSection } from './SectionsManager'

interface PageLayoutBuilderProps {
    pageId?: number
    pageTitle: string
    sections: PageSection[]
    onSectionsChange: (sections: PageSection[]) => void
    onSave?: () => void
}

export default function PageLayoutBuilder({ 
    pageId, 
    pageTitle, 
    sections, 
    onSectionsChange,
    onSave 
}: PageLayoutBuilderProps) {
    const [activeDevice, setActiveDevice] = useState<'desktop' | 'tablet' | 'mobile'>('desktop')
    const [showPreview, setShowPreview] = useState(true)
    const [showLibrary, setShowLibrary] = useState(true)
    const [activeId, setActiveId] = useState<string | null>(null)
    const [hoveredSection, setHoveredSection] = useState<string | null>(null)
    const [editingSection, setEditingSection] = useState<PageSection | null>(null)
    const [isEditorModalOpen, setIsEditorModalOpen] = useState(false)

    const handleDragStart = (event: DragStartEvent) => {
        setActiveId(event.active.id as string)
    }

    const handleDragEnd = (event: DragEndEvent) => {
        const { active, over } = event
        setActiveId(null)

        if (over && active.id !== over.id) {
            const oldIndex = sections.findIndex(s => s.id === active.id)
            const newIndex = sections.findIndex(s => s.id === over.id)
            onSectionsChange(arrayMove(sections, oldIndex, newIndex))
        }
    }

    const handleAddSection = (section: PageSection) => {
        onSectionsChange([...sections, { ...section, id: `section-${Date.now()}` }])
    }

    const handleRemoveSection = (id: string) => {
        onSectionsChange(sections.filter(s => s.id !== id))
    }

    const handleDuplicateSection = (id: string) => {
        const section = sections.find(s => s.id === id)
        if (section) {
            const duplicate = { ...section, id: `section-${Date.now()}`, title: `${section.title} (Copy)` }
            const index = sections.findIndex(s => s.id === id)
            const newSections = [...sections]
            newSections.splice(index + 1, 0, duplicate)
            onSectionsChange(newSections)
        }
    }

    const handleEditSection = (id: string) => {
        const section = sections.find(s => s.id === id)
        if (section) {
            setEditingSection(section)
            setIsEditorModalOpen(true)
        }
    }

    const handleSaveEditedSection = (updatedSection: PageSection) => {
        onSectionsChange(
            sections.map(s => s.id === updatedSection.id ? updatedSection : s)
        )
    }

    const handleToggleVisibility = (id: string) => {
        onSectionsChange(
            sections.map(s => s.id === id ? { ...s, visible: s.visible === false ? true : false } : s)
        )
    }

    const activeSection = sections.find(s => s.id === activeId)

    return (
        <div className="flex flex-col h-screen bg-slate-50">
            {/* Top Toolbar */}
            <div className="bg-white border-b border-slate-200 px-6 py-4">
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                        <div className="flex items-center gap-2">
                            <Layers className="w-5 h-5 text-blue-600" />
                            <h2 className="text-lg font-bold text-slate-900">{pageTitle || 'Page Layout Builder'}</h2>
                        </div>
                        {pageId && (
                            <span className="text-xs px-2 py-1 bg-slate-100 text-slate-600 rounded-full font-medium">
                                ID: {pageId}
                            </span>
                        )}
                    </div>

                    <div className="flex items-center gap-3">
                        {/* Device Switcher */}
                        <div className="flex items-center gap-1 bg-slate-100 rounded-lg p-1">
                            <button
                                onClick={() => setActiveDevice('desktop')}
                                className={`p-2 rounded transition-all ${
                                    activeDevice === 'desktop' 
                                        ? 'bg-white text-blue-600 shadow-sm' 
                                        : 'text-slate-500 hover:text-slate-700'
                                }`}
                                title="Desktop View"
                            >
                                <Monitor className="w-4 h-4" />
                            </button>
                            <button
                                onClick={() => setActiveDevice('tablet')}
                                className={`p-2 rounded transition-all ${
                                    activeDevice === 'tablet' 
                                        ? 'bg-white text-blue-600 shadow-sm' 
                                        : 'text-slate-500 hover:text-slate-700'
                                }`}
                                title="Tablet View"
                            >
                                <Tablet className="w-4 h-4" />
                            </button>
                            <button
                                onClick={() => setActiveDevice('mobile')}
                                className={`p-2 rounded transition-all ${
                                    activeDevice === 'mobile' 
                                        ? 'bg-white text-blue-600 shadow-sm' 
                                        : 'text-slate-500 hover:text-slate-700'
                                }`}
                                title="Mobile View"
                            >
                                <Smartphone className="w-4 h-4" />
                            </button>
                        </div>

                        {/* View Toggles */}
                        <button
                            onClick={() => setShowLibrary(!showLibrary)}
                            className={`px-3 py-2 rounded-lg text-sm font-medium transition-all ${
                                showLibrary 
                                    ? 'bg-blue-100 text-blue-700' 
                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                            }`}
                        >
                            <Grid className="w-4 h-4 inline mr-1" />
                            Components
                        </button>
                        <button
                            onClick={() => setShowPreview(!showPreview)}
                            className={`px-3 py-2 rounded-lg text-sm font-medium transition-all ${
                                showPreview 
                                    ? 'bg-blue-100 text-blue-700' 
                                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                            }`}
                        >
                            <Eye className="w-4 h-4 inline mr-1" />
                            Preview
                        </button>

                        {onSave && (
                            <button
                                onClick={onSave}
                                className="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-bold transition-all shadow-lg shadow-blue-600/20"
                            >
                                <Save className="w-4 h-4 inline mr-1" />
                                Save Layout
                            </button>
                        )}
                    </div>
                </div>
            </div>

            {/* Main Content Area */}
            <div className="flex flex-1 overflow-hidden">
                {/* Component Library Sidebar */}
                {showLibrary && (
                    <div className="w-80 bg-white border-r border-slate-200 overflow-y-auto">
                        <ComponentLibrary onAddSection={handleAddSection} />
                    </div>
                )}

                {/* Sections Editor */}
                <div className={`flex-1 overflow-y-auto p-6 ${showPreview ? 'max-w-[50%]' : ''}`}>
                    <div className="max-w-4xl mx-auto">
                        <div className="mb-6">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-sm font-bold text-slate-700 uppercase tracking-wider">
                                    Page Sections ({sections.length})
                                </h3>
                                <button
                                    onClick={() => handleAddSection({
                                        id: `section-${Date.now()}`,
                                        title: 'New Section',
                                        content: '<p>Start editing...</p>',
                                        styling: { backgroundColor: '#ffffff', textColor: '#000000', padding: '20' }
                                    })}
                                    className="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg transition-all"
                                >
                                    <Plus className="w-3 h-3 inline mr-1" />
                                    Add Blank Section
                                </button>
                            </div>

                            {sections.length === 0 ? (
                                <div className="text-center py-16 border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50">
                                    <Layers className="w-16 h-16 text-slate-300 mx-auto mb-4" />
                                    <h4 className="text-lg font-bold text-slate-700 mb-2">No sections yet</h4>
                                    <p className="text-sm text-slate-500 mb-6 max-w-md mx-auto">
                                        Drag components from the library or create a blank section to start building your page
                                    </p>
                                    <button
                                        onClick={() => setShowLibrary(true)}
                                        className="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-bold transition-all"
                                    >
                                        Open Component Library
                                    </button>
                                </div>
                            ) : (
                                <DndContext 
                                    collisionDetection={closestCenter} 
                                    onDragStart={handleDragStart}
                                    onDragEnd={handleDragEnd}
                                >
                                    <SortableContext 
                                        items={sections.map(s => s.id)} 
                                        strategy={verticalListSortingStrategy}
                                    >
                                        <div className="space-y-3">
                                            {sections.map(section => (
                                                <SortableSection
                                                    key={section.id}
                                                    section={section}
                                                    onRemove={handleRemoveSection}
                                                    onEdit={handleEditSection}
                                                    onDuplicate={handleDuplicateSection}
                                                    onToggleVisibility={handleToggleVisibility}
                                                    isHovered={hoveredSection === section.id}
                                                    onHover={setHoveredSection}
                                                />
                                            ))}
                                        </div>
                                    </SortableContext>

                                    <DragOverlay>
                                        {activeSection && (
                                            <div className="bg-white border-2 border-blue-500 rounded-xl p-4 shadow-2xl opacity-80">
                                                <div className="font-bold text-slate-900">{activeSection.title}</div>
                                            </div>
                                        )}
                                    </DragOverlay>
                                </DndContext>
                            )}
                        </div>

                        {sections.length > 0 && (
                            <div className="mt-6 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                                <p className="text-xs text-blue-700 font-medium">
                                    💡 <strong>Pro Tip:</strong> Drag sections to reorder • Click settings to customize • Toggle eye icon to show/hide
                                </p>
                            </div>
                        )}
                    </div>
                </div>

                {/* Live Preview Panel */}
                {showPreview && (
                    <div className="flex-1 bg-slate-100 border-l border-slate-200 overflow-y-auto">
                        <VisualPagePreview
                            sections={sections}
                            device={activeDevice}
                            pageTitle={pageTitle}
                            hoveredSectionId={hoveredSection}
                        />
                    </div>
                )}
            </div>

            {/* Section Editor Modal */}
            {editingSection && (
                <SectionEditorModal
                    section={editingSection}
                    isOpen={isEditorModalOpen}
                    onClose={() => {
                        setIsEditorModalOpen(false)
                        setEditingSection(null)
                    }}
                    onSave={handleSaveEditedSection}
                />
            )}
        </div>
    )
}

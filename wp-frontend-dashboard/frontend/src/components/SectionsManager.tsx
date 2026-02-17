import { DndContext, closestCenter } from '@dnd-kit/core'
import { arrayMove, SortableContext, useSortable, verticalListSortingStrategy } from '@dnd-kit/sortable'
import { CSS } from '@dnd-kit/utilities'
import { GripVertical, Trash2, Edit2, Copy, Eye, EyeOff } from 'lucide-react'
import type { DragEndEvent } from '@dnd-kit/core'

export interface PageSection {
    id: string
    title: string
    content: string
    styling?: {
        backgroundColor?: string
        textColor?: string
        padding?: string
    }
    visible?: boolean
}

interface SectionsManagerProps {
    items: PageSection[]
    onReorder: (items: PageSection[]) => void
    onRemove: (id: string) => void
    onEdit: (id: string) => void
    onDuplicate: (id: string) => void
    onToggleVisibility: (id: string) => void
}

function SortableSection({ section, onRemove, onEdit, onDuplicate, onToggleVisibility }: { section: PageSection; onRemove: (id: string) => void; onEdit: (id: string) => void; onDuplicate: (id: string) => void; onToggleVisibility: (id: string) => void }) {
    const { attributes, listeners, setNodeRef, transform, transition, isDragging } = useSortable({ id: section.id })

    const style = {
        transform: CSS.Transform.toString(transform),
        transition,
        opacity: isDragging ? 0.5 : 1,
    }

    const bgColor = section.styling?.backgroundColor || '#ffffff'
    const opacity = section.visible === false ? 0.5 : 1

    return (
        <div
            ref={setNodeRef}
            style={style}
            className="flex items-center gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl hover:bg-slate-100 transition-all group"
        >
            <button
                {...attributes}
                {...listeners}
                className="flex-shrink-0 p-2 cursor-grab active:cursor-grabbing text-slate-400 hover:text-slate-600"
                aria-label="Drag to reorder"
            >
                <GripVertical className="w-5 h-5" />
            </button>

            <div className="flex-shrink-0 w-12 h-12 rounded-lg border-2 border-slate-200" style={{ backgroundColor: bgColor, opacity }}></div>

            <div className="flex-grow min-w-0" style={{ opacity }}>
                <h4 className="font-bold text-slate-900 text-sm truncate">{section.title || 'Untitled Section'}</h4>
                <p className="text-xs text-slate-500 truncate line-clamp-1">
                    {section.content.replace(/<[^>]*>/g, '').substring(0, 100) || 'No content'}
                </p>
            </div>

            <div className="flex items-center gap-1 flex-shrink-0">
                <button
                    onClick={() => onToggleVisibility(section.id)}
                    className="p-2 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all"
                    title={section.visible === false ? 'Show section' : 'Hide section'}
                >
                    {section.visible === false ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                </button>
                <button
                    onClick={() => onDuplicate(section.id)}
                    className="p-2 text-slate-500 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all"
                    title="Duplicate section"
                >
                    <Copy className="w-4 h-4" />
                </button>
                <button
                    onClick={() => onEdit(section.id)}
                    className="p-2 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all"
                    title="Edit section"
                >
                    <Edit2 className="w-4 h-4" />
                </button>
                <button
                    onClick={() => onRemove(section.id)}
                    className="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                    title="Delete section"
                >
                    <Trash2 className="w-4 h-4" />
                </button>
            </div>
        </div>
    )
}

export default function SectionsManager({ items, onReorder, onRemove, onEdit, onDuplicate, onToggleVisibility }: SectionsManagerProps) {
    const handleDragEnd = (event: DragEndEvent) => {
        const { active, over } = event
        if (over && active.id !== over.id) {
            const oldIndex = items.findIndex(item => item.id === active.id)
            const newIndex = items.findIndex(item => item.id === over.id)
            onReorder(arrayMove(items, oldIndex, newIndex))
        }
    }

    return (
        <DndContext collisionDetection={closestCenter} onDragEnd={handleDragEnd}>
            <SortableContext items={items.map(item => item.id)} strategy={verticalListSortingStrategy}>
                <div className="space-y-2">
                    {items.map(section => (
                        <SortableSection
                            key={section.id}
                            section={section}
                            onRemove={onRemove}
                            onEdit={onEdit}
                            onDuplicate={onDuplicate}
                            onToggleVisibility={onToggleVisibility}
                        />
                    ))}
                </div>
            </SortableContext>
        </DndContext>
    )
}

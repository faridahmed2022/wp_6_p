import { useSortable } from '@dnd-kit/sortable'
import { CSS } from '@dnd-kit/utilities'
import { GripVertical, Trash2, Copy, Eye, EyeOff, Settings } from 'lucide-react'
import type { PageSection } from './SectionsManager'

interface SortableSectionProps {
    section: PageSection
    onRemove: (id: string) => void
    onEdit: (id: string) => void
    onDuplicate: (id: string) => void
    onToggleVisibility: (id: string) => void
    isHovered?: boolean
    onHover?: (id: string | null) => void
}

export default function SortableSection({
    section,
    onRemove,
    onEdit,
    onDuplicate,
    onToggleVisibility,
    isHovered,
    onHover
}: SortableSectionProps) {
    const { attributes, listeners, setNodeRef, transform, transition, isDragging } = useSortable({ 
        id: section.id 
    })

    const style = {
        transform: CSS.Transform.toString(transform),
        transition,
        opacity: isDragging ? 0.4 : 1,
    }

    const bgColor = section.styling?.backgroundColor || '#ffffff'
    const textColor = section.styling?.textColor || '#000000'
    const opacity = section.visible === false ? 0.6 : 1

    return (
        <div
            ref={setNodeRef}
            style={style}
            onMouseEnter={() => onHover?.(section.id)}
            onMouseLeave={() => onHover?.(null)}
            className={`group relative bg-white border-2 rounded-xl transition-all hover:shadow-lg ${
                isHovered ? 'border-blue-500 ring-2 ring-blue-200' : 'border-slate-200'
            } ${isDragging ? 'shadow-2xl z-50' : ''}`}
        >
            {/* Drag Handle Bar */}
            <div className="flex items-center gap-3 px-4 py-3 border-b border-slate-100">
                <button
                    {...attributes}
                    {...listeners}
                    className="flex-shrink-0 p-2 cursor-grab active:cursor-grabbing text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-all"
                    aria-label="Drag to reorder"
                >
                    <GripVertical className="w-5 h-5" />
                </button>

                <div className="flex-grow min-w-0">
                    <h4 className="font-bold text-slate-900 text-sm truncate" style={{ opacity }}>
                        {section.title || 'Untitled Section'}
                    </h4>
                </div>

                <div className="flex items-center gap-1 flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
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
                        <Settings className="w-4 h-4" />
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

            {/* Section Preview */}
            <div className="p-4" style={{ opacity }}>
                <div className="flex items-start gap-4">
                    {/* Color Preview */}
                    <div 
                        className="flex-shrink-0 w-16 h-16 rounded-lg border-2 border-slate-200 shadow-sm" 
                        style={{ backgroundColor: bgColor }}
                    ></div>

                    {/* Content Preview */}
                    <div className="flex-1 min-w-0">
                        <div 
                            className="text-xs text-slate-600 line-clamp-3 leading-relaxed"
                            style={{ color: textColor }}
                        >
                            {section.content.replace(/<[^>]*>/g, '').substring(0, 150) || 'No content'}
                        </div>
                        
                        {/* Meta Info */}
                        <div className="flex items-center gap-3 mt-3 text-xs text-slate-400">
                            <span>BG: {bgColor}</span>
                            <span>•</span>
                            <span>Text: {textColor}</span>
                            {section.styling?.padding && (
                                <>
                                    <span>•</span>
                                    <span>Padding: {section.styling.padding}px</span>
                                </>
                            )}
                        </div>
                    </div>
                </div>
            </div>

            {/* Status Badge */}
            {section.visible === false && (
                <div className="absolute top-2 right-2">
                    <span className="px-2 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">
                        Hidden
                    </span>
                </div>
            )}
        </div>
    )
}

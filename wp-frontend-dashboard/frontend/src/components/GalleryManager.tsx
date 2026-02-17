import { DndContext, closestCenter } from '@dnd-kit/core'
import { arrayMove, SortableContext, rectSortingStrategy, useSortable } from '@dnd-kit/sortable'
import { CSS } from '@dnd-kit/utilities'
import { Trash2 } from 'lucide-react'

export interface GalleryItem {
    id: number
    url: string
}

interface GalleryManagerProps {
    items: GalleryItem[]
    onReorder: (items: GalleryItem[]) => void
    onRemove: (id: number) => void
}

function SortableItem({ item, onRemove }: { item: GalleryItem; onRemove: (id: number) => void }) {
    const { attributes, listeners, setNodeRef, transform, transition } = useSortable({ id: item.id })
    const style = {
        transform: CSS.Transform.toString(transform),
        transition
    }

    return (
        <div ref={setNodeRef} style={style} className="relative group">
            <img
                src={item.url}
                alt="Gallery"
                className="w-24 h-24 rounded-lg object-cover border border-slate-200"
            />
            <button
                type="button"
                onClick={() => onRemove(item.id)}
                className="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
            >
                <Trash2 className="w-3 h-3" />
            </button>
            <div
                className="absolute inset-0 cursor-move"
                {...attributes}
                {...listeners}
            />
        </div>
    )
}

export default function GalleryManager({ items, onReorder, onRemove }: GalleryManagerProps) {
    return (
        <DndContext
            collisionDetection={closestCenter}
            onDragEnd={(event) => {
                const { active, over } = event
                if (!over || active.id === over.id) return
                const oldIndex = items.findIndex(item => item.id === active.id)
                const newIndex = items.findIndex(item => item.id === over.id)
                if (oldIndex === -1 || newIndex === -1) return
                onReorder(arrayMove(items, oldIndex, newIndex))
            }}
        >
            <SortableContext items={items.map(item => item.id)} strategy={rectSortingStrategy}>
                <div className="flex flex-wrap gap-3">
                    {items.map(item => (
                        <SortableItem key={item.id} item={item} onRemove={onRemove} />
                    ))}
                </div>
            </SortableContext>
        </DndContext>
    )
}

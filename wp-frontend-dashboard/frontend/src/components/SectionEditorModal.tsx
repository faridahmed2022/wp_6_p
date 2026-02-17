import { useState } from 'react'
import { X, Save, RotateCcw } from 'lucide-react'
import RichTextEditor from './RichTextEditor'
import type { PageSection } from './SectionsManager'

interface SectionEditorModalProps {
    section: PageSection
    isOpen: boolean
    onClose: () => void
    onSave: (section: PageSection) => void
}

export default function SectionEditorModal({
    section,
    isOpen,
    onClose,
    onSave,
}: SectionEditorModalProps) {
    const [editedSection, setEditedSection] = useState<PageSection>(section)
    const [activeTab, setActiveTab] = useState<'content' | 'styling'>('content')

    const handleSave = () => {
        onSave(editedSection)
        onClose()
    }

    const handleReset = () => {
        setEditedSection(section)
    }

    if (!isOpen) return null

    return (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div className="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-hidden flex flex-col">
                {/* Header */}
                <div className="flex items-center justify-between px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <div>
                        <h2 className="text-lg font-bold text-slate-900">Edit Section</h2>
                        <p className="text-xs text-slate-500 mt-1">{section.title || 'Untitled Section'}</p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-2 hover:bg-slate-200 rounded-lg transition-all"
                    >
                        <X className="w-5 h-5 text-slate-600" />
                    </button>
                </div>

                {/* Tab Navigation */}
                <div className="flex gap-1 px-6 pt-4 border-b border-slate-200">
                    <button
                        onClick={() => setActiveTab('content')}
                        className={`px-4 py-2 font-medium text-sm rounded-t-lg transition-all ${
                            activeTab === 'content'
                                ? 'bg-blue-500 text-white'
                                : 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                        }`}
                    >
                        Content
                    </button>
                    <button
                        onClick={() => setActiveTab('styling')}
                        className={`px-4 py-2 font-medium text-sm rounded-t-lg transition-all ${
                            activeTab === 'styling'
                                ? 'bg-blue-500 text-white'
                                : 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                        }`}
                    >
                        Styling
                    </button>
                </div>

                {/* Content */}
                <div className="flex-1 overflow-y-auto p-6">
                    {activeTab === 'content' ? (
                        <div className="space-y-4">
                            {/* Title Input */}
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">
                                    Section Title
                                </label>
                                <input
                                    type="text"
                                    value={editedSection.title}
                                    onChange={(e) =>
                                        setEditedSection({ ...editedSection, title: e.target.value })
                                    }
                                    placeholder="Enter section title"
                                    className="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                />
                            </div>

                            {/* Content Editor */}
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">
                                    Section Content
                                </label>
                                <div className="border border-slate-200 rounded-lg overflow-hidden">
                                    <RichTextEditor
                                        value={editedSection.content}
                                        onChange={(content) =>
                                            setEditedSection({ ...editedSection, content })
                                        }
                                    />
                                </div>
                            </div>

                            {/* HTML Preview */}
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">
                                    HTML Source
                                </label>
                                <textarea
                                    value={editedSection.content}
                                    onChange={(e) =>
                                        setEditedSection({ ...editedSection, content: e.target.value })
                                    }
                                    className="w-full h-32 px-4 py-2 font-mono text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-slate-50"
                                />
                            </div>
                        </div>
                    ) : (
                        <div className="space-y-6">
                            {/* Background Color */}
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">
                                    Background Color
                                </label>
                                <div className="flex gap-3">
                                    <input
                                        type="color"
                                        value={editedSection.styling?.backgroundColor || '#ffffff'}
                                        onChange={(e) =>
                                            setEditedSection({
                                                ...editedSection,
                                                styling: {
                                                    ...editedSection.styling,
                                                    backgroundColor: e.target.value,
                                                },
                                            })
                                        }
                                        className="w-16 h-10 border border-slate-200 rounded-lg cursor-pointer"
                                    />
                                    <input
                                        type="text"
                                        value={editedSection.styling?.backgroundColor || '#ffffff'}
                                        onChange={(e) =>
                                            setEditedSection({
                                                ...editedSection,
                                                styling: {
                                                    ...editedSection.styling,
                                                    backgroundColor: e.target.value,
                                                },
                                            })
                                        }
                                        placeholder="#ffffff"
                                        className="flex-1 px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 font-mono text-sm"
                                    />
                                </div>
                            </div>

                            {/* Text Color */}
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">
                                    Text Color
                                </label>
                                <div className="flex gap-3">
                                    <input
                                        type="color"
                                        value={editedSection.styling?.textColor || '#000000'}
                                        onChange={(e) =>
                                            setEditedSection({
                                                ...editedSection,
                                                styling: {
                                                    ...editedSection.styling,
                                                    textColor: e.target.value,
                                                },
                                            })
                                        }
                                        className="w-16 h-10 border border-slate-200 rounded-lg cursor-pointer"
                                    />
                                    <input
                                        type="text"
                                        value={editedSection.styling?.textColor || '#000000'}
                                        onChange={(e) =>
                                            setEditedSection({
                                                ...editedSection,
                                                styling: {
                                                    ...editedSection.styling,
                                                    textColor: e.target.value,
                                                },
                                            })
                                        }
                                        placeholder="#000000"
                                        className="flex-1 px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 font-mono text-sm"
                                    />
                                </div>
                            </div>

                            {/* Padding */}
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">
                                    Padding (px)
                                </label>
                                <input
                                    type="number"
                                    value={editedSection.styling?.padding || '20'}
                                    onChange={(e) =>
                                        setEditedSection({
                                            ...editedSection,
                                            styling: {
                                                ...editedSection.styling,
                                                padding: e.target.value,
                                            },
                                        })
                                    }
                                    min="0"
                                    max="200"
                                    className="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                />
                            </div>

                            {/* Preview */}
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-2">
                                    Preview
                                </label>
                                <div
                                    className="p-4 border border-slate-200 rounded-lg min-h-24 text-sm"
                                    style={{
                                        backgroundColor: editedSection.styling?.backgroundColor || '#ffffff',
                                        color: editedSection.styling?.textColor || '#000000',
                                        padding: `${editedSection.styling?.padding || 20}px`,
                                    }}
                                    dangerouslySetInnerHTML={{
                                        __html: editedSection.content.substring(0, 150) + '...',
                                    }}
                                />
                            </div>
                        </div>
                    )}
                </div>

                {/* Footer */}
                <div className="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-200 bg-slate-50">
                    <button
                        onClick={handleReset}
                        className="px-4 py-2 text-slate-700 hover:bg-slate-200 rounded-lg font-medium transition-all"
                    >
                        <RotateCcw className="w-4 h-4 inline mr-2" />
                        Reset
                    </button>
                    <button
                        onClick={onClose}
                        className="px-4 py-2 text-slate-700 hover:bg-slate-200 rounded-lg font-medium transition-all"
                    >
                        Cancel
                    </button>
                    <button
                        onClick={handleSave}
                        className="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold transition-all shadow-lg shadow-blue-600/20"
                    >
                        <Save className="w-4 h-4 inline mr-2" />
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    )
}

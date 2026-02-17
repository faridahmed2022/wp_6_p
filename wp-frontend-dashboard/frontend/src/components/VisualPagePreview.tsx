import { Monitor, Tablet, Smartphone } from 'lucide-react'
import type { PageSection } from './SectionsManager'

interface VisualPagePreviewProps {
    sections: PageSection[]
    device: 'desktop' | 'tablet' | 'mobile'
    pageTitle: string
    hoveredSectionId?: string | null
}

export default function VisualPagePreview({ 
    sections, 
    device, 
    pageTitle,
    hoveredSectionId 
}: VisualPagePreviewProps) {
    const deviceWidths = {
        desktop: 'w-full',
        tablet: 'w-[768px]',
        mobile: 'w-[375px]'
    }

    const deviceIcons = {
        desktop: Monitor,
        tablet: Tablet,
        mobile: Smartphone
    }

    const DeviceIcon = deviceIcons[device]

    return (
        <div className="flex flex-col h-full">
            {/* Preview Header */}
            <div className="bg-white border-b border-slate-200 px-6 py-4">
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-2">
                        <DeviceIcon className="w-4 h-4 text-slate-600" />
                        <span className="text-sm font-bold text-slate-700 uppercase tracking-wider">
                            Live Preview ({device})
                        </span>
                    </div>
                    <div className="text-xs text-slate-500">
                        {device === 'desktop' && 'Full Width'}
                        {device === 'tablet' && '768px'}
                        {device === 'mobile' && '375px'}
                    </div>
                </div>
            </div>

            {/* Preview Content */}
            <div className="flex-1 overflow-auto p-8">
                <div className="flex justify-center">
                    <div className={`${deviceWidths[device]} mx-auto transition-all duration-300 bg-white shadow-2xl rounded-lg overflow-hidden`}>
                        {/* Page Preview */}
                        <div className="min-h-screen">
                            {/* Page Header */}
                            <div className="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-12 text-center">
                                <h1 className="text-3xl font-bold mb-2">{pageTitle || 'Your Page Title'}</h1>
                                <p className="text-blue-100 text-sm">This is how your page will look when published</p>
                            </div>

                            {/* Sections Preview */}
                            {sections.length === 0 ? (
                                <div className="p-16 text-center">
                                    <div className="text-slate-300 mb-4">
                                        <Monitor className="w-20 h-20 mx-auto" />
                                    </div>
                                    <p className="text-slate-400 text-sm">
                                        No sections to preview yet.<br />
                                        Add sections to see them here.
                                    </p>
                                </div>
                            ) : (
                                sections
                                    .filter(section => section.visible !== false)
                                    .map((section, index) => {
                                        const bgColor = section.styling?.backgroundColor || '#ffffff'
                                        const textColor = section.styling?.textColor || '#000000'
                                        const padding = section.styling?.padding || '20'
                                        const isHovered = hoveredSectionId === section.id

                                        return (
                                            <div
                                                key={section.id}
                                                className={`transition-all duration-200 ${
                                                    isHovered ? 'ring-4 ring-blue-500 ring-inset' : ''
                                                }`}
                                                style={{
                                                    backgroundColor: bgColor,
                                                    color: textColor,
                                                    padding: `${padding}px`
                                                }}
                                            >
                                                {/* Section Number Badge (for reference) */}
                                                <div className="mb-4">
                                                    <span className="inline-block px-3 py-1 bg-slate-900/10 rounded-full text-xs font-bold">
                                                        Section {index + 1}
                                                    </span>
                                                </div>

                                                {/* Section Content */}
                                                <div 
                                                    className="prose prose-sm max-w-none"
                                                    dangerouslySetInnerHTML={{ __html: section.content }}
                                                    style={{ color: textColor }}
                                                />
                                            </div>
                                        )
                                    })
                            )}

                            {/* Page Footer */}
                            <div className="bg-slate-900 text-white px-8 py-8 text-center">
                                <p className="text-sm text-slate-400">
                                    © {new Date().getFullYear()} • Page built with Visual Page Builder
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {/* Preview Info Footer */}
            <div className="bg-white border-t border-slate-200 px-6 py-3">
                <div className="flex items-center justify-between text-xs text-slate-500">
                    <div>
                        {sections.filter(s => s.visible !== false).length} visible sections
                    </div>
                    <div>
                        Updates in real-time as you edit
                    </div>
                </div>
            </div>
        </div>
    )
}

import { type PageSection } from './SectionsManager'
import { FileText, ImagePlus, Zap, Quote, Video } from 'lucide-react'

interface SectionTemplatesProps {
    onSelectTemplate: (section: PageSection) => void
}

export function SectionTemplates({ onSelectTemplate }: SectionTemplatesProps) {
    const templates: Array<{ id: string; name: string; icon: React.ReactNode; section: PageSection }> = [
        {
            id: 'text',
            name: 'Text',
            icon: <FileText className="w-5 h-5" />,
            section: {
                id: `section-${Date.now()}`,
                title: 'Text Section',
                content: '<p>Add your text content here...</p>',
                styling: { backgroundColor: '#ffffff', textColor: '#000000', padding: '20' }
            }
        },
        {
            id: 'text-image',
            name: 'Text + Image',
            icon: <ImagePlus className="w-5 h-5" />,
            section: {
                id: `section-${Date.now()}`,
                title: 'Text with Image',
                content: '<div style="display: flex; gap: 20px;"><div style="flex: 1;"><p>Add your text here...</p></div><div style="flex: 1;"><img src="" alt="Section image" style="width: 100%; height: auto;" /></div></div>',
                styling: { backgroundColor: '#ffffff', textColor: '#000000', padding: '20' }
            }
        },
        {
            id: 'cta',
            name: 'Call-to-Action',
            icon: <Zap className="w-5 h-5" />,
            section: {
                id: `section-${Date.now()}`,
                title: 'CTA Section',
                content: '<div style="text-align: center; padding: 30px;"><h2>Ready to get started?</h2><p>Your call-to-action message here...</p><a href="#" style="display: inline-block; background: #3b82f6; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 15px;">Click Here</a></div>',
                styling: { backgroundColor: '#f3f4f6', textColor: '#000000', padding: '40' }
            }
        },
        {
            id: 'quote',
            name: 'Quote/Testimonial',
            icon: <Quote className="w-5 h-5" />,
            section: {
                id: `section-${Date.now()}`,
                title: 'Testimonial',
                content: '<blockquote style="border-left: 4px solid #3b82f6; padding-left: 20px; font-size: 18px; font-style: italic; color: #666;"><p>"Your testimonial text here..."</p><p style="margin-top: 10px; font-weight: bold; font-style: normal;">— Client Name</p></blockquote>',
                styling: { backgroundColor: '#f9fafb', textColor: '#000000', padding: '30' }
            }
        },
        {
            id: 'video',
            name: 'Video',
            icon: <Video className="w-5 h-5" />,
            section: {
                id: `section-${Date.now()}`,
                title: 'Video Section',
                content: '<div style="position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 8px;"><iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allowfullscreen></iframe></div><p style="margin-top: 15px;">Add your video description here...</p>',
                styling: { backgroundColor: '#ffffff', textColor: '#000000', padding: '20' }
            }
        }
    ]

    return (
        <div className="max-h-64 overflow-y-auto grid grid-cols-3 gap-2 p-3 bg-slate-50 rounded-lg border border-slate-200">
            {templates.map(template => (
                <button
                    key={template.id}
                    onClick={() => onSelectTemplate(template.section)}
                    className="flex flex-col items-center gap-2 p-3 bg-white border border-slate-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-all"
                    title={`Create ${template.name} section`}
                >
                    <div className="text-slate-600">{template.icon}</div>
                    <span className="text-xs font-semibold text-slate-700 text-center">{template.name}</span>
                </button>
            ))}
        </div>
    )
}

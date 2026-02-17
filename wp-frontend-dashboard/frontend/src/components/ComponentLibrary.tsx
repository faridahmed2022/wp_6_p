import { useState } from 'react'
import { FileText, ImagePlus, Layout, Columns, Grid3x3, Quote, Video, Phone, Plus, Star, Zap } from 'lucide-react'
import type { PageSection } from './SectionsManager'

interface ComponentLibraryProps {
    onAddSection: (section: PageSection) => void
}

interface ComponentTemplate {
    id: string
    name: string
    category: 'layout' | 'content' | 'media' | 'cta' | 'testimonial' | 'feature'
    icon: React.ReactNode
    section: Omit<PageSection, 'id'>
    preview?: string
}

export default function ComponentLibrary({ onAddSection }: ComponentLibraryProps) {
    const [activeCategory, setActiveCategory] = useState<string>('all')
    const [searchQuery, setSearchQuery] = useState('')

    const categories = [
        { id: 'all', label: 'All Components', icon: Grid3x3 },
        { id: 'layout', label: 'Layout', icon: Layout },
        { id: 'content', label: 'Content', icon: FileText },
        { id: 'media', label: 'Media', icon: ImagePlus },
        { id: 'cta', label: 'Call to Action', icon: Zap },
        { id: 'testimonial', label: 'Testimonials', icon: Quote },
        { id: 'feature', label: 'Features', icon: Star }
    ]

    const templates: ComponentTemplate[] = [
        // HERO SECTIONS
        {
            id: 'hero-centered',
            name: 'Hero - Centered',
            category: 'layout',
            icon: <Layout className="w-5 h-5" />,
            section: {
                title: 'Hero Section - Centered',
                content: `
                    <div style="text-align: center; padding: 80px 20px;">
                        <h1 style="font-size: 48px; font-weight: bold; margin-bottom: 20px; line-height: 1.2;">
                            Welcome to Your Amazing Website
                        </h1>
                        <p style="font-size: 20px; color: #666; max-width: 600px; margin: 0 auto 30px;">
                            Build beautiful pages with our drag-and-drop page builder. No coding required.
                        </p>
                        <div style="display: inline-flex; gap: 15px;">
                            <a href="#" style="display: inline-block; background: #3b82f6; color: white; padding: 16px 32px; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 18px;">Get Started</a>
                            <a href="#" style="display: inline-block; background: transparent; color: #3b82f6; padding: 16px 32px; border: 2px solid #3b82f6; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 18px;">Learn More</a>
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#f8fafc', textColor: '#1e293b', padding: '60' }
            }
        },
        {
            id: 'hero-image',
            name: 'Hero with Image',
            category: 'layout',
            icon: <ImagePlus className="w-5 h-5" />,
            section: {
                title: 'Hero with Image',
                content: `
                    <div style="display: flex; gap: 40px; align-items: center; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 300px;">
                            <h1 style="font-size: 42px; font-weight: bold; margin-bottom: 20px; line-height: 1.2;">
                                Build Your Dream Website Today
                            </h1>
                            <p style="font-size: 18px; color: #64748b; margin-bottom: 30px;">
                                Professional website builder with powerful features and beautiful templates.
                            </p>
                            <a href="#" style="display: inline-block; background: #8b5cf6; color: white; padding: 16px 32px; border-radius: 12px; text-decoration: none; font-weight: bold;">Start Building</a>
                        </div>
                        <div style="flex: 1; min-width: 300px;">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&h=600&fit=crop" alt="Hero Image" style="width: 100%; height: auto; border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);" />
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#ffffff', textColor: '#1e293b', padding: '60' }
            }
        },

        // COLUMN LAYOUTS
        {
            id: 'columns-2',
            name: '2 Columns',
            category: 'layout',
            icon: <Columns className="w-5 h-5" />,
            section: {
                title: 'Two Column Layout',
                content: `
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 40px;">
                        <div>
                            <h3 style="font-size: 24px; font-weight: bold; margin-bottom: 15px;">Column 1</h3>
                            <p style="color: #64748b; line-height: 1.6;">Add your content here. This is a flexible two-column layout perfect for comparisons or side-by-side content.</p>
                        </div>
                        <div>
                            <h3 style="font-size: 24px; font-weight: bold; margin-bottom: 15px;">Column 2</h3>
                            <p style="color: #64748b; line-height: 1.6;">Add your content here. You can include text, images, or any other content you need.</p>
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#ffffff', textColor: '#1e293b', padding: '40' }
            }
        },
        {
            id: 'columns-3',
            name: '3 Columns',
            category: 'layout',
            icon: <Grid3x3 className="w-5 h-5" />,
            section: {
                title: 'Three Column Layout',
                content: `
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
                        <div style="text-align: center;">
                            <div style="width: 80px; height: 80px; background: #dbeafe; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 36px;">🚀</div>
                            <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">Fast</h3>
                            <p style="color: #64748b; font-size: 14px;">Lightning-fast performance for the best user experience.</p>
                        </div>
                        <div style="text-align: center;">
                            <div style="width: 80px; height: 80px; background: #fce7f3; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 36px;">💎</div>
                            <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">Beautiful</h3>
                            <p style="color: #64748b; font-size: 14px;">Stunning designs that captivate your audience.</p>
                        </div>
                        <div style="text-align: center;">
                            <div style="width: 80px; height: 80px; background: #dcfce7; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 36px;">🎯</div>
                            <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">Effective</h3>
                            <p style="color: #64748b; font-size: 14px;">Results-driven strategies that convert visitors.</p>
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#f8fafc', textColor: '#1e293b', padding: '50' }
            }
        },

        // FEATURE SECTIONS
        {
            id: 'features-cards',
            name: 'Feature Cards',
            category: 'feature',
            icon: <Star className="w-5 h-5" />,
            section: {
                title: 'Features Section',
                content: `
                    <div style="text-align: center; margin-bottom: 50px;">
                        <h2 style="font-size: 36px; font-weight: bold; margin-bottom: 15px;">Amazing Features</h2>
                        <p style="font-size: 18px; color: #64748b;">Everything you need to build a successful website</p>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                        <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: bold;">✓</div>
                            <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">Easy to Use</h3>
                            <p style="color: #64748b; line-height: 1.6;">Intuitive drag-and-drop interface makes building pages simple.</p>
                        </div>
                        <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: bold;">⚡</div>
                            <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">Super Fast</h3>
                            <p style="color: #64748b; line-height: 1.6;">Optimized performance for lightning-fast load times.</p>
                        </div>
                        <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: bold;">📱</div>
                            <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">Responsive</h3>
                            <p style="color: #64748b; line-height: 1.6;">Looks perfect on all devices, from mobile to desktop.</p>
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#f8fafc', textColor: '#1e293b', padding: '60' }
            }
        },

        // CTA SECTIONS
        {
            id: 'cta-centered',
            name: 'Call to Action - Centered',
            category: 'cta',
            icon: <Zap className="w-5 h-5" />,
            section: {
                title: 'Call to Action',
                content: `
                    <div style="text-align: center; padding: 60px 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px;">
                        <h2 style="font-size: 36px; font-weight: bold; color: white; margin-bottom: 20px;">Ready to Get Started?</h2>
                        <p style="font-size: 18px; color: rgba(255,255,255,0.9); margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
                            Join thousands of satisfied customers and transform your business today.
                        </p>
                        <a href="#" style="display: inline-block; background: white; color: #667eea; padding: 18px 40px; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 18px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                            Start Free Trial
                        </a>
                    </div>
                `,
                styling: { backgroundColor: '#ffffff', textColor: '#1e293b', padding: '40' }
            }
        },

        // TESTIMONIALS
        {
            id: 'testimonial-card',
            name: 'Testimonial Card',
            category: 'testimonial',
            icon: <Quote className="w-5 h-5" />,
            section: {
                title: 'Customer Testimonial',
                content: `
                    <div style="max-width: 700px; margin: 0 auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <div style="font-size: 48px; color: #3b82f6; line-height: 1; margin-bottom: 20px;">"</div>
                        <p style="font-size: 20px; color: #1e293b; line-height: 1.6; margin-bottom: 30px; font-style: italic;">
                            This page builder has completely transformed how we create content. The drag-and-drop interface is intuitive, and the results are stunning. Highly recommended!
                        </p>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%;"></div>
                            <div>
                                <div style="font-weight: bold; color: #1e293b; margin-bottom: 5px;">Sarah Johnson</div>
                                <div style="color: #64748b; font-size: 14px;">CEO, TechStart Inc.</div>
                            </div>
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#f8fafc', textColor: '#1e293b', padding: '60' }
            }
        },

        // CONTENT SECTIONS
        {
            id: 'text-image-right',
            name: 'Text with Image (Right)',
            category: 'content',
            icon: <FileText className="w-5 h-5" />,
            section: {
                title: 'Content Section',
                content: `
                    <div style="display: flex; gap: 50px; align-items: center; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 300px;">
                            <h2 style="font-size: 32px; font-weight: bold; margin-bottom: 20px;">Why Choose Us</h2>
                            <p style="font-size: 16px; color: #64748b; line-height: 1.8; margin-bottom: 20px;">
                                We provide exceptional service and innovative solutions that help your business grow. Our team of experts is dedicated to delivering results that exceed your expectations.
                            </p>
                            <ul style="list-style: none; padding: 0;">
                                <li style="padding: 10px 0; color: #1e293b;">✓ Professional Quality</li>
                                <li style="padding: 10px 0; color: #1e293b;">✓ 24/7 Support</li>
                                <li style="padding: 10px 0; color: #1e293b;">✓ Money-back Guarantee</li>
                            </ul>
                        </div>
                        <div style="flex: 1; min-width: 300px;">
                            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=400&fit=crop" alt="Content Image" style="width: 100%; height: auto; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);" />
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#ffffff', textColor: '#1e293b', padding: '50' }
            }
        },

        // MEDIA SECTIONS
        {
            id: 'video-embed',
            name: 'Video Section',
            category: 'media',
            icon: <Video className="w-5 h-5" />,
            section: {
                title: 'Video Section',
                content: `
                    <div style="max-width: 900px; margin: 0 auto; text-align: center;">
                        <h2 style="font-size: 36px; font-weight: bold; margin-bottom: 15px;">Watch Our Story</h2>
                        <p style="font-size: 18px; color: #64748b; margin-bottom: 40px;">See how we're making a difference</p>
                        <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
                            <iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;" src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ" title="Video" loading="lazy" allowfullscreen sandbox="allow-scripts allow-same-origin allow-presentation"></iframe>
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#f8fafc', textColor: '#1e293b', padding: '60' }
            }
        },

        // CONTACT SECTIONS
        {
            id: 'contact-info',
            name: 'Contact Information',
            category: 'content',
            icon: <Phone className="w-5 h-5" />,
            section: {
                title: 'Contact Information',
                content: `
                    <div style="text-align: center; margin-bottom: 40px;">
                        <h2 style="font-size: 36px; font-weight: bold; margin-bottom: 15px;">Get In Touch</h2>
                        <p style="font-size: 18px; color: #64748b;">We'd love to hear from you</p>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; max-width: 900px; margin: 0 auto;">
                        <div style="text-align: center; padding: 30px; background: white; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                            <div style="width: 60px; height: 60px; background: #dbeafe; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 24px;">📧</div>
                            <h3 style="font-weight: bold; margin-bottom: 10px;">Email Us</h3>
                            <p style="color: #3b82f6;">hello@example.com</p>
                        </div>
                        <div style="text-align: center; padding: 30px; background: white; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                            <div style="width: 60px; height: 60px; background: #dcfce7; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 24px;">📞</div>
                            <h3 style="font-weight: bold; margin-bottom: 10px;">Call Us</h3>
                            <p style="color: #10b981;">+1 (555) 123-4567</p>
                        </div>
                        <div style="text-align: center; padding: 30px; background: white; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                            <div style="width: 60px; height: 60px; background: #fce7f3; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 24px;">📍</div>
                            <h3 style="font-weight: bold; margin-bottom: 10px;">Visit Us</h3>
                            <p style="color: #ec4899;">123 Main St, City</p>
                        </div>
                    </div>
                `,
                styling: { backgroundColor: '#f8fafc', textColor: '#1e293b', padding: '60' }
            }
        }
    ]

    const filteredTemplates = templates.filter(template => {
        const matchesCategory = activeCategory === 'all' || template.category === activeCategory
        const matchesSearch = !searchQuery || 
            template.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
            template.category.toLowerCase().includes(searchQuery.toLowerCase())
        return matchesCategory && matchesSearch
    })

    return (
        <div className="h-full flex flex-col">
            {/* Header */}
            <div className="px-6 py-4 border-b border-slate-200">
                <h3 className="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Component Library</h3>
                <input
                    type="text"
                    placeholder="Search components..."
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                />
            </div>

            {/* Category Tabs */}
            <div className="px-4 py-3 border-b border-slate-200 overflow-x-auto">
                <div className="flex gap-2">
                    {categories.map(cat => {
                        const Icon = cat.icon
                        return (
                            <button
                                key={cat.id}
                                onClick={() => setActiveCategory(cat.id)}
                                className={`px-3 py-2 text-xs font-bold rounded-lg transition-all whitespace-nowrap ${
                                    activeCategory === cat.id
                                        ? 'bg-blue-100 text-blue-700'
                                        : 'bg-slate-50 text-slate-600 hover:bg-slate-100'
                                }`}
                            >
                                <Icon className="w-3 h-3 inline mr-1" />
                                {cat.label}
                            </button>
                        )
                    })}
                </div>
            </div>

            {/* Components Grid */}
            <div className="flex-1 overflow-y-auto p-4">
                <div className="grid grid-cols-1 gap-3">
                    {filteredTemplates.map(template => (
                        <button
                            key={template.id}
                            onClick={() => onAddSection({ ...template.section, id: `section-${Date.now()}` })}
                            className="group text-left p-4 bg-white border-2 border-slate-200 rounded-xl hover:border-blue-500 hover:shadow-lg transition-all cursor-pointer"
                        >
                            <div className="flex items-start gap-3">
                                <div className="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white group-hover:scale-110 transition-transform">
                                    {template.icon}
                                </div>
                                <div className="flex-1 min-w-0">
                                    <div className="font-bold text-slate-900 text-sm mb-1 group-hover:text-blue-600 transition-colors">
                                        {template.name}
                                    </div>
                                    <div className="text-xs text-slate-500 capitalize">
                                        {template.category}
                                    </div>
                                </div>
                                <div className="flex-shrink-0 text-blue-600 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <Plus className="w-5 h-5" />
                                </div>
                            </div>
                        </button>
                    ))}
                </div>

                {filteredTemplates.length === 0 && (
                    <div className="text-center py-12">
                        <Grid3x3 className="w-12 h-12 text-slate-300 mx-auto mb-3" />
                        <p className="text-sm text-slate-400">No components found</p>
                    </div>
                )}
            </div>

            {/* Footer Info */}
            <div className="px-4 py-3 bg-slate-50 border-t border-slate-200">
                <p className="text-xs text-slate-500 text-center">
                    Click any component to add it to your page
                </p>
            </div>
        </div>
    )
}

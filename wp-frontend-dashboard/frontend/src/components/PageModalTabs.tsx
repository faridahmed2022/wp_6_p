interface PageModalTabsProps {
    activeTab: 'content' | 'seo' | 'design' | 'sections' | 'media' | 'publish'
    setActiveTab: (tab: 'content' | 'seo' | 'design' | 'sections' | 'media' | 'publish') => void
}

export function PageModalTabs({ activeTab, setActiveTab }: PageModalTabsProps) {
    const tabs = [
        { id: 'content', label: 'Content' },
        { id: 'seo', label: 'SEO' },
        { id: 'design', label: 'Design' },
        { id: 'sections', label: 'Sections' },
        { id: 'media', label: 'Media' },
        { id: 'publish', label: 'Publishing' }
    ]

    return (
        <div className="flex border-b border-slate-200 mb-6">
            {tabs.map(tab => (
                <button
                    key={tab.id}
                    onClick={() => setActiveTab(tab.id as any)}
                    className={`px-6 py-3 text-sm font-bold whitespace-nowrap transition-all relative ${
                        activeTab === tab.id
                            ? 'text-blue-600'
                            : 'text-slate-600 hover:text-slate-900'
                    }`}
                >
                    {tab.label}
                    {activeTab === tab.id && (
                        <div className="absolute bottom-0 left-0 right-0 h-1 bg-blue-600 rounded-t"></div>
                    )}
                </button>
            ))}
        </div>
    )
}

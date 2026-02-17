import {
    Loader2,
    Users,
    FileText,
    Image,
    TrendingUp,
    ArrowUpRight
} from 'lucide-react'
import { useEffect, useState } from 'react'
import { useNavigate } from 'react-router-dom'
import toast from 'react-hot-toast'

interface OverviewResponse {
    stats: {
        posts: number
        pages: number
        media: number
        users: number
    }
    recent_posts: Array<{
        id: number
        title: string
        status: string
        date: string
        author: string
    }>
}

export default function Overview() {
    const navigate = useNavigate()
    const [data, setData] = useState<OverviewResponse | null>(null)
    const [loading, setLoading] = useState(true)

    useEffect(() => {
        const fetchOverview = async () => {
            setLoading(true)
            try {
                const response = await fetch(`${(window as any).WPFD.api}wpfd/v1/dashboard/overview`, {
                    headers: {
                        'X-WP-Nonce': (window as any).WPFD.nonce,
                    },
                })

                const result = await response.json()
                if (!response.ok) {
                    throw new Error(result?.message || 'Failed to load dashboard overview')
                }

                setData(result)
            } catch (error: any) {
                toast.error(error?.message || 'Failed to load dashboard overview')
                setData(null)
            } finally {
                setLoading(false)
            }
        }

        fetchOverview()
    }, [])

    const stats = [
        { name: 'Total Posts', value: data?.stats.posts ?? 0, icon: FileText },
        { name: 'Total Pages', value: data?.stats.pages ?? 0, icon: FileText },
        { name: 'Media Items', value: data?.stats.media ?? 0, icon: Image },
        { name: 'Active Users', value: data?.stats.users ?? 0, icon: Users },
    ]

    const recentPosts = data?.recent_posts ?? []

    return (
        <div className="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div>
                <h1 className="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Dashboard Overview</h1>
                <p className="text-slate-500 mt-1 text-base md:text-lg font-medium">Welcome back! Here's what's happening today.</p>
            </div>

            {/* Stats Grid */}
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                {stats.map((item) => (
                    <div key={item.name} className="bg-white border border-slate-100 p-4 md:p-6 rounded-2xl md:rounded-[2rem] hover:border-blue-500/30 transition-all duration-300 group shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(0,0,0,0.08)] hover:-translate-y-1">
                        <div className="flex items-center justify-between mb-4 md:mb-5">
                            <div className="p-2 md:p-3 bg-slate-50 rounded-xl md:rounded-2xl group-hover:bg-blue-600/10 transition-colors duration-300">
                                <item.icon className="w-5 md:w-6 h-5 md:h-6 text-slate-400 group-hover:text-blue-600 transition-colors" />
                            </div>
                            <span className="flex items-center text-[8px] md:text-[10px] font-black tracking-wider uppercase px-2 py-1 md:px-2.5 rounded-full bg-blue-500/10 text-blue-600">
                                <ArrowUpRight className="w-2.5 md:w-3 h-2.5 md:h-3 mr-1" />
                                Live
                            </span>
                        </div>
                        <p className="text-slate-400 text-xs font-bold uppercase tracking-widest">{item.name}</p>
                        <p className="text-2xl md:text-3xl font-black text-slate-900 mt-1.5">{item.value.toLocaleString()}</p>
                    </div>
                ))}
            </div>

            {/* Main Content Grid */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-8">
                {/* Recent Posts */}
                <div className="lg:col-span-2 bg-white border border-slate-100 rounded-2xl md:rounded-[2rem] p-4 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <div className="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 md:mb-8">
                        <h3 className="text-lg md:text-xl font-black text-slate-900 flex items-center tracking-tight mb-4 md:mb-0">
                            <FileText className="w-6 h-6 mr-3 text-blue-600" />
                            Recent activity
                        </h3>
                        <button 
                            onClick={() => navigate('/dashboard/posts')}
                            className="text-sm font-semibold text-blue-500 hover:text-blue-400 transition-colors"
                        >
                            View All
                        </button>
                    </div>
                    <div className="space-y-4">
                        {loading ? (
                            <div className="flex items-center justify-center py-8 text-slate-500 text-sm font-medium">
                                <Loader2 className="w-4 h-4 mr-2 animate-spin" />
                                Loading recent activity...
                            </div>
                        ) : recentPosts.length === 0 ? (
                            <div className="text-center py-8 text-slate-500 text-sm font-medium">No recent posts found.</div>
                        ) : (
                            recentPosts.map((post, index) => (
                                <div key={post.id} className="flex items-center justify-between p-5 bg-slate-50/40 hover:bg-slate-50 rounded-2xl transition-all duration-300 border border-transparent hover:border-slate-100 cursor-pointer group" onClick={() => navigate('/dashboard/posts')}>
                                    <div className="flex items-center space-x-5">
                                        <div className="w-14 h-14 bg-white shadow-sm border border-slate-100 rounded-2xl flex items-center justify-center font-black text-slate-300 group-hover:text-blue-500 transition-colors">{index + 1}</div>
                                        <div>
                                            <h4 className="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{post.title || '(no title)'}</h4>
                                            <p className="text-[10px] text-slate-400 mt-1.5 uppercase tracking-widest font-black">
                                                {new Date(post.date).toLocaleDateString()} • {post.author}
                                            </p>
                                        </div>
                                    </div>
                                    <div className="flex items-center space-x-2">
                                        <span className="px-2 py-1 bg-blue-500/10 text-blue-500 text-[10px] font-bold rounded uppercase">{post.status}</span>
                                    </div>
                                </div>
                            ))
                        )}
                    </div>
                </div>

                {/* Quick Links / Activity */}
                <div className="bg-white border border-slate-100 rounded-[2rem] p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                    <h3 className="text-xl font-black text-slate-900 mb-8 flex items-center tracking-tight">
                        <TrendingUp className="w-6 h-6 mr-3 text-indigo-600" />
                        Quick actions
                    </h3>
                    <div className="grid grid-cols-1 gap-3">
                        <button 
                            onClick={() => navigate('/dashboard/posts')}
                            className="w-full py-4.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-2xl font-black text-sm flex items-center justify-center transition-all shadow-xl shadow-blue-500/20 active:scale-95"
                        >
                            <FileText className="w-5 h-5 mr-2.5" />
                            New post
                        </button>
                        <button 
                            onClick={() => navigate('/dashboard/media')}
                            className="w-full py-4.5 px-4 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-2xl font-bold text-sm flex items-center justify-center transition-all border border-slate-100 active:scale-95"
                        >
                            <Image className="w-5 h-5 mr-2.5" />
                            Media library
                        </button>
                        <button 
                            onClick={() => navigate('/dashboard/pages')}
                            className="w-full py-4.5 px-4 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-2xl font-bold text-sm flex items-center justify-center transition-all border border-slate-100 active:scale-95"
                        >
                            <FileText className="w-5 h-5 mr-2.5" />
                            Add page
                        </button>
                    </div>

                    <div className="mt-8 pt-8 border-t border-slate-100">
                        <p className="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Storage Usage</p>
                        <div className="space-y-4">
                            <div>
                                <div className="flex justify-between text-xs font-bold mb-2">
                                    <span className="text-slate-500 uppercase tracking-tighter">Images</span>
                                    <span className="text-slate-900 tracking-widest">{Math.min(100, Math.max(0, Math.round(((data?.stats.media ?? 0) / 1000) * 100)))}%</span>
                                </div>
                                <div className="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div
                                        className="h-full bg-blue-500 rounded-full shadow-[0_0_8px_rgba(59,130,246,0.5)]"
                                        style={{ width: `${Math.min(100, Math.max(0, Math.round(((data?.stats.media ?? 0) / 1000) * 100)))}%` }}
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    )
}

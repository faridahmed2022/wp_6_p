/**
 * VideoEmbedHelper.ts
 * Utility functions for secure video embeds
 * 
 * Handles:
 * - YouTube URL parsing (regular & short forms)
 * - YouTube no-cookie domain URLs
 * - Security attributes (sandbox, referrerPolicy)
 * - Responsive iframe generation
 */

export interface VideoEmbedOptions {
    videoId: string
    enableNoCookie?: boolean
    title?: string
    width?: number
    height?: number
    responsive?: boolean
}

/**
 * Extract YouTube video ID from various URL formats
 * 
 * Supports:
 * - https://www.youtube.com/watch?v=dQw4w9WgXcQ
 * - https://youtu.be/dQw4w9WgXcQ
 * - dQw4w9WgXcQ
 * - youtube.com/embed/dQw4w9WgXcQ
 */
export function extractYouTubeVideoId(url: string): string | null {
    // Already a video ID
    if (/^[a-zA-Z0-9_-]{11}$/.test(url)) {
        return url
    }

    // youtube.com/watch?v=ID
    const match1 = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/)
    if (match1) return match1[1]

    // youtube.com/embed/ID
    const match2 = url.match(/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/)
    if (match2) return match2[1]

    return null
}

/**
 * Generate secure YouTube embed HTML
 * 
 * Uses youtube-nocookie.com by default to minimize tracking cookies
 * Includes sandbox restrictions and proper accessibility attributes
 */
export function generateYouTubeEmbed(options: VideoEmbedOptions): string {
    const {
        videoId,
        enableNoCookie = true,
        title = 'Video',
        responsive = true
    } = options

    const domain = enableNoCookie ? 'youtube-nocookie.com' : 'youtube.com'
    const iframeSrc = `https://www.${domain}/embed/${videoId}`

    if (responsive) {
        // Responsive container (16:9 aspect ratio)
        return `
<div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
    <iframe 
        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;" 
        src="${iframeSrc}" 
        title="${title}" 
        loading="lazy"
        allowfullscreen 
        sandbox="allow-scripts allow-same-origin allow-presentation"
    ></iframe>
</div>
        `.trim()
    } else {
        // Fixed size iframe
        return `
<iframe 
    src="${iframeSrc}" 
    title="${title}" 
    loading="lazy"
    width="560" 
    height="315" 
    style="border: none; border-radius: 8px;"
    allowfullscreen 
    sandbox="allow-scripts allow-same-origin allow-presentation"
></iframe>
        `.trim()
    }
}

/**
 * Vimeo embed helper
 */
export function generateVimeoEmbed(videoId: string, title: string = 'Video'): string {
    return `
<div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 16px;">
    <iframe 
        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;" 
        src="https://player.vimeo.com/video/${videoId}" 
        title="${title}" 
        loading="lazy"
        allowfullscreen
        sandbox="allow-scripts allow-same-origin allow-presentation"
    ></iframe>
</div>
    `.trim()
}

/**
 * Security attributes explanation:
 * 
 * sandbox="allow-scripts allow-same-origin allow-presentation"
 * - allow-scripts: Allows JavaScript in iframe (needed for YouTube player)
 * - allow-same-origin: Allows same-origin requests (for proper YouTube functionality)
 * - allow-presentation: Allows fullscreen request
 * 
 * loading="lazy"
 * - Defers iframe loading until it's about to be viewed
 * - Improves page performance
 * 
 * youtube-nocookie.com vs youtube.com
 * - youtube-nocookie.com: Minimal cookies, no tracking until play is clicked
 * - youtube.com: May set cookies for tracking/analytics
 * 
 * referrerpolicy not included because:
 * - YouTube embeds may not work properly with strict referrer policies
 * - The default "no-referrer-when-downgrade" is reasonable
 */

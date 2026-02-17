import { useEffect, useId, useRef } from 'react'
import { AlertCircle, AlertTriangle } from 'lucide-react'

interface ConfirmDialogProps {
    open: boolean
    title: string
    message: string
    confirmLabel?: string
    cancelLabel?: string
    isDangerous?: boolean
    onConfirm: () => void
    onCancel: () => void
}

export default function ConfirmDialog({
    open,
    title,
    message,
    confirmLabel = 'Confirm',
    cancelLabel = 'Cancel',
    isDangerous = false,
    onConfirm,
    onCancel,
}: ConfirmDialogProps) {
    const panelRef = useRef<HTMLDivElement | null>(null)
    const cancelButtonRef = useRef<HTMLButtonElement | null>(null)
    const previousActiveElementRef = useRef<HTMLElement | null>(null)
    const titleId = useId()
    const descriptionId = useId()

    useEffect(() => {
        if (!open) return

        previousActiveElementRef.current = document.activeElement as HTMLElement | null
        document.body.style.overflow = 'hidden'

        window.setTimeout(() => {
            cancelButtonRef.current?.focus()
        }, 0)

        return () => {
            document.body.style.overflow = ''
            previousActiveElementRef.current?.focus()
        }
    }, [open])

    const handleKeyDown = (event: React.KeyboardEvent<HTMLDivElement>) => {
        if (event.key === 'Escape') {
            event.preventDefault()
            onCancel()
            return
        }

        if (event.key !== 'Tab') return

        const focusable = panelRef.current?.querySelectorAll<HTMLElement>(
            'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
        )

        if (!focusable || focusable.length === 0) return

        const first = focusable[0]
        const last = focusable[focusable.length - 1]

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault()
            last.focus()
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault()
            first.focus()
        }
    }

    if (!open) return null

    return (
        <div
            className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-[9999] animate-in fade-in duration-300"
            onClick={onCancel}
            onKeyDown={handleKeyDown}
            role={isDangerous ? 'alertdialog' : 'dialog'}
            aria-modal="true"
            aria-labelledby={titleId}
            aria-describedby={descriptionId}
        >
            <div
                className="bg-white rounded-3xl p-8 max-w-md w-full animate-in zoom-in-95 duration-300"
                onClick={(event) => event.stopPropagation()}
                ref={panelRef}
            >
                <div className="flex items-start gap-4 mb-6">
                    {isDangerous ? (
                        <AlertTriangle className="w-6 h-6 text-red-500 flex-shrink-0 mt-1" />
                    ) : (
                        <AlertCircle className="w-6 h-6 text-blue-500 flex-shrink-0 mt-1" />
                    )}
                    <div>
                        <h3 id={titleId} className={`text-xl font-black ${isDangerous ? 'text-red-900' : 'text-slate-900'}`}>{title}</h3>
                        <p id={descriptionId} className="text-sm text-slate-600 mt-2">{message}</p>
                    </div>
                </div>
                <div className="flex gap-3">
                    <button
                        ref={cancelButtonRef}
                        onClick={onCancel}
                        className="flex-1 px-6 py-3 border border-slate-200 rounded-2xl font-bold text-slate-700 hover:bg-slate-50 transition-all"
                    >
                        {cancelLabel}
                    </button>
                    <button
                        onClick={onConfirm}
                        className={`flex-1 px-6 py-3 text-white rounded-2xl font-bold transition-all ${
                            isDangerous ? 'bg-red-600 hover:bg-red-700' : 'bg-blue-600 hover:bg-blue-700'
                        }`}
                    >
                        {confirmLabel}
                    </button>
                </div>
            </div>
        </div>
    )
}

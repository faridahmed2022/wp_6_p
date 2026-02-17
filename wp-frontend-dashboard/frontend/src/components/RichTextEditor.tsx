import { Editor } from '@tinymce/tinymce-react'
import { useRef, useEffect } from 'react'
import 'tinymce/tinymce'
import 'tinymce/icons/default'
import 'tinymce/themes/silver'
import 'tinymce/models/dom'
import 'tinymce/plugins/link'
import 'tinymce/plugins/lists'
import 'tinymce/plugins/code'
import 'tinymce/plugins/table'
import 'tinymce/plugins/image'
import 'tinymce/plugins/media'
import 'tinymce/plugins/wordcount'
import 'tinymce/plugins/preview'
import 'tinymce/plugins/autolink'

interface RichTextEditorProps {
    value: string
    onChange: (value: string) => void
}

export default function RichTextEditor({ value, onChange }: RichTextEditorProps) {
    const editorRef = useRef<any>(null)

    useEffect(() => {
        // Update editor content when value changes externally
        if (editorRef.current && editorRef.current.getContent() !== value) {
            editorRef.current.setContent(value)
        }
    }, [value])

    return (
        <Editor
            apiKey="no-key-needed-for-local"
            licenseKey="gpl"
            onInit={(_evt, editor) => {
                editorRef.current = editor
                editor.setContent(value)
            }}
            value={value}
            onEditorChange={(content) => onChange(content)}
            init={{
                height: 380,
                menubar: false,
                plugins: [
                    'autolink',
                    'lists',
                    'link',
                    'table',
                    'image',
                    'media',
                    'code',
                    'preview',
                    'wordcount'
                ],
                toolbar: [
                    'undo redo | blocks | bold italic underline | alignleft aligncenter alignright',
                    'bullist numlist | link image media table | code preview'
                ].join(' | '),
                skin_url: 'https://cdn.jsdelivr.net/npm/tinymce@6/skins/ui/oxide',
                content_css: 'https://cdn.jsdelivr.net/npm/tinymce@6/skins/content/default/content.css',
                content_style: 'body { font-family: Inter, system-ui, sans-serif; font-size: 14px; margin: 10px; }',
                setup: (editor: any) => {
                    editor.on('init', () => {
                        console.log('✅ Editor initialized')
                    })
                }
            }}
        />
    )
}

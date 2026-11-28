<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    @assets
        <link rel="stylesheet" href="{{ asset('assets/vendor/ckeditor5/ckeditor5.css') }}">
        <script src="{{ asset('assets/vendor/ckeditor5/ckeditor5.umd.js') }}"></script>
    @endassets

    <style>
        /* MAIN CONTAINER & BORDER OVERRIDES */
        .ck.ck-editor {
            width: 100% !important;
            border-color: #3f3f46 !important;
        }

        .ck.ck-editor__top,
        .ck.ck-editor__top .ck-sticky-panel__content,
        .ck.ck-editor__top .ck-sticky-panel .ck-toolbar,
        .ck.ck-toolbar {
            flex-wrap: wrap !important;
            background-color: #27272a !important;
            border-color: #3f3f46 !important;
            border-top-color: #3f3f46 !important;
            box-shadow: none !important;
        }

        .ck.ck-toolbar .ck-button,
        .ck.ck-toolbar .ck-dropdown__button {
            color: #f4f4f5 !important;
        }
        .ck.ck-toolbar .ck-button:hover,
        .ck.ck-toolbar .ck-dropdown__button:hover {
            background-color: #3f3f46 !important;
        }
        .ck.ck-toolbar .ck-button.ck-on,
        .ck.ck-toolbar .ck-dropdown__button.ck-on {
            background-color: #3f3f46 !important;
            color: #fbbf24 !important;
        }
        .ck.ck-toolbar .ck-separator {
            background-color: #3f3f46 !important;
        }

        /* DROPDOWN & LIST POPUP STYLES (FONT / HEADING / OPTIONS) */
        .ck.ck-dropdown__panel,
        .ck.ck-dropdown__panel .ck-list,
        .ck.ck-list {
            background-color: #27272a !important;
            border-color: #3f3f46 !important;
        }
        .ck.ck-list__item,
        .ck.ck-list__item .ck-button,
        .ck.ck-list__item .ck-button .ck-button__label {
            background-color: #27272a !important;
            color: #f4f4f5 !important;
        }
        .ck.ck-list__item .ck-button:hover,
        .ck.ck-list__item .ck-button:hover .ck-button__label,
        .ck.ck-list__item .ck-button.ck-on,
        .ck.ck-list__item .ck-button.ck-on .ck-button__label {
            background-color: #3f3f46 !important;
            color: #fbbf24 !important;
        }

        /* EDITABLE AREA & BORDER FIXES */
        .ck.ck-editor__main > .ck-editor__editable {
            min-height: 350px !important;
            background-color: #18181b !important;
            color: #f4f4f5 !important;
            border-color: #3f3f46 !important;
            border-top-color: #3f3f46 !important;
        }
        .ck.ck-editor__main > .ck-editor__editable.ck-focused {
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 1px #f59e0b !important;
        }

        /* SOURCE EDITING COLOR FIX */
        .ck-source-editing-area,
        .ck-source-editing-area textarea {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace !important;
            font-size: 13px !important;
            line-height: 1.6 !important;
        }
    </style>

    <!-- SINGLE ROOT DIV FOR LIVEWIRE COMPLIANCE -->
    <div>
        <div
            x-data="ckEditorComponent($wire, '{{$getStatePath() }}')"
            wire:ignore
        >
            <div x-ref="editor"></div>
        </div>
    </div>

    @script
    <script>
        Alpine.data('ckEditorComponent', (wire, statePath) => ({
            editorInstance: null,
            activeEditingWidget: null,

            init() {
                const start = () => {
                    // Check CKEditor 5 namespace or fallback to legacy window global
                    const CK = window.CKEDITOR_5 || window.CKEDITOR;
                    if (!CK || !CK.ClassicEditor) return;

                    const self = this;

                    // Custom Server Image Upload Adapter
                    class ServerUploadAdapter {
                        constructor(loader) {
                            this.loader = loader;
                        }

                        upload() {
                            return this.loader.file.then(file => new Promise((resolve, reject) => {
                                const data = new FormData();
                                data.append('upload', file);

                                // Fetch CSRF Token from Filament's window state or DOM meta tag
                                const csrfToken = window.Filament?.getCsrfToken() 
                                            || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                                            || '';

                                fetch('/admin/pages/upload-image', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': csrfToken,
                                        'Accept': 'application/json'
                                    },
                                    body: data
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error(`HTTP error! status: ${response.status}`);
                                    }
                                    return response.json();
                                })
                                .then(result => {
                                    if (result && result.url) {
                                        resolve({ default: result.url });
                                    } else {
                                        reject(result?.error?.message || 'Upload failed');
                                    }
                                })
                                .catch(error => reject(error));
                            }));
                        }

                        abort() {}
                    }

                    function ServerUploadAdapterPlugin(editor) {
                        if (editor.plugins.has('FileRepository')) {
                            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                                return new ServerUploadAdapter(loader);
                            };
                        }
                    }

                    class ShortcodeWidget extends CK.Plugin {
                        static get requires() { return [ CK.Widget ]; }

                        init() {
                            const editor = this.editor;

                            // 1. Schema Definition
                            editor.model.schema.register('shortcodeBlock', {
                                isObject: true,
                                isBlock: true,
                                allowWhere: '$block',
                                allowAttributes: [ 'shortcode', 'widgetType' ]
                            });

                            // 2. Downcast (Render Visual Widget inside CKEditor)
                            editor.conversion.for('editingDowncast').elementToElement({
                                model: 'shortcodeBlock',
                                view: (modelElement, { writer }) => {
                                    const shortcodeText = modelElement.getAttribute('shortcode') || '';
                                    const widgetType = modelElement.getAttribute('widgetType') || 'ui_block';

                                    const container = writer.createContainerElement('div', { 
                                        class: 'shortcode-widget-container',
                                        style: 'margin: 12px 0; user-select: none;'
                                    });

                                    const contentBox = writer.createRawElement('div', { class: 'shortcode-preview-box' }, (domElement) => {
                                        domElement.innerHTML = `
                                            <div style='background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);'>
                                                <div style='display: flex; align-items: center; gap: 8px; max-width: 80%; overflow: hidden;'>
                                                    <span style='background: #f59e0b; color: #0f172a; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 4px; text-transform: uppercase; white-space: nowrap;'>UI Block</span>
                                                    <code style='color: #fb7185; font-family: monospace; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;'>${widgetType}</code>
                                                </div>
                                                <button type='button' class='edit-block-btn' style='background: #2563eb; color: #ffffff; border: none; font-size: 11px; font-weight: 600; padding: 5px 12px; border-radius: 6px; cursor: pointer; transition: background 0.2s;'>
                                                    ✏️ Edit Block
                                                </button>
                                            </div>
                                        `;

                                        // Open Filament UI Block Modal scoped to clicked block type
                                        domElement.querySelector('.edit-block-btn')?.addEventListener('click', (e) => {
                                            e.preventDefault();
                                            e.stopPropagation();

                                            // Track current model element for edit update
                                            self.activeEditingWidget = modelElement;

                                            // Select this widget in editor model
                                            editor.model.change(writer => {
                                                writer.setSelection(modelElement, 'on');
                                            });

                                            const shortcodeAttr = modelElement.getAttribute('shortcode') || '';

                                            // Extract type="shortcode_type" using regex match
                                            let blockType = '';
                                            const match = shortcodeAttr.match(/type=["']([^"']+)["']/);
                                            if (match && match[1]) {
                                                blockType = match[1];
                                            }

                                            // Call Filament form component action passing the extracted block type and is_edit flag
                                            $wire.mountFormComponentAction('{{$getStatePath() }}', 'insertUiBlock', {
                                                type: blockType,
                                                is_edit: true
                                            });
                                        });
                                    });

                                    writer.insert(writer.createPositionAt(container, 0), contentBox);
                                    return CK.toWidget(container, writer, { label: 'UI Shortcode Block' });
                                }
                            });

                            // 3. Data Downcast & Upcast
                            editor.conversion.for('dataDowncast').elementToElement({
                                model: 'shortcodeBlock',
                                view: (modelElement, { writer }) => {
                                    return writer.createContainerElement('p', {}, [
                                        writer.createText(modelElement.getAttribute('shortcode'))
                                    ]);
                                }
                            });

                            editor.conversion.for('upcast').elementToElement({
                                view: { name: 'p' },
                                model: (viewElement, { writer }) => {
                                    const rawText = viewElement.getChild(0)?.data || '';
                                    const text = rawText.replace(/&quot;/g, '"').replace(/&#34;/g, '"').trim();

                                    if (text.startsWith('[widget') && text.endsWith(']')) {
                                        const typeMatch = text.match(/type=["']([^"']+)["']/);
                                        const widgetType = typeMatch ? typeMatch[1] : 'ui_block';

                                        return writer.createElement('shortcodeBlock', { 
                                            shortcode: text,
                                            widgetType: widgetType
                                        });
                                    }
                                    return null;
                                }
                            });
                        }
                    }

                    // Dynamically map standard plugins present on window.CKEDITOR_5
                    const plugins = [ ShortcodeWidget ];
                    const standardPlugins = [
                        'Essentials', 'Paragraph', 'Heading', 'Bold', 'Italic', 'Underline', 
                        'Strikethrough', 'Subscript', 'Superscript', 'Link', 'List', 'TodoList', 
                        'Alignment', 'BlockQuote', 'Table', 'TableToolbar', 'MediaEmbed', 
                        'Image', 'ImageToolbar', 'ImageCaption', 'ImageStyle', 'ImageResize', 
                        'ImageUpload', 'Font', 'FontColor', 'FontBackgroundColor', 
                        'Highlight', 'HorizontalLine', 'RemoveFormat', 'SourceEditing'
                    ];

                    standardPlugins.forEach(key => {
                        if (CK[key]) plugins.push(CK[key]);
                    });

                    // Base toolbar configuration
                    const toolbarItems = [
                        'heading', '|',
                        'bold', 'italic', '|',
                        'link', '|',
                        'bulletedList', 'numberedList', '|',
                        'outdent', 'indent', '|',
                        'insertImage', 'insertTable', 'mediaEmbed', 'blockQuote', '|',
                        'undo', 'redo'
                    ];

                    // mapping between standard CKEditor 5 plugins and their toolbar UI component names
                    const optionalTools = [
                        ['underline', 'Underline'],
                        ['strikethrough', 'Strikethrough'],
                        ['subscript', 'Subscript'],
                        ['superscript', 'Superscript'],
                        ['fontSize', 'Font'],
                        ['fontFamily', 'Font'],
                        ['fontColor', 'FontColor'],
                        ['fontBackgroundColor', 'FontBackgroundColor'],
                        ['highlight', 'Highlight'],
                        ['todoList', 'TodoList'],
                        ['horizontalLine', 'HorizontalLine'],
                        ['sourceEditing', 'SourceEditing'],
                        ['removeFormat', 'RemoveFormat']
                    ];

                    optionalTools.forEach(([toolUI, pluginName]) => {
                        if (CK[pluginName] && !toolbarItems.includes(toolUI)) {
                            toolbarItems.push(toolUI);
                        }
                    });

                    // Handle alignment toolbar options separately if Alignment plugin exists
                    if (CK.Alignment && !toolbarItems.includes('alignment')) {
                        toolbarItems.push('alignment');
                    }

                    // CKEditor 5 Initialization
                    CK.ClassicEditor.create(this.$refs.editor, {
                        licenseKey: 'GPL',
                        plugins: plugins,
                        extraPlugins: [ ShortcodeWidget, ServerUploadAdapterPlugin ],
                        toolbar: {
                            items: toolbarItems,
                            shouldNotGroupWhenFull: true
                        },
                        image: {
                            toolbar: [
                                'imageStyle:inline',
                                'imageStyle:block',
                                'imageStyle:side',
                                '|',
                                'toggleImageCaption',
                                'imageTextAlternative'
                            ]
                        },
                        table: {
                            contentToolbar: [ 'tableColumn', 'tableRow', 'mergeTableCells' ]
                        }
                    }).then(instance => {
                        self.editorInstance = instance;
                        const initialState = wire.get(statePath) || '';
                        instance.setData(initialState);

                        wire.$watch(statePath, value => {
                            if (value !== instance.getData()) {
                                instance.setData(value || '');
                            }
                        });

                        instance.model.document.on('change:data', () => {
                            wire.set(statePath, instance.getData());
                        });

                        // Insert new block
                        Livewire.on('insertUiBlockToEditor', (event) => {
                            if (event && event.tag) {
                                const currentData = instance.getData();
                                instance.setData(currentData + event.tag);
                                wire.set(statePath, instance.getData());
                            }
                        });

                        // Update existing block in place
                        Livewire.on('updateUiBlockInEditor', (event) => {
                            if (!event) return;

                            if (self.activeEditingWidget && self.activeEditingWidget.isAttached()) {
                                instance.model.change(writer => {
                                    if (event.shortcode) {
                                        writer.setAttribute('shortcode', event.shortcode, self.activeEditingWidget);
                                    }
                                    if (event.widgetType) {
                                        writer.setAttribute('widgetType', event.widgetType, self.activeEditingWidget);
                                    }
                                });
                                wire.set(statePath, instance.getData());
                            } else {
                                const currentData = instance.getData();
                                instance.setData(currentData);
                                wire.set(statePath, instance.getData());
                            }

                            self.activeEditingWidget = null;
                        });

                    }).catch(err => console.error('CKEditor Load Error:', err));
                };

                const checkCK = () => window.CKEDITOR_5 || window.CKEDITOR;

                if (checkCK() && checkCK().ClassicEditor) {
                    start();
                } else {
                    window.addEventListener('load', start);
                    const checkInterval = setInterval(() => {
                        if (checkCK() && checkCK().ClassicEditor) {
                            clearInterval(checkInterval);
                            start();
                        }
                    }, 100);
                }
            }
        }));
    </script>
    @endscript
</x-dynamic-component>
<?php

namespace LaveroAdmin\Admin\CKEditor;

use Illuminate\Support\Arr;
use LaveroAdmin\Admin\Form\Field\Textarea;

class Editor extends Textarea
{
    protected $view = 'lavero-admin-ckeditor::editor';

    /**
     * Whether media browsing is enabled for this instance.
     *
     * @var bool|null
     */
    protected $mediaBrowse = null;

    /**
     * Enable media browser integration.
     *
     * @return $this
     */
    public function enableMediaBrowse()
    {
        $this->mediaBrowse = true;

        return $this;
    }

    /**
     * Disable media browser integration.
     *
     * @return $this
     */
    public function disableMediaBrowse()
    {
        $this->mediaBrowse = false;

        return $this;
    }

    /**
     * Set CKEditor configuration option(s).
     *
     * @param array|string $key
     * @param mixed|null   $val
     *
     * @return $this
     */
    public function config($key, $val = null)
    {
        if (is_array($key)) {
            $this->options = array_merge($this->options, $key);
        } else {
            $this->options[$key] = $val;
        }

        return $this;
    }

    /**
     * Set editor height.
     *
     * @param int|string $height
     *
     * @return $this
     */
    public function height($height)
    {
        return $this->config('height', $height);
    }

    /**
     * Set editor toolbar.
     *
     * @param array|string $toolbar
     *
     * @return $this
     */
    public function toolbar($toolbar)
    {
        return $this->config('toolbar', $toolbar);
    }

    /**
     * Set editor language.
     *
     * @param string $language
     *
     * @return $this
     */
    public function language($language)
    {
        return $this->config('language', $language);
    }

    /**
     * Render the CKEditor 5 field.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View|string
     */
    public function render()
    {
        $extConfig = (array) CKEditor::config();

        // 1. Extract nested 'config' array if provided
        $nestedConfig = isset($extConfig['config']) && is_array($extConfig['config'])
            ? $extConfig['config']
            : [];

        // 2. Extract top-level options, excluding extension-specific infrastructure keys
        $reservedKeys = ['enable', 'config', 'js_path', 'css_path', 'js', 'css', 'media_browse', 'version'];
        $topLevelConfig = Arr::except($extConfig, $reservedKeys);

        // 3. Global config merges top-level and nested 'config'
        $globalConfig = array_merge($topLevelConfig, $nestedConfig);

        // 4. Determine media browse state (field option > admin.php config > default true)
        $mediaBrowseEnabled = $this->mediaBrowse;
        if ($mediaBrowseEnabled === null) {
            $mediaBrowseEnabled = (bool) ($extConfig['media_browse'] ?? true);
        }

        $this->addVariables(['mediaBrowse' => $mediaBrowseEnabled]);

        // 5. Final config merges global config with field-level options (field options take precedence)
        $mergedConfig = array_merge($globalConfig, $this->options);
        $configJson = json_encode($mergedConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $safeJsId = preg_replace('/[^a-zA-Z0-9_]/', '_', (string) $this->id) ?: 'editor';
        $mediaUrl = admin_url('media') . '?select=true&close=true&fn=window.parent.' . $safeJsId . '_selectFile';
        $locale = strtolower(str_replace('_', '-', app()->getLocale()));
        $langCode = explode('-', $locale)[0] ?: 'en';

        $this->script = <<<JS
(function() {
    window.laveroCk5Instances = window.laveroCk5Instances || {};
    var el = document.getElementById('{$this->id}');
    var wrapEl = document.getElementById('{$this->id}_wrap');
    var mediaBtn = document.getElementById('{$this->id}_media_btn');
    var fsBtn = document.getElementById('{$this->id}_fullscreen_btn');
    var ck = window.CKEDITOR || {};
    var EditorClass = ck.ClassicEditor || window.ClassicEditor;
    if (!el || !EditorClass) return;

    var cfg = {$configJson};
    var editorHeight = cfg.height;
    delete cfg.height;

    if (!cfg.licenseKey) {
        cfg.licenseKey = 'GPL';
    }

    if (Array.isArray(cfg.plugins)) {
        cfg.plugins = cfg.plugins.map(function(p) {
            return (typeof p === 'string' && ck[p]) ? ck[p] : p;
        }).filter(Boolean);
    } else if (!cfg.plugins && (!EditorClass.builtinPlugins || !EditorClass.builtinPlugins.length) && window.CKEDITOR) {
        var defaultPluginNames = [
            'Essentials', 'Paragraph', 'FindAndReplace', 'Heading',
            'Bold', 'Italic', 'Underline', 'Strikethrough', 'Code', 'RemoveFormat',
            'FontSize', 'FontFamily', 'FontColor', 'FontBackgroundColor', 'Subscript', 'Superscript',
            'Alignment', 'List', 'Indent', 'IndentBlock',
            'Link', 'AutoLink', 'MediaEmbed',
            'Table', 'TableToolbar',
            'BlockQuote', 'CodeBlock', 'HorizontalLine',
            'SpecialCharacters', 'SpecialCharactersEssentials',
            'HtmlEmbed', 'SourceEditing', 'GeneralHtmlSupport',
            'Image', 'ImageBlock', 'ImageInline', 'ImageCaption', 'ImageResize', 'ImageStyle', 'ImageToolbar', 'ImageInsertViaUrl', 'AutoImage',
            'PasteFromOffice'
        ];
        cfg.plugins = defaultPluginNames.map(function(name) {
            return ck[name];
        }).filter(Boolean);
    }

    if (!cfg.language) {
        var translations = window.CKEDITOR_TRANSLATIONS || {};
        cfg.language = translations['{$locale}'] ? '{$locale}' : '{$langCode}';
    }
    if (!cfg.ui) {
        cfg.ui = { viewportOffset: { top: 58 } };
    }
    if (!cfg.toolbar) {
        cfg.toolbar = {
            items: [
                'undo', 'redo', '|',
                'findAndReplace', '|',
                'heading', '|',
                'bold', 'italic', 'underline', 'strikethrough', 'code', 'removeFormat', '|',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'subscript', 'superscript', '|',
                'alignment', '|',
                'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                'link', 'mediaEmbed', 'insertTable', 'blockQuote', 'codeBlock', 'horizontalLine', 'specialCharacters', '|',
                'htmlEmbed', 'sourceEditing'
            ],
            shouldNotGroupWhenFull: true
        };
    }
    if (!cfg.image) {
        cfg.image = {
            insert: {
                integrations: ['url']
            },
            toolbar: [
                'imageStyle:inline',
                'imageStyle:block',
                'imageStyle:side',
                '|',
                'toggleImageCaption',
                'imageTextAlternative'
            ]
        };
    }
    if (!cfg.table) {
        cfg.table = {
            contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
        };
    }
    if (!cfg.htmlSupport) {
        cfg.htmlSupport = { allow: [{ name: /.*/, attributes: true, classes: true, styles: true }] };
    }

    function escapeRawPhpInHtml(html) {
        if (typeof html !== 'string' || html.indexOf('<?') === -1) return html;
        html = html.replace(/(<pre\b[^>]*>\s*<code\b[^>]*>)([\s\S]*?)(<\/code>\s*<\/pre>)/gi, function(_, open, code, close) {
            return open + code.replace(/<\?(?=php\b|=|xml\b|\s)/gi, '&lt;?') + close;
        });
        return html.replace(/<\?(?=php\b|=)/gi, '&lt;?');
    }

    function sanitizeMalformedNodes(html) {
        if (typeof html !== 'string') return html;
        return escapeRawPhpInHtml(html)
            .replace(/<\?[\s\S]*?\?>/g, '')
            .replace(/<!\[CDATA\[([\s\S]*?)\]\]>/g, '$1')
            .replace(/<!DOCTYPE[^>]*>/gi, '');
    }

    var prevInstance = window.laveroCk5Instances['{$this->id}'];
    if (prevInstance && prevInstance.sourceElement !== el) {
        try { prevInstance.destroy().catch(function() {}); } catch (e) {}
        delete window.laveroCk5Instances['{$this->id}'];
    }

    if (el.value) {
        el.value = escapeRawPhpInHtml(el.value);
    }

    function initEditor(retried) {
        EditorClass.create(el, cfg).then(function(editor) {
            window.laveroCk5Instances['{$this->id}'] = editor;
            if (editorHeight) {
                var h = typeof editorHeight === 'number' ? editorHeight + 'px' : String(editorHeight);
                var editable = editor.ui && editor.ui.view && editor.ui.view.editable && editor.ui.view.editable.element;
                if (editable) {
                    editable.style.minHeight = h;
                }
            }
            editor.model.document.on('change:data', function() {
                el.value = editor.getData();
            });
        }).catch(function(err) {
            if (!retried && el.value) {
                var cleaned = sanitizeMalformedNodes(el.value);
                if (cleaned !== el.value) {
                    el.value = cleaned;
                    initEditor(true);
                    return;
                }
            }
            console.error('CKEditor 5 init error:', err);
            el.style.display = '';
        });
    }

    initEditor(false);

    function openMediaModal() {
        var modalId = '{$this->id}_media_modal';
        var modalEl = document.getElementById(modalId);
        if (!modalEl) {
            modalEl = document.createElement('div');
            modalEl.id = modalId;
            modalEl.className = 'modal fade';
            modalEl.tabIndex = -1;
            modalEl.style.zIndex = '2065';
            modalEl.innerHTML =
                '<div class="modal-dialog modal-xl modal-dialog-centered">' +
                    '<div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius:14px;">' +
                        '<div class="modal-header py-2 px-3 border-0" style="background:#0f172a;color:#fff;border-bottom:2px solid #bef264 !important;">' +
                            '<h6 class="modal-title mb-0"><i class="icon-image me-2" style="color:#bef264;"></i>Media Manager</h6>' +
                            '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>' +
                        '</div>' +
                        '<div class="modal-body p-0" style="height:75vh;">' +
                            '<iframe src="{$mediaUrl}" style="width:100%;height:100%;border:0;display:block;"></iframe>' +
                        '</div>' +
                    '</div>' +
                '</div>';
            document.body.appendChild(modalEl);
        }
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    }

    if (mediaBtn) {
        mediaBtn.addEventListener('click', function(e) {
            e.preventDefault();
            openMediaModal();
        });
    }

    if (fsBtn && wrapEl) {
        fsBtn.addEventListener('click', function(e) {
            e.preventDefault();
            var isFs = wrapEl.classList.toggle('lavero-ckeditor-fullscreen');
            fsBtn.classList.toggle('btn-primary', isFs);
            fsBtn.classList.toggle('btn-outline-secondary', !isFs);
            var span = fsBtn.querySelector('span');
            if (span) {
                span.textContent = isFs ? (fsBtn.dataset.labelExit || 'Exit') : (fsBtn.dataset.labelEnter || 'Fullscreen');
            }
        });
    }

    window.{$safeJsId}_selectFile = function(url, file_name) {
        var modalEl = document.getElementById('{$this->id}_media_modal');
        if (modalEl && window.bootstrap && bootstrap.Modal) {
            var inst = bootstrap.Modal.getInstance(modalEl);
            if (inst) inst.hide();
        }
        var editor = window.laveroCk5Instances['{$this->id}'];
        if (!editor) return;
        editor.model.change(function(writer) {
            var isImg = /\.(jpg|jpeg|png|gif|webp|svg)(\?.*)?$/i.test(url);
            if (isImg) {
                var imageElement = writer.createElement('imageBlock', { src: url, alt: file_name || '' });
                editor.model.insertContent(imageElement, editor.model.document.selection);
            } else {
                var text = writer.createText(file_name || url, { linkHref: url });
                editor.model.insertContent(text, editor.model.document.selection);
            }
        });
    };

    if (!window._laveroCk5Bound) {
        window._laveroCk5Bound = true;
        if (window.admin && window.admin.form) {
            admin.form.addSaveCallback(function() {
                Object.keys(window.laveroCk5Instances || {}).forEach(function(id) {
                    var target = document.getElementById(id);
                    if (target && document.body.contains(target) && window.laveroCk5Instances[id]) {
                        target.value = window.laveroCk5Instances[id].getData();
                    }
                });
            });
        }
    }
})();
JS;

        return parent::render();
    }
}

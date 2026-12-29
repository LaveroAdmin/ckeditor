@include("admin::form._header")

        <style>
            .lavero-ckeditor-wrap {
                position: relative;
            }
            .lavero-ckeditor-actions {
                display: flex;
                justify-content: flex-end;
                gap: 6px;
                margin-bottom: 6px;
            }
            .lavero-ckeditor-wrap.lavero-ckeditor-fullscreen {
                position: fixed;
                inset: 0;
                z-index: 1060;
                background: var(--la-surface, #ffffff);
                padding: 16px;
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }
            .lavero-ckeditor-wrap.lavero-ckeditor-fullscreen .ck-editor {
                flex: 1 1 auto;
                display: flex;
                flex-direction: column;
                min-height: 0;
            }
            .lavero-ckeditor-wrap.lavero-ckeditor-fullscreen .ck-editor__main {
                flex: 1 1 auto;
                overflow-y: auto;
            }
            .lavero-ckeditor-wrap .ck-editor__editable_inline {
                min-height: 300px;
            }
            .lavero-ckeditor-wrap .ck.ck-sticky-panel .ck-sticky-panel__content_sticky {
                top: 58px !important;
                z-index: 1030 !important;
            }
            .lavero-ckeditor-wrap.lavero-ckeditor-fullscreen .ck.ck-sticky-panel .ck-sticky-panel__content_sticky {
                top: 0 !important;
            }
            .lavero-ckeditor-wrap.lavero-ckeditor-fullscreen .ck-editor__editable_inline {
                min-height: calc(100vh - 140px);
            }
            .lavero-ckeditor-wrap .ck-content pre {
                background: var(--la-console-bg, #0f172a) !important;
                color: var(--la-console-text, #e2e8f0) !important;
                border: 1px solid var(--la-console-border, #1e293b) !important;
                border-radius: var(--la-radius-md, 8px) !important;
                padding: 14px 16px !important;
                font-family: var(--la-font-mono, Consolas, Monaco, "Courier New", monospace) !important;
                font-size: 13px !important;
                line-height: 1.55 !important;
                overflow-x: auto;
            }
            .lavero-ckeditor-wrap .ck-content pre code {
                background: transparent !important;
                color: var(--la-console-text, #e2e8f0) !important;
                padding: 0 !important;
                border: 0 !important;
                font-size: inherit !important;
            }
            .lavero-ckeditor-wrap .ck-content pre::after {
                background: var(--la-console-border, #1e293b) !important;
                color: var(--la-primary, #bef264) !important;
                border-radius: 4px;
            }
            .lavero-ckeditor-wrap .ck-content code {
                background: var(--la-code-bg, #f1f5f9);
                color: var(--la-code-text, #0f172a);
                border: 1px solid var(--la-border, #e2e8f0);
                border-radius: 4px;
                padding: 2px 5px;
                font-size: 0.875em;
            }
            [data-bs-theme="dark"] {
                --ck-color-base-background: var(--la-input-bg, #0b0f17);
                --ck-color-base-foreground: var(--la-surface-subtle, #172033);
                --ck-color-base-border: var(--la-border-strong, #334155);
                --ck-color-base-text: var(--la-text, #e2e8f0);
                --ck-color-base-active: var(--la-primary, #bef264);
                --ck-color-base-active-focus: var(--la-primary-hover, #a3e635);
                --ck-color-base-focus: var(--la-primary-active, #84cc16);

                --ck-color-text: var(--la-text, #e2e8f0);
                --ck-color-text-primary: var(--la-text-strong, #f8fafc);
                --ck-color-text-secondary: var(--la-text-muted, #94a3b8);
                --ck-color-text-disabled: var(--la-text-subtle, #64748b);
                --ck-color-text-placeholder: var(--la-text-subtle, #64748b);
                --ck-color-engine-placeholder-text: var(--la-text-subtle, #64748b);
                --ck-color-text-accent: var(--la-primary, #bef264);

                --ck-color-toolbar-background: var(--la-surface-subtle, #172033);
                --ck-color-toolbar-border: var(--la-border-strong, #334155);
                --ck-color-divider: var(--la-border-strong, #334155);
                --ck-color-border-container: var(--la-border-strong, #334155);
                --ck-color-border-control: var(--la-border-strong, #334155);
                --ck-color-border-subtle: var(--la-border, #1e293b);

                --ck-color-button-default-background: transparent;
                --ck-color-button-default-hover-background: var(--la-surface-hover, #1e293b);
                --ck-color-button-default-active-background: #273449;
                --ck-color-button-default-disabled-background: transparent;

                --ck-color-button-on-background: rgba(190, 242, 100, 0.16);
                --ck-color-button-on-hover-background: rgba(190, 242, 100, 0.24);
                --ck-color-button-on-active-background: rgba(190, 242, 100, 0.30);
                --ck-color-button-on-color: var(--la-primary, #bef264);

                --ck-color-split-button-hover-background: var(--la-surface-hover, #1e293b);
                --ck-color-split-button-hover-border: var(--la-border-strong, #334155);

                --ck-color-panel-background: var(--la-surface, #111724);
                --ck-color-panel-border: var(--la-border-strong, #334155);
                --ck-color-dropdown-panel-background: var(--la-surface, #111724);
                --ck-color-dropdown-panel-border: var(--la-border-strong, #334155);
                --ck-color-list-background: var(--la-surface, #111724);
                --ck-color-list-button-hover-background: var(--la-surface-hover, #1e293b);
                --ck-color-list-button-on-background: rgba(190, 242, 100, 0.16);
                --ck-color-list-button-on-background-focus: rgba(190, 242, 100, 0.24);
                --ck-color-list-button-on-text: var(--la-primary, #bef264);

                --ck-color-input-background: var(--la-input-bg, #0b0f17);
                --ck-color-input-border: var(--la-input-border, #2a364d);
                --ck-color-input-text: var(--la-text, #e2e8f0);
                --ck-color-labeled-field-label-background: var(--la-surface, #111724);
                --ck-color-dialog-background: var(--la-surface, #111724);
                --ck-color-dialog-form-header-border: var(--la-border, #1e293b);
                --ck-color-tooltip-background: #020617;
                --ck-color-tooltip-text: #f8fafc;
                --ck-color-switch-button-off-background: #1e293b;
                --ck-color-switch-button-on-background: var(--la-primary, #bef264);
                --ck-color-switch-button-inner-background: #f8fafc;
            }
            [data-bs-theme="dark"] .lavero-ckeditor-wrap .ck.ck-editor__main > .ck-editor__editable,
            [data-bs-theme="dark"] .lavero-ckeditor-wrap .ck-source-editing-area textarea {
                background: var(--la-input-bg, #0b0f17) !important;
                color: var(--la-text, #e2e8f0) !important;
                border-color: var(--la-border-strong, #334155) !important;
            }
            [data-bs-theme="dark"] .lavero-ckeditor-wrap .ck.ck-toolbar .ck-button:not(.ck-on) {
                color: var(--la-text, #e2e8f0);
            }
            [data-bs-theme="dark"] .lavero-ckeditor-wrap .ck-content code {
                background: var(--la-code-bg, #172033);
                color: var(--la-text-strong, #f8fafc);
                border-color: var(--la-border-strong, #334155);
            }
        </style>
        <div id="{{ $id }}_wrap" class="lavero-ckeditor-wrap">
            <div class="lavero-ckeditor-actions">
                @if($mediaBrowse ?? true)
                    <button type="button" id="{{ $id }}_media_btn" class="btn btn-xs btn-outline-secondary" title="{{ trans('lavero-admin-ckeditor::ckeditor.media') }}">
                        <i class="icon-image me-1"></i> {{ trans('lavero-admin-ckeditor::ckeditor.media') }}
                    </button>
                @endif
                <button type="button" id="{{ $id }}_fullscreen_btn" class="btn btn-xs btn-outline-secondary" title="{{ trans('lavero-admin-ckeditor::ckeditor.fullscreen') }}" data-label-enter="{{ trans('lavero-admin-ckeditor::ckeditor.fullscreen') }}" data-label-exit="{{ trans('lavero-admin-ckeditor::ckeditor.exit_fullscreen') }}">
                    <i class="icon-expand me-1"></i> <span>{{ trans('lavero-admin-ckeditor::ckeditor.fullscreen') }}</span>
                </button>
            </div>
            <textarea name="{{$name}}" rows="{{ $rows }}" id="{{ $id }}" placeholder="{{ $placeholder }}" {!! $attributes !!}>{{ old($column, $value) }}</textarea>
        </div>

@include("admin::form._footer")

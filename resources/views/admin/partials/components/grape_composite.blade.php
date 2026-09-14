<div id="grape_composite"></div>
<textarea id="grape_composite_input" name="custom_attributes[content_composite]"  style="display: none;">{!! $model->custom_attributes->content_composite !!}</textarea>
					
@push('scripts')
	<link href="/assets/admin/css/font-awesome.min.css" rel="stylesheet"/>
	<link href="/assets/admin/css/grapes/grapes.min.css" rel="stylesheet"/>
	<link href="/assets/admin/css/grapes/grapesjs-preset-webpage.min.css" rel="stylesheet"/>
	<script src="/assets/admin/js/grapes/grapes.min.js"></script>
	<script src="/assets/admin/js/grapes/grapesjs-preset-webpage.min.js"></script>
	<script src="/assets/admin/js/grapes/grapesjs-html-block.js"></script>
{{--	<script src="/assets/admin/js/grapes/grapesjs-lory-slider.min.js"></script>--}}
		
	<script type="text/javascript">
			window.onload = () => {
				window.editor = grapesjs.init({
					// height: '100vh',
					noticeOnUnload: false,
					showOffsets: true,
					storageManager: {
						autoload: 0,
						autosave: 0,
					},
					parser: {
						textTags: [
							'br',
							'b',
							'i',
							'u',
							'strong',
							'em',
							'span',
							'a',
							'div',
							'p',
							'small',
							's',
							'sub',
							'sup',
							'mark',
						],
					},
					assetManager: {
						autoAdd: 1,
						embedAsBase64: true,
						 // upload: '/',
						storageType     : '',
						storeOnChange   : true,
						storeAfterUpload  : true,
					},
					container: '#grape_composite',
					fromElement: true,
					canvas: {
						scripts: [
							// '/assets/index2024/js/vendor.min.js',
							// '/assets/index2024/js/client.min.js',
						],
						styles: [
							'/assets/index2024/css/grid.min.css',
							'/assets/index2024/css/critical.min.css',
							'/assets/index2024/css/vendor.min.css',
							'/assets/index2024/css/common.min.css',
							'/assets/index2024/css/debug.css',
							'/assets/admin/css/grapes/debug.css',
						]
					},
					plugins: [
						'html-block',
						'gjs-preset-webpage', 
						// 'grapesjs-lory-slider'
						],
					pluginsOpts: {
						'gjs-preset-webpage': {},
						// 'grapesjs-lory-slider': {},
					},

				});

				/*
				 * Replace the legacy GrapesJS link action. In 0.12.x the
				 * built-in action creates <a href="">...</a> without asking
				 * for the URL, so the text only looks underlined.
				 */
				editor.RichTextEditor.remove('link');
				editor.RichTextEditor.add('link', {
					icon: '<span style="transform:rotate(45deg)">&supdsub;</span>',
					attributes: {
						style: 'font-size:1.4rem;padding:0 4px 2px;',
						title: 'Вставить ссылку',
					},
					result: function (rte) {
						var selection = rte.selection();

						if (!selection || !selection.rangeCount) {
							return;
						}

						var node = selection.anchorNode;
						if (node && node.nodeType === 3) {
							node = node.parentNode;
						}

						var existingLink = null;
						var currentNode = node;
						while (currentNode && currentNode !== rte.el) {
							if (currentNode.tagName && currentNode.tagName.toLowerCase() === 'a') {
								existingLink = currentNode;
								break;
							}
							currentNode = currentNode.parentNode;
						}

						if (selection.isCollapsed && !existingLink) {
							window.alert('Сначала выделите текст, который нужно сделать ссылкой.');
							return;
						}

						var savedRange = selection.getRangeAt(0).cloneRange();
						var initialUrl = existingLink
							? (existingLink.getAttribute('href') || '')
							: 'https://';
						var url = window.prompt('Введите URL ссылки:', initialUrl);

						if (url === null) {
							return;
						}

						url = url.trim();
						if (!url) {
							window.alert('URL ссылки не может быть пустым.');
							return;
						}

						var openInNewTab = window.confirm('Открывать ссылку в новой вкладке?');

						if (existingLink) {
							existingLink.setAttribute('href', url);
							if (openInNewTab) {
								existingLink.setAttribute('target', '_blank');
								existingLink.setAttribute('rel', 'noopener noreferrer');
							} else {
								existingLink.removeAttribute('target');
								existingLink.removeAttribute('rel');
							}
							rte.el.focus();
							return;
						}

						selection.removeAllRanges();
						selection.addRange(savedRange);

						var link = rte.doc.createElement('a');
						link.className = 'link';
						link.setAttribute('href', url);

						if (openInNewTab) {
							link.setAttribute('target', '_blank');
							link.setAttribute('rel', 'noopener noreferrer');
						}

						var selectedContent = savedRange.extractContents();
						link.appendChild(selectedContent);
						savedRange.insertNode(link);

						var linkRange = rte.doc.createRange();
						linkRange.selectNodeContents(link);
						selection.removeAllRanges();
						selection.addRange(linkRange);
						rte.el.focus();
					},
				});
				
				// var pluginBlocks = ['column1', 'column2', 'column3', 'column3-7', 'text', 'link', 'image', 'video', 'map', 'h-navbar', 'countdown', 'form', 'input', 'textarea', 'select', 'button', 'label', 'checkbox', 'radio', 'link-block', 'quote', 'text-basic'];
				// pluginBlocks.forEach(id => {
				// 	editor.BlockManager.remove(id);
				// });
				
				editor.BlockManager.add('custom_slider', {
					id: 'custom_slider',
					category: "Custom",
					label: 'Слайдер',
					content: `@include('admin.partials.components.grapes.slider')`,
				})
				
				editor.BlockManager.add('custom_callback_form', {
					id: 'custom_callback_form',
					category: "Custom",
					label: 'Форма связи с фоном',
					content: `@include('admin.partials.components.grapes.callback_form')`,
				})
				
				editor.BlockManager.add('custom_text_bg', {
					id: 'custom_text_bg',
					category: "Custom",
					label: 'Текст с фоном',
					content: `@include('admin.partials.components.grapes.text_bg')`,
				})
				
				editor.BlockManager.add('custom_text', {
					id: 'custom_text',
					category: "Custom",
					label: 'Текст',
					content: `@include('admin.partials.components.grapes.text')`,
				})
				
				editor.BlockManager.add('custom_gallery', {
					id: 'custom_gallery',
					category: "Custom",
					label: 'Галерея',
					content: `@include('admin.partials.components.grapes.gallery')`,
				})
				
				editor.BlockManager.add('custom_icon_left', {
					id: 'custom_icon_left',
					category: "Custom",
					label: 'Фото слева',
					content: `@include('admin.partials.components.grapes.icon_left')`,
				})
				
				editor.BlockManager.add('custom_btn_bg', {
					id: 'custom_btn_bg',
					category: "Custom",
					label: 'Ссылка',
					content: `@include('admin.partials.components.grapes.btn_bg')`,
				})
				
				editor.BlockManager.add('custom_triggers', {
					id: 'custom_triggers',
					category: "Custom",
					label: 'Триггеры',
					content: `@include('admin.partials.components.grapes.triggers')`,
				})
				
				editor.BlockManager.add('custom_faq', {
					id: 'custom_faq',
					category: "Custom",
					label: 'Вопрос-ответ',
					content: `@include('admin.partials.components.grapes.faq')`,
				})
				
				var grapeCompositeInput = document.getElementById('grape_composite_input');
				editor.setComponents(grapeCompositeInput.value);

				var grapejsTimer;
				editor.on('all', () => {
					clearTimeout(grapejsTimer);
					grapejsTimer = setTimeout(function () {
						grapeCompositeInput.value = editor.getHtml();
					}, 500);
				});
			};
		</script>
@endpush
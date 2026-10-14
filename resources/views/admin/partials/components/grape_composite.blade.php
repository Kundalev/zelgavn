<div id="grape_composite"></div>
<textarea id="grape_composite_input" name="custom_attributes[content_composite]"  style="display: none;">{{ $model->custom_attributes->content_composite }}</textarea>

@push('scripts')
	<link href="/assets/admin/css/font-awesome.min.css" rel="stylesheet"/>
	<link href="/assets/admin/css/grapes/grapes.min.css" rel="stylesheet"/>
	<link href="/assets/admin/css/grapes/grapesjs-preset-webpage.min.css" rel="stylesheet"/>
	<style>
		/*
		 * Панель текстового редактора и палитра блоков.
		 *
		 * Значки в панели были разнородные: буквы B/I/U/S от библиотеки,
		 * юникодные символы у наших кнопок — разного рисунка и размера.
		 * Приводим к одному семейству (Font Awesome, он и так подключён
		 * строкой выше) и к одной коробке.
		 */
		.gjs-rte-toolbar .gjs-rte-action {
			min-width: 26px;
			height: 26px;
			padding: 0 4px;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}

		.composite-rte-icon {
			display: inline-flex;
			align-items: baseline;
			font-size: 14px;
			line-height: 1;
		}

		.composite-rte-icon .fa {
			font-size: 14px;
			line-height: 1;
		}

		/* цифра уровня заголовка: H с маленькой 2 или 3 */
		.composite-rte-level {
			margin-left: 1px;
			font: 700 9px/1 system-ui, -apple-system, "Segoe UI", sans-serif;
		}

		/*
		 * Панель кнопок выделенного элемента — в одну строку.
		 *
		 * Кнопки в библиотеке идут через float, и панель переносила их
		 * на второй ряд, стоило кнопкам не поместиться. Выглядело как
		 * случайная поломка вёрстки.
		 */
		.gjs-toolbar {
			white-space: nowrap !important;
			width: auto !important;
			max-width: none !important;
		}

		.gjs-toolbar-item {
			float: none !important;
			display: inline-flex !important;
			align-items: center;
			vertical-align: middle;
		}
		/*
		 * Кнопка «выделить блок целиком» подписана словами.
		 *
		 * В панели шесть одинаковых по размеру значков, и нужный среди них
		 * не находится: владелец дважды не смог понять, чем удалить слайдер
		 * целиком. Подпись видно сразу, наводить мышь не нужно.
		 */
		.gjs-toolbar-item.fa-object-group::after {
			content: "выделить блок";
			margin-left: 5px;
			font: 500 10px/1 system-ui, -apple-system, "Segoe UI", sans-serif;
		}

		.gjs-toolbar-item.fa-minus-circle::after {
			content: "удалить вопрос";
			margin-left: 5px;
			font: 500 10px/1 system-ui, -apple-system, "Segoe UI", sans-serif;
		}

		.gjs-toolbar-item.fa-times-circle::after {
			content: "удалить слайд";
			margin-left: 5px;
			font: 500 10px/1 system-ui, -apple-system, "Segoe UI", sans-serif;
		}

		/*
		 * Блоки в палитре были пустыми прямоугольниками с подписью:
		 * по названию не всегда понятно, что именно приедет в статью.
		 * Рисуем схему блока — так видно с первого взгляда.
		 */
		.gjs-block {
			padding: 0 !important;
			min-height: 0 !important;
			height: auto !important;
		}

		.composite-block {
			display: block;
			padding: 7px 7px 8px;
		}

		.composite-block__art {
			display: block;
			width: 100%;
			height: auto;
			margin-bottom: 5px;
			color: #d6d6d6;
		}

		.composite-block__name {
			display: block;
			text-align: center;
			font-size: 11px;
			line-height: 1.25;
		}
	</style>
	<script src="/assets/admin/js/grapes/grapes.min.js"></script>
	<script src="/assets/admin/js/grapes/grapesjs-preset-webpage.min.js"></script>
	<script src="/assets/admin/js/grapes/grapesjs-html-block.js"></script>
{{--	<script src="/assets/admin/js/grapes/grapesjs-lory-slider.min.js"></script>--}}

	<script type="text/javascript">
		(function () {
			/*
			 * Инициализация вынесена в именованную функцию и защищена флагом:
			 * раньше здесь было присваивание window.onload = ..., которое
			 * (а) молча затирается любым другим скриптом, делающим то же самое,
			 * (б) не срабатывает, если разметка попала на страницу уже после
			 *     события load. Повторный вызов теперь безопасен.
			 */
			var initGrapeComposite = function () {
				if (window.editor) {
					return;
				}

				var container = document.getElementById('grape_composite');
				var grapeCompositeInput = document.getElementById('grape_composite_input');

				if (!container || !grapeCompositeInput || typeof grapesjs === 'undefined') {
					return;
				}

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
					/*
					 * Загрузка изображений.
					 *
					 * Было: embedAsBase64 = true и не настроенный адрес загрузки.
					 * Это значит, что перетащенная в редактор фотография вклеивалась
					 * прямо в текст статьи строкой base64 — одна картинка превращалась
					 * в сотни килобайт внутри поля в базе.
					 *
					 * Стало: файл уходит в тот же обработчик админки, которым
					 * пользуется обычный WYSIWYG статьи (UploadController@froalaImages,
					 * папка /uploads/wysiwyg/images), а в статью попадает обычный путь.
					 *
					 * Свой загрузчик нужен потому, что встроенный всегда отправляет
					 * поле как «имя[]», а обработчик ждёт одиночное «file».
					 */
					assetManager: {
						autoAdd: 1,
						embedAsBase64: false,
						// окно менеджера картинок по умолчанию целиком на английском
						modalTitle: 'Картинка',
						uploadText: 'Перетащите файл сюда или нажмите, чтобы выбрать',
						addBtnText: 'Добавить по адресу',
						upload: '/admin/upload/froala-images',
						storageType     : '',
						storeOnChange   : true,
						storeAfterUpload  : true,
						uploadFile: function (event) {
							var files = event.dataTransfer ? event.dataTransfer.files : event.target.files;
							if (!files || !files.length) {
								return;
							}

							var meta = document.querySelector('meta[name="csrf-token"]');
							var token = meta ? meta.getAttribute('content') : '';

							var showError = function (text) {
								try {
									window.editor.Modal
										.setTitle('Загрузка изображения')
										.setContent('<div style="font-size:13px;padding:4px 0 8px">' + text + '</div>')
										.open();
								} catch (e) {
									window.alert(text);
								}
							};

							Array.prototype.slice.call(files).forEach(function (file) {
								var payload = new FormData();
								payload.append('file', file);

								fetch('/admin/upload/froala-images', {
									method: 'POST',
									credentials: 'same-origin',
									headers: {
										'X-CSRF-TOKEN': token,
										'X-Requested-With': 'XMLHttpRequest',
									},
									body: payload,
								})
									.then(function (response) {
										return response.json();
									})
									.then(function (data) {
										if (data && data.result === 'success' && data.link) {
											window.editor.AssetManager.add(
												{ src: data.link, name: file.name },
												{ at: 0 }
											);

											/*
											 * Сразу подставляем загруженный файл в картинку,
											 * ради которой открыли менеджер, — иначе его нужно
											 * дополнительно выбирать мышью в списке справа.
											 *
											 * Делаем это «щелчком» по только что добавленному
											 * элементу: так работает штатный путь библиотеки,
											 * который сам знает, куда подставлять и когда
											 * закрыть окно. Только для одного файла — при
											 * нескольких пользователь выбирает сам.
											 */
											if (files.length === 1) {
												setTimeout(function () {
													try {
														if (!window.editor.Modal.isOpen()) {
															return;
														}
														var justAdded = document.querySelector('.gjs-am-asset');
														if (justAdded) {
															justAdded.dispatchEvent(new MouseEvent('dblclick', {
																bubbles: true,
																cancelable: true,
																view: window,
															}));
														}
													} catch (e) {
														console.error('grape_composite: не удалось подставить загруженное изображение', e);
													}
												}, 80);
											}
											return;
										}
										console.error('grape_composite: загрузка не удалась', data);
										showError('Не удалось загрузить изображение'
											+ (data && data.message ? ': ' + data.message : '.'));
									})
									.catch(function (error) {
										console.error('grape_composite: загрузка не удалась', error);
										showError('Не удалось загрузить изображение. Подробности — в консоли браузера.');
									});
							});
						},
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
							/*
							 * К адресу дописан номер сборки файла.
							 *
							 * Без него браузер держит старый debug.css в кэше, и после
							 * заливки правки оформления холста не появляются, пока не
							 * почистить кэш руками. Проверено: именно так и было.
							 */
							'/assets/admin/css/grapes/debug.css?v={{ file_exists(public_path("assets/admin/css/grapes/debug.css")) ? filemtime(public_path("assets/admin/css/grapes/debug.css")) : 1 }}',
						]
					},
					plugins: [
						'html-block',
						'gjs-preset-webpage',
						// 'grapesjs-lory-slider'
						],
					pluginsOpts: {
						/*
						 * Палитра: оставляем только категорию Custom.
						 * Стандартные наборы плагина (Basic, Extra, Forms)
						 * в проекте не используются и только мешают выбирать.
						 * Пустой список blocks убирает и сами блоки, и заголовки
						 * их категорий, но НЕ снимает типы компонентов —
						 * поэтому разметка блока «Форма связи» не деградирует.
						 */
						'gjs-preset-webpage': {
							blocks: [],
							blocksBasicOpts: 0,
							navbarOpts: 0,
							countdownOpts: 0,
							formsOpts: 0,
						},
						// 'grapesjs-lory-slider': {},
					},

				});

				/*
				 * Значки панели текстового редактора.
				 *
				 * Библиотека рисует свои кнопки буквами (<b>B</b>, <i>I</i> и так далее),
				 * наши изначально были юникодными символами — рисунок и размер
				 * у всех разные. Берём один набор: Font Awesome 4.7, он подключён
				 * в этом же файле и уже используется для кнопок панелей.
				 */
				var rteIcon = function (name, level) {
					return '<span class="composite-rte-icon">'
						+ '<i class="fa fa-' + name + '"></i>'
						+ (level ? '<b class="composite-rte-level">' + level + '</b>' : '')
						+ '</span>';
				};

				/*
				 * Штатные кнопки: значок и подпись меняем прямо в описании действия.
				 * Пересоздавать их через add() нельзя — он не заменяет, а добавляет
				 * вторую такую же кнопку (видно в исходнике: addAction без проверки имени).
				 */
				try {
					var builtinIcons = {
						bold: ['bold', 'Полужирный'],
						italic: ['italic', 'Курсив'],
						underline: ['underline', 'Подчёркнутый'],
						strikethrough: ['strikethrough', 'Зачёркнутый'],
					};
					/*
					 * Панель уже собрана к этому моменту (замерено: кнопки есть в DOM
					 * сразу после init), поэтому правим и описание действия, и саму
					 * кнопку. Ищем по английской подписи — другого признака у штатных
					 * кнопок нет.
					 */
					var titles = {
						bold: 'Bold',
						italic: 'Italic',
						underline: 'Underline',
						strikethrough: 'Strike-through',
					};

					var applyBuiltinIcons = function () {
						Object.keys(builtinIcons).forEach(function (name) {
							var icon = rteIcon(builtinIcons[name][0]);
							var title = builtinIcons[name][1];

							var action = editor.RichTextEditor.get(name);
							if (action) {
								action.icon = icon;
								action.attributes = action.attributes || {};
								action.attributes.title = title;
							}

							var el = document.querySelector(
								'.gjs-rte-action[title="' + titles[name] + '"]'
							);
							if (el) {
								el.innerHTML = icon;
								el.setAttribute('title', title);
							}
						});
					};

					applyBuiltinIcons();
					editor.on('rte:enable', applyBuiltinIcons);
				} catch (e) {
					console.error('grape_composite: не удалось заменить значки панели', e);
				}
				/*
				 * Замена штатного действия «ссылка» в текстовом редакторе.
				 * В GrapesJS 0.12.17 встроенное действие делает ровно это:
				 *     rte.insertHTML('<a class="link" href="">' + rte.selection() + '</a>')
				 * то есть вставляет ссылку с ПУСТЫМ href и никогда не спрашивает адрес.
				 * Текст становится похож на ссылку, но никуда не ведёт.
				 * Обёрнуто в try/catch, чтобы возможный сбой не оборвал всю инициализацию.
				 */
				/*
				 * Панель вставки ссылки.
				 *
				 * Штатное модальное окно GrapesJS открывается вверху редактора,
				 * затемняет весь холст и оказывается далеко от правимой строки.
				 * Вместо него — компактная панель прямо над выделенным словом:
				 * без затемнения, закрывается по Esc и щелчку мимо.
				 *
				 * Панель гасит mousedown у себя. GrapesJS слушает mousedown на документе
				 * и по нему закрывает текстовый редактор, пересобирая содержимое блока, —
				 * без этого любой щелчок по панели уничтожил бы сохранённое выделение.
				 * Так же поступает собственная панель RTE внутри библиотеки.
				 */
				var linkModal = (function () {
					var host = null;
					var handlers = {};
					var opened = false;

					var panel = document.createElement("div");
					panel.style.cssText = "position:absolute;z-index:12;display:none;"
						+ "min-width:330px;max-width:420px;padding:12px 14px 14px;"
						+ "background:#463a3c;color:#fff;border-radius:4px;"
						+ "box-shadow:0 8px 28px rgba(0,0,0,.4);"
						+ "font:13px/1.45 system-ui,-apple-system,Segoe UI,sans-serif;";

					panel.innerHTML = [
						'<div data-role="form">',
						'<label style="display:block;margin-bottom:6px;opacity:.75">Адрес ссылки</label>',
						'<input type="text" data-role="url" style="width:100%;box-sizing:border-box;padding:7px 9px;border:1px solid rgba(255,255,255,.25);border-radius:3px;background:rgba(0,0,0,.25);color:inherit;font:inherit" placeholder="https://example.com или /kontakty">',
						'<div data-role="error" style="display:none;margin-top:8px;color:#ff9b9b"></div>',
						'<label style="display:flex;align-items:center;margin:12px 0 0;cursor:pointer">',
						'<input type="checkbox" data-role="blank" style="margin:0 8px 0 0">',
						'Открывать в новой вкладке',
						'</label>',
						'<div style="display:flex;gap:8px;align-items:center;margin-top:14px">',
						'<button type="button" data-act="unlink" style="display:none;margin-right:auto;padding:6px 11px;border:0;border-radius:3px;cursor:pointer;background:#7d3b3b;color:#fff;font:inherit">Убрать ссылку</button>',
						'<span data-role="spacer" style="margin-right:auto"></span>',
						'<button type="button" data-act="cancel" style="padding:6px 11px;border:0;border-radius:3px;cursor:pointer;background:rgba(255,255,255,.15);color:inherit;font:inherit">Отмена</button>',
						'<button type="button" data-act="ok" style="padding:6px 14px;border:0;border-radius:3px;cursor:pointer;background:#3b97e3;color:#fff;font:inherit">Сохранить</button>',
						'</div>',
						'</div>',
						'<div data-role="message" style="display:none">',
						'<div data-role="message-text" style="margin-bottom:12px"></div>',
						'<div style="text-align:right">',
						'<button type="button" data-act="close" style="padding:6px 14px;border:0;border-radius:3px;cursor:pointer;background:#3b97e3;color:#fff;font:inherit">Понятно</button>',
						'</div>',
						'</div>'
					].join("");

					// щелчки внутри панели не должны гасить текстовый редактор
					panel.addEventListener("mousedown", function (event) {
						event.stopPropagation();
					});

					var formBox = panel.querySelector('[data-role="form"]');
					var messageBox = panel.querySelector('[data-role="message"]');
					var messageText = panel.querySelector('[data-role="message-text"]');
					var urlInput = panel.querySelector('[data-role="url"]');
					var blankInput = panel.querySelector('[data-role="blank"]');
					var errorBox = panel.querySelector('[data-role="error"]');
					var spacer = panel.querySelector('[data-role="spacer"]');
					var unlinkBtn = panel.querySelector('[data-act="unlink"]');

					var mount = function () {
						if (host && host.contains(panel)) {
							return true;
						}
						host = document.querySelector(".gjs-editor");
						if (host) {
							host.appendChild(panel);
						}
						return !!host;
					};

					var hide = function () {
						opened = false;
						panel.style.display = "none";
					};

					var fail = function (text) {
						errorBox.textContent = text;
						errorBox.style.display = "";
						urlInput.focus();
					};

					var submit = function () {
						var value = urlInput.value.trim();
						if (!value) {
							return fail("Адрес не может быть пустым.");
						}
						if (value === "https://" || value === "http://") {
							return fail("Допишите адрес после https://");
						}
						var apply = handlers.onSubmit;
						hide();
						if (apply) {
							apply(value, blankInput.checked);
						}
					};

					panel.addEventListener("click", function (event) {
						var act = event.target.getAttribute && event.target.getAttribute("data-act");
						if (act === "ok") { submit(); }
						if (act === "cancel" || act === "close") { hide(); }
						if (act === "unlink") {
							var drop = handlers.onUnlink;
							hide();
							if (drop) { drop(); }
						}
					});

					urlInput.addEventListener("keydown", function (event) {
						if (event.key === "Enter") { event.preventDefault(); submit(); }
						if (event.key === "Escape") { hide(); }
					});

					// Esc и щелчок мимо панели закрывают её
					document.addEventListener("keydown", function (event) {
						if (opened && event.key === "Escape") { hide(); }
					});
					document.addEventListener("mousedown", function (event) {
						if (opened && !panel.contains(event.target)) { hide(); }
					});

					// панель встаёт над выделенным словом
					var place = function () {
						if (!mount()) {
							return;
						}
						var hostRect = host.getBoundingClientRect();
						var frameEl = editor.Canvas.getFrameEl ? editor.Canvas.getFrameEl() : null;
						var frameRect = frameEl ? frameEl.getBoundingClientRect() : null;
						var rect = null;
						try {
							var canvasDoc = editor.Canvas.getBody().ownerDocument;
							var selection = canvasDoc.getSelection();
							if (selection && selection.rangeCount) {
								var r = selection.getRangeAt(0).getBoundingClientRect();
								if (r && (r.width || r.height)) { rect = r; }
							}
						} catch (e) {}

						var width = panel.offsetWidth || 340;
						var height = panel.offsetHeight || 190;
						var top = 60;
						var left = 40;

						if (rect && frameRect) {
							left = (frameRect.left - hostRect.left) + rect.left;
							top = (frameRect.top - hostRect.top) + rect.top - height - 12;
							// не помещается сверху — показываем под словом
							if (top < 8) {
								top = (frameRect.top - hostRect.top) + rect.bottom + 12;
							}
						}

						left = Math.max(8, Math.min(left, hostRect.width - width - 8));
						top = Math.max(8, Math.min(top, hostRect.height - height - 8));
						panel.style.left = Math.round(left) + "px";
						panel.style.top = Math.round(top) + "px";
					};

					return {
						open: function (opts) {
							if (!mount()) {
								return;
							}
							handlers = opts || {};
							formBox.style.display = "";
							messageBox.style.display = "none";
							urlInput.value = opts.url || "";
							blankInput.checked = !!opts.blank;
							errorBox.style.display = "none";
							errorBox.textContent = "";
							unlinkBtn.style.display = opts.onUnlink ? "" : "none";
							spacer.style.display = opts.onUnlink ? "none" : "";
							panel.style.display = "";
							opened = true;
							place();
							setTimeout(function () { urlInput.focus(); urlInput.select(); }, 20);
						},
						notice: function (text) {
							if (!mount()) {
								window.alert(String(text).replace(/<[^>]+>/g, " "));
								return;
							}
							handlers = {};
							formBox.style.display = "none";
							messageBox.style.display = "";
							messageText.innerHTML = text;
							panel.style.display = "";
							opened = true;
							place();
						}
					};
				})();

				/*
				 * Замена штатного действия «ссылка».
				 * В GrapesJS 0.12.17 встроенное действие делает буквально это:
				 *     rte.insertHTML('<a class="link" href="">' + rte.selection() + '</a>')
				 * то есть вставляет ссылку с ПУСТЫМ адресом и никогда его не спрашивает.
				 * Обёрнуто в try/catch, чтобы возможный сбой не оборвал инициализацию.
				 */
				try {
					editor.RichTextEditor.remove('link');
					editor.RichTextEditor.add('link', {
						icon: rteIcon('link'),
						attributes: {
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
								linkModal.notice('Сначала выделите текст, который нужно сделать ссылкой.');
								return;
							}

							var savedRange = selection.getRangeAt(0).cloneRange();

							var restore = function () {
								selection.removeAllRanges();
								selection.addRange(savedRange);
							};

							linkModal.open({
								url: existingLink ? (existingLink.getAttribute('href') || '') : 'https://',
								blank: existingLink ? existingLink.getAttribute('target') === '_blank' : false,

								onSubmit: function (url, openInNewTab) {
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

									restore();

									var link = rte.doc.createElement('a');
									link.className = 'link';
									link.setAttribute('href', url);

									if (openInNewTab) {
										link.setAttribute('target', '_blank');
										link.setAttribute('rel', 'noopener noreferrer');
									}

									link.appendChild(savedRange.extractContents());
									savedRange.insertNode(link);

									var linkRange = rte.doc.createRange();
									linkRange.selectNodeContents(link);
									selection.removeAllRanges();
									selection.addRange(linkRange);
									rte.el.focus();
								},

								onUnlink: existingLink ? function () {
									var parent = existingLink.parentNode;
									while (existingLink.firstChild) {
										parent.insertBefore(existingLink.firstChild, existingLink);
									}
									parent.removeChild(existingLink);
									parent.normalize();
									rte.el.focus();
								} : null,
							});
						},
					});
				} catch (e) {
					console.error('grape_composite: не удалось заменить действие "ссылка"', e);
				}

				/*
				 * Заголовки и списки.
				 *
				 * В блоках их не было вовсе: заголовок приходилось имитировать,
				 * а списки — копировать кусками. Штатных кнопок у GrapesJS 0.12.17
				 * нет, только B / I / U / S.
				 *
				 * Почему не через document.execCommand внутри редактора: текстовый
				 * компонент здесь — это сам <p>, то есть корень contenteditable.
				 * execCommand('formatBlock') вкладывает <h3> ВНУТРЬ <p> и получается
				 * <p><h3>…</h3></p> — невалидная вложенность, которую браузер потом
				 * растащит по-своему. Проверено на стенде.
				 *
				 * Поэтому кнопки меняют не содержимое, а сам блок текста: абзац
				 * целиком превращается в заголовок, подзаголовок, список или
				 * обратно в абзац. Разметка получается чистой.
				 *
				 * Теги семантические: заголовок статьи — h1, значит разделы это h2,
				 * подразделы — h3. Размер задаём классом вёрстки, а не голым тегом:
				 * голый h2 на сайте витринный, 42 px, крупнее заголовка самой новости.
				 *
				 * Ловушка: в critical.min.css лежит «.b-title-2,h2{font-size:42px;
				 * line-height:.9;letter-spacing:-4px}». Минус четыре пикселя цепляются
				 * к ЛЮБОМУ h2, и .b-title-3 их не перебивает — при 32 px буквы
				 * склеиваются. Замерено в холсте.
				 *
				 * Поэтому для h2 берём .text-md — он в вёрстке уже есть и задаёт
				 * ровно то, что нужно: «.text-md{font-size:32px;letter-spacing:normal}».
				 * Инлайн-стилем это чинить нельзя: GrapesJS 0.12.17 вытаскивает style
				 * в отдельное правило со своим классом (c1598 и подобные), а CSS
				 * мы не сохраняем — на сайте от такого класса остаётся пустое место.
				 *
				 * Размеры (замерено в холсте, ширина 983 px):
				 *   h2.text-md      32 px, трекинг обычный  — заголовок раздела
				 *   h3.b-title-4    24 px, трекинг обычный  — подзаголовок
				 *   .text-dust     { color: #86807d }    — на сайте заголовки
				 *                                         белые по умолчанию,
				 *                                         на светлом фоне статьи
				 *                                         без этого класса их
				 *                                         не было бы видно
				 *   маркеры списков на сайте не сброшены: обычный <ul> выглядит
				 *   как надо (ol,ul{list-style-position:inside}, ul li{margin-bottom:10px})
				 */
				/*
				 * Помощники, общие для кнопок панели и для входа в правку текста.
				 */
				var findComponentByEl = function (el) {
					var found = null;
					var walk = function (component) {
						if (!found && component.view && component.view.el === el) {
							found = component;
						}
						if (!found) {
							component.components().each(walk);
						}
					};
					editor.DomComponents.getWrapper().components().each(walk);
					return found;
				};

				var tagOf = function (component) {
					return component ? String(component.get('tagName') || '').toLowerCase() : '';
				};

				// component лежит внутри ancestor (или это он сам)
				var isSelfOrInside = function (component, ancestor) {
					var node = component;
					while (node) {
						if (node === ancestor) {
							return true;
						}
						node = node.parent();
					}
					return false;
				};

				/*
				 * Содержимое берём из живого DOM холста, а туда GrapesJS дописывает
				 * свои служебные атрибуты (data-highlightable, contenteditable и прочее).
				 * Без очистки они уехали бы в сохранённый HTML статьи — проверено, уезжали.
				 */
				var cleanInner = function (html) {
					var holder = document.createElement('div');
					holder.innerHTML = String(html);
					var junk = [
						'data-highlightable',
						'data-editable-hint',
						'data-empty-slide',
						'data-placeholder-image',
						'data-placeholder-hint',
						'contenteditable',
						'draggable',
						'spellcheck',
					];
					Array.prototype.forEach.call(holder.querySelectorAll('*'), function (node) {
						junk.forEach(function (name) { node.removeAttribute(name); });
					});
					return holder.innerHTML;
				};

				try {
					/*
					 * Кнопки заголовков и списка меняют блок целиком, поэтому применять
					 * их можно только к обычному абзацу. Иначе легко испортить разметку,
					 * от которой зависит поведение на сайте: вопрос в блоке
					 * «Вопрос-ответ» — это button с data-accordion, и превращение его
					 * в заголовок ломает раскрытие. То же с кнопкой формы связи.
					 * Проверено: без этой проверки вопрос переставал работать.
					 */
					var convertibleTags = ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'li'];
					// теги, для которых перенос строки означает новый такой же блок рядом
					var splittableTags = ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'li'];

					/*
					 * Голый <div> без единого атрибута — это след переноса строки:
					 * так contenteditable оформляет Enter. В уже сохранённых статьях
					 * такие есть, и человек вправе сделать из них заголовок или пункт
					 * списка. Но только если внутри нет других блоков: div с вёрсткой
					 * внутри — это каркас блока, из него заголовок делать нельзя.
					 */
					var isLineWrapper = function (component) {
						var el = component.view && component.view.el;
						if (!el || el.attributes.length) {
							return false;
						}
						return !el.querySelector('div, p, section, ul, ol, img, button, h1, h2, h3, h4, h5, h6');
					};

					var canConvert = function (component) {
						var tag = tagOf(component);
						if (convertibleTags.indexOf(tag) === -1
							&& !(tag === 'div' && isLineWrapper(component))) {
							return false;
						}
						// data-атрибуты означают, что за элемент цепляется скрипт сайта
						var attrs = component.getAttributes() || {};
						for (var name in attrs) {
							if (name.indexOf('data-') === 0) {
								return false;
							}
						}
						return true;
					};


					/*
					 * Превращение пункта списка во что-то другое.
					 *
					 * Просто заменить пункт на месте нельзя: <p> или <h2> внутри <ul>
					 * — недопустимая вложенность, браузер растащит её по-своему.
					 * Поэтому пункт вынимается наружу, а список при необходимости
					 * разрезается надвое: то, что было выше пункта, и то, что ниже.
					 */
					var replaceListItem = function (item, markup) {
						var list = item.parent();
						var holder = list && list.parent();
						if (!holder) {
							return null;
						}

						var before = [];
						var after = [];
						var index = list.components().indexOf(item);
						list.components().each(function (part, at) {
							if (at < index) {
								before.push(part.toHTML());
							} else if (at > index) {
								after.push(part.toHTML());
							}
						});

						// обёртку списка сохраняем как есть: у неё могут быть свои классы
						var open = '<ul>';
						var listEl = list.view && list.view.el;
						if (listEl) {
							var head = listEl.outerHTML.match(/^<ul\b[^>]*>/i);
							if (head) {
								open = cleanInner(head[0] + '</ul>').match(/^<ul\b[^>]*>/i)[0];
							}
						}

						var at = holder.components().indexOf(list);
						holder.components().remove(list);

						if (before.length) {
							holder.components().add(open + before.join('') + '</ul>', { at: at });
							at++;
						}
						var added = holder.components().add(markup, { at: at });
						var created = Array.isArray(added) ? added[0] : added;
						at++;
						if (after.length) {
							holder.components().add(open + after.join('') + '</ul>', { at: at });
						}
						return created;
					};
					var convertTextBlock = function (rte, buildMarkup, afterCreate) {
						var el = rte && rte.el;
						if (!el) {
							return;
						}
						var inner = el.innerHTML;
						var target = findComponentByEl(el);
						if (!target) {
							return;
						}
						if (!canConvert(target)) {
							linkModal.notice('Так нельзя: это не обычный абзац, и от его разметки '
								+ 'зависит поведение блока на сайте.<br><br>'
								+ 'Заголовки и списки делаются из абзацев текста.');
							return;
						}

						var parent = target.parent();
						if (!parent) {
							return;
						}
						var tag = tagOf(target);
						// кнопке нужно знать, откуда превращаем: из списка выходим наружу
						var markup = buildMarkup(inner, tag);
						if (!markup) {
							return;
						}
						var index = parent.components().indexOf(target);

						// выходим из режима правки, иначе удаляем компонент «под собой»
						try {
							if (target.view && target.view.disableEditing) {
								target.view.disableEditing();
							}
						} catch (e) {}

						var created = null;
						if (tag === 'li') {
							created = replaceListItem(target, markup);
						} else {
							parent.components().remove(target);
							var added = parent.components().add(markup, { at: index });
							created = Array.isArray(added) ? added[0] : added;
						}
						if (afterCreate) {
							created = afterCreate(created) || created;
						}

						/*
						 * Возвращаемся в правку уже нового блока: иначе после нажатия
						 * панель пропадает, и не видно ни курсора, ни того, какая
						 * кнопка сейчас активна.
						 */
						setTimeout(function () {
							try {
								if (!created) {
									return;
								}
								editor.select(created);
								if (created.get('type') === 'text'
									&& created.view
									&& created.view.enableEditing) {
									created.view.enableEditing();
								}
							} catch (e) {}
						}, 60);
					};


					/*
					 * Разбор строк внутри блока текста.
					 *
					 * Enter в contenteditable браузер оформляет отдельным <div>:
					 * в абзаце получается <p>строка<div>строка</div></p>. Такой вложенности
					 * не бывает, и при следующем разборе абзац рассыпается на куски.
					 * Отличаем след переноса от настоящей вёрстки по атрибутам: у <div>,
					 * который сделал браузер, их нет ни одного.
					 */
					var serializeNode = function (node) {
						if (node.nodeType === 1) {
							return node.outerHTML;
						}
						var box = document.createElement('div');
						box.appendChild(node.cloneNode(true));
						return box.innerHTML;
					};

					var isBlank = function (html) {
						return !String(html).replace(/<br\b[^>]*>|&nbsp;|<[^>]+>|\s/gi, '').length;
					};

					// возвращает список строк или null, если разбирать нечего
					var splitLines = function (html, ownTag) {
						var holder = document.createElement('div');
						holder.innerHTML = cleanInner(html);
						var stray = function (node) {
							if (node.nodeType !== 1) {
								return false;
							}
							var name = node.tagName.toLowerCase();
							if (name === 'div') {
								return !node.attributes.length;
							}
							// <p> внутри абзаца, заголовка или пункта списка — тоже след переноса
							if (name === 'p') {
								return splittableTags.indexOf(ownTag) !== -1;
							}
							return false;
						};

						var found = Array.prototype.some.call(holder.childNodes, stray);
						if (!found) {
							return null;
						}

						var lines = [];
						var current = '';
						var flush = function () {
							if (!isBlank(current)) {
								lines.push(current.trim());
							}
							current = '';
						};
						Array.prototype.forEach.call(holder.childNodes, function (node) {
							if (stray(node)) {
								flush();
								current = node.innerHTML;
								flush();
							} else {
								current += serializeNode(node);
							}
						});
						flush();
						return lines;
					};

					/*
					 * Список, сделанный из соседнего абзаца, приклеиваем к уже существующему:
					 * иначе шесть строк подряд дали бы шесть отдельных <ul> вместо одного
					 * списка из шести пунктов.
					 */
					var mergeAdjacentLists = function (component) {
						var parent = component && component.parent();
						if (!parent || tagOf(component) !== 'ul') {
							return component;
						}
						var list = parent.components();
						var index = list.indexOf(component);
						var group = [component];
						if (index > 0 && tagOf(list.at(index - 1)) === 'ul') {
							group.unshift(list.at(index - 1));
						}
						if (tagOf(list.at(index + 1)) === 'ul') {
							group.push(list.at(index + 1));
						}
						if (group.length === 1) {
							return component;
						}

						var inner = group.map(function (item) {
							var el = item.view && item.view.el;
							return el ? cleanInner(el.innerHTML) : '';
						}).join('');
						var at = list.indexOf(group[0]);
						group.forEach(function (item) { list.remove(item); });
						var added = list.add('<ul>' + inner + '</ul>', { at: at });
						return Array.isArray(added) ? added[0] : added;
					};
					var stripTags = function (html) {
						return cleanInner(html)
							.replace(/<\/?(h[1-6]|p|ul|ol|li|div)\b[^>]*>/gi, '')
							.trim();
					};

					/*
					 * Пятый аргумент — тег, при котором кнопка считается нажатой.
					 * Панель RTE после каждого движения курсора зовёт update
					 * у всех действий; штатная подсветка (queryCommandState)
					 * знает только про жирный, курсив и подобное, поэтому
					 * для наших кнопок красим их сами — иначе не видно,
					 * заголовок сейчас или обычный абзац.
					 */
					var addBlockAction = function (name, icon, title, buildMarkup, activeTag, afterCreate) {
						editor.RichTextEditor.add(name, {
							icon: icon,
							attributes: { title: title },
							result: function (rte) {
								try {
									convertTextBlock(rte, buildMarkup, afterCreate);
								} catch (e) {
									console.error('grape_composite: не удалось применить «' + title + '»', e);
								}
							},
							update: function (rteInstance, action) {
								try {
									var button = action && action.btn;
									if (!button) {
										return;
									}
									var activeClass = (rteInstance
										&& rteInstance.classes
										&& rteInstance.classes.active) || 'gjs-rte-active';

									var current = (rteInstance && rteInstance.el)
										? findComponentByEl(rteInstance.el)
										: null;
									var tag = current
										? String(current.get('tagName') || '').toLowerCase()
										: '';

									button.className = button.className
										.replace(activeClass, '').trim();
									if (tag && tag === activeTag) {
										button.className += ' ' + activeClass;
									}
								} catch (e) {}
							},
						});
					};

					addBlockAction(
						'composite-h3',
						rteIcon('header', '2'),
						'Заголовок раздела (h2). Нажать ещё раз — снять',
						function (inner, tag) {
							// нажать на уже готовом заголовке — снять его
							if (tag === 'h2') {
								return '<p>' + stripTags(inner) + '</p>';
							}
							return '<h2 class="text-md text-dust">' + stripTags(inner) + '</h2>';
						},
						'h2'
					);

					addBlockAction(
						'composite-h4',
						rteIcon('header', '3'),
						'Подзаголовок (h3). Нажать ещё раз — снять',
						function (inner, tag) {
							// нажать на уже готовом подзаголовке — снять его
							if (tag === 'h3') {
								return '<p>' + stripTags(inner) + '</p>';
							}
							return '<h3 class="b-title-4 text-dust">' + stripTags(inner) + '</h3>';
						},
						'h3'
					);

					addBlockAction(
						'composite-ul',
						rteIcon('list-ul'),
						'Маркированный список: каждая строка станет пунктом. Нажать ещё раз — снять',
						function (inner, tag) {
							/*
							 * Тем же нажатием список и снимается: если мы уже в пункте,
							 * он выходит из списка обычным абзацем. Кнопка при этом
							 * подсвечена — видно, что она нажата и её можно отжать.
							 */
							if (tag === 'li') {
								return '<p>' + stripTags(inner) + '</p>';
							}
							// строки, набранные через Enter, и строки через Shift+Enter
							var parts = splitLines(inner, 'li');
							if (!parts) {
								parts = cleanInner(inner)
									.split(/<br\b[^>]*>|<\/p>\s*<p\b[^>]*>|\n/i);
							}
							parts = parts
								.map(function (part) { return stripTags(part); })
								.filter(function (part) { return part.length > 0; });
							if (!parts.length) {
								parts = [stripTags(inner)];
							}
							return '<ul>' + parts.map(function (part) {
								return '<li>' + part + '</li>';
							}).join('') + '</ul>';
						},
						'li',
						mergeAdjacentLists
					);

					addBlockAction(
						'composite-p',
						rteIcon('paragraph'),
						'Обычный абзац: снять заголовок или список',
						function (inner, tag) {
							// уже абзац — пересобирать его незачем
							if (tag === 'p') {
								return null;
							}
							return '<p>' + stripTags(inner) + '</p>';
						},
						'p'
					);

					/*
					 * Enter внутри блока текста.
					 *
					 * Браузер оформляет перенос строки отдельным <div>. Дальше GrapesJS,
					 * выходя из правки, разбирает содержимое заново и всё вложенное
					 * помечает editable:0 (видно в исходнике disableEditing). Строки,
					 * набранные через Enter, становятся мёртвыми: ни поправить, ни сделать
					 * из них список. Замерено на стенде — ровно так и было.
					 *
					 * Поэтому раскладываем строки сами: в абзаце, заголовке и пункте списка
					 * каждая строка становится ОТДЕЛЬНЫМ таким же блоком рядом. Там, где
					 * отдельного блока быть не может (вопрос в блоке «Вопрос-ответ» — это
					 * button, от его разметки зависит раскрытие), строки остаются внутри,
					 * разделённые <br>.
					 */
					var normalizeEditedText = function (component) {
						if (!component || hydrating) {
							return;
						}
						var el = component.view && component.view.el;
						var parent = component.parent();
						if (!el || !parent) {
							return;
						}
						var tag = tagOf(component);
						var lines = splitLines(el.innerHTML, tag);
						if (!lines) {
							return;
						}
						if (!lines.length) {
							lines = [''];
						}

						if (splittableTags.indexOf(tag) === -1) {
							component.components(lines.join('<br>'));
							return;
						}

						// новые блоки получают ту же обёртку: класс, выравнивание и прочее
						var attrs = '';
						Array.prototype.forEach.call(el.attributes, function (attr) {
							if (/^(data-|contenteditable$|draggable$|spellcheck$)/i.test(attr.name)) {
								return;
							}
							var value = String(attr.value);
							if (attr.name === 'class') {
								// служебные классы холста в статью не уносим
								value = value.split(/\s+/).filter(function (name) {
									return name && name.indexOf('gjs-') !== 0;
								}).join(' ');
								if (!value) {
									return;
								}
							}
							attrs += ' ' + attr.name + '="' + value.replace(/"/g, '&quot;') + '"';
						});

						var index = parent.components().indexOf(component);
						component.components(lines[0]);
						for (var i = lines.length - 1; i >= 1; i--) {
							parent.components().add(
								'<' + tag + attrs + '>' + lines[i] + '</' + tag + '>',
								{ at: index + 1 }
							);
						}
					};

					/*
					 * Событие приходит ДО того, как библиотека перепишет модель
					 * (видно в исходнике disableEditing), поэтому ждём конца шага.
					 */
					editor.on('rte:disable', function (view) {
						var component = view && view.model;
						setTimeout(function () {
							try {
								normalizeEditedText(component);
							} catch (e) {
								console.error('grape_composite: не удалось разложить строки', e);
							}
						}, 0);
					});
				} catch (e) {
					console.error('grape_composite: не удалось добавить кнопки заголовков и списков', e);
				}

				// var pluginBlocks = ['column1', 'column2', 'column3', 'column3-7', 'text', 'link', 'image', 'video', 'map', 'h-navbar', 'countdown', 'form', 'input', 'textarea', 'select', 'button', 'label', 'checkbox', 'radio', 'link-block', 'quote', 'text-basic'];
				// pluginBlocks.forEach(id => {
				// 	editor.BlockManager.remove(id);
				// });

				/*
				 * Подпись блока в палитре.
				 *
				 * Раньше блок выглядел пустым прямоугольником с названием, и по названию
				 * не всегда понятно, что приедет в статью. Рисуем схему: видно с первого
				 * взгляда. Схемы одноцветные (currentColor) и без внешних файлов —
				 * лишний запрос за картинками палитре не нужен.
				 */
				var blockLabel = function (art, name) {
					return '<span class="composite-block">'
						+ '<svg class="composite-block__art" viewBox="0 0 100 56" '
							+ 'xmlns="http://www.w3.org/2000/svg" fill="currentColor" '
							+ 'aria-hidden="true">' + art + '</svg>'
						+ '<span class="composite-block__name">' + name + '</span>'
						+ '</span>';
				};

				// схемы блоков; координаты в системе 100 x 56
				var blockArt = {
					'slider': '<rect x="14" y="5" width="72" height="33" rx="2" opacity=".3"/><path d="M25 33l11-13 7 8 6-6 13 11z" opacity=".55"/><circle cx="63" cy="14" r="4" opacity=".55"/><path d="M8 21.5l6-6v12z" opacity=".8"/><path d="M92 21.5l-6-6v12z" opacity=".8"/><rect x="41" y="45" width="7" height="3" rx="1.5" opacity=".85"/><rect x="51" y="45" width="7" height="3" rx="1.5" opacity=".3"/><rect x="61" y="45" width="7" height="3" rx="1.5" opacity=".3"/>',
					'form': '<rect x="7" y="4" width="86" height="48" rx="3" opacity=".28"/><rect x="15" y="11" width="40" height="5" rx="2.5" opacity=".7"/><rect x="15" y="22" width="70" height="7" rx="3.5" opacity=".45"/><rect x="15" y="32" width="70" height="7" rx="3.5" opacity=".45"/><rect x="15" y="43" width="28" height="6" rx="3" opacity=".85"/>',
					'text': '<rect x="11" y="9" width="78" height="6" rx="3" opacity=".7"/><rect x="11" y="21" width="78" height="4" rx="2" opacity=".32"/><rect x="11" y="30" width="78" height="4" rx="2" opacity=".32"/><rect x="11" y="39" width="50" height="4" rx="2" opacity=".32"/>',
					'gallery': '<rect x="9" y="7" width="25" height="19" rx="2" opacity=".55"/><rect x="37" y="7" width="25" height="19" rx="2" opacity=".32"/><rect x="65" y="7" width="25" height="19" rx="2" opacity=".55"/><rect x="9" y="30" width="25" height="19" rx="2" opacity=".32"/><rect x="37" y="30" width="25" height="19" rx="2" opacity=".55"/><rect x="65" y="30" width="25" height="19" rx="2" opacity=".32"/>',
					'triggers': '<rect x="11" y="13" width="20" height="14" rx="2" opacity=".7"/><rect x="11" y="32" width="20" height="4" rx="2" opacity=".32"/><rect x="40" y="13" width="20" height="14" rx="2" opacity=".7"/><rect x="40" y="32" width="20" height="4" rx="2" opacity=".32"/><rect x="69" y="13" width="20" height="14" rx="2" opacity=".7"/><rect x="69" y="32" width="20" height="4" rx="2" opacity=".32"/>',
					'faq': '<rect x="9" y="6" width="82" height="12" rx="2" opacity=".38"/><rect x="77" y="11.2" width="9" height="1.7" rx=".85" opacity=".9"/><rect x="80.6" y="7.6" width="1.7" height="9" rx=".85" opacity=".9"/><rect x="9" y="22" width="82" height="12" rx="2" opacity=".38"/><rect x="77" y="27.2" width="9" height="1.7" rx=".85" opacity=".9"/><rect x="80.6" y="23.6" width="1.7" height="9" rx=".85" opacity=".9"/><rect x="9" y="38" width="82" height="12" rx="2" opacity=".38"/><rect x="77" y="43.2" width="9" height="1.7" rx=".85" opacity=".9"/><rect x="80.6" y="39.6" width="1.7" height="9" rx=".85" opacity=".9"/>',
					'html': '<rect x="12" y="7" width="76" height="42" rx="3" opacity=".3"/><path d="M34 20l-9 8 9 8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" opacity=".85"/><path d="M66 20l9 8-9 8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" opacity=".85"/><path d="M56 16l-12 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" opacity=".6"/>',
					'faq_photo': '<rect x="9" y="4" width="82" height="11" rx="2" opacity=".38"/><rect x="77" y="8.8" width="9" height="1.7" rx=".85" opacity=".9"/><rect x="80.6" y="5.4" width="1.7" height="9" rx=".85" opacity=".9"/><rect x="9" y="18" width="82" height="11" rx="2" opacity=".38"/><rect x="77" y="22.8" width="9" height="1.7" rx=".85" opacity=".9"/><rect x="9" y="33" width="35" height="18" rx="2" opacity=".55"/><rect x="49" y="34" width="42" height="3.6" rx="1.8" opacity=".32"/><rect x="49" y="41" width="42" height="3.6" rx="1.8" opacity=".32"/><rect x="49" y="48" width="27" height="3.6" rx="1.8" opacity=".32"/>',
				};
				/*
				 * Порядок в палитре задан вручную: сначала то, чем статью
				 * набирают чаще всего, «Свой HTML» — последним. Порядок
				 * регистрации блоков и есть порядок их показа.
				 */
				editor.BlockManager.add('custom_slider', {
					id: 'custom_slider',
					category: 'Блоки статьи',
					label: blockLabel(blockArt.slider, 'Слайдер'),
					content: `@include('admin.partials.components.grapes.slider')`,
				})

				editor.BlockManager.add('custom_text', {
					id: 'custom_text',
					category: 'Блоки статьи',
					label: blockLabel(blockArt.text, 'Текст'),
					content: `@include('admin.partials.components.grapes.text')`,
				})

				editor.BlockManager.add('custom_faq_simple', {
					id: 'custom_faq_simple',
					category: 'Блоки статьи',
					label: blockLabel(blockArt.faq, 'Вопрос-ответ'),
					content: `@include('admin.partials.components.grapes.faq_simple')`,
				})

				editor.BlockManager.add('custom_faq', {
					id: 'custom_faq',
					category: 'Блоки статьи',
					label: blockLabel(blockArt.faq_photo, 'Вопрос-ответ с фото'),
					content: `@include('admin.partials.components.grapes.faq')`,
				})

				editor.BlockManager.add('custom_callback_form', {
					id: 'custom_callback_form',
					category: 'Блоки статьи',
					label: blockLabel(blockArt.form, 'Форма связи'),
					content: `@include('admin.partials.components.grapes.callback_form')`,
				})

				editor.BlockManager.add('custom_gallery', {
					id: 'custom_gallery',
					category: 'Блоки статьи',
					label: blockLabel(blockArt.gallery, 'Галерея'),
					content: `@include('admin.partials.components.grapes.gallery')`,
				})

				editor.BlockManager.add('custom_triggers', {
					id: 'custom_triggers',
					category: 'Блоки статьи',
					label: blockLabel(blockArt.triggers, 'Цифры'),
					content: `@include('admin.partials.components.grapes.triggers')`,
				})










				/*
				 * Интерфейс под наполнение новостей.
				 *
				 * Убираем то, чем контентщик не пользуется, и то, что способно
				 * испортить статью одним промахом мыши:
				 *   export-template            — показ кода HTML/CSS;
				 *   gjs-open-import-webpage    — «импорт», ЗАМЕНЯЕТ весь холст;
				 *   canvas-clear               — стирает весь холст;
				 *   open-sm                    — панель стилей: всё, что в ней
				 *                                настраивается, пишется в CSS,
				 *                                а сохраняется только HTML,
				 *                                то есть работа теряется молча;
				 *   open-layers                — дерево слоёв;
				 *   set-device-*               — переключение устройств; замерено,
				 *                                что оно не меняет ширину холста;
				 *
				 * Остаются: границы, предпросмотр, полный экран, отмена/повтор,
				 * «Настройки» (там задаётся адрес ссылки и alt картинки)
				 * и палитра блоков.
				 *
				 * Удалять кнопку нужно и из коллекции, и из разметки: в 0.12.17
				 * нет Panels.removeButton, а сама панель на удаление из коллекции
				 * не перерисовывается.
				 */
				try {
					var dropButton = function (panelId, buttonId) {
						var panel = editor.Panels.getPanel(panelId);
						if (!panel) {
							return;
						}
						var buttons = panel.get('buttons');
						var model = buttons.filter(function (button) {
							return (button.id || button.get('id')) === buttonId;
						})[0];
						if (!model) {
							return;
						}
						var classes = String(model.get('className') || '')
							.trim().split(/\s+/).filter(Boolean);
						buttons.remove(model);
						if (!classes.length) {
							return;
						}
						var el = document.querySelector('.gjs-pn-btn.' + classes.join('.'));
						if (el && el.parentNode) {
							el.parentNode.removeChild(el);
						}
					};

					['export-template', 'gjs-open-import-webpage', 'canvas-clear']
						.forEach(function (id) { dropButton('options', id); });
					['open-sm', 'open-layers']
						.forEach(function (id) { dropButton('views', id); });
					['set-device-desktop', 'set-device-tablet', 'set-device-mobile']
						.forEach(function (id) { dropButton('devices-c', id); });

					/*
					 * Блок «Свой HTML» оставляем по просьбе владельца: иногда нужно
					 * вставить кусок разметки руками. Приводим его к общему виду —
					 * та же категория, схема и русское название, что у остальных.
					 */
					/*
					 * Плагин регистрирует свой блок раньше наших, и в палитре он
					 * оказывался первым. Пересоздаём его — так он встаёт последним.
					 */
					if (editor.BlockManager.get('html-code')) {
						editor.BlockManager.remove('html-code');
						editor.BlockManager.add('html-code', {
							id: 'html-code',
							category: 'Блоки статьи',
							label: blockLabel(blockArt.html, 'Свой HTML'),
							/*
							 * У метки обязано быть значение. Плагин ставит её пустой
							 * (data-html-code), а GrapesJS 0.12.17 при сохранении пустые
							 * атрибуты выбрасывает — после сохранения блок переставал быть
							 * блоком HTML, и правка кода из него больше не открывалась.
							 * Проверено: в getHtml() атрибута не было вовсе.
							 */
							content: '<div data-html-code="1">Вставьте сюда свой HTML</div>',
						});
					}

					// панель устройств осталась пустой — убираем и её
					Array.prototype.forEach.call(
						document.querySelectorAll('.gjs-pn-panel'),
						function (panel) {
							var holder = panel.querySelector('.gjs-pn-buttons');
							if (holder && holder.children.length === 0 && panel.parentNode) {
								panel.parentNode.removeChild(panel);
							}
						}
					);

					/*
					 * Кнопку панели стилей мы убрали, но сама панель уже отрисована
					 * в правой колонке и осталась бы висеть с подписью
					 * «Select an element before using Style Manager».
					 * Убираем её вместе с блоком «Classes»: он лежит в той же
					 * обёртке и позволяет снять у элемента классы вёрстки,
					 * то есть сломать вид блока на сайте.
					 *
					 * Панель «Настройки» (Href, Title, Target) создаётся по требованию
					 * и этим не затрагивается — проверено.
					 */
					var styleHeader = document.querySelector('.gjs-sm-header');
					if (styleHeader) {
						var wrapper = styleHeader;
						while (wrapper.parentElement
							&& !wrapper.parentElement.classList.contains('gjs-pn-panel')) {
							wrapper = wrapper.parentElement;
						}
						if (wrapper.parentElement
							&& wrapper.parentElement.classList.contains('gjs-pn-panel')) {
							wrapper.parentElement.removeChild(wrapper);
						}
					}


					/*
					 * Пустые кнопки без значка и команды. Остаются от пресета: сама
					 * кнопка удалена, а её место в панели — нет. В интерфейсе это
					 * пустой квадрат, на который человек жмёт и ничего не происходит.
					 */
					editor.Panels.getPanels().each(function (panel) {
						var buttons = panel.get('buttons');
						buttons.filter(function (button) {
							return !String(button.get('className') || '').trim()
								&& !button.get('command');
						}).forEach(function (button) {
							buttons.remove(button);
						});
					});
					Array.prototype.forEach.call(
						document.querySelectorAll('.gjs-pn-btn'),
						function (el) {
							if (!el.className.replace('gjs-pn-btn', '').trim() && el.parentNode) {
								el.parentNode.removeChild(el);
							}
						}
					);

					/*
					 * Подсказки к кнопкам. Своих у GrapesJS нет вовсе: контентщик видит
					 * ряд значков без единого слова и разбирается методом тыка.
					 */
					var buttonHints = {
						'fa-square-o': 'Показать границы блоков',
						'fa-eye': 'Предпросмотр: спрятать панели',
						'fa-arrows-alt': 'Развернуть на весь экран',
						'fa-undo': 'Отменить последнее действие',
						'fa-repeat': 'Вернуть отменённое',
						'fa-cog': 'Настройки выбранного элемента',
						'fa-th-large': 'Блоки, которые можно добавить',
					};
					Object.keys(buttonHints).forEach(function (icon) {
						var el = document.querySelector('.gjs-pn-btn.' + icon);
						if (el) {
							el.setAttribute('title', buttonHints[icon]);
						}
					});
					// панель стилей убрана — открываем палитру блоков
					editor.runCommand('open-blocks');
				} catch (e) {
					console.error('grape_composite: не удалось убрать лишние элементы интерфейса', e);
				}

				/*
				 * Что показывать в «Настройках».
				 *
				 * По умолчанию GrapesJS предлагает Id и Title — для наполнения новостей
				 * бесполезно, а Id ещё и опасен: одинаковые id ломают раскрытие в блоке
				 * «Вопрос-ответ» и переключение радиокнопок в форме связи (ровно это мы
				 * чиним ниже переименованием id при вставке).
				 *
				 * Оставляем только то, что человеку действительно нужно: описание
				 * картинки (это alt, его читают поисковики и читалки для незрячих)
				 * и адрес ссылки. Подписи переводим — английские Alt и Href ничего
				 * не говорят.
				 */
				var usefulTraits = ['alt', 'href', 'target'];
				var traitLabels = {
					alt: 'Описание картинки',
					href: 'Адрес ссылки',
					target: 'Куда открывать',
				};

				/*
				 * Подписи к штатным кнопкам панели элемента. Своих у GrapesJS нет:
				 * четыре значка без единого слова, причём «стрелка вверх» выбирает
				 * блок целиком, а вовсе не двигает его — по значку не догадаться.
				 */
				var toolbarHints = {
					'fa-arrow-up': 'На уровень выше',
					'fa-object-group': 'Выделить блок целиком',
					'fa-code': 'Править HTML',
					'fa-arrows': 'Перетащить',
					'fa-clone': 'Сделать копию',
					'fa-trash-o': 'Удалить',
				};

				editor.on('component:selected', function () {
					setTimeout(function () {
						try {
							Object.keys(toolbarHints).forEach(function (icon) {
								var el = document.querySelector('.gjs-toolbar-item.' + icon);
								if (el && !el.getAttribute('title')) {
									el.setAttribute('title', toolbarHints[icon]);
								}
							});
						} catch (e) {}
					}, 0);
				});

				/*
				 * Аргумент события брать нельзя: библиотека бросает его как
				 * trigger('component:selected', arguments), то есть в обработчик
				 * приходит объект arguments, а не компонент. Замерено: падало
				 * с «component.get is not a function». Берём выделенное у редактора.
				 */
				editor.on('component:selected', function () {
					try {
						var component = editor.getSelected();
						var traits = component && component.get('traits');
						if (!traits || !traits.filter) {
							return;
						}
						traits.filter(function (trait) {
							return usefulTraits.indexOf(trait.get('name')) === -1;
						}).forEach(function (trait) {
							traits.remove(trait);
						});
						traits.each(function (trait) {
							var label = traitLabels[trait.get('name')];
							if (label && trait.get('label') !== label) {
								trait.set('label', label);
							}
						});
					} catch (e) {
						console.error('grape_composite: не удалось настроить панель свойств', e);
					}
				});

				/*
				 * Уникальные id при вставке блока.
				 *
				 * Блок «Форма связи с фоном» содержит жёсткие id радиокнопок
				 * (cb_p_type_1..3) и подписи с for=. Два таких блока на странице
				 * давали одинаковые id, и подписи второй формы переключали
				 * радиокнопки первой — проверено на сохранённом HTML.
				 *
				 * Починить в самом шаблоне блока нельзя: вёрстка сайта опирается
				 * на соседний селектор
				 *     .b-radiobox-custom__input:checked + .b-radiobox-custom__label
				 * то есть input обязан оставаться соседом label, а не лежать внутри.
				 * Поэтому id переименовываются при вставке, вместе со ссылками for=.
				 *
				 * Во время загрузки уже сохранённой статьи ничего не трогаем —
				 * иначе содержимое менялось бы при каждом открытии формы.
				 */
				var hydrating = true;

				var collectIds = function () {
					var used = {};
					var walk = function (component) {
						var attrs = component.getAttributes() || {};
						if (attrs.id) {
							used[attrs.id] = (used[attrs.id] || 0) + 1;
						}
						component.components().each(walk);
					};
					editor.DomComponents.getWrapper().components().each(walk);
					return used;
				};

				var dedupeIds = function (root) {
					var used = collectIds();
					var renamed = {};

					var fix = function (component) {
						var attrs = component.getAttributes() || {};
						var id = attrs.id;
						if (id && used[id] > 1) {
							var fresh = id;
							var n = 2;
							while (used[fresh]) {
								fresh = id + '-' + n;
								n++;
							}
							used[fresh] = 1;
							used[id] = used[id] - 1;
							renamed[id] = fresh;
							var next = {};
							for (var key in attrs) { next[key] = attrs[key]; }
							next.id = fresh;
							component.setAttributes(next);
						}
						component.components().each(fix);
					};
					fix(root);

					if (!Object.keys(renamed).length) {
						return;
					}

					var fixFor = function (component) {
						var attrs = component.getAttributes() || {};
						if (attrs['for'] && renamed[attrs['for']]) {
							var next = {};
							for (var key in attrs) { next[key] = attrs[key]; }
							next['for'] = renamed[attrs['for']];
							component.setAttributes(next);
						}
						component.components().each(fixFor);
					};
					fixFor(root);
				};


				/*
				 * Порядок блоков.
				 *
				 * Переставить блок можно только перетаскиванием, и попасть мышью
				 * в самый верх холста трудно: над первым блоком остаётся узкая полоса,
				 * а промах роняет блок обратно вниз. Владелец на это и жаловался.
				 *
				 * Даём кнопки «выше» и «ниже» прямо в панели блока — целиться никуда
				 * не нужно. Порядок блоков в холсте это и есть порядок в сохранённом
				 * HTML, то есть порядок на странице новости.
				 *
				 * Блок пересоздаём из его же разметки: переложить сам компонент
				 * в коллекции нельзя — при удалении GrapesJS 0.12.17 уничтожает
				 * его отображение, и класть обратно уже нечего.
				 */
				var moveTopLevelBlock = function (component, delta) {
					var parent = component && component.parent();
					if (!parent) {
						return;
					}
					var list = parent.components();
					var index = list.indexOf(component);
					var target = index + delta;
					if (index === -1 || target < 0 || target >= list.length) {
						return;
					}
					var html = component.toHTML();
					list.remove(component);
					var added = list.add(html, { at: target });
					var created = Array.isArray(added) ? added[0] : added;
					if (created) {
						editor.select(created);
						var el = created.view && created.view.el;
						if (el && el.scrollIntoView) {
							el.scrollIntoView({ block: 'nearest' });
						}
					}
				};

				/*
				 * Выделение блока целиком одним нажатием.
				 *
				 * Штатная стрелка поднимает ровно на один уровень, а вложенность
				 * у блоков глубокая: чтобы добраться от картинки слайдера до самого
				 * блока, нужно нажать её три-четыре раза. Владелец на это и
				 * жаловался: «не понимаю, как выделить и удалить весь блок».
				 * Стрелку оставляем — она нужна, когда надо выбрать промежуточный
				 * уровень (например один вопрос в блоке «Вопрос-ответ»).
				 */
				/*
				 * Правка блока «Свой HTML».
				 *
				 * Плагин html-block открывает окно с редактором кода по кнопке </>
				 * в панели элемента. По самому блоку щёлкать бесполезно — владелец
				 * на это и наткнулся: «нельзя edit my html content редактировать».
				 *
				 * Переопределяем команду плагина: то же окно, но подписи по-русски.
				 * Ниже добавляем двойной щелчок по блоку — как у всего остального
				 * текста, чтобы не приходилось искать кнопку.
				 */
				editor.Commands.add('open-html-code-editor', {
					run: function (instance) {
						try {
							var component = instance.getSelected();
							if (!component) {
								return;
							}

							var viewer = editor.CodeManager.getViewer('CodeMirror').clone();
							viewer.set({
								codeName: 'htmlmixed',
								theme: 'hopscotch',
								readOnly: false,
							});

							var holder = document.createElement('div');
							var area = document.createElement('textarea');
							var save = document.createElement('button');
							save.type = 'button';
							save.className = 'gjs-btn-prim';
							save.style.marginTop = '8px';
							save.innerHTML = 'Сохранить';
							save.onclick = function () {
								try {
									component.set('content', '');
									component.components(viewer.editor.getValue());
									editor.Modal.close();
								} catch (e) {
									console.error('grape_composite: не удалось сохранить HTML', e);
								}
							};

							holder.appendChild(area);
							holder.appendChild(save);
							viewer.init(area);

							var box = document.createElement('div');
							box.innerHTML = component.toHTML();
							viewer.setContent(box.firstChild ? box.firstChild.innerHTML : '');

							editor.Modal
								.setTitle('Правка HTML')
								.setContent(holder)
								.open();

							viewer.editor.refresh();
						} catch (e) {
							console.error('grape_composite: не удалось открыть правку HTML', e);
						}
					},
				});

				// двойной щелчок по блоку открывает ту же правку
				var enableHtmlBlockEditing = function () {
					var body = editor.Canvas && editor.Canvas.getBody();
					if (!body) {
						return false;
					}
					body.ownerDocument.addEventListener('dblclick', function (event) {
						try {
							var node = event.target;
							while (node && node.nodeType === 1) {
								if (node.hasAttribute && node.hasAttribute('data-html-code')) {
									var component = findComponentByEl(node);
									if (component) {
										editor.select(component);
										editor.runCommand('open-html-code-editor');
									}
									return;
								}
								node = node.parentNode;
							}
						} catch (e) {}
					}, true);
					return true;
				};

				if (!enableHtmlBlockEditing()) {
					setTimeout(enableHtmlBlockEditing, 400);
				}
				editor.Commands.add('composite-select-block', {
					run: function (instance) {
						try {
							var wrapper = editor.DomComponents.getWrapper();
							var component = instance.getSelected();
							if (!component || component === wrapper) {
								return;
							}
							while (component.parent() && component.parent() !== wrapper) {
								component = component.parent();
							}
							instance.select(component);
						} catch (e) {
							console.error('grape_composite: не удалось выделить блок', e);
						}
					},
				});

				editor.Commands.add('composite-move-up', {
					run: function (instance) {
						try {
							moveTopLevelBlock(instance.getSelected(), -1);
						} catch (e) {
							console.error('grape_composite: не удалось поднять блок', e);
						}
					},
				});

				editor.Commands.add('composite-move-down', {
					run: function (instance) {
						try {
							moveTopLevelBlock(instance.getSelected(), 1);
						} catch (e) {
							console.error('grape_composite: не удалось опустить блок', e);
						}
					},
				});
				editor.on('component:add', function (model) {
					if (hydrating || !model) {
						return;
					}
					try {
						if (model.parent && model.parent() !== editor.DomComponents.getWrapper()) {
							return;
						}
						dedupeIds(model);
					} catch (e) {
						console.error('grape_composite: не удалось уникализировать id', e);
					}
				});

				/*
				 * Подсказка курсором над редактируемым текстом.
				 *
				 * Без неё непонятно, где двойной щелчок что-то даст: над всем
				 * холстом одинаковая стрелка, и человек тычет наугад.
				 *
				 * Метка ставится на элемент в холсте, а НЕ в модель компонента:
				 * сохраняется только модель, поэтому в статью она не попадает.
				 * Сам вид курсора задаётся в assets/admin/css/grapes/debug.css.
				 */
				var markEditableTimer = null;


				/*
				 * Панель кнопок у выделенного элемента.
				 *
				 * Кнопки расставляем СРАЗУ при появлении компонента, а не в отложенном
				 * обходе: иначе панель успевала нарисоваться без них и через долю
				 * секунды перестраивалась — кнопки на глазах появлялись и пропадали.
				 *
				 * Штатную «стрелку вверх» (select-parent) убираем совсем. У блока
				 * верхнего уровня она бессмысленна — выше только сам холст, а рядом
				 * стоит шеврон «переставить выше», и два похожих значка путались.
				 * У вложенного элемента её заменяет подписанная кнопка «выделить блок»,
				 * а удалить одну часть блока можно кнопками «удалить слайд» и
				 * «удалить вопрос».
				 */
				var toolbarButtons = {
					'composite-select-block': {
						'class': 'fa fa-object-group',
						title: 'Выделить блок целиком',
					},
					'composite-move-up': {
						'class': 'fa fa-chevron-up',
						title: 'Переставить блок выше',
					},
					'composite-move-down': {
						'class': 'fa fa-chevron-down',
						title: 'Переставить блок ниже',
					},
					'composite-remove-slide': {
						'class': 'fa fa-times-circle',
						title: 'Удалить слайд целиком',
					},
					'composite-remove-faq': {
						'class': 'fa fa-minus-circle',
						title: 'Удалить вопрос целиком',
					},
				};

				var decorateToolbar = function (component) {
					try {
						var wrapper = editor.DomComponents.getWrapper();
						var parent = component.parent && component.parent();
						if (!parent) {
							return;
						}

						var wanted = [];
						if (parent === wrapper) {
							wanted = ['composite-move-up', 'composite-move-down'];
						} else {
							wanted = ['composite-select-block'];
						}

						var tail = [];
						if (typeof findSlide === 'function') {
							var slide = findSlide(component);
							if (slide && slide !== component) {
								tail.push('composite-remove-slide');
							}
						}
						if (typeof findFaqItem === 'function') {
							var item = findFaqItem(component);
							if (item && item !== component) {
								tail.push('composite-remove-faq');
							}
						}

						var bar = (component.get('toolbar') || []).filter(function (btn) {
							// штатная «стрелка вверх» нам больше не нужна
							return !btn || btn.command !== 'select-parent';
						});

						var has = function (name) {
							return bar.filter(function (btn) {
								return btn && btn.command === name;
							}).length > 0;
						};

						var changed = bar.length !== (component.get('toolbar') || []).length;
						wanted.slice().reverse().forEach(function (name) {
							if (!has(name)) {
								bar.unshift({ attributes: toolbarButtons[name], command: name });
								changed = true;
							}
						});
						tail.forEach(function (name) {
							if (!has(name)) {
								bar.push({ attributes: toolbarButtons[name], command: name });
								changed = true;
							}
						});

						if (changed) {
							component.set('toolbar', bar);
						}
					} catch (e) {}
				};

				var decorateTree = function (component) {
					decorateToolbar(component);
					component.components().each(decorateTree);
				};

				editor.on('component:add', function (model) {
					if (model) {
						decorateTree(model);
					}
				});
				var markEditableText = function () {
					try {
						var walk = function (component) {
							var el = component.view && component.view.el;
							if (el && el.nodeType === 1) {
								if (component.get('type') === 'text' && component.get('editable')) {
									el.setAttribute('data-editable-hint', '1');
								} else if (el.hasAttribute('data-editable-hint')) {
									el.removeAttribute('data-editable-hint');
								}
							}
							component.components().each(walk);
						};
						editor.DomComponents.getWrapper().components().each(walk);

						/*
						 * Заодно помечаем слайды, из которых удалили картинку.
						 * На сайте карусель листает такой слайд пустым кадром,
						 * а в холсте он выглядел просто пустым местом.
						 * CSS-селектор :empty здесь не годится: внутри остаются
						 * пробельные узлы, и он не срабатывает.
						 */
						var canvasBody = editor.Canvas.getBody();
						if (canvasBody) {
							/*
							 * Картинки-заглушки. В блоках они ведут на placehold.co — чужой
							 * сервис. Если такую забыть заменить, статья выйдет на сайт
							 * с картинкой с чужого домена, и её видно только на живой
							 * странице. Помечаем прямо в холсте.
							 */
							Array.prototype.forEach.call(
								canvasBody.querySelectorAll('img'),
								function (img) {
									var src = img.getAttribute('src') || '';
									var isStub = src.indexOf('placehold.co') !== -1;
									var holder = img.parentNode;
									if (isStub) {
										img.setAttribute('data-placeholder-image', '1');
									} else {
										img.removeAttribute('data-placeholder-image');
									}
									if (holder && holder.nodeType === 1) {
										if (isStub) {
											holder.setAttribute('data-placeholder-hint', '1');
										} else {
											holder.removeAttribute('data-placeholder-hint');
										}
									}
								}
							);

							Array.prototype.forEach.call(
								canvasBody.querySelectorAll('.b-s-presintation__img-wrap'),
								function (wrap) {
									if (wrap.querySelector('img')) {
										wrap.removeAttribute('data-empty-slide');
									} else {
										wrap.setAttribute('data-empty-slide', '1');
									}
								}
							);
						}
					} catch (e) {
						console.error('grape_composite: не удалось пометить редактируемый текст', e);
					}
				};

				var scheduleMarkEditable = function () {
					clearTimeout(markEditableTimer);
					markEditableTimer = setTimeout(markEditableText, 120);
				};

				editor.on('component:add', scheduleMarkEditable);
				editor.on('component:remove', scheduleMarkEditable);
				editor.on('component:update', scheduleMarkEditable);
				editor.on('rte:disable', scheduleMarkEditable);

				/*
				 * Кнопка «удалить слайд целиком».
				 *
				 * Разметка слайда трёхслойная: слайд > обёртка > картинка.
				 * Щелчок всегда попадает в картинку, и чтобы добраться до слайда,
				 * приходилось дважды жать «вверх». А если удалить саму картинку,
				 * остаётся пустой слайд — на сайте карусель листает пустой кадр.
				 *
				 * Поэтому у картинки внутри слайдера появляется своя кнопка,
				 * убирающая слайд целиком, одним нажатием.
				 */
				var classNamesOf = function (component) {
					try {
						return (component.get('classes') || []).map(function (item) {
							return item.get('name');
						});
					} catch (e) {
						return [];
					}
				};

				// поднимаемся до элемента, лежащего прямо в контейнере слайдов
				var findSlide = function (component) {
					var node = component;
					while (node) {
						var parent = node.parent && node.parent();
						if (!parent) {
							return null;
						}
						// сравниваем имя класса целиком: подстрока совпала бы
						// и с обёрткой b-s-presintation__slider-wrap
						if (classNamesOf(parent).indexOf('b-s-presintation__slider') !== -1) {
							return node;
						}
						node = parent;
					}
					return null;
				};


				/*
				 * Удаление одного вопроса в блоках «Вопрос-ответ».
				 *
				 * Тот же случай, что и со слайдом: щелчок попадает в текст вопроса
				 * или в абзац ответа, а убрать нужно всю пару целиком — иначе
				 * на сайте останется пустая раскрывающаяся строка.
				 */
				var findFaqItem = function (component) {
					var node = component;
					while (node) {
						if (classNamesOf(node).indexOf('b-faq') !== -1) {
							return node;
						}
						node = node.parent && node.parent();
					}
					return null;
				};

				editor.Commands.add('composite-remove-faq', {
					run: function (instance) {
						try {
							var selected = instance.getSelected();
							var item = selected && findFaqItem(selected);
							if (!item) {
								return;
							}
							var parent = item.parent();
							if (parent) {
								parent.components().remove(item);
								instance.select(null);
							}
						} catch (e) {
							console.error('grape_composite: не удалось удалить вопрос', e);
						}
					},
				});
				editor.Commands.add('composite-remove-slide', {
					run: function (instance) {
						try {
							var selected = instance.getSelected();
							var slide = selected && findSlide(selected);
							if (!slide) {
								return;
							}
							var parent = slide.parent();
							if (parent) {
								parent.components().remove(slide);
							}
							instance.select(null);
						} catch (e) {
							console.error('grape_composite: не удалось удалить слайд', e);
						}
					},
				});


				/*
				 * Вход в правку текста вторым щелчком.
				 *
				 * Замерено, как это работает в GrapesJS 0.12.17:
				 *   щелчок          — блок выделен, правка не включается;
				 *   ещё щелчок      — то же самое;
				 *   двойной щелчок  — правка включается и сразу выделяется слово;
				 *   ещё щелчок      — курсор встаёт на место.
				 * Итого четыре нажатия, причём двойной нужно успеть сделать быстро.
				 *
				 * Делаем привычнее: первый щелчок выделяет блок, второй входит в правку
				 * и ставит курсор туда, куда попали. Двойной щелчок работает как раньше.
				 *
				 * Слушаем на ПОГРУЖЕНИИ (третий аргумент true). До документа в фазе
				 * всплытия щелчок не доходит — библиотека гасит его на самом элементе.
				 * Замерено на стенде: обработчик на всплытии не вызвался ни разу,
				 * поэтому вход по второму щелчку раньше просто не работал.
				 */
				/*
				 * Панель выделенного элемента после подгрузки картинок.
				 *
				 * Картинки-заглушки в блоках приходят с чужого сервиса и появляются
				 * позже разметки. Пока их нет, у <img> нулевая высота; когда пришли,
				 * содержимое холста съезжает вниз, а панель и рамка выделенного
				 * элемента остаются на старом месте: выделена картинка, а кнопки
				 * висят где-то над текстом.
				 *
				 * Замерено на стенде: в обычном состоянии панель в 24 px над
				 * элементом; после сдвига содержимого на 200 px расстояние стало
				 * 224 px, после обновления снова 24 px.
				 */
				var refreshTools = function () {
					try {
						/*
						 * Смещения холста библиотека кэширует (frmOff, cvsOff) и сбрасывает
						 * их сама далеко не всегда. По этим смещениям считается положение
						 * И панели выделенного элемента, И зелёной полосы вставки при
						 * перетаскивании блока — от устаревшего кэша уезжает и то, и другое.
						 */
						var view = editor.Canvas.getCanvasView
							? editor.Canvas.getCanvasView()
							: null;
						if (view && view.clearOff) {
							view.clearOff();
						}
						var command = editor.Commands.get('select-comp');
						if (command && command.updateAttached) {
							command.updateAttached();
						}
					} catch (e) {}
				};

				var refreshToolsTimer = null;
				var scheduleRefreshTools = function () {
					clearTimeout(refreshToolsTimer);
					refreshToolsTimer = setTimeout(refreshTools, 80);
				};

				window.addEventListener('scroll', scheduleRefreshTools, true);
				window.addEventListener('resize', scheduleRefreshTools);

				var watchCanvasImages = function () {
					var body = editor.Canvas && editor.Canvas.getBody();
					if (!body) {
						return false;
					}
					// load не всплывает, поэтому слушаем на погружении
					body.addEventListener('load', function (event) {
						if (event.target && event.target.tagName === 'IMG') {
							refreshTools();
						}
					}, true);
					return true;
				};

				if (!watchCanvasImages()) {
					setTimeout(watchCanvasImages, 400);
				}

				// после вставки блока разметка тоже меняется
				editor.on('component:add', function () { setTimeout(refreshTools, 60); });

				/*
				 * Блок добавляется обычным щелчком по нему в палитре.
				 *
				 * Перетаскивание в GrapesJS 0.12.17 требует попасть мышью в узкую
				 * полосу между блоками, а подсказка о месте вставки живёт в том же
				 * слое, что и панель выделенного элемента, и от устаревших смещений
				 * уезжает вместе с ней. Владелец на это и жаловался: тянешь к верху —
				 * блок не встаёт, тянешь под текст — полоса остаётся выше.
				 *
				 * Щелчок кладёт блок сразу после выделенного (или в конец статьи,
				 * если ничего не выделено). Целиться не нужно вовсе, а переставить
				 * блок можно кнопками «выше / ниже». Перетаскивание при этом
				 * продолжает работать как раньше — мы ничего не отнимаем.
				 */
				/*
				 * Прокрутка к блоку — ТОЛЬКО внутри холста.
				 *
				 * scrollIntoView прокручивает все прокручиваемые предки, включая
				 * саму страницу админки: палитра блоков уезжает из-под курсора,
				 * и второй щелчок подряд попадает уже в другой блок. Проверено —
				 * ровно так и получалось.
				 */
				var scrollCanvasTo = function (component) {
					var node = component && component.view && component.view.el;
					if (!node) {
						return;
					}
					var canvasDoc = editor.Canvas.getBody().ownerDocument;
					var scroller = canvasDoc.getElementById('wrapper');
					if (!scroller) {
						return;
					}
					var box = node.getBoundingClientRect();
					var frame = scroller.getBoundingClientRect();
					var shift = (box.top - frame.top)
						- Math.max(0, (scroller.clientHeight - box.height) / 2);
					scroller.scrollTop += shift;
				};

				var enableBlockClickAdd = function () {
					var panel = document.querySelector('.gjs-blocks-cs');
					if (!panel) {
						return false;
					}

					var startX = 0;
					var startY = 0;
					panel.addEventListener('mousedown', function (event) {
						startX = event.clientX;
						startY = event.clientY;
					}, true);

					panel.addEventListener('mouseup', function (event) {
						try {
							// если мышь ушла в сторону — это было перетаскивание
							var moved = Math.abs(event.clientX - startX)
								+ Math.abs(event.clientY - startY);
							if (moved > 6) {
								return;
							}

							var el = event.target && event.target.closest
								? event.target.closest('.gjs-block')
								: null;
							if (!el) {
								return;
							}
							var index = Array.prototype.indexOf.call(
								panel.querySelectorAll('.gjs-block'),
								el
							);
							var block = editor.BlockManager.getAll().at(index);
							if (!block) {
								return;
							}

							var wrapper = editor.DomComponents.getWrapper();
							var list = wrapper.components();

							// поднимаемся от выделенного до блока верхнего уровня
							var top = editor.getSelected();
							while (top && top.parent() && top.parent() !== wrapper) {
								top = top.parent();
							}
							var at = (top && top.parent() === wrapper)
								? list.indexOf(top) + 1
								: list.length;

							var added = list.add(block.get('content'), { at: at });
							var created = Array.isArray(added) ? added[0] : added;
							if (!created) {
								return;
							}
							editor.select(created);
							setTimeout(function () {
								try {
									scrollCanvasTo(created);
								} catch (e) {}
							}, 80);
						} catch (e) {
							console.error('grape_composite: не удалось добавить блок щелчком', e);
						}
					});

					// подсказка: иначе про щелчок никто не догадается
					Array.prototype.forEach.call(
						panel.querySelectorAll('.gjs-block'),
						function (item) {
							item.setAttribute(
								'title',
								'Щёлкните, чтобы добавить блок. Или перетащите мышью'
							);
						}
					);
					return true;
				};

				if (!enableBlockClickAdd()) {
					setTimeout(enableBlockClickAdd, 400);
				}

				var enableSecondClickEditing = function () {
					var body = editor.Canvas && editor.Canvas.getBody();
					if (!body) {
						return false;
					}
					var canvasDoc = body.ownerDocument;

					/*
					 * Ближайший к точке щелчка блок текста. Идём вверх, а не берём
					 * выделенное: щелчок часто попадает в жирное слово или в ссылку —
					 * это отдельные компоненты, и правится всё равно блок вокруг них.
					 */
					var textUnderPointer = function (node) {
						while (node && node !== canvasDoc) {
							if (node.nodeType === 1) {
								var component = findComponentByEl(node);
								if (component
									&& component.get('type') === 'text'
									&& component.get('editable')) {
									return component;
								}
							}
							node = node.parentNode;
						}
						return null;
					};

					var placeCaret = function (x, y) {
						var range = null;
						if (canvasDoc.caretRangeFromPoint) {
							range = canvasDoc.caretRangeFromPoint(x, y);
						} else if (canvasDoc.caretPositionFromPoint) {
							var position = canvasDoc.caretPositionFromPoint(x, y);
							if (position) {
								range = canvasDoc.createRange();
								range.setStart(position.offsetNode, position.offset);
								range.collapse(true);
							}
						}
						if (!range) {
							return;
						}
						var selection = canvasDoc.getSelection();
						selection.removeAllRanges();
						selection.addRange(range);
					};

					canvasDoc.addEventListener('click', function (event) {
						try {
							var target = textUnderPointer(event.target);
							if (!target) {
								return;
							}
							var view = target.view;
							if (!view || view.rteEnabled) {
								return;
							}

							/*
							 * Первый щелчок отдаём библиотеке — он выделяет блок. Входим
							 * в правку со второго и только если щёлкнули внутрь уже
							 * выделенного: иначе правка начиналась бы с первого попадания
							 * в любой чужой текст, и блок нельзя было бы просто выбрать.
							 *
							 * Обработчик идёт до библиотеки, поэтому здесь ещё видно
							 * выделение от предыдущего щелчка — это и нужно.
							 */
							var selected = editor.getSelected();
							if (!selected || !isSelfOrInside(target, selected)) {
								return;
							}

							var x = event.clientX;
							var y = event.clientY;

							/*
							 * Свой выбор компонента библиотека делает уже после нас и этим
							 * гасит только что включённую правку — замерено на стенде.
							 * Поэтому включаем правку следующим шагом, когда она закончила.
							 */
							setTimeout(function () {
								try {
									if (view.rteEnabled) {
										return;
									}
									editor.select(target);
									view.enableEditing();
									placeCaret(x, y);
								} catch (e) {
									console.error('grape_composite: сбой при входе в правку', e);
								}
							}, 0);
						} catch (e) {
							console.error('grape_composite: сбой при входе в правку', e);
						}
					}, true);

					return true;
				};

				if (!enableSecondClickEditing()) {
					// холст мог ещё не собраться — пробуем ещё раз чуть позже
					setTimeout(enableSecondClickEditing, 400);
				}

				editor.setComponents(grapeCompositeInput.value);
				setTimeout(function () { hydrating = false; }, 0);
				scheduleMarkEditable();

				/*
				 * Синхронизация редактора со скрытым полем формы.
				 *
				 * Было: значение поля переписывалось ТОЛЬКО по таймеру в 500 мс.
				 * Форма админки уходит через AJAX ($(document).on('submit', '.js-form',
				 * submitFormAjax) в app.js), и jQuery сериализует поле в момент отправки —
				 * то есть до того, как отработает отложенный таймер. Последняя правка
				 * не попадала в запрос, а пользователь видел «Данные успешно сохранены».
				 *
				 * Стало: та же отложенная синхронизация плюс ГАРАНТИРОВАННЫЙ сброс
				 * непосредственно перед отправкой формы.
				 */
				var grapejsTimer = null;

				var syncCompositeInput = function () {
					if (grapejsTimer) {
						clearTimeout(grapejsTimer);
						grapejsTimer = null;
					}
					grapeCompositeInput.value = editor.getHtml();
				};

				editor.on('all', function () {
					clearTimeout(grapejsTimer);
					grapejsTimer = setTimeout(syncCompositeInput, 250);
				});

				/*
				 * Слушатель вешается на саму форму в фазе перехвата (capture).
				 * Это важно: обработчик отправки в app.js делегирован на document,
				 * поэтому любой второй делегированный обработчик отработал бы уже
				 * ПОСЛЕ сериализации. Перехват на самом элементе формы гарантированно
				 * выполняется первым.
				 */
				var form = container.closest('form');
				if (form) {
					form.addEventListener('submit', syncCompositeInput, true);
				}

				/*
				 * Ответ 419 — истёкшая сессия или несовпадение CSRF-токена.
				 *
				 * Обработчик отправки в app.js разбирает только 422 и 500. При 419
				 * пользователь не видит НИЧЕГО: ни успеха, ни ошибки — замерено,
				 * ноль уведомлений и ноль ошибок в консоли. Для конструктора,
				 * в котором статью собирают долго, это означает молча потерянную работу.
				 *
				 * При 419 запрос отклоняется до контроллера, значит на сервере ничего
				 * не изменилось и повтор безопасен. Поэтому один раз берём свежий
				 * токен и отправляем снова; если сессии действительно нет —
				 * объясняем, что делать, и говорим, что данные целы.
				 */
				var csrfRetrying = false;

				var showSessionExpired = function () {
					var text = '<div style="font-size:13px;line-height:1.55;padding:4px 0 8px">'
						+ '<p>Сервер отклонил сохранение: сессия администратора истекла.</p>'
						+ '<p><b>Собранный контент не потерян</b> — он остался в этой вкладке.</p>'
						+ '<p>Откройте админку в новой вкладке, войдите заново, вернитесь сюда '
						+ 'и нажмите «Сохранить» ещё раз.</p>'
						+ '<p style="opacity:.7">Эту вкладку не закрывайте и не обновляйте: '
						+ 'несохранённое пропадёт.</p></div>';
					try {
						editor.Modal.setTitle('Сессия истекла').setContent(text).open();
					} catch (e) {
						window.alert('Сессия истекла. Контент не потерян: войдите в админку '
							+ 'в новой вкладке и нажмите «Сохранить» снова.');
					}
				};

				if (window.jQuery && form) {
					jQuery(document).ajaxError(function (event, xhr, settings) {
						if (!xhr || xhr.status !== 419) {
							return;
						}
						if (!settings || String(settings.type || '').toUpperCase() !== 'POST') {
							return;
						}

						if (csrfRetrying) {
							csrfRetrying = false;
							showSessionExpired();
							return;
						}
						csrfRetrying = true;

						fetch(window.location.href, { credentials: 'same-origin', cache: 'no-store' })
							.then(function (response) {
								if (response.redirected && response.url.indexOf('/login') !== -1) {
									return null;
								}
								return response.text();
							})
							.then(function (html) {
								if (!html) {
									return null;
								}
								var parsed = new DOMParser().parseFromString(html, 'text/html');
								var meta = parsed.querySelector('meta[name="csrf-token"]');
								return meta ? meta.getAttribute('content') : null;
							})
							.then(function (token) {
								if (!token) {
									csrfRetrying = false;
									showSessionExpired();
									return;
								}
								var pageMeta = document.querySelector('meta[name="csrf-token"]');
								if (pageMeta) {
									pageMeta.setAttribute('content', token);
								}
								Array.prototype.forEach.call(
									form.querySelectorAll('input[name="_token"]'),
									function (input) { input.value = token; }
								);
								form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
							})
							.catch(function (error) {
								console.error('grape_composite: не удалось обновить CSRF-токен', error);
								csrfRetrying = false;
								showSessionExpired();
							});
					});

					jQuery(document).ajaxSuccess(function (event, xhr, settings) {
						if (settings && String(settings.type || '').toUpperCase() === 'POST') {
							csrfRetrying = false;
						}
					});
				}

				/*
				 * Пересчёт положения холста.
				 *
				 * Вкладка «Композитный контент» по умолчанию скрыта (display: none),
				 * а GrapesJS 0.12.17 запоминает смещение холста один раз при загрузке
				 * фрейма и сразу отписывается от событий. Модуль перетаскивания (Sorter)
				 * держит это значение в offTop/offLeft, поэтому в скрытой вкладке оно
				 * равно нулям, и после открытия вкладки блоки «прилипают» не туда,
				 * куда их тянут. editor.refresh() пересчитывает смещение заново.
				 */
				var refreshCanvas = function () {
					try {
						editor.refresh();
					} catch (e) {
						console.error('grape_composite: не удалось пересчитать холст', e);
					}
				};

				if (window.jQuery) {
					window.jQuery(document).on('shown.bs.tab', function () {
						if (container.offsetParent !== null) {
							refreshCanvas();
							setTimeout(refreshCanvas, 150);
						}
					});
				}

				var resizeTimer = null;
				window.addEventListener('resize', function () {
					clearTimeout(resizeTimer);
					resizeTimer = setTimeout(refreshCanvas, 200);
				});

				if (container.offsetParent !== null) {
					refreshCanvas();
				}
			};

			if (document.readyState === 'complete') {
				initGrapeComposite();
			} else {
				window.addEventListener('load', initGrapeComposite);
			}
		})();
		</script>
@endpush

{{--@extends('index2024.layouts.layout', ['body_class' => 'p-estate-finder'])--}}

{{--@section('content')--}}
{{--		<link href="/assets/admin/css/font-awesome.min.css" rel="stylesheet"/>--}}
{{--		<link href="/assets/admin/css/grapes.min.css" rel="stylesheet"/>--}}
{{--		<link href="/assets/admin/css/grapesjs-preset-webpage.min.css" rel="stylesheet">--}}
{{--		<script src="/assets/admin/js/grapes.min.js"></script>--}}
{{--		<script src="/assets/admin/js/grapesjs-preset-webpage.min.js"></script>--}}
{{--		--}}
{{--		<style>--}}
{{--        .panel {--}}
{{--          width: 90%;--}}
{{--          max-width: 700px;--}}
{{--          border-radius: 3px;--}}
{{--          padding: 30px 20px;--}}
{{--          margin: 150px auto 0px;--}}
{{--          background-color: #d983a6;--}}
{{--          box-shadow: 0px 3px 10px 0px rgba(0,0,0,0.25);--}}
{{--          color:rgba(255,255,255,0.75);--}}
{{--          font: caption;--}}
{{--          font-weight: 100;--}}
{{--        }--}}

{{--        .welcome {--}}
{{--          text-align: center;--}}
{{--          font-weight: 100;--}}
{{--          margin: 0px;--}}
{{--        }--}}

{{--        .logo {--}}
{{--          width: 70px;--}}
{{--          height: 70px;--}}
{{--          vertical-align: middle;--}}
{{--        }--}}

{{--        .logo path {--}}
{{--          pointer-events: none;--}}
{{--          fill: none;--}}
{{--          stroke-linecap: round;--}}
{{--          stroke-width: 7;--}}
{{--          stroke: #fff--}}
{{--        }--}}

{{--        .big-title {--}}
{{--          text-align: center;--}}
{{--          font-size: 3.5rem;--}}
{{--          margin: 15px 0;--}}
{{--        }--}}

{{--        .description {--}}
{{--          text-align: justify;--}}
{{--          font-size: 1rem;--}}
{{--          line-height: 1.5rem;--}}
{{--        }--}}
{{--        --}}
{{--      </style>--}}
{{--      --}}
{{--		<div id="gjs"></div>--}}
{{--		<a class="js-test">BUTTON</a>--}}
{{--		<script type="text/javascript">--}}
{{--		  var editor = grapesjs.init({--}}
{{--			  container : '#gjs',--}}
{{--			  plugins: ['grapesjs-preset-webpage'],--}}
{{--			  pluginsOpts: {--}}
{{--				'grapesjs-preset-webpage': {--}}
{{--				  // options--}}
{{--				}--}}
{{--			  }--}}
{{--		  });--}}
{{--		</script>--}}
{{--		<script type="text/javascript">--}}
{{--			window.onload = () => {--}}
{{--				window.editor = grapesjs.init({--}}
{{--					// height: '100vh',--}}
{{--					showOffsets: true,--}}
{{--					// noticeOnUnload: false,--}}
{{--					// storageManager: false,--}}
{{--					// storageManager: {--}}
{{--					//   type: 'local', // Type of the storage, available: 'local' | 'remote'--}}
{{--					//   autosave: true, // Store data automatically--}}
{{--					//   autoload: true, // Autoload stored data on init--}}
{{--					//   stepsBeforeSave: 1, // If autosave enabled, indicates how many changes are necessary before store method is triggered--}}
{{--					//   options: {--}}
{{--					// 	local: { // Options for the `local` type--}}
{{--					// 	  key: 'gjsProject', // The key for the local storage--}}
{{--					// 	},--}}
{{--					//   }--}}
{{--					// },--}}
{{--					assetManager: {--}}
{{--						autoAdd: 1,--}}
{{--						embedAsBase64: true,--}}
{{--						 // upload: '/',--}}
{{--						storageType     : '',--}}
{{--						storeOnChange   : true,--}}
{{--						storeAfterUpload  : true,--}}
{{--						// assets        : [--}}
{{--						// 				   { type: 'image', src : 'http://placehold.it/350x250/78c5d6/fff/image1.jpg', date: '2015-01-01',height:350, width:250},--}}
{{--						// 				   { type: 'image', src : 'http://placehold.it/350x250/459ba8/fff/image2.jpg', date: '2015-02-01',height:350, width:250},--}}
{{--						// 				   { type: 'image', src : 'http://placehold.it/350x250/79c267/fff/image3.jpg', date: '2015-02-01',height:350, width:250},--}}
{{--						// 				   { type: 'image', src : 'http://placehold.it/350x250/c5d647/fff/image4.jpg', date: '2015-02-01',height:350, width:250},--}}
{{--						// 				   { type: 'image', src : 'http://placehold.it/350x250/f28c33/fff/image5.jpg', date: '2015-02-01',height:350, width:250},--}}
{{--						// 				   { type: 'image', src : 'http://placehold.it/350x250/e868a2/fff/image6.jpg', date: '2015-02-01',height:350, width:250},--}}
{{--						// 				   { type: 'image', src : 'http://placehold.it/350x250/cc4360/fff/image7.jpg', date: '2015-02-01',height:350, width:250},--}}
{{--						// 				   { type: 'image', src : 'http://www.freewhd.com/wp-content/uploads/2014/01/work-desk-14949.jpg', date: '2015-02-01',height:1080, width:1728},--}}
{{--						// 				   { type: 'image', src : './img/phone-app.png', date: '2015-02-01',height:650, width:320},--}}
{{--						// 				   { type: 'image', src : './img/bg-gr-v.png', date: '2015-02-01',height:1, width:1728},--}}
{{--						// 				 ]--}}
{{--					},--}}
{{--    //   assetManager: {--}}
{{--	//   autoAdd: 1,--}}
{{--	//   assets: [],--}}
{{--    //   uploadName: 'files',--}}
{{--    //   uploadText: 'Drop files here or click to upload',--}}
{{--    //   upload: '/',--}}
{{--    //   addBtnText: 'asd',--}}
{{--    //   uploadFile: function(e) {--}}
{{--  	//   //   var files = e.dataTransfer ? e.dataTransfer.files : e.target.files;--}}
{{--  	//   //   // ...send somewhere--}}
{{--  	//   //     console.log(files);--}}
{{--	// 	//--}}
{{--  	//   //     var formData = new FormData();--}}
{{--	// 	//--}}
{{--  	//   //     for(var i in files){--}}
{{--  	//   //         formData.append('file-'+i, files[i])--}}
{{--  	//   //     }--}}
{{--	// 	//--}}
{{--  	//   //     $.ajax({url: '/',--}}
{{--  	//   //         type: 'POST',--}}
{{--  	//   //         data: formData,--}}
{{--  	//   //         contentType:false,--}}
{{--  	//   //         crossDomain: true,--}}
{{--  	//   //         mimeType: "multipart/form-data",--}}
{{--  	//   //         processData:false,--}}
{{--  	//   //         success: function(result){--}}
{{--    // 	//           //editor.AssetManager.add(result);--}}
{{--    //   	//           //console.log(result);--}}
{{--	// 	//--}}
{{--  	//   //     }});--}}
{{--	// 	//--}}
{{--  	//   }    		--}}
{{--    // },--}}
{{--					container: '#gjs',--}}
{{--					fromElement: true,--}}
{{--					canvas: {--}}
{{--						// scripts: ['https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js'],--}}
{{--						styles: [--}}
{{--							'/assets/index2024/css/grid.min.css',--}}
{{--							'/assets/index2024/css/critical.min.css',--}}
{{--							'/assets/index2024/css/vendor.min.css',--}}
{{--							'/assets/index2024/css/common.min.css',--}}
{{--							'/assets/index2024/css/debug.css',--}}
{{--						]--}}
{{--					},--}}
{{--					// plugins: ['grapesjs-preset-webpage'],--}}
{{--					// pluginsOpts: {--}}
{{--					// 	'grapesjs-preset-webpage': {}--}}
{{--					// },--}}
{{--					plugins: ['gjs-preset-webpage'],--}}
{{--					pluginsOpts: {--}}
{{--						'gjs-preset-webpage': {}--}}
{{--					},--}}
{{--					blockManager: {--}}
{{--						appendTo: '.myblocks',--}}
{{--						blocks: [--}}
{{--							{--}}
{{--								id: 'image',--}}
{{--								label: 'Image',--}}
{{--								media: `<svg style="width:24px;height:24px" viewBox="0 0 24 24">--}}
{{--							<path d="M8.5,13.5L11,16.5L14.5,12L19,18H5M21,19V5C21,3.89 20.1,3 19,3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19Z" />--}}
{{--						</svg>`,--}}
{{--								// Use `image` component--}}
{{--								content: {--}}
{{--									type: 'image'--}}
{{--								},--}}
{{--								// The component `image` is activatable (shows the Asset Manager).--}}
{{--								// We want to activate it once dropped in the canvas.--}}
{{--								activate: true,--}}
{{--								// select: true, // Default with `activate: true`--}}
{{--							},--}}
{{--							{--}}
{{--								id: 'custom',--}}
{{--								label: 'custom',--}}
{{--								// Use `image` component--}}
{{--								content: `<div>asda dfds dsfdfd asd<p>PARAGRAPH</p></div>`,--}}
{{--								// The component `image` is activatable (shows the Asset Manager).--}}
{{--								// We want to activate it once dropped in the canvas.--}}
{{--								activate: true,--}}
{{--								// select: true, // Default with `activate: true`--}}
{{--							},--}}
{{--							{--}}
{{--								id: 'quote',--}}
{{--								label: 'quote',--}}
{{--								content: `<blockquote class="quot1e">--}}
{{--									Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore ipsum dolor sit--}}
{{--								  </blockquote>`,--}}
{{--							},--}}
{{--							{--}}
{{--								id: 'gallery',--}}
{{--								label: 'gallery',--}}
{{--								content: `<section class="b-s-text"><div class="l-container-fix-r"><div class="b-gallery"><img class="b-gallery__img" src="https://placehold.co/369x330" alt="" role="presentation"><img class="b-gallery__img" src="https://placehold.co/369x223" alt="" role="presentation"><img class="b-gallery__img" src="https://placehold.co/369x330" alt="" role="presentation"><img class="b-gallery__img" src="https://placehold.co/369x330" alt="" role="presentation"><img class="b-gallery__img" src="https://placehold.co/369x438" alt="" role="presentation"><img class="b-gallery__img" src="https://placehold.co/369x330" alt="" role="presentation"></div></div></section>`,--}}
{{--							}--}}
{{--						],--}}
{{--					}--}}
{{--				});--}}
{{--				--}}
{{--				// editor.blockManager.add( {--}}
{{--				// 	id: 'image',--}}
{{--				// 	label: 'Image',--}}
{{--				// 	media: `<svg style="width:24px;height:24px" viewBox="0 0 24 24">--}}
{{--				// 		<path d="M8.5,13.5L11,16.5L14.5,12L19,18H5M21,19V5C21,3.89 20.1,3 19,3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19Z" />--}}
{{--				// 	</svg>`,--}}
{{--				// 	// Use `image` component--}}
{{--				// 	content: { type: 'image' },--}}
{{--				// 	// The component `image` is activatable (shows the Asset Manager).--}}
{{--				// 	// We want to activate it once dropped in the canvas.--}}
{{--				// 	activate: true,--}}
{{--				// 	// select: true, // Default with `activate: true`--}}
{{--				//   })--}}
{{--			};--}}
{{--			--}}
{{--			--}}
{{--			document.addEventListener('click', (e) => {--}}
{{--				if(e.target.closest('.js-test')){--}}
{{--					console.log(editor.getHtml());--}}
{{--				}--}}
{{--			});--}}
{{--		</script>--}}

{{--@endsection--}}

{{--<!DOCTYPE html>--}}
{{--<html lang="ru">--}}
{{--<head>--}}
{{--    <meta charset="UTF-8">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1.0">--}}
{{--    <title>GrapesJS Custom Slider</title>--}}
{{--    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/grapesjs/0.16.24/css/grapes.min.css">--}}
{{--    <style>--}}
{{--        /* Добавьте свои стили здесь */--}}
{{--        .b-s-main-gallery-slider__img-wrap {--}}
{{--            text-align: center;--}}
{{--        }--}}
{{--        .b-s-main-gallery-slider__img {--}}
{{--            max-width: 100%;--}}
{{--            height: auto;--}}
{{--        }--}}
{{--    </style>--}}
{{--</head>--}}
{{--<body>--}}

{{--<div id="gjs" style="height: 100vh; overflow: hidden;"></div>--}}

{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/grapesjs/0.16.24/grapes.min.js"></script>--}}
{{--<script src="/assets/admin/js/grapes/grapes.min.js"></script>--}}
{{--<link href="/assets/admin/css/grapes/grapes.min.css" rel="stylesheet"/>--}}
{{--<script>--}}
{{--    const editor = grapesjs.init({--}}
{{--        container: '#gjs',--}}
{{--        fromElement: true,--}}
{{--        height: '100%',--}}
{{--        width: 'auto',--}}
{{--        storageManager: { autoload: 0 },--}}
{{--        plugins: [],--}}
{{--        pluginsOpts: {},--}}
{{--    });--}}

{{--    // Добавление компонента custom_slider--}}
{{--    editor.Components.addType('custom_slider', {--}}
{{--        model: {--}}
{{--            defaults: {--}}
{{--                tagName: 'div',--}}
{{--                classes: ['b-s-main-gallery-slider__slider'],--}}
{{--                attributes: {--}}
{{--                    'data-main-gallery-slider': 'true',--}}
{{--                    'data-timeout': '7000'--}}
{{--                },--}}
{{--                components: [],--}}
{{--                toolbar: [--}}
{{--                    {--}}
{{--                        attributes: { class: 'fa fa-plus', title: 'Add Slide' },--}}
{{--                        command: 'add-slide',--}}
{{--                    }--}}
{{--                ],--}}
{{--            },--}}

{{--            init() {--}}
{{--                this.editor.Commands.add('add-slide', {--}}
{{--                    run(editor, sender) {--}}
{{--                        const slideDiv = editor.DomComponents.createComponent({--}}
{{--                            tagName: 'div',--}}
{{--                            components: [--}}
{{--                                {--}}
{{--                                    tagName: 'div',--}}
{{--                                    classes: ['b-s-main-gallery-slider__img-wrap'],--}}
{{--                                    components: [--}}
{{--                                        {--}}
{{--                                            tagName: 'img',--}}
{{--                                            attributes: {--}}
{{--                                                class: 'b-s-main-gallery-slider__img b-s-main-gallery-slider__img_center',--}}
{{--                                                src: 'https://placehold.co/1440x530',--}}
{{--                                                alt: '',--}}
{{--                                                role: 'presentation'--}}
{{--                                            }--}}
{{--                                        }--}}
{{--                                    ]--}}
{{--                                }--}}
{{--                            ]--}}
{{--                        });--}}
{{--                        this.append(slideDiv);--}}
{{--                        sender.set('active', 0); // Деактивируем кнопку после нажатия--}}
{{--                    },--}}
{{--                });--}}
{{--            },--}}
{{--        },--}}

{{--        view: {--}}
{{--            // Здесь можно добавить дополнительные методы представления, если нужно--}}
{{--        },--}}
{{--    });--}}

{{--    // Регистрация в BlockManager--}}
{{--    editor.BlockManager.add('custom_slider', {--}}
{{--        id: 'custom_slider',--}}
{{--        category: "Custom",--}}
{{--        label: 'Слайдер',--}}
{{--        content: {--}}
{{--            type: 'custom_slider', // Указываем тип компонента--}}
{{--        },--}}
{{--    });--}}
{{--</script>--}}

{{--</body>--}}
{{--</html>--}}

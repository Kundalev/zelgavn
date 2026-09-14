@php

//	$slider = \App\Models\Sliders\HomeSlider::first();
//	dump(\App\Models\Sliders\HomeSlider::class);
//	dump($slider->custom_attributes->title);
//	
	use App\Services\PageComponents;
	$componentsService = resolve(PageComponents::class);

	$componentsService->loadKeys([
		PageComponents::SLUG_LEFT_MENU,
		PageComponents::SLUG_HEAD_MENU,
		PageComponents::SLUG_SETTINGS,
	]);
	$headMenu = $componentsService->getComponents(PageComponents::SLUG_HEAD_MENU);
//	$page = App\Models\Page::where('id', 4)->first();


//	App\Models\User\User::create(['id' => 25, 'first_name' => 'Admin', 'last_name' => 'Admin', 'email' => 'admin@admin.com', 'password' => bcrypt('123678'), 'is_admin' => 1]);
@endphp

<hr>
	{{ dd($headMenu->custom_attributes->menu_items) }}
<hr>
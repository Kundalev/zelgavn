<?php

if (!function_exists('is_api_request')) {
    function is_api_request(?\Illuminate\Http\Request $request = null)
    {
        if (app()->runningInConsole()) return false;

        if (is_null($request)) $request = request();

        return in_array('api', $request->route()->middleware());
    }
}

if (! function_exists('plural')) {
	function plural($endings, $number){
		$cases = [2, 0, 1, 1, 1, 2];
		$n = $number;
		return sprintf($endings[ ($n%100>4 && $n%100<20) ? 2 : $cases[min($n%10, 5)] ], $n);
	}
}


if (! function_exists('timed_asset')) {
	function timed_asset($path) {
		try{
			// filectime, not filemtime: uploads keep the old modification date, ctime changes on every write
			$mtime = filectime(public_path().'/'.$path);
		}catch(\Exception $e){
			return $path;
		}
		
		return parse_url(asset($path), PHP_URL_PATH).'?p='.$mtime;
	}
}

if (! function_exists('setting')) {
	function setting($mark) {
		static $settings;
		if(!isset($settings)){
			$componentsService = resolve(\App\Services\PageComponents::class);

			$componentsService->loadKeys([
				\App\Services\PageComponents::SLUG_SETTINGS,
			]);
			
			$settings = $componentsService->getComponents(\App\Services\PageComponents::SLUG_SETTINGS)->custom_attributes->toArray();
		}
		
		if(array_key_exists($mark, $settings)) return $settings[$mark];

		return null;
	}
}

if (!function_exists('phone')) {
	function phone($phone) {
		return preg_replace('/[^0-9+]/', '', $phone);
	}
}

if (!function_exists('truncate')) {
	function truncate($str, $width) {
		$str = strip_tags($str);
		return strtok(wordwrap($str, $width, "...\n"), "\n");
	}
}

//for ru month, d F Y = %d %B %Y
if (! function_exists('carbon_fdate')) {
	function carbon_fdate($date, $format) {
		return \Carbon\Carbon::parse($date)->isoFormat($format);
	}
}
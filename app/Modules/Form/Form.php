<?php

namespace App\Modules\Form;

use Carbon\Carbon;
use Spatie\Html\Elements\Div;
use Spatie\Html\Html;
use Illuminate\Support\Collection;

class Form {

	public static function open(array $options = []){
		$form = html()->form();
		if(!empty($options['method'])) $form = $form->method($options['method']);
		if(!empty($options['route'])){
			if(is_array($options['route'])){
				$form = $form->route(...$options['route']);
			}else{
				$form = $form->route($options['route']);
			}
			
		}
		if(!empty($options['action'])) $form = $form->action($options['action']);
		
		if($options){
			$attributes = [];
			$attributes['accept-charset'] = 'UTF-8';
			foreach ($options as $key => $value) {
				if(in_array($key,['action', 'route','method'])) continue;
				$attributes[$key] = $value;
			}
			
			if($attributes) $form = $form->attributes($attributes);
		}
		
		return $form->open();
	}
	
	public static function close(){
		return html()->form()->close();
	}
	
	public static function model($model, array $options = [])
	{
		self::setModel($model);
		return self::open($options);
	}

	public static function setModel($model){
		return html()->model($model);
	}
	
	public static function text($name, $value = null, $options = []){
		$input = html()->text($name)->value($value);
		self::setInputOptions($input, $options);
		return $input;
	}
	
	public static function number($name, $value = null, $options = []){
		$input = html()->number($name)->value($value);
		self::setInputOptions($input, $options);
		return $input;
	}
	
	public static function textarea($name, $value = null, $options = []){
		$input = html()->textarea($name, $value);
		self::setInputOptions($input, $options);
		return $input;
	}
	

	public static function select($name, $list, $selected, $selectAttributes, $optionsAttributes = null, $optgroupsAttributes = null){
		if(!empty($selectAttributes['multiple'])){
			$input = html()->multiselect($name, $list, $selected);
		}else{
			$input = html()->select($name, $list, $selected);
		}
		
		self::setInputOptions($input, $selectAttributes);
		return $input;
	}
	
	public static function tel($name, $value = null, $options = []){
		$input = html()->hidden($name, $value);
		self::setInputOptions($input, $options);
		return $input;
	}
	
	public static function setInputOptions(&$input, $options = []){
		if(!$options) return;
		
		$attributes = [];
		if($options){
			foreach ($options as $key => $value) {
				if($key == 'placeholder'){
					$input = $input->placeholder($value);
				}elseif($key == 'class'){
					$input = $input->class($value);
				}else{
					$attributes[$key] = $value;
				}
			}
		}
		
		if($attributes) $input = $input->attributes($attributes);
	}
	
	public static function label($name, $value = null, $options = [], $escape_html = true){
		if(empty($options['class']))$options['class'] = 'form-label';
		
		$el = html()->label($value);
		self::setInputOptions($el, $options);
		return $el;
	}
	
	public static function email($name, $value = null, $options = []){
		$input = html()->input('email', $name, $value);
		self::setInputOptions($input, $options);
		return $input;
	}
	
	public static function password($name, $options = []){
		$input = html()->input('password', $name);
		self::setInputOptions($input, $options);
		return $input;
	}
	
	public static function checkbox($name, $value = 1, $checked = null, $options = []){
		$input = html()->checkbox($name, $checked, $value);
		self::setInputOptions($input, $options);
		return $input;
	}
	
	public static function radio($name, $value = 1, $checked = null, $options = []){
		$input = html()->radio($name, $checked, $value);
		self::setInputOptions($input, $options);
		return $input;
	}





	public static function adminText($name, $value = null, $attributes = null, $labelName = null, $wrapped = true){
		if(!$value){
			$input = html()->input('text', $name);
			$value = $input->getAttribute('value');
		}
		
		return view('admin.partials.form.components.text', compact('name', 'value', 'attributes', 'labelName', 'wrapped'));

	}
	
	public static function adminEmail($name, $value = null, $attributes = null, $labelName = null, $wrapped = true){
		if(!$value) {
			$input = html()->input('email', $name);
			$value = $input->getAttribute('value');
		}
		return view('admin.partials.form.components.email', compact('name', 'value', 'attributes', 'labelName', 'wrapped'));
	}
	
	public static function adminSelect($name, $list = null, $selected = null, $selectAttributes = null, $labelName = null, $optionsAttributes = null, $optgroupsAttributes = null, $ajax = false, $wrapped = true){
		return view('admin.partials.form.components.select', compact('name', 'list', 'selected', 'selectAttributes', 'labelName', 'optionsAttributes', 'optgroupsAttributes', 'ajax', 'wrapped'));
	}
	
	public static function adminSelectMultiple($name, $list = null, $selected = null, $selectAttributes = null, $labelName = null, $optionsAttributes = null, $optgroupsAttributes = null, $ajax = false, $wrapped = true){
		if($selected && $selected instanceof Collection && $selected->isNotEmpty()){
			$selected = array_values($selected->pluck('id')->toArray());
		}
		return view('admin.partials.form.components.select-multiple', compact('name', 'list', 'selected', 'selectAttributes', 'labelName', 'optionsAttributes', 'optgroupsAttributes', 'ajax', 'wrapped'));
	}
	
	public static function adminPassword($name, $value = null, $attributes = null, $labelName = null, $wrapped = true){
		if(!$value) {
			$input = html()->input('text', $name, $value);
			$value = $input->getAttribute('value');
		}
		return view('admin.partials.form.components.password', compact('name', 'value', 'attributes', 'labelName', 'wrapped'));
	}
	
	
	public static function adminSlug($name, $value = null, $from = null, $locked = null, $attributes = null, $labelName = null, $wrapped = true){
		if(!$value) {
			$input = html()->input('text', $name);
			$value = $input->getAttribute('value');
		}
		return view('admin.partials.form.components.slug', compact('name', 'value', 'from', 'locked', 'attributes', 'labelName', 'wrapped'));
	}
	
	public static function adminNumber($name, $value = null, $attributes = null, $labelName = null, $wrapped = true){
		if(!$value) {
			$input = html()->input('text', $name);
			$value = $input->getAttribute('value');
		}
		
		return view('admin.partials.form.components.number', compact('name', 'value', 'attributes', 'labelName', 'wrapped'));
	}
	

	public static function adminDate($name, $value = null, $attributes = null, $labelName = null, $wrapped = true){
		if(!$value) {
			$input = html()->input('date', $name);
			$value = $input->getAttribute('value');
		}
		if($value) $value = Carbon::parse($value);
		
		return view('admin.partials.form.components.date', compact('name', 'value', 'attributes', 'labelName', 'wrapped'));
	}
	
	public static function carbonDate($name, $value = null, $options = []){
		if (!is_null($value)) {
			$value = ($value instanceof Carbon) ? $value->format($options['data-date-time-carbon-format']) : $value;
		}
		
		return self::text($name, $value, $options);
	}


	public static function adminWysiwyg($name, $value = null, $options = null, $labelName = null, $wrapped = true, $extended = null){
		if(!$value) {
			$input = html()->input('text', $name);
			$value = $input->getAttribute('value');
		}
		return view('admin.partials.form.components.wysiwyg', compact('name', 'value', 'options', 'labelName', 'wrapped', 'extended'));
	}
	
	public static function adminImages($name, $value = null, $multiple = null, $type = null, $customAttributes = null, $labelName = null, $wrapped = true){
		return view('admin.partials.form.components.images', compact('name', 'value', 'multiple', 'type', 'customAttributes', 'labelName', 'wrapped'));
	}
	
	public static function adminImagesMini($name, $value = null, $multiple = null, $type = null, $customAttributes = null, $labelName = null, $wrapped = true){
		return view('admin.partials.form.components.images-mini', compact('name', 'value', 'multiple', 'type', 'customAttributes', 'labelName', 'wrapped'));
	}
	
//	public static function adminFiles($name, $value = null, $multiple = null, $labelName = null, $wrapped = true){
//		return view('admin.partials.form.components.files', compact('name', 'value', 'multiple',  'labelName', 'wrapped'));
//	}
	
	public static function adminTextarea($name, $value = null, $options = null, $labelName = null, $wrapped = true){
		if(!$value) {
			$input = html()->input('textarea', $name);
			$value = $input->getAttribute('value');
		}
		
		return view('admin.partials.form.components.textarea', compact('name', 'value', 'options', 'labelName', 'wrapped'));
	}
	
	public static function adminBoolean($name, $value = null, $options = null, $labelName = null, $wrapped = true){
		if(!$value) {
			$input = html()->input('textarea', $name);
			$value = $input->getAttribute('value');
		}
		return view('admin.partials.form.components.boolean', compact('name', 'value', 'options', 'labelName', 'wrapped'));
	}


	public static function adminRadios($name, $list, $value = null, $options = null, $labelName = null, $wrapped = true){
		if(!$value) {
			$input = html()->input('textarea', $name);
			$value = $input->getAttribute('value');
		}
		return view('admin.partials.form.components.radios', compact('name', 'list', 'value', 'options', 'labelName', 'wrapped'));
	}
	

	public static function adminImagesDescripted($name, $value = null, $multiple = null, $type = null, $customAttributes = null, $labelName = null, $wrapped = true){
		return view('admin.partials.form.components.images-descripted', compact('name', 'value', 'multiple', 'type', 'customAttributes', 'labelName', 'wrapped'));
	}
}

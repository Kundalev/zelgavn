<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;

class MapPoint extends Model
{
	use HasFactory;
	
	protected function casts(): array
	{
		return [
			'coordinates' => 'object',
			'coordinates_real' => 'object',
		];
	}
	
	public function getTypeAttribute(){
		$type = $this->objectable_type;
		if(!$type) return false;
		$exp = explode('\\', $type);
		if(!$exp) return false;
		return $exp[count($exp)-1];
	}
	
	public function getPointData($context = null){
		if(!$this->type) return false;
		$object = $this->objectable;
		
		$html = '';
		$balloonViewName = 'index2024.map-points.balloons.'.Str::snake($this->type);
		if (View::exists($balloonViewName)) {
				$html = view($balloonViewName, compact('object', 'context'))->render();
			$html = str_replace( '"', "'", $html);
		}
		
		$data = [
			'html' => $html,
			'coordinates' => [$this->coordinates->lat, $this->coordinates->lng],
		];
		
		return $data;
	}
	
	public function objectable()
	{
		return $this->morphTo();
	}
}

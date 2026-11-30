<?php
namespace App\Rules;
use App\Services\PromoSelectionService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SelectablePromoObject implements ValidationRule
{
    public function validate(string $attribute,mixed $value,Closure $fail): void
    {
        if(!is_string($value)||!(new PromoSelectionService())->isSelectable($value)){
            $fail('Выберите существующую доступную квартиру или дом.');
        }
    }
}

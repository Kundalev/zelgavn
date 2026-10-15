<?php

namespace App\FieldTypes;

class JsonType extends AbstractType
{
    public function getValue()
    {
        $value = parent::getValue();

        return is_null(json_decode($value, true)) ? collect([]) : collect(json_decode($value, true));
    }

    public function setValue($value)
    {
        return parent::setValue(json_encode($value));
    }
}

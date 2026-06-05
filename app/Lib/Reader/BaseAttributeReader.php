<?php

namespace App\Lib\Reader;

use App\Models\CField;
use App\Models\CFieldProduct;
use App\Models\GCfield;

class BaseAttributeReader extends Reader
{
    protected $product;

    public function __construct($product)
    {
        parent::__construct($product->source_link);
        $this->product = $product;
    }

    protected function update($target)
    {
        $gcfields = GCfield::with(['cfields'])->where('category_id', $this->product->category_id)->get();
        if ($gcfields->count() && $this->json) {
            foreach ($gcfields as $gcfield) {
                foreach ($gcfield->cfields as $cfield) {
                    $value = CField::getValueFromMap($this->json, $target, $cfield->name);
                    if ($value) {
                        $this->product->saveAttribute($gcfield, $cfield, ['value' => $value]);
                    }
                }
            }
        }

        // check other values and remove empty
        CFieldProduct::whereNull('value')
            ->whereNull('shortvalue')
            ->whereNull('string_value')
            ->whereNull('boolean_status')
            ->whereNull('unit_id')
            ->whereNull('unit_value')
            ->whereDoesntHave('cFieldValues')
            ->delete();
    }
}

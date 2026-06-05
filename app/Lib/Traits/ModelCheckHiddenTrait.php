<?php

namespace App\Lib\Traits;

/**
 * Trait ModelCheckHiddenTrait
 * @package App\Lib\Traits
 * November 06, 2023
 */
trait ModelCheckHiddenTrait
{

    /**
     * November 06, 2023
     */
    public function checkHidden(): void
    {
        //$this->makeHidden(['amp_link', 'link', 'modified_at']);
        $this->makeHidden(array_merge($this->hidden, $this->hidden_public ?? []));
    }

}
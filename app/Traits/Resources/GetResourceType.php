<?php

namespace App\Traits\Resources;

trait GetResourceType
{
    public function getResourceType(): string
    {
        return \request('resource_type') ?? 'all';
    }
}

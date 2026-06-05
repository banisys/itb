<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class Menu extends Model
{

    use NodeTrait, UserActionsObserverableTrait;

    protected $table = 'api_menus';
    protected $fillable = ['name', 'link', 'ordering', 'status', 'comment', 'parent_id'];


}

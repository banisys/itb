<?php

namespace App\Models;

use App\Helpers\ModuleHelper;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Widget extends Module
{

    protected $table = 'api_widgets';
    protected $fillable = ['title', 'module_id', 'widgettype_id', 'content', 'css_class', 'show_title',
        'link_title', 'params'];

    /**
     * @return BelongsTo
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * @return BelongsTo
     */
    public function widgettype(): BelongsTo
    {
        return $this->belongsTo(Widgettype::class);
    }

    /**
     * @return HasMany
     */
    public function specialSuggestions(): HasMany
    {
        return $this->hasMany(SpecialSuggestion::class);
    }

    /**
     * @return mixed
     */
    public function getParamsAttribute(): mixed
    {
        return json_decode($this->attributes['params']);
    }

    /**
     * @param $val
     */
    public function setParamsAttribute($val)
    {
        $this->attributes['params'] = json_encode($val);
    }

    /**
     * @return mixed
     */
    public function getRolesAttribute(): mixed
    {
        return $this->module->roles;
    }

    /**
     * @return mixed
     */
    public function getModulepositionIdAttribute(): mixed
    {
        return $this->module->moduleposition_id;
    }

    /**
     * @return mixed
     */
    public function getStatusAttribute(): mixed
    {
        return $this->module->status;
    }

    /**
     * @return mixed
     */
    public function getOrderingAttribute(): mixed
    {
        return $this->module->ordering;
    }

    /**
     * @return mixed
     */
    public function getNoteAttribute(): mixed
    {
        return $this->module->note;
    }

}

<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;

class ReportSetting extends Model
{
    protected $table = 'api_report_settings';
    protected $fillable = ['title', 'description', 'value','unit','status','type','selection','label','where','model'];
    protected $appends = ['value_objects','items','objects'];

    /**
     * @param $query
     * @return void
     */
    public function scopeFilter($query): void
    {
        $q = request('q');
        if ($q) {
            $query->where('title', 'like', "%$q%");
        }
        $unit = request('unit');
        if ($unit) {
            $query->where('unit', $unit);
        }
        $status = request('status');
        if ($status !== null) {
            $query->where('status', $status);
        }
    }

    /**
     * @return mixed
     */
    public function getValueObjectsAttribute(): mixed
    {
        if ($this->model){
            $ids = explode(',',$this->attributes['value']);
            $selection = explode(',',$this->selection);
            return $this->model::select($selection)->whereIn('id', $ids)->get();
        }else{
            return $this->attributes['value'];
        }
    }

    /**
     * @return mixed
     */
    public function getObjectsAttribute(): mixed
    {
        if ($this->model){
            $selection = explode(',',$this->selection);
            if (!$selection){
                $selection = ['*'];
            }
            $query = $this->model::select($selection);
            if ($this->where){
                $whereClosures = explode(',', $this->where);
                foreach ($whereClosures as $whereClosure){
                    $search = explode(':',$whereClosure);
                    if (strpos($search[0], '.') === false){
                        $query->where($search[0],$search[1]);
                    }else{
                        $s = explode('.',$search[0]);
                        $query->whereHas($s[0],function ($query) use ($s,$search){
                           $query->where($s[1],$search[1]);
                        });
                    }

                }
            }
            return $query->get();
        }else{
            return [];
        }
    }

    /**
     * @return array
     */
    public function getItemsAttribute(): array
    {
        if ($this->type == 'a'){
            $result = [];
            foreach (explode(',',$this->value) as $value){
                $obj = explode(':',$value);
                if (isset($obj[1])){
                    $result[] = [$obj[0] => $obj[1]];
                }
            }
            return $result;
        }else{
            return [];
        }
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return string|null
     */
    public function getUpdatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['updated_at']);
    }
}

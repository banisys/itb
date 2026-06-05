<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class SellerPayment extends Model
{
    use LogsActivity;
    // ---- logs options ----
    protected $table = 'api_seller_payments';
    public function tapActivity(Activity $activity, string $eventName): void
    {
        $ignoreFields = ['updated_at', 'created_at'];
        $o = [];

        foreach (array_keys($this->getDirty()) as $field) {
            if (!in_array($field, $ignoreFields)) {
                $o[$field] = ['old' => $this->getOriginal($field), 'new' => $this->$field];
            }
        }
        $activity->properties = $o;
    }

    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = LogOptions::defaults();
        $logOptions->logName = 'seller_payment';
        $logOptions->setDescriptionForEvent(function (string $eventName) {
            return $eventName;
        });
        return $logOptions;
    }

    // ---- logs options ----


    protected $fillable = [
        'user_id', 'invoice_id',
        'seller_bank_id', 'description', 'amount',
        'method', 'batchnum', 'pay_date',
        'status','pay_number','payer_name',
        'reference_number','terminal'
    ];

    /**
     * @return BelongsTo
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }
}

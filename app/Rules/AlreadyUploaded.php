<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Document;
use Illuminate\Http\Request;

/**
 * Class AlreadyUploaded
 * @package App\Rules
 */
class AlreadyUploaded implements Rule
{

    /**
     * AlreadyUploaded constructor.
     */
    public function __construct()
    {
        //
    }

    /**
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $user = auth()->user();
        if ($user->group === 'admin') {
            return true;
        }
        if (request()->has($attribute)) {
            $alreadyUploaded = Document::where('type', $attribute)->where('user_id', $user->id);
            if ($attribute == 'agency') {
                $total = 0;
                $totalAgencies = $alreadyUploaded->take(4)->orderBy('id', 'desc')->get();
                foreach ($totalAgencies as $agency) {
                    if ($agency->status == 'a' || $agency->status == 'p') {
                        $total++;
                    }
                }
                if ($total == 4) {
                    return false;
                }
            } else {
                $request = Request::capture()->all();
                return !$alreadyUploaded->where(function ($q) use ($request) {
                    if (isset($request['branch_id'])) {
                        return $q->where('seller_branch_id', $request['branch_id']);
                    }
                })->
                where('status', 'p')->
                exists();

            }
        }
        return true;
    }

    /**
     * @return array|string
     */
    public function message(): array|string
    {
        return ':attribute از قبل بارگذاری شده است.';
    }

}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Requests\Admin\SbBotLogRequest;
use App\Models\SbBotLog;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class SbBotLogController
 * @package App\Http\Controllers\Admin
 */
class SbBotLogController extends AdminController
{
    public $model = 'App\Models\SbBot';

    /**
     * @param Request $request
     * @return LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator
    {
        $this->authorize('_list', $this->model);

        list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
        $perPage = 20;

        return SbBotLog::with('admin')->orderBy($col, $dir)->paginate($perPage);
    }

    /**
     * @param $id
     * @return mixed
     * @throws AuthorizationException
     */
    public function show($id): mixed
    {
        $this->authorize('_list', $this->model);

        return SbBotLog::findOrFail($id);
    }

    /**
     * @param SbBotLogRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(SbBotLogRequest $request): JsonResponse
    {
        $this->authorize('create-log', $this->model);

        $admin = auth()->user();

        if($request->sb_bot_id) {
            SbBotLog::create([
                'admin_id' => $admin->id,
                'sb_bot_id' => $request->sb_bot_id,
                'text' => $request->text,
            ]);
        }

        return response()->json(['message' => 'با موفقیت ایجاد شد.'], 201);
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update($id, Request $request): JsonResponse
    {
        $this->authorize('create-log', $this->model);

        if((int)($id)) {
            $admin = auth()->user();

            $sbBotLog = SbBotLog::where('id', $id)->first();
            if($sbBotLog) {

                $allowedMinutes = 5;
                $passedMinutes = Carbon::now()->diffInMinutes($sbBotLog->created_at);

                if($passedMinutes > $allowedMinutes) {
                    $message = 'جهت ویرایش، تنها ' . $allowedMinutes . ' دقیقه بعد از ایجاد آن فرصت داشتید. از زمان ویرایش ' . $passedMinutes . ' دقیقه گذشته است.';
                    return response()->json(['message' => $message], 422);
                }

                $sbBotLog->text = $request->text;
                $sbBotLog->save();
            } else {
                return response()->json(['message' => 'لاگ مورد نظر یافت نشد.'], 422);
            }
        } else {
            return response()->json(['message' => 'لاگ مورد نظر یافت نشد.'], 422);
        }

        return response()->json(['message' => 'با موفقیت ویرایش شد.'], 200);
    }
}

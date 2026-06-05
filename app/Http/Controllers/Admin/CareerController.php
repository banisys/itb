<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Lib\Traits\LoginFtpTrait;
use App\Models\Career;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Class CareerController
 * @package App\Http\Controllers\Admin
 */
class CareerController extends AdminController
{

    protected $model = 'App\Models\Career';
    use LoginFtpTrait;
    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        $this->authorize('_list', $this->model);

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $perPage = 20;

        $careers = Career::with('user')
            ->where(function($query) use ($request) {
                if($request->status) {
                    $query->where('status', $request->status);
                }

                if($request->archive) {
                    $query->where('archive', $request->archive);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($perPage);

        if($request->wantsJson()) {
            return $careers;
        }

        return view('admin.careers.index');
    }

    /**
     * @param $id
     * @throws AuthorizationException
     */
    public function show($id): void
    {
        $this->authorize('view', $this->model);

        try {
            $career = Career::with('user')->findOrFail($id);

            $this->loginFtp();
            $localFileName = storage_path('temp-'.date('His'.mt_rand())).'.pdf';
            ftp_get($this->ftpId, $localFileName, $career->resume, FTP_BINARY);
            ftp_close($this->ftpId);

            $fileName = pathinfo($career->resume, PATHINFO_FILENAME);


            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="'.$fileName.'.pdf"');
            $content = file_get_contents($localFileName);
            unlink($localFileName);
            die($content);
        } catch(\Exception $e) {
            Log::error($e->getFile().': '.$e->getLine().': '.$e->getMessage());
            //dd($e->getFile().': '.$e->getLine().': '.$e->getMessage());
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function approve(Request $request): JsonResponse
    {
        $this->authorize('status',$this->model);

        Career::whereIn('id', (array)($request->ids))->update(['status' => 'a']);

        return response()->json(['message' => 'با موفقیت تائید شد.']);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function reject(Request $request): JsonResponse
    {
        $this->authorize('status',$this->model);

        Career::whereIn('id', (array)($request->ids))->update([
            'status' => 'r',
            'comment' => $request->reject_reason,
        ]);

        return response()->json(['message' => 'با موفقیت رد شد.']);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function archive(Request $request): JsonResponse
    {
        $this->authorize('archive',$this->model);

        Career::whereIn('id', (array)($request->ids))->update(['archive' => 1]);

        return response()->json(['message' => 'با موفقیت بایگانی شد.']);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function unarchive(Request $request): JsonResponse
    {
        $this->authorize('archive',$this->model);

        Career::whereIn('id', (array)($request->ids))->update(['archive' => 0]);

        return response()->json(['message' => 'با موفقیت از بایگانی خارج شد.']);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $this->authorize('delete', $this->model);

        $career = Career::find($id);
        if($career) {
            $career->delete();

            $this->loginFtp();
            if(ftp_size($this->ftpId, $career->resume) != -1) {
                ftp_delete($this->ftpId, $career->resume);
            }
            ftp_close($this->ftpId);
        }

        return response()->json(['message' => 'با موفقیت حذف شد.']);
    }

}

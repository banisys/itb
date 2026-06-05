<?php

namespace App\Http\Controllers\Admin;

use App\Models\CacheModule;
use App\Models\CachePage;
use App\Models\CacheSitemap;
use App\Http\Controllers\AdminController;
use App\Models\Page;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\CacheKey;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;


class CacheKeyController extends AdminController
{

    protected $model = 'App\Models\CacheKey';
    protected $route = 'admin.cachekeys';

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $type = $request->input('type', null);
        $page_id = $request->input('page_id', null);
        $per_page = Setting::get('back.perpage', 20);

        $cachekeys = CacheKey::with('page')
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('key', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($type) {
                if ($type !== null) {
                    $query->where('type', $type);
                }
            })
            ->where(function ($query) use ($page_id) {
                if ($page_id !== null) {
                    $query->where('page_id', $page_id);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);

        if ($request->wantsJson()) {
            return $cachekeys;
        }

        $pages = Page::all();

        return view($this->route . '.index', compact('cachekeys'),
            [
                'user' => Auth::user(),
                'pages' => $pages,
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }

    /**
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function deleteFull(): RedirectResponse
    {
        // Check authorization
        $this->authorize('delete', 'App\Models\CacheKey');

        $k = CacheKey::count();
        Cache::flush();


        DB::statement("SET foreign_key_checks=0");
        CacheKey::truncate();
        DB::statement("SET foreign_key_checks=1");


        return redirect()->route('admin.index')
            ->with('success', __(':k Cache items successfully cleard.', ['k' => $k]));
    }

    /**
     * @param Request $request
     * @return RedirectResponse|Redirector
     */
    public function deleteCurrent1(Request $request): Redirector|RedirectResponse
    {
        $url = $request->server->get('HTTP_REFERER');

        if ($url) {
            $route = app('router')->getRoutes()->match($request->create($url));
            $cachekey = URL::signedRoute($route->action['as'], $route->parameters);

            Cache::forget($cachekey);

            return redirect($url);
        }

        return redirect()->route('site.index');
    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     */
    public function deleteCurrent(Request $request): Redirector|RedirectResponse|Application
    {
        session(['cache:clear' => 1]);

        $url = $request->server->get('HTTP_REFERER');

        if ($url) {
            return redirect($url);
        } else {
            return redirect()->route('site.index');
        }
    }

    /**
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function deleteModules(): RedirectResponse
    {
        // Check authorization
        $this->authorize('delete', 'App\Models\CacheModule');


        $cachekeys = CacheKey::where('type', 'module')->get();
        $k = $cachekeys->count();

        foreach ($cachekeys as $i => $cachekey) {
            Cache::forget($cachekey->key);
            $cachekey->delete();
        }

        return redirect()->route('admin.index')
            ->with('success', __(':k Modules cache items successfully cleard.', ['k' => $k]));
    }


    /**
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function deletePages(): RedirectResponse
    {
        // Check authorization
        $this->authorize('delete', 'App\Models\CachePage');


        $cachekeys = CacheKey::where('type', 'page')
            ->get();
        $k = $cachekeys->count();

        foreach ($cachekeys as $i => $cachekey) {
            Cache::forget($cachekey->key);
            $cachekey->delete();
        }

        return redirect()->route('admin.index')
            ->with('success', __(':k Pages cache items successfully cleard.', ['k' => $k]));
    }


    /**
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function deleteSitemaps(): RedirectResponse
    {
        // Check authorization
        $this->authorize('delete', 'App\Models\CacheSitemap');


        $cachekeys = CacheKey::where('type', 'sitemap')
            ->get();
        $k = $cachekeys->count();

        foreach ($cachekeys as $i => $cachekey) {
            Cache::forget($cachekey->key);
            $cachekey->delete();
        }

        return redirect()->route('admin.index')
            ->with('success', __(':k Sitemaps cache items successfully cleard.', ['k' => $k]));
    }

    /**
     * @param $page_id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function deletePage($page_id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', 'App\Models\CachePage');


        $cachekeys = CachePage::where('type', 'page')
            ->where('page_id', $page_id)
            ->get();
        $k = $cachekeys->count();

        foreach ($cachekeys as $i => $cachekey) {
            Cache::forget($cachekey->key);
            $cachekey->delete();
        }

        return response()
            ->json(['success' => __(':k Pages cache items successfully cleard.', ['k' => $k])], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $cachekey = CacheKey::findOrFail($id);

        switch ($cachekey->type) {
            case 'module':
                $cachekey = CacheModule::findOrFail($id);
                break;
            case 'page':
                $cachekey = CachePage::findOrFail($id);
                break;
            case 'sitemap':
                $cachekey = CacheSitemap::findOrFail($id);
                break;
        }

        // Check authorization
        $this->authorize('delete', $cachekey);

        try {
            $cachekey->delete();
            Cache::forget($cachekey->key);
        } catch (Exception $e) {
            return response()->json($e->getMessage(), 500);
        }

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bDestroy(Request $request): JsonResponse
    {
        $ids = $request->input('ids');

        foreach ($ids as $i => $id) {
            $ret = $this->destroy($id);
            if ($ret->status() != 200)
                return response()->json($ret->getData(), 500);
        }


        return response()->json(['success' => count($ids) . ' items successfully deleted!', 'error' => ''], 200);
    }

}

<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\SiteLinkRequest;
//use App\Lib\Traits\IndexQueryTrait;
use App\Models\PythonBot;
use App\Models\PythonBotSiteLink;
use App\Repositories\Admin\PythonProductRepository;
use App\Repositories\Admin\SiteLinkRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Class PythonSiteLinkController
 * @package App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin
 * October 30, 2023
 */
class PythonSiteLinkController extends Controller
{

    //use IndexQueryTrait;

    /**
     * @var SiteLinkRepository
     */
    private SiteLinkRepository $siteLink;

    /**
     * @var PythonProductRepository
     */
    private PythonProductRepository $pythonProduct;


    /**
     * @var string
     */
    private string $model_name = 'App\Models\PythonBotSiteLink';

    public function __construct(SiteLinkRepository $siteLinkRepository, PythonProductRepository $pythonProductRepository)
    {
        $this->siteLink = $siteLinkRepository;
        $this->pythonProduct = $pythonProductRepository;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     * October 30, 2023
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('PythonSiteLinkController: index!');

        // Check authorization
        $this->authorize('_list', PythonBotSiteLink::class);

        // before
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q);

        // filters
        $user_id = $request->input('user_id', null);
        $status = $request->input('status', null);
        $is_product = $request->input('is_product', null);

        // collection
        $site_links = PythonBotSiteLink::with([
            'pythonBot' => function ($query) {
                $query->select('user_id', 'id', 'is_ssr');
            },
            'pythonBot.user' => function ($query) {
                $query->select('name', 'id');
            },
            'pythonBot.user.seller' => function ($query) {
                $query->select('store_name', 'id', 'user_id', 'website');
            }
        ])
            ->searchId($q)
            ->search($q)
            ->filterUser($user_id)
            ->filterIsProduct($is_product)
            ->filterStatus($status)
            ->orderBy($sort_field, $sort_direction)
            ->paginate($per_page);


        // after
        $this->postIndexQuery($site_links);

        // return
        return response()->json(['results' => $site_links], 200);
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(SiteLinkRequest $request): JsonResponse
    {
        $this->authorize('create', $this->model_name);

        $data = $request->only([
            'link', 'status', 'bot_id', 'is_product', 'check', 'redirect', 'check'
        ]);
        $siteLink = $this->siteLink->store($data);
        return response()->json(['id' => $siteLink->id, 'message' => 'site link created successfully'], 200);
    }

    /**
     * Display the specified resource.
     * @throws AuthorizationException
     */
    public function show(string $id): JsonResponse
    {
        $this->authorize('view', $this->model_name);

        $siteLink = (object)[
            'link' => '',
            'is_product' => false,
            'bot_id' => '',
            'redirect' => false,
            'status' => false,
            'check' => false
        ];
        if ($id > 0) {
            $siteLink = $this->siteLink->getById($id);
        }
        if (isset($siteLink->id)) request()->query->add(['id' => $siteLink->bot_id]);

        return response()->json([
            'results' => [
                'site_link' => $siteLink,
                'bots' => isset($siteLink->id) ? $this->getBots(true) : []
            ]
        ], 200);
    }

    public function getBots($initial = false)
    {
        $this->authorize('view', $this->model_name);
        $bots = PythonBot::filter()
            ->with([
                'user' => function ($query) {
                    $query->select('id', 'name');
                },
                'user.seller' => function ($query) {
                    $query->select('id', 'store_name', 'user_id');
                }
            ])
            ->select('user_id', 'id', 'status')
            ->get();

        $result = [];
        foreach ($bots as $bot) {
            $result[] = (object)['label' => $bot->user ? $bot->user->seller->store_name : '', 'value' => $bot->id];
        }
        if ($initial) {
            return $result;
        }
        return response(['bots' => $result], 200);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(Request $request, string $id): JsonResponse
    {

        $this->authorize('update', $this->model_name);
        $data = $request->only([
            'link', 'status', 'bot_id', 'is_product', 'check', 'redirect'
        ]);
        if ($request->ids) {
            $this->siteLink->updateAllByIds($request->ids, $data);
        } else {
            $this->siteLink->update($id, $data);
        }
        return response()->json(['message' => 'site links updated successfully'], 200);
    }


    /**
     * Remove the specified resource from storage.
     * @throws AuthorizationException
     */
    public function destroy(string $id): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->siteLink->destroy($id);
            return response()->json(['message' => 'site link deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'site link not found!'], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->siteLink->destroyAllSelected($request->ids);
            return response()->json(['message' => 'site link deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'site link not found!'], 422);
        }
    }
}

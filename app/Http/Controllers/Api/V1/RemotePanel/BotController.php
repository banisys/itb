<?php

namespace App\Http\Controllers\Api\V1\RemotePanel;

use App\Http\Controllers\Controller;
use App\Interfaces\IList;
use App\Models\SandboxBot;
use App\Models\Setting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Lib\Traits\IndexQueryTrait;

/**
 * hadi
 * April 30, 2024
 * 10:39
 */
class BotController extends Controller implements IList
{

    use IndexQueryTrait;

    private string $model = SandboxBot::class;


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     *
     * hadi
     * April 30, 2024
     * 10:40
     */
    public function index(Request $request): JsonResponse
    {
        // authorization
        $this->authorize('_list', $this->model);

        // pre
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q, $filters);

        // list of bots
        $bots = $this
            ->getQuery()

            // search
            ->when(null !== $q, function ($query) use ($q) {
                $query->search($q);
            })

            // status
            ->when($this->model::hasFilter($filters['status'], 'statuses'), function ($query) use ($filters) {
                $query->filter('status', $filters['status']);
            })

            // active
            ->when($this->model::hasFilter($filters['active'], 'actives'), function ($query) use ($filters) {
                $query->filter('active', $filters['active']);
            })

            // csr
            ->when($this->model::hasFilter($filters['csr'], 'csrs'), function ($query) use ($filters) {
                $query->filter('csr', $filters['csr']);
            })

            ->orderBy($sort_field, $sort_direction)
            ->paginate($per_page);

        // post
        $this->postIndexQuery($bots);

        // response
        return response()->json($bots);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 10:48
     */
    public function filters(Request $request): JsonResponse
    {
        return response()->json([
            'status' => [
                'type' => 'select',
                'options' => $this->model::$statuses
            ],
            'active' => [
                'type' => 'select',
                'options' => $this->model::$actives
            ],
            'csr' => [
                'type' => 'select',
                'options' => $this->model::$csrs
            ],
        ]);
    }

    /**
     * @return Builder
     */
    public function getQuery(): Builder
    {
        return $this->model::select(['id', 'user_id', 'currency', 'period', 'cms', 'status',
            'active', 'comment', 'created_at', 'updated_at'])
            ->with([
                'user' => function ($query) {
                    $query->select(['id']);
                },
                'user.seller' => function ($query) {
                    $query->select(['id', 'user_id', 'store_name', 'store_name_official', 'website']);
                },
            ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 10:50
     */
    public function sorts(Request $request): JsonResponse
    {
        return response()->json([
            'id', 'currency', 'period', 'cms', 'status', 'active', 'created_at'
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        // authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only(
            'csr',
            'currency',
            'period',
            'user_id',
            'status',
            'website',
            'selector',
            'comment',
            'cms',
            'clean_up',
            'active',
            'selector_type',
            'attr',
            'stock_selector',
            'stock_selector_type',
            'stock_attr',
            'fake_bot',
        );

        //Validation
        $this->validation($data);

        //Get current user
        $user = auth('sanctum')->user();

        //Authorize
        if ($user->cant('status', $this->model)) {
            unset($data['status'], $data['active'], $data['csr']);
        }

        if ((integer)$data['period'] < (integer)Setting::get('bot.period', 60)) {
            $data['period'] = (integer)Setting::get('bot.period', 60);
        }

        $this->model::create($data);

        return response()->json(['message' => 'Successfully created!']);
    }


    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function update(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $bot = $this->model::findOrFail($id);

        // Get request data
        $data = $request->only(
            'csr',
            'currency',
            'period',
            'user_id',
            'status',
            'website',
            'selector',
            'comment',
            'cms',
            'clean_up',
            'active',
            'fake_bot',
            'selector_type',
            'attr',
            'stock_selector',
            'stock_selector_type',
            'stock_attr',
        );

        //Authorize
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status'], $data['active'], $data['csr']);
        }

        if (isset($data['period']) && (integer)$data['period'] < (integer)Setting::get('bot.period', 60)) {
            $data['period'] = (integer)Setting::get('bot.period', 60);
        }

        $this->validation($data, true);

        // Update object
        $bot->update($data);

        return response()->json(['message' => 'Successfully saved!']);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $this->authorize('delete', $this->model);

        $bot = $this->model::findOrFail($id);
        try {
            $bot->delete();
            return response()->json(['message' => 'Successfully deleted!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred!'], 500);
        }
    }

    /**
     * @param array $data
     * @param bool $edit
     * @return void
     * @throws ValidationException
     */
    private function validation(array $data, bool $edit = false): void
    {
        $v = [
            'currency' => 'required|in:r,t',
            'period' => 'required',
            'url' => 'nullable|url',
            'bot_url' => 'nullable|url',
            'cms' => 'required',
            'csr' => 'boolean',
            'user_id' => 'required|exists:sandbox_users,id',
            'status' => 'in:p,r,a',
            //'website' => 'url',
            'selector' => 'string|max:191',
            'comment' => 'string|max:1000',
            'clean_up' => 'boolean',
            'active' => 'boolean',
            'selector_type' => 'in:m,s,x,a',
            'attr' => 'string|max:191',
            'stock_selector' => 'string|max:191',
            'stock_selector_type' => 'in:m,s,x,a',
            'stock_attr' => 'string|max:191',
            'fake_bot' => 'boolean',
        ];

        if (true === $edit) {
            unset($v['user_id']);
            $v['currency'] = 'in:r,t';
            $v['period'] = 'nullable';
            $v['cms'] = 'nullable';
            $v['user_id'] = 'exists:sandbox_users,id';
            if (isset($input['status']) && $input['status'] == 'a') {
                $v['selector'] = $v['selector'] . '|required';
            }
        }
        $validator = Validator::make($data, $v);
        $validator->validate();
    }

}
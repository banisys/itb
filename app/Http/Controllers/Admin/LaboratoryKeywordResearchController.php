<?php

namespace App\Http\Controllers\Admin;

use App\Models\GoogleSuggestion;
use App\Http\Controllers\AdminController;
use Curl\Curl;
use Curl\MultiCurl;
use ErrorException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Class LaboratoryKeywordResearchController
 * @package App\Http\Controllers\Admin
 */
class LaboratoryKeywordResearchController extends AdminController
{

    protected $model = 'App\Models\KeywordResearch';
    protected $route = 'admin.laboratory.keyword-research';
    private array $result = [];

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        $this->authorize('view', $this->model);
        $favoriteSuggestions = GoogleSuggestion::all();
        $user = Auth::user();
        return view('admin.laboratory.keyword-research', [
            'user' => $user,
            'favoriteSuggestions' => $favoriteSuggestions
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function createSuggestion(Request $request): JsonResponse
    {
        $this->authorize('create', $this->model);
        $request->validate([
            'word' => 'required|min:3'
        ], [
            'word.required' => 'ارسال کلمه الزامیست',
            'word.min' => 'کلمه مورد نظر بایستی حداقل شامل سه حرف باشد',
        ]);

        if (!GoogleSuggestion::whereWord($request->word)->count()) {
            return response()->json(["suggestion" => GoogleSuggestion::create($request->toArray())], 200);
        } else {
            return response()->json(["errors" => (object)["word" => ["کلمه مورد نظر قبلا به لیست افزوده شده است"]]], 422);
        }
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroySuggestion($id): JsonResponse
    {
        $this->authorize('delete', $this->model);
        GoogleSuggestion::findOrFail($id)->delete();
        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function updateSuggestion(Request $request, $id): JsonResponse
    {
        $this->authorize('update', $this->model);
        GoogleSuggestion::findOrFail($id)->update($request->word);
        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     * @throws ErrorException
     */
    public function getDataFromGoogle(Request $request): JsonResponse
    {
        $this->authorize('search', $this->model);
        $request->validate([
            'gl' => 'required',
            'hl' => 'required',
            'q' => 'required|min:3',
            'output' => 'required'
        ], [
            'gl.required' => 'انتخاب کشور الزامیست',
            'hl.required' => 'انتخاب زبان الزامیست',
            'q.required' => 'ارسال کلمه الزامیست',
            'q.min' => 'کلمه مورد نظر بایستی حداقل شامل سه حرف باشد',
            'output.required' => 'انتخاب مرورگر الزامیست'
        ]);
        $headResult = $this->sendRequest($request->all());
        $response = null;
        if ($headResult){
            $constOpts = [
                "gl" => $request->ql,
                'hl' => $request->hl,
                'output' => $request->output
            ];
            $childrenData = [];
            foreach ($headResult[1] as $res) {
                $s = $constOpts;
                $s['q'] = $res;
                $childrenData[] = $s;
            }

            $response = $this->sendRequest($childrenData, true);
        }

        return response()->json($response, 200);
    }

    /**
     * @param $data
     * @param false $flag
     * @return mixed
     * @throws ErrorException
     */
    protected function sendRequest($data, bool $flag = false): mixed
    {
        $url = "https://suggestqueries.google.com/complete/search";
        // $data['engine'] = "google_autocomplete";
        // $url = "https://google.com/complete/search?";
        if ($flag) {
            $multi_curl = new MultiCurl();
            $multi_curl->setOpts([
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_HEADER => false,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_AUTOREFERER => true,
                CURLOPT_TIMEOUT => 100,
                CURLOPT_MAXREDIRS => 5,
                CURLOPT_ENCODING => '',
                CURLOPT_USERAGENT => 'Googlebot/2.1 (https://www.googlebot.com/bot.html)',
            ]);
            $multi_curl->success(function ($instance) {
                $res = json_decode($instance->response, true);
                $this->result[] = ['head' => $res[0], 'children' => $res[1]];
            });
            $multi_curl->error(function ($instance){
                print_r($instance->response);
            });
            $multi_curl->complete(function ($instance){
                $res = json_decode($instance->response, true);
                $this->result[] = ['head' => $res[0], 'children' => $res[1]];
            });
            foreach ($data as $d) {
                $multi_curl->addGet($url, $d);
            }
            $multi_curl->start();
            return $this->result;
        } else {
            $curl = new Curl();

            $curlOptions = [
                CURLOPT_SSL_VERIFYPEER => 0,
                CURLOPT_USERAGENT => "Googlebot/2.1 (https://www.googlebot.com/bot.html)",
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_HEADER => 0,
                CURLOPT_FOLLOWLOCATION => 1,
            ];

            $curl->setOpts($curlOptions);

            $curl->get($url, $data);
            $result = $curl->response;

            return json_decode($result, true);
        }
    }

}

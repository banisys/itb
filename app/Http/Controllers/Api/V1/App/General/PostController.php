<?php

namespace App\Http\Controllers\Api\V1\App\General;

use App\Http\Controllers\SiteController;
use App\Lib\Traits\IndexQueryTrait;
use App\Models\WPost;
use Carbon\Carbon;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

/**
 * hadi
 * May 13, 2024
 * 14:13
 */
class PostController extends SiteController
{

    use IndexQueryTrait;

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * May 13, 2024
     * 14:39
     */
    public function posts(Request $request): JsonResponse
    {
        // pre
        $sort_field = 'post_date';
        $sort_direction = 'desc';
        $per_page = 24;
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q, $filters);

        // list
        $posts = $this
            ->getQuery()
            ->orderBy($sort_field, $sort_direction)
            ->paginate($per_page);

        // prepare
        $data = [];
        foreach ($posts as $post) {
            $data[] = [
                'id' => $post->ID,
                'title' => $post->post_title,
                'date' => Jalalian::fromDateTime(Carbon::create($post->post_date))->format('%d %B %Y'),
                'image' => $post->featureImages->count() ? $post->featureImages[0]->guid: null,
                'author' =>  $post->author?->display_name,
                'category_id' => $post->categories->count() ? $post->categories[0]->term_id : null,
                'category_name' => $post->categories->count() ? $post->categories[0]->name : null,
            ];
        }

        // return
        return response()->json([
            'data' => $data,
            'details' => [
                'total' => $posts->total(),
                'lastPage' => $posts->lastPage(),
                'currentPage' => $posts->currentPage()
            ],
        ]);
    }

    /**
     * @return Builder
     *
     * hadi
     * May 13, 2024
     * 14:24
     */
    public function getQuery(): Builder
    {
        return WPost::with(['author', 'categories', 'featureImages'])
            ->where('post_status', 'publish')
            ->where('post_type', 'post');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * May 13, 2024
     * 14:38
     */
    public function sorts(Request $request): JsonResponse
    {
        return response()->json(['post_date']);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * May 13, 2024
     * 14:38
     */
    public function filters(Request $request): JsonResponse
    {
        return response()->json();
    }

    /**
     * @param Request $request
     * @return Application|Response|\Illuminate\Contracts\Foundation\Application|ResponseFactory
     * @deprecated
     *
     * hadi
     * May 13, 2024
     * 14:38
     */
    public function posts_old(Request $request): Application|Response|\Illuminate\Contracts\Foundation\Application|ResponseFactory
    {
        $per_page = $request->input('per_page', 24);
        $paginated_posts = DB::table('posts')->
        select(
            'post_author',
            'post_date',
            'post_status',
            'post_type',
            'post_title',
            'term_taxonomy.term_id',
            'ID'
        )->
        where('post_status', 'publish')->
        where('post_type', 'post')->
        leftJoin('term_relationships', function ($join) {
            $join->on('posts.ID', '=', 'term_relationships.object_id');
        })->
        leftJoin('term_taxonomy', function ($join) {
            $join->on('term_relationships.term_taxonomy_id', '=', 'term_taxonomy.term_taxonomy_id');
        })->
        leftJoin('terms', function ($join) {
            $join->on('terms.term_id', '=', 'term_taxonomy.term_id');
        })->
        where(function ($query) use ($request) {
            if ($request->q) {
                $query->where('post_title', 'like', '%' . $request->q . '%');
            }
            if ($request->category_id) {
                $query->where('term_taxonomy.term_id', $request->category_id);
            }
            if ($request->category_slug) {
                $query->where('terms.slug', urlencode($request->category_slug));
            }
        })->
        groupBy('posts.ID')->
        orderBy('post_date', 'desc')->
        paginate($per_page);
        $posts = collect(json_decode(json_encode($paginated_posts->items()), true))->map(function ($post) {
            $meta_values = DB::table('postmeta')->
            where('post_id', $post['ID'])->
            where('meta_key', '_thumbnail_id')->
            leftJoin('posts', function ($join) {
                $join->on('posts.ID', '=', 'postmeta.meta_value')->
                where('post_type', 'attachment');
            })->
            first();
            $user = DB::table('users')->where('ID', $post['post_author'])->first();
            $category = DB::table('terms')->where('term_id', $post['term_id'])->select()->first();
            $jDate = Jalalian::fromDateTime(Carbon::create($post['post_date']))->format('%d %B %Y');
            return [
                'id' => $post['ID'],
                'title' => $post['post_title'],
                'date' => $jDate,
                'image' => $meta_values->guid,
                'author' => $user->display_name,
                'category_id' => $post['term_id'],
                'category_name' => $category ? $category->name : null,
            ];
        });
        return response([
            'data' => $posts,
            'details' => [
                'total' => $paginated_posts->total(),
                'lastPage' => $paginated_posts->lastPage(),
                'currentPage' => $paginated_posts->currentPage()],
        ]);
    }


    /**
     * @param $characteristic
     * @return \Illuminate\Contracts\Foundation\Application|Factory|View|Application
     *
     * hadi
     * May 13, 2024
     * 15:30
     */
    public function description($characteristic): Factory|View|Application|\Illuminate\Contracts\Foundation\Application
    {
        $cache_key = 'post-description' . $characteristic;

        $data = Cache::remember($cache_key, 86400, function () use ($characteristic) {
            $post = WPost::select(['ID', 'post_title', 'post_content'])
                ->with([
                    'featureImages' => function ($query) {
                        $query->select(['ID', 'guid']);
                    }
                ])
                ->where(function ($q) use ($characteristic) {
                    if (is_numeric($characteristic)) {
                        $q->where('ID', $characteristic);
                    } else {
                        $q->where('post_name', urlencode($characteristic));
                    }
                })
                ->where('post_status', 'publish')
                ->where('post_type', 'post')
                ->first();
            if (!$post) {
                abort(404);
            }
            $post->post_content = preg_replace("/<a.*?>(.*)?<\/a>/im", "$1", $post->post_content);

            return ['post' => $post];
        });

        return view('iframes.postDescription', $data);
    }

}
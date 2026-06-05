<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\WPost;
use App\Models\WTag;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Morilog\Jalali\CalendarUtils;

class JSONController extends SiteController
{

    /**
     * @param string $tag_name
     * @param string $category_name
     * @return array
     */
    public static function getArticles(string $tag_name, string $category_name = ''): array
    {
        $cnt = 6;
        //$date = Carbon::now();
        //$date->subMonths(6);

        $tags = [trim($tag_name), trim($category_name), ''];

        $getWTag = function (string $tag) {
            return WTag::where('name', 'like', '%' . $tag . '%')->first();
        };

        $getArticles = function ($wTag, $exclude = []) {
            return $wTag
                ->posts()
                ->with([
                    'author' => function ($query) {
                        $query->select(['ID', 'display_name']);
                    },
                    'categories' => function ($query) {
                        $query->select(['terms.term_id', 'terms.name']);
                    }
                ])
                ->select(['ID', 'post_title', 'post_date', 'post_author'])
                ->where('post_type', 'post')
                ->where('post_status', 'publish')
                //->where('post_date', '>=', $date->format('Y-m-d H:i:s'))
                ->whereNotIn('ID', $exclude)
                ->orderBy('ID', 'desc');
        };

        $articles = new Collection();
        foreach ($tags as $tag) {
            $remain = $cnt - $articles->count();
            $exclude = array_map(function ($p) {
                return $p['ID'];
            }, $articles->toArray());

            if ($remain > 0 && $wTag = $getWTag($tag)) {
                $temp = $getArticles($wTag, $exclude)->take($remain)->get();
                $articles = $articles->merge($temp);
            }
        }

        $result = [];
        foreach ($articles as $article) {
            $category = $article->categories[0];
            $result[] = [
                'id' => $article->ID,
                'caption' => $article->post_title,
                'alt' => $article->post_title,
                'title' => $article->post_title,
                'url' => str_replace('88x46', '88x46', $article->image),
                'link' => $article->link,
                'date' => $article->post_date,
                'author' => $article->author->display_name,
                'category_id' => $category->term_id,
                'category_name' => $category->name,
            ];
        }

        return $result;
    }

    /**
     * @return array
     */
    public static function getNewArticles(): array
    {
        $articles = WPost::with([
                'author' => function ($query) {
                    $query->select(['ID', 'display_name']);
                },
                'categories' => function ($query) {
                    $query->select(['terms.term_id', 'terms.name']);
                }
            ])
            ->where('post_type', 'post')
            ->where('post_status', 'publish')
            ->orderBy('ID', 'desc')
            ->take(10)
            ->get();

        $result = [];
        foreach ($articles as $i => $article) {
            /*
            $result[$i] = new \stdClass();
            $result[$i]->id = $article->ID;
            $result[$i]->caption = $article->post_title;
            $result[$i]->alt = $article->post_title;
            $result[$i]->title = $article->post_title;
            $result[$i]->url = str_replace('88x46', '88x46', $article->image);
            $result[$i]->link = $article->link;*/

            $category = $article->categories[0];
            $result[] = [
                'id' => $article->ID,
                'caption' => $article->post_title,
                'alt' => $article->post_title,
                'title' => $article->post_title,
                'url' => str_replace('88x46', '88x46', $article->image),
                'link' => $article->link,
                'date' => $article->post_date,
                'author' => $article->author->display_name,
                'category_id' => $category->term_id,
                'category_name' => $category->name,
            ];
        }

        return $result;
    }

    public function articles1(Request $request)
    {
        // Related articles
        if ($request->wantsJson()) {
            $data = $request->all();


            $cache_key = URL::signedRoute('site.json.articles', [
                'tag_category' => $data['tag_category'],
                'tag_parent_category' => $data['tag_parent_category'],
            ]);


            return Cache::remember($cache_key, 900, function () use ($cache_key, $data) {
                return self::getArticles($data['tag_category'], $data['tag_parent_category']);
            });
        }

        return [];
    }

    /**
     * @param Request $request
     * @return array
     */
    public function articles(Request $request): array
    {
        $data = $request->only(['tag_category', 'tag_parent_category']);


        return self::getArticles($data['tag_category'], $data['tag_parent_category']);
    }


    /**
     * @param Request $request
     * @return mixed
     * January 29, 2024
     */
    public function articlesNew(Request $request): mixed
    {
        $cache_key = URL::signedRoute('site.json.articles.new');

        return Cache::remember($cache_key, 900, function () use ($cache_key) {
            $articles = WPost::with([
                'author' => function ($query) {
                    $query->select(['ID', 'display_name']);
                },
                'categories' => function ($query) {
                    $query->select(['terms.term_id', 'terms.name']);
                }
            ])
                ->where('post_type', 'post')
                ->where('post_status', 'publish')
                ->orderBy('post_date', 'desc')
                ->take(4)
                ->get();

            $result = [];
            foreach ($articles as $i => $article) {
                $category = $article->categories[0];
                $result[] = [
                    'id' => $article->ID,
                    'caption' => $article->post_title,
                    'alt' => $article->post_title,
                    'title' => $article->post_title,
                    'url' => str_replace('88x46', '88x46', $article->image),
                    'url_srcset' => Helper::homeNewsSrcSetGenerator($article->image),
                    'link' => $article->link,
                    'date' => $article->post_date,
                    'date_fa' => CalendarUtils::strftime('Y/m/d', strtotime($article->post_date)),
                    'author' => $article->author->display_name,
                    'category_id' => $category->term_id,
                    'category_name' => $category->name,
                ];
            }

            return $result;
        });
    }

}

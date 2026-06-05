<?php

namespace App\Lib\Traits;

use App\Models\Category;
use App\Models\Product;
use App\Models\PythonBotRejectCause;
use App\Models\PythonBotSelectorType;
use App\Models\PythonBotUserAgent;
use App\Models\Seller;
use App\Models\User;

trait GetOptionsTrait
{

    public function getProducts(bool $initial = false)
    {
        $pageCount = request('page_count');
        $products = Product::filter()
            ->with([
                'user' => function($query){
                    $query->select('id','name');
                },
                'user.seller' => function($query){
                    $query->select('id','store_name','user_id');
                }
            ])
            ->select('user_id','id','status','title','name')
            ->paginate($pageCount ?? 10)->toArray();
        if($initial){
            return $products;
        }
        return response(['results' => $products],200);
    }

    public function getMainCategories()
    {
        return Category::select('id AS value', 'name AS label')->whereNull('parent_id')->orderBy('name', 'asc')->get();
    }
//    public function getCategories()
//    {
//        return Category::select('id AS value', 'name AS label', 'parent_id')
//            ->whereNotNull('parent_id')
//            ->get();
//    }

    public function getRejectCauses()
    {
        return PythonBotRejectCause::select('id AS value', 'title AS label', 'type')
            ->get();
    }
    private function getUserAgents($initial = false)
    {
        $userAgents = PythonBotUserAgent::select(['id AS value','title AS label'])
            ->where('status', 'p')
            ->filter()->get()->toArray();
        if($initial){
            return $userAgents;
        }
        return  response(['user_agents' => $userAgents],200);
    }


    private function getSelectorTypes($initial = false)
    {
        $selectorTypes = PythonBotSelectorType::select(['id AS value','title AS label','fa_title','title'])
            ->where('status', 'p')
            ->filter()->get()->toArray();
        if($initial){
            return $selectorTypes;
        }
        return  response(['selector_types' => $selectorTypes],200);
    }

    public function getSellers($initial = false,$id = null)
    {
        $sellers = Seller::select(['id AS value','store_name AS label','id','user_id'])
            ->where(function ($query) use ($id){
                if($id){
                    $query->whereId($id);
                }
            })
            ->with([
                'user' => function ($query) {
                    $query->select('id','name','role_id');
                }
            ])
            ->filter()->get();
        if($initial){
            return $sellers;
        }
        return response(['sellers' => $sellers],200);
    }
    public function getUsers($initial = false)
    {
        $users = User::filter()->select('name','id')->get();
        $result = [];
        foreach ($users as $user){
            $result[] = (object) ['label' => $user->name ,'value' => $user->id];
        }
        if($initial){
            return $result;
        }
        return response(['users' => $result],200);
    }
}
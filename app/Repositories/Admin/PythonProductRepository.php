<?php

namespace App\Repositories\Admin;

use App\Models\PythonBotProduct;
use App\Repositories\Base\BaseRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class PythonProductRepository extends BaseRepository
{
    public function __construct(PythonBotProduct $model)
    {
        parent::__construct($model);
    }


    public function getPythonProducts($status = null): Collection|array
    {
        return $this->model->with([
            'siteLink' => function ($query) {
                $query->select('id', 'link', 'bot_id');
            },
            'siteLink.pythonBot' => function ($query) {
                $query->select('id', 'user_id');
            },
            'siteLink.pythonBot.user.seller' => function ($query) {
                $query->select('id', 'user_id', 'website', 'store_name');
            },
            'results',
            'results.selector' => function ($query) {
                $query->select('id', 'selector_type_id');
            },
            'results.selector.selectorType' => function ($query) {
                $query->select('fa_title', 'title', 'id');
            },
            'rejectHistories',
            'rejectHistories.user' => function ($query) {
                $query->select('id', 'name');
            },
            'rejectHistories.rejectCause' => function ($query) {
                $query->select('id', 'title', 'type');
            },
            'product' =>  function ($query) {
                $query->select('id', 'title', 'name');
            },
        ])
            ->where(function ($query) use ($status) {
                if ($status) {
                    if ($status === 'pl') {
                        $query->where('status', $status)->whereNotNull('product_id');
                    } else {
                        $query->where('status', $status)->whereNull('product_id');
                    }
                }
            })
            ->where('operator_id', auth()->user()->id)->get();
    }

    public function getPaginate(int $n, array $relations = [])
    {
        return $this->model->filter()->sort()
            ->withCount(['results', 'rejectHistories'])
            ->with([
                'siteLink' => function ($query) {
                    $query->select('link', 'bot_id', 'id');
                },
                'siteLink.pythonBot' => function ($query) {
                    $query->select('user_id', 'id');
                },
                'siteLink.pythonBot.user' => function ($query) {
                    $query->select('id');
                },
                'siteLink.pythonBot.user.seller' => function ($query) {
                    $query->select('store_name', 'user_id', 'id', 'website');
                },
                'product' => function ($query) {
                    $query->select('name', 'title', 'id');
                },
                'results',
                'results.selector' => function ($query) {
                    $query->select('id', 'selector_type_id');
                },
                'results.selector.selectorType' => function ($query) {
                    $query->select('fa_title', 'title', 'id');
                },
                'rejectHistories',
                'rejectHistories.user' => function ($query) {
                    $query->select('id', 'name');
                },
                'rejectHistories.rejectCause' => function ($query) {
                    $query->select('id', 'title', 'type');
                },
            ])->paginate($n);
    }

    public function getAllBySearch()
    {
        return $this->model->filter()->sort()->get();
    }

    public function getNewProduct($limit = 1)
    {
        $products = $this->model->whereNull('operator_id')
            ->where('status', 'a')
            ->whereHas('sbProduct', function ($query) {
                $query->selected()->createOrJoin();
            })
            ->with([
                'siteLink' => function ($query) {
                    $query->select('id', 'link', 'bot_id');
                },
                'siteLink.pythonBot' => function ($query) {
                    $query->select('id', 'user_id');
                },
                'siteLink.pythonBot.user.seller' => function ($query) {
                    $query->select('id', 'user_id', 'website', 'store_name');
                },
                'results',
                'results.selector' => function ($query) {
                    $query->select('id', 'selector_type_id');
                },
                'results.selector.selectorType' => function ($query) {
                    $query->select('fa_title', 'title', 'id');
                },
                'rejectHistories',
                'rejectHistories.user' => function ($query) {
                    $query->select('id', 'name');
                },
                'rejectHistories.rejectCause' => function ($query) {
                    $query->select('id', 'title', 'type');
                },
            ])
            ->take($limit)->get();

        foreach ($products as $product) {
            $product->operator_id = Auth::user()->id;
            $product->save();
        }
        return $products;
    }
}

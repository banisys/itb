<?php

namespace App\Lib\Traits;

use App\Models\Brand;
use App\Models\BreadcrumbItem;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Trait MakeBreadcrumbTrait
 * @package App\Lib\Traits
 */
trait MakeBreadcrumbTrait
{

    private $result;

    /**
     * @param $data
     * @param bool $withHomeItem
     * @param false $amp
     * @return Collection
     */
    public function makeBreadcrumb($data, bool $withHomeItem = false, bool $amp = false): Collection
    {
        if (is_array($data)) {
            return $this->makeBreadcrumbFromArray($data, $withHomeItem, $amp);
        } elseif ($data instanceof Product) {
            return $this->makeBreadcrumbFromProduct($data, true, $amp);
        } elseif ($data instanceof Category) {
            return $this->makeBreadcrumbFromCategory($data, true, $amp);
        }
    }

    /**
     * @param Category $category
     * @param bool $withHomeItem
     * @param bool $amp
     * @return Collection
     */
    private function makeBreadcrumbFromCategory(Category $category, bool $withHomeItem = false, bool $amp = false): Collection
    {
        $this->result = new Collection();

        // home
        if ($withHomeItem) {
            $temp = $this->getHomeItem();
            $this->result->push($temp);
        }

        $make = function ($obj) use ($amp) {
            $result = new BreadcrumbItem();
            $result->name = $obj->name;
            $result->icon = null;
            $result->title = $obj->name;
            $result->link = $amp ? $obj->ampLink : $obj->link;

            return $result;
        };

        /*
        // category-2
        if ($category->parent && $category->parent->parent) {
            $temp = $make($category->parent->parent);
            $this->result->push($temp);
        }

        // category-1
        if ($category->parent) {
            $temp = $make($category->parent);
            $this->result->push($temp);
        }
        */

        // category
        $temp = $make($category);
        $this->result->push($temp);

        return $this->result;
    }

    /**
     * @param array $array
     * @param false $withHomeItem
     * @param bool $amp
     * @return Collection
     */
    private function makeBreadcrumbFromArray(array $array, bool $withHomeItem = false, bool $amp = false): Collection
    {
        $this->result = new Collection();

        // home
        if ($withHomeItem) {
            $temp = $this->getHomeItem();
            $this->result->push($temp);
        }

        foreach ($array as $i => $item) {
            $temp = new BreadcrumbItem();
            $temp->name = $item['name'] ?? null;
            $temp->icon = $item['icon'] ?? null;
            $temp->title = $item['title'] ?? null;
            $temp->link = $item['link'] ?? null;

            if ($amp) {
                $temp->link = $item['ampLink'] ?? null;
            } else {
                $temp->link = $item['link'] ?? null;
            }

            $this->result->push($temp);
        }

        return $this->result;
    }

    /**
     * @param Product $product
     * @param false $withHomeItem
     * @param bool $amp
     * @return Collection
     */
    private function makeBreadcrumbFromProduct(Product $product, bool $withHomeItem = false, bool $amp = false): Collection
    {
        $this->result = new Collection();

        // home
        if ($withHomeItem) {
            $temp = $this->getHomeItem();
            $this->result->push($temp);
        }

        $make = function ($obj) use ($amp) {
            $result = new BreadcrumbItem();
            $result->name = $obj->name;
            $result->icon = null;
            $result->title = $obj->name;
            $result->link = $amp ? $obj->ampLink : $obj->link;

            return $result;
        };

        // category-3
        if ($product->category && $product->category->parent && $product->category->parent->parent) {
            $temp = $make($product->category->parent->parent);
            $this->result->push($temp);
        }

        // category-2
        if ($product->category) {
            $temp = $make($product->category);
            $this->result->push($temp);
        }

        // category-1
        if ($product->category) {
            $temp = $make($product->category);
            $temp->name = $product->category->name . ' ' . $product->brand->page_title;
            $temp->link = 'sc_' . $product->category->id . '_' . $product->brand->id . '.aspx';
            $this->result->push($temp);
        }

        // product
        $temp = $make($product);
        $this->result->push($temp);

        return $this->result;
    }

    /**
     * @return BreadcrumbItem
     */
    private function getHomeItem(): BreadcrumbItem
    {
        $result = new BreadcrumbItem();
        $result->name = 'آی تی بازار';
        //$result->icon = 'home';
        $result->title = 'آی تی بازار';
        $result->link = route('site.index');

        return $result;
    }


}

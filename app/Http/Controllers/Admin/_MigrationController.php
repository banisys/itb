<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bank;
use App\Models\BannerService;
use App\Models\Brand;
use App\Models\CField;
use App\Models\City;
use App\Models\Comment;
use App\Models\Guaranty;
use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Models\Link;
use App\Models\Message;
use App\Models\Module;
use App\MssqlModels\MssqlCField;
use App\MssqlModels\MssqlComment;
use App\MssqlModels\MssqlGuaranty;
use App\MssqlModels\MssqlMessage;
use App\MssqlModels\MssqlModule;
use App\MssqlModels\MssqlNews;
use App\MssqlModels\MssqlNewsComment;
use App\MssqlModels\MssqlPhotoProduct;
use App\MssqlModels\MssqlPrice;
use App\Models\Price;
use App\Models\Product;
use App\Models\Setting;
use App\Models\State;
use App\Models\User;
use App\Models\Seller;
use App\Models\UserAction;
use App\Models\WPost;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\MssqlModels\MssqlBank;
use App\MssqlModels\MssqlState;
use App\MssqlModels\MssqlCity;
use App\MssqlModels\MssqlBrand;
use App\MssqlModels\MssqlCategory;
use App\MssqlModels\MssqlProduct;
use App\MssqlModels\MssqlPage;
use App\MssqlModels\MssqlLink;
use App\MssqlModels\MssqlUser;
use App\MssqlModels\MssqlSeller;
use App\Models\Page;
use App\Models\File;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use App\Lib\Dom;
use Illuminate\Support\Str;
use Illuminate\View\View;
use DOMDocument;
use Intervention\Image\Exception\NotReadableException;
use Intervention\Image\Facades\Image;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;


/**
 * Class _MigrationController
 * @package App\Http\Controllers\Admin
 */
class _MigrationController extends AdminController
{

    /**
     * @param $original
     */
    public static function makeGuarantyThumbnails($original): void
    {
        $original = storage_path($original);
        $info = pathinfo($original);

        $medium = $info['dirname'] . DIRECTORY_SEPARATOR . $info['filename'] . '-m.' . $info['extension'];
        $small = $info['dirname'] . DIRECTORY_SEPARATOR . $info['filename'] . '-s.' . $info['extension'];
        $tiny = $info['dirname'] . DIRECTORY_SEPARATOR . $info['filename'] . '-t.' . $info['extension'];
        $icon = $info['dirname'] . DIRECTORY_SEPARATOR . $info['filename'] . '-i.' . $info['extension'];

        $medium_exist = file_exists($medium);
        $small_exist = file_exists($small);
        $tiny_exist = file_exists($tiny);
        $icon_exist = file_exists($icon);

        if (!$medium_exist || !$small_exist || !$tiny_exist || !$icon_exist) {
            try {
                $im = Image::make($original);

                if (!$medium_exist) {
                    $im->resize(290, 266);
                    $im->save($medium);
                }

                if (!$small_exist) {
                    $im->resize(164, 150);
                    $im->save($small);
                }

                if (!$tiny_exist) {
                    $im->resize(98, 90);
                    $im->save($tiny);
                }

                if (!$icon_exist) {
                    $im->resize(49, 45);
                    $im->save($icon);
                }
            } catch (NotReadableException $e) {

            }
        }
    }

    /**
     * @param $original
     */
    public static function makeProductThumbnails($original)
    {
        $original = storage_path($original);
        $info = pathinfo($original);

        $medium = $info['dirname'] . DIRECTORY_SEPARATOR . $info['filename'] . '-m.' . $info['extension'];
        $small = $info['dirname'] . DIRECTORY_SEPARATOR . $info['filename'] . '-s.' . $info['extension'];
        $tiny = $info['dirname'] . DIRECTORY_SEPARATOR . $info['filename'] . '-t.' . $info['extension'];
        $icon = $info['dirname'] . DIRECTORY_SEPARATOR . $info['filename'] . '-i.' . $info['extension'];

        //$medium_exist = file_exists($medium);
        //$small_exist = file_exists($small);
        //$tiny_exist = file_exists($tiny);
        //$icon_exist = file_exists($icon);


        try {
            $im = Image::make($original);

            //if (!$medium_exist && $recreate === false) {
            $im->resize(290, 266);
            $im->save($medium);
            //}

            //if (!$small_exist && $recreate === false) {
            $im->resize(164, 150);
            $im->save($small);
            //}

            //if (!$tiny_exist) {
            $im->resize(98, 90);
            $im->save($tiny);
            //}

            //if (!$icon_exist) {
            $im->resize(49, 45);
            $im->save($icon);
            //}
        } catch (NotReadableException $e) {

        }
    }

    protected int $perPage = 200;
    protected array $warnings = [];


    /**
     * @param Request $request
     * @return RedirectResponse|View
     */
    public function index(Request $request): RedirectResponse|View
    {
        if ($request->input('s', null) == '1') {
            return view('admin._migration.index');
        }

        return redirect()->route('admin.index');
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function start(Request $request): JsonResponse
    {

        $model = $request->input('model');
        $page = $request->input('page', 1);

        $method = 'migrate' . $model;

        if (method_exists($this, $method)) {
            $result = $this->$method($page);

            if ($result->hasMorePages())
                return response()->json(['page' => $page + 1, 'warnings' => $this->warnings], 200);
            else
                return response()->json(['warnings' => $this->warnings], 200);
        } else
            return response()->json('Method ' . $model . ' not exists!', 500);
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migratePage($page): mixed
    {
        // 'old' => 'new'
        $pages = MssqlPage::paginate($this->perPage);
        $map = [
            2 => 1,
            16 => 2,
            17 => 3,
            20 => 31,
            21 => 32,
            22 => 36,
            24 => 30,
            30 => 33,
            41 => 34,
            48 => 35,
        ];


        DB::statement("SET foreign_key_checks=0");
        foreach ($pages as $i => $page) {
            if (isset($map[$page->ID])) {
                $lpage = Page::find($map[$page->ID]);
                if ($lpage) {
                    $lpage->update([
                        'page_title' => $page->Title,
                        'meta_description' => $page->Description,
                        'meta_keywords' => $page->Keywords,
                        'description' => $page->Page_Data,
                    ]);
                }
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $pages;
    }

    /**
     * @param array $sourceDirectories
     * @param String $outZipName
     * @param String|null $rootPath
     */
    public static function zipDirectories(array $sourceDirectories, string $outZipName, string $rootPath = null): void
    {


        if ($rootPath === null) {
            $rootPath = '../../';
        }
        $rootPath = realpath($rootPath);


        // Initialize archive object
        $zip = new ZipArchive();
        $zip->open($outZipName, ZipArchive::CREATE | ZipArchive::OVERWRITE);


        foreach ($sourceDirectories as $src => $dst) {
            $src1 = realpath($rootPath . '/' . $src);

            // Create recursive directory iterator
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($src1), RecursiveIteratorIterator::LEAVES_ONLY
            );


            foreach ($files as $name => $file) {
                // Skip directories (they would be added automatically)
                if (!$file->isDir()) {
                    $dst1 = $dst ? $dst : $src;

                    $filePath = $file->getRealPath();
                    $relativePath = substr($filePath, strlen($rootPath) + 1);
                    $relativePath = str_replace('\\', '/', $relativePath);
                    $relativePath = str_replace($src, $dst1, $relativePath);
                    $relativePath = str_replace('/', '\\', $relativePath);
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                }
            }

        }

        // Zip archive will be created only after closing object
        $zip->close();
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateUser($page)
    {
        $src_users = MssqlUser::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_users as $i => $src_user) {
            $temp = User::orWhere('id', $src_user->id)->orWhere('email', $src_user->email)->first();

            $created_at = trim(mb_substr($src_user->insertdate, 0, 19));


            if (!$temp) {
                DB::table('api_users')->insert(
                    [
                        'id' => $src_user->id,
                        'city_id' => $src_user->cityid,
                        'role_id' => 3,
                        'name' => $src_user->fullname,
                        'email' => $src_user->email,
                        'birth_date' => $src_user->birthDay ? mb_substr($src_user->birthDay, 0, 10) : null,
                        'gender' => $src_user->ISMen == 1 ? 'male' : ($src_user->ISMen == 0 ? 'female' : null),
                        'mobile' => $src_user->mobile,
                        'active' => 1,
                        'password' => '',
                        'created_at' => $created_at,
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_users;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateSeller($page)
    {
        $src_sellers = MssqlSeller::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_sellers as $i => $src_seller) {
            $temp = Seller::where('id', $src_seller->id)->first();

            if (!$temp) {
                $user = User::where('email', $src_seller->Email)->first();

                $created_at = trim(mb_substr($src_seller->insertdate, 0, 19));

                if ($created_at == '2015-03-19 00:00:00')
                    $created_at = '2015-03-20 00:00:00';

                if ($created_at == '2017-03-16 00:00:00')
                    $created_at = '2017-03-17 00:00:00';

                //echo $created_at;
                //exit;

                if (!$user) {
                    DB::table('api_users')->insert(
                        [
                            'city_id' => $src_seller->cityID,
                            'role_id' => 2,
                            'name' => $src_seller->title,
                            'email' => $src_seller->Email,
                            'birth_date' => $src_seller->birthDay ? mb_substr($src_seller->birthDay, 0, 10) : null,
                            'gender' => $src_seller->ISMen == 1 ? 'male' : ($src_seller->ISMen == 0 ? 'female' : null),
                            'mobile' => $src_seller->Mobile,
                            'active' => 1,
                            'password' => '',
                            'created_at' => $created_at,
                            'updated_at' => Carbon::now(),
                        ]
                    );

                    $user = User::where('email', $src_seller->Email)->first();
                } else {
                    $user->role_id = 2;
                    $user->save();
                }

                DB::table('api_sellers')->insert(
                    [
                        'id' => $src_seller->id,
                        'user_id' => $user->id,
                        'store_name' => $src_seller->storename,
                        'alias' => $src_seller->aliasSeller,
                        'prices_count' => $src_seller->CountProduct,
                        'manager_name' => $src_seller->manager,
                        'manager_email' => $src_seller->Email_manager,
                        'website' => $src_seller->url,
                        'tel' => $src_seller->tell,
                        'fax' => $src_seller->fax,
                        'address' => $src_seller->address,
                        'activity_description' => $src_seller->_resume,
                        'telegram' => $src_seller->tellegram,
                        'linkedin' => $src_seller->Linkdin,
                        'instagram' => $src_seller->Insta,
                        'status' => $src_seller->approved == 1 ? 'a' : 'p',
                        'created_at' => $created_at,
                        'updated_at' => Carbon::now(),
                    ]
                );

            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_sellers;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateProduct($page)
    {
        $src_products = MssqlProduct::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_products as $i => $src_product) {
            $temp = Product::find($src_product->id);

            if (!$temp) {
                DB::table('api_products')->insert(
                    [
                        'id' => $src_product->id,
                        'name' => $src_product->title,
                        'title' => $src_product->FAtitle,
                        'brand_id' => $src_product->Brand_ID,
                        'category_id' => $src_product->SubCatID,
                        'page_title' => $src_product->page_title,
                        'meta_keywords' => $src_product->Keywords,
                        'meta_description' => $src_product->Description,
                        'description' => $src_product->Technical_Specifications,
                        'clicks' => $src_product->clickcount,
                        'status' => $src_product->isApproved == 1 ? 'p' : 'u',
                        'created_at' => mb_substr($src_product->insertdateProduct, 0, 19),
                        'updated_at' => mb_substr($src_product->last_mod, 0, 19),
                        'pics_page_title' => $src_product->page_title_Pics,
                        'pics_meta_description' => $src_product->des_pics,
                        'pics_meta_keywords' => $src_product->key_pics,
                        'pics_description' => $src_product->text_pics,
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_products;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateCategory($page)
    {
        $src_categories = MssqlCategory::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_categories as $i => $src_category) {
            $temp = Category::find($src_category->id);

            if (!$temp) {
                DB::table('api_categories')->insert(
                    [
                        'id' => $src_category->id,
                        'name' => $src_category->title,
                        'page_title' => $src_category->page_title,
                        'meta_keywords' => $src_category->keywords,
                        'meta_description' => $src_category->Description,
                        'parent_id' => $src_category->parent ? $src_category->parent : null,
                        'ordering' => $src_category->ordershow,
                        'status' => 'p',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        if (!$src_categories->hasMorePages())
            Category::fixTree();

        return $src_categories;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateBrand($page)
    {
        $src_brands = MssqlBrand::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_brands as $i => $src_brand) {
            $temp = Brand::find($src_brand->id);

            if (!$temp) {
                DB::table('api_brands')->insert(
                    [
                        'id' => $src_brand->id,
                        'alias' => mb_strtolower(str_replace(' ', '-', $src_brand->title)),
                        'name' => $src_brand->title,
                        'page_title' => $src_brand->page_title,
                        'meta_keywords' => $src_brand->keywords,
                        'meta_description' => $src_brand->Description,
                        'status' => 'p',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_brands;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateBrandCategory($page)
    {
        //$this->perPage / 5
        $categories = Category::orderBy('id', 'asc')->paginate(1);

        foreach ($categories as $i => $category) {
            $category_ids = array_map(function ($c) {
                return $c['id'];
            }, Category::descendantsAndSelf($category->id)->toArray());

            //print_r($category_ids);
            //exit;

            $brands = DB::table('api_products')
                ->select('brand_id')
                ->whereIn('category_id', $category_ids)
                ->orderBy('brand_id', 'asc')
                ->distinct()
                ->get();

            $brand_ids = array_map(function ($b) {
                return $b->brand_id;
            }, $brands->toArray());


            try {
                $category->brands()->attach($brand_ids);
            } catch (QueryException $e) {
                $errorCode = $e->errorInfo[1];
                if ($errorCode == '1062') {
                    //
                }
            }
        }

        return $categories;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateGuaranty($page)
    {
        $src_guaranties = MssqlGuaranty::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_guaranties as $i => $src_guaranty) {
            $temp = Guaranty::find($src_guaranty->id);

            if (!$temp) {
                DB::table('api_guaranties')->insert(
                    [
                        'id' => $src_guaranty->id,
                        'name' => $src_guaranty->title_Garanty,
                        //'alias' => mb_strtolower(str_replace(' ', '-', $guaranty->title_Garanty)),
                        'company_name' => $src_guaranty->title_Company,
                        'website' => $src_guaranty->Site_address,
                        'tel' => $src_guaranty->tell,
                        'fax' => $src_guaranty->Fax,
                        'address' => $src_guaranty->Post_Address,
                        'email' => $src_guaranty->Email,
                        'score' => $src_guaranty->rate,
                        'description' => $src_guaranty->Description,
                        'page_title' => $src_guaranty->page_title,
                        'meta_keywords' => $src_guaranty->keywords,
                        'meta_description' => $src_guaranty->description2,
                        'status' => 'p',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_guaranties;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateLink($page)
    {
        $src_links = MssqlLink::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_links as $i => $src_link) {
            $temp = Link::find($src_link->id);

            if (!$temp) {
                DB::table('api_links')->insert(
                    [
                        'id' => $src_link->id,
                        'title' => $src_link->title,
                        'url' => str_replace(['https://www.itbazar.com/', 'http://www.itbazar.com/'], '', $src_link->url),
                        'ordering' => $src_link->ordershow,
                        'link_category_id' => 6,
                        'status' => 'p',
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_links;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateBank($page)
    {
        $src_banks = MssqlBank::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_banks as $i => $src_bank) {
            $temp = Bank::find($src_bank->id);

            if (!$temp) {
                DB::table('api_banks')->insert(
                    [
                        'id' => $src_bank->id,
                        'name' => $src_bank->Bankname,
                        'owner' => $src_bank->hesabname,
                        'account_no' => $src_bank->hesabNo,
                        'card_no' => $src_bank->cartNo,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_banks;
    }


    /**
     * @param $page
     * @return mixed
     */
    protected function migrateState($page)
    {
        $src_states = MssqlState::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_states as $i => $src_state) {
            $temp = State::find($src_state->id);

            if (!$temp) {
                DB::table('api_states')->insert(
                    [
                        'id' => $src_state->id,
                        'name' => $src_state->title,
                        'ordering' => $src_state->ordershow,
                        'status' => 'p',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_states;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateCity($page)
    {
        $src_cities = MssqlCity::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_cities as $i => $src_city) {
            $temp = City::find($src_city->id);

            if (!$temp) {
                DB::table('api_cities')->insert(
                    [
                        'id' => $src_city->id,
                        'name' => $src_city->title,
                        'ordering' => $src_city->ordershow,
                        'state_id' => $src_city->state_id,
                        'status' => 'p',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_cities;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateDownloadProductImages($page)
    {
        $perpage = (integer)$this->perPage / 5;
        $src_files = File::where('fileable_type', 'product')
            ->where('fileable_id', '>', 56600)
            ->orderBy('id', 'asc')
            ->paginate($perpage);

        foreach ($src_files as $i => $src_file) {
            $product = $src_file->fileable;

            if ($product) {
                //$src_url = str_replace($product->category_id . '/', 'https://www.itbazar.com/uploadfiles/', $src_file->path);
                //$src_url = str_replace($product->category_id . '/', 'https://itbtest.ir/uploadfiles/old-uploadfiles/uploadfiles/', $src_file->path);

                // Download image
                //if (!Storage::exists('public/' . $src_file->path)) {
                //Storage::put('public/' . $src_file->path, @file_get_contents($src_url));
                //}

                $filename = str_replace($product->category_id . '/', '', $src_file->path);
                if (Storage::exists('public/old-uploadfiles/uploadfiles/' . $filename)) {
                    if (Storage::exists('public/' . $product->category->id . '/' . $filename)) {
                        Storage::delete('public/' . $product->category->id . '/' . $filename);
                    }
                    Storage::move('public/old-uploadfiles/uploadfiles/' . $filename, 'public/' . $product->category->id . '/' . $filename);
                } else {
                    $src_url = str_replace($product->category_id . '/', 'https://www.itbazar.com/uploadfiles/', $src_file->path);
                    if (!Storage::exists('public/' . $src_file->path)) {
                        Storage::put('public/' . $src_file->path, @file_get_contents($src_url));
                    }
                }

                // Make thumbnails
                self::makeProductThumbnails('app/public/' . $src_file->path);
            }
        }

        return $src_files;
    }


    /**
     * @param $page
     * @return mixed
     */
    protected function migrateGuarantyImage($page)
    {
        $src_guaranties = MssqlGuaranty::orderBy('id', 'asc')->paginate($this->perPage);

        foreach ($src_guaranties as $i => $src_guaranty) {
            $image_path = str_replace('~/uploadfiles/', '', $src_guaranty->logo);
            $image_path = str_replace(' ', '%20', $image_path);
            $src_url = 'https://www.itbazar.com/uploadfiles/' . $image_path;

            $temp = File::where('fileable_type', 'guaranty')
                ->where('fileable_id', $src_guaranty->id)
                ->first();

            if (!$temp) {
                DB::table('api_files')->insert(
                    [
                        'fileable_id' => $src_guaranty->id,
                        'fileable_type' => 'guaranty',
                        'path' => 'guaranties/' . $image_path,
                        'title' => $src_guaranty->title_Garanty,
                        'alt' => $src_guaranty->title_Company,
                        'ordering' => 0,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }

            // Download image
            if (!Storage::exists('public/guaranties/' . $image_path)) {
                Storage::put('public/guaranties/' . $image_path, @file_get_contents($src_url));
            }

            // Make thumbnails
            self::makeGuarantyThumbnails('app/public/guaranties/' . $image_path);
        }

        return $src_guaranties;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateProductImage($page)
    {
        $perpage = (integer)$this->perPage / 10;
        $src_products = MssqlProduct::select('id', 'Pic', 'title')
            ->orderBy('id', 'asc')
            ->where('id', '>', 56600)
            ->paginate($this->perPage);


        foreach ($src_products as $i => $src_product) {
            $product = Product::find($src_product->id);

            if ($product) {
                $images = [];
                $image_path = str_replace('~/uploadfiles/', '', $src_product->Pic);
                $image_path = str_replace(' ', '%20', $image_path);

                $images[0]['path'] = $image_path;
                $images[0]['ordershow'] = 0;
                $images[0]['title'] = $src_product->title;
                $images[0]['src_url'] = 'https://www.itbazar.com/uploadfiles/' . $image_path;

                $src_photos = MssqlPhotoProduct::where('ProductID', $src_product->id)
                    ->orderBy('ordershow', 'asc')
                    ->get();

                foreach ($src_photos as $j => $src_photo) {
                    $image_path = str_replace('~/uploadfiles/', '', $src_photo->pic);
                    $image_path = str_replace(' ', '%20', $image_path);
                    $images[$j + 1]['path'] = $image_path;
                    $images[$j + 1]['ordershow'] = $src_photo->ordershow;
                    $images[$j + 1]['title'] = $src_photo->title;
                    $images[$j + 1]['src_url'] = 'https://www.itbazar.com/uploadfiles/' . $image_path;
                }


                foreach ($images as $j => $image) {
                    $temp = File::where('fileable_type', 'product')
                        ->where('fileable_id', $src_product->id)
                        ->where('path', 'like', '%/' . $image['path'])
                        ->first();


                    if ($image['path']) {
                        // Insert into file table
                        if (!$temp) {
                            DB::table('api_files')->insert(
                                [
                                    'fileable_id' => $src_product->id,
                                    'fileable_type' => 'product',
                                    'path' => $product->category->id . '/' . $image['path'],
                                    'title' => $image['title'],
                                    'alt' => $image['title'],
                                    'ordering' => $image['ordershow'],
                                    'created_at' => Carbon::now(),
                                    'updated_at' => Carbon::now(),
                                ]
                            );
                        }

                        // Download image
                        /*if (!Storage::exists('public/' . $product->category->id . '/' . $image['path'])) {
                            Storage::put('public/' . $product->category->id . '/' . $image['path'], @file_get_contents($image['src_url']));
                        }

                        // Make thumbnails
                        self::makeProductThumbnails('app/public/' . $product->category->id . '/' . $image['path']);*/
                    }
                }
            }

        }

        return $src_products;


        DB::statement("SET foreign_key_checks=0");
        foreach ($src_array as $i => $src_object) {
            $product = Product::find($src_object->id);

            $path = str_replace('~/uploadfiles/', '', $src_product->Pic);
            $path = str_replace(' ', '%20', $path);
            $url = 'https://www.itbazar.com/uploadfiles/' . $path;

            if ($product && $path) {
                $file = File::where('path', $path)->first();

                if (!$file) {
                    DB::table('api_files')->insert(
                        [
                            'fileable_id' => $src_product->id,
                            'fileable_type' => 'product',
                            'path' => $product->category->id . '/' . $path,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]
                    );
                }

                if (Storage::exists('public/uploadfiles/' . $path)) {
                    Storage::move('public/uploadfiles/' . $path, 'public/' . $product->category->id . '/' . $path);
                } else {
                    if (!Storage::exists('public/' . $product->category->id . '/' . $path)) {
                        Storage::put('public/' . $product->category->id . '/' . $path, @file_get_contents($url));
                    }
                }

                // Make thumbnails
                self::makeProductThumbnails('app/public/' . $product->category->id . '/' . $path);
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_products;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migratePrice($page)
    {
        $src_prices = MssqlPrice::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_prices as $i => $src_price) {
            $temp = Price::find($src_price->id);


            if (!$temp) {
                $seller = Seller::find($src_price->SellerID);

                if ($seller) {
                    DB::table('api_prices')->insert(
                        [
                            'id' => $src_price->id,
                            'product_id' => $src_price->ProductID,
                            'user_id' => $seller->user_id,
                            'guaranty_id' => $src_price->Garanty_ID > 0 ? $src_price->Garanty_ID : null,
                            'guaranty_duration' => $src_price->time_Garanty,
                            'amount' => $src_price->Price,
                            'description' => $src_price->Description,
                            'url' => $src_price->Link,
                            'bot_url' => $src_price->url_product,
                            'clicks' => $src_price->clickcount,
                            'status' => $src_price->active ? 'p' : 'u',
                            'created_at' => Carbon::now(),
                            'updated_at' => $src_price->Update_date,
                        ]
                    );
                }
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_prices;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateCField($page)
    {
        $src_cfields = MssqlCField::orderBy('id', 'asc')->paginate($this->perPage);

        DB::statement("SET foreign_key_checks=0");
        foreach ($src_cfields as $i => $src_cfield) {
            $temp = CField::orWhere('id', $src_cfield->id)
                ->orWhere(function ($query) use ($src_cfield) {
                    $query
                        ->where('label', $src_cfield->title)
                        ->where('unit', $src_cfield->unit);
                })->first();

            if (!$temp) {
                DB::table('api_cfields')->insert(
                    [
                        'id' => $src_cfield->id,
                        'label' => $src_cfield->title,
                        'name' => '',
                        'type' => 'text',
                        'unit' => $src_cfield->unit,
                        'values' => '[]',
                        'status' => 'p',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_cfields;
    }

    /**
     * @param $page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    protected function migrateCFieldUpgrade($page)
    {
        $src_cfields = DB::connection('sql_server')
            ->table('Product_Field_Value')
            ->where('id', '>', 502957)
            ->orderBy('id', 'asc')
            ->paginate(1000);


        DB::statement("SET foreign_key_checks=0");
        foreach ($src_cfields as $i => $src_cfield) {
            $temp = DB::connection('sqlsrv')
                ->table('product_field_value')
                ->where('id', $src_cfield->id)
                ->first();

            if (!$temp) {
                DB::connection('sqlsrv')
                    ->table('product_field_value')->insert(
                        [
                            'id' => $src_cfield->id,
                            'CFID' => $src_cfield->CFID,
                            'value_field' => $src_cfield->value_field,
                            'ProductID' => $src_cfield->ProductID,
                        ]
                    );
            } else {
                DB::connection('sqlsrv')
                    ->table('product_field_value')
                    ->where('id', $src_cfield->id)
                    ->update(
                        [
                            'value_field' => $src_cfield->value_field,
                        ]
                    );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_cfields;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateCategoryCField($page)
    {
        $cfields = CField::orderBy('id', 'asc')->paginate($this->perPage);

        foreach ($cfields as $i => $cfield) {
            $src_cfields = MssqlCField::select('id', 'Catid', 'ordershow')
                ->orWhere('id', $cfield->id)
                ->orWhere(function ($query) use ($cfield) {
                    $query
                        ->where('title', $cfield->label)
                        ->where('unit', $cfield->unit);
                })->get();

            foreach ($src_cfields as $j => $src_cfield) {

                //echo $cfield->id . ' : ' . $src_cfield->id . ' - ' . $src_cfield->Catid . ' - ' . $src_cfield->ordershow . "\n";

                $category = Category::find($src_cfield->Catid);
                if ($category) {
                    try {
                        $cfield->categories()->attach($src_cfield->Catid, ['ordering' => $src_cfield->ordershow]);
                    } catch (QueryException $e) {
                        $errorCode = $e->errorInfo[1];
                        if ($errorCode == '1062') {
                            //
                        }
                    }
                }
            }

            //echo "\n";
        }

        return $cfields;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateCFieldProduct1($page)
    {
        $src_products = Product::orderBy('id', 'asc')->paginate(200);

        foreach ($src_products as $i => $src_product) {
            $cfields = $src_product->category->cfields;


            foreach ($cfields as $j => $cfield) {
                $temp = DB::table('api_cfield_product')
                    ->where('cfield_id', $cfield->id)
                    ->where('product_id', $src_product->id)
                    ->first();

                $cf_ids = array_map(function ($cf) {
                    return $cf->id;
                }, DB::connection('sqlsrv')
                    ->table('cat_fields')
                    ->where('title', $cfield->label)
                    ->get()
                    ->toArray());

                $value = DB::connection('sqlsrv')
                    ->table('product_field_value')
                    ->where('ProductId', $src_product->id)
                    ->whereIn('CFID', $cf_ids)
                    ->first();


                // Find record in cfield_product with cfield_id, product_id
                if ($temp) {
                    // If record found update it!
                    DB::table('api_cfield_product')
                        ->where('cfield_id', $temp->cfield_id)
                        ->where('product_id', $temp->product_id)
                        ->update([
                            'value' => $value ? $value->value_field : ''
                        ]);
                } else {
                    // else if record not found create it!
                    $now = Carbon::now();

                    DB::table('api_cfield_product')
                        ->insert([
                            'cfield_id' => $cfield->id,
                            'product_id' => $src_product->id,
                            'value' => $value ? $value->value_field : '',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                }
            }
        }

        return $src_products;
    }

    /**
     * Update from backup to curent
     *
     * @param $page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    protected function migrateCFieldProduct($page)
    {
        $src_records = DB::table('api_cfield_product_97-09-12')
            ->orderBy('product_id', 'asc')
            ->where('product_id', '>', 56696)
            //->where('product_id', 57325)
            ->paginate(200);

        foreach ($src_records as $i => $src_record) {
            DB::table('api_cfield_product')
                ->where('cfield_id', $src_record->cfield_id)
                ->where('product_id', $src_record->product_id)
                ->update(['value' => $src_record->value]);
        }

        return $src_records;
    }

    /**
     * @param $page
     * @return mixed
     */
    protected function migrateComment($page)
    {
        $src_comments = MssqlComment::orderBy('ID', 'asc')->paginate($this->perPage);

        /* TEST *
        print_r($src_comments);exit;
        /* TEST */
        DB::statement("SET foreign_key_checks=0");
        foreach ($src_comments as $i => $src_comment) {
            $temp = Comment::find($src_comment->ID);

            if (!$temp) {
                DB::table('api_comments')->insert(
                    [
                        'id' => $src_comment->ID,
                        'user_id' => $src_comment->UserID > 0 ? $src_comment->UserID : null,
                        'parent_id' => $src_comment->commentid ? $src_comment->commentid : null,
                        'commentable_id' => $src_comment->Product_ID,
                        'commentable_type' => 'product',
                        'score' => $src_comment->rate,
                        'name' => $src_comment->fullname,
                        'email' => $src_comment->email,
                        'website' => $src_comment->website,
                        'ip' => $src_comment->ip ? $src_comment->ip : null,
                        'text' => $src_comment->Comment,
                        'status' => $src_comment->Approve ? 'p' : 'u',
                        'created_at' => mb_substr($src_comment->Insert_Date, 0, 19),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_comments;
    }

    protected function migrateMessage($page)
    {
        $src_messages = MssqlMessage::orderBy('id', 'asc')->paginate($this->perPage);

        /* TEST *
        print_r($src_comments);exit;
        /* TEST */
        DB::statement("SET foreign_key_checks=0");
        foreach ($src_messages as $i => $src_message) {
            $temp = Message::find($src_message->id);

            if (!$temp) {
                $user_receiver_id = $src_message->sellerid;
                if ($user_receiver_id) {
                    $seller = Seller::find($user_receiver_id);
                    if ($seller && $seller->user) {
                        $user_receiver_id = $seller->user->id;
                    }
                } else {
                    $user_receiver_id = 1;
                }

                DB::table('api_messages')->insert(
                    [
                        'id' => $src_message->id,
                        'parent_id' => $src_message->contactid ? $src_message->contactid : null,
                        'user_sender_id' => null,
                        'user_receiver_id' => $user_receiver_id,
                        'name' => $src_message->fullname,
                        'email' => $src_message->Email,
                        'website' => $src_message->website,
                        'mobile' => $src_message->mobile,
                        'address' => $src_message->address,
                        'tel' => $src_message->phone,
                        'subject' => '',
                        'text' => $src_message->Comment,
                        'ip' => '',
                        'sender_status' => 'r',
                        'receiver_status' => $src_message->isreaded ? 'r' : 'u',
                        'created_at' => mb_substr($src_message->insertdate, 0, 19),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        }
        DB::statement("SET foreign_key_checks=1");

        return $src_messages;
    }

    protected function migrateWTags($page)
    {
        $src_categories = Category::whereNotNull('parent_id')->orderBy('id', 'asc')->paginate($this->perPage);

        foreach ($src_categories as $i => $src_category) {
            $temp = DB::table('terms')
                ->leftJoin('term_taxonomy', 'term_taxonomy.term_id', '=', 'terms.term_id')
                ->where('terms.name', $src_category->name)
                ->where('term_taxonomy.taxonomy', 'post_tag')
                ->first();

            if (!$temp) {
                wp_insert_term($src_category->name, 'post_tag');
            }
        }

        return $src_categories;
    }

    public function test()
    {
        $this->migrateWPosts('');
    }

    protected function migrateWPosts($page)
    {
        // $this->perPage
        $src_news = MssqlNews::where('ID', '>', 0)->orderBy('ID', 'asc')->paginate(20);
        //$src_news = MssqlNews::where('ID', 11)->paginate(1);

        //echo $src_news[0]->ID;
        //exit;

        foreach ($src_news as $i => $src_new) {
            $temp = DB::table('posts')
                ->where('post_title', $src_new->Title)
                ->where('post_status', 'publish')
                ->where('post_type', 'post')
                ->first();


            if (!$temp) {
                $post_content = $src_new->Text_Data;

                if (mb_strripos($post_content, '<o:OfficeDocumentSettings>') === false &&
                    mb_strripos($post_content, '<w:WordDocument>') === false) {

                    $dom = new Dom;
                    try {
                        $result = $dom->loadHTML(mb_convert_encoding($post_content, 'HTML-ENTITIES', 'UTF-8'));
                    } catch (\Exception $e) {
                        echo $src_new->ID;
                        exit;
                    }


                    // Correct links
                    $links = $dom->getElementsByTagName('a');
                    foreach ($links as $link) {
                        $href = strtolower($link->getAttribute('href'));
                        $href = str_replace('https://www.itbazar.com', 'https://itbtest.ir', $href);
                        $href = str_replace('http://www.itbazar.com', 'https://itbtest.ir', $href);
                        $href = str_replace('https://itbazar.com', 'https://itbtest.ir', $href);
                        $href = str_replace('http://itbazar.com', 'https://itbtest.ir', $href);

                        if (mb_strripos($href, '/') === 0) {
                            $href = 'https://itbtest.ir' . $href;
                        }

                        $link->setAttribute('href', $href);
                    }

                    // Correct images
                    $images = $dom->getElementsByTagName('img');
                    foreach ($images as $image) {
                        $src = $image->getAttribute('src');

                        $info = pathinfo($src);
                        $src_url = (mb_strripos($src, 'htpp://') === false) ? 'https://www.itbazar.com/' . $src : $src;
                        Storage::put('public/blog/' . strtolower($info['basename']), @file_get_contents($src_url));

                        $src = strtolower($src);
                        $src = str_replace('https://www.itbazar.com', 'https://itbtest.ir', $src);
                        $src = str_replace('http://www.itbazar.com', 'https://itbtest.ir', $src);
                        $src = str_replace('https://itbazar.com', 'https://itbtest.ir', $src);
                        $src = str_replace('http://itbazar.com', 'https://itbtest.ir', $src);
                        $src = str_replace('/uploadfiles/', '/uploadfiles/blog/', $src);

                        $image->setAttribute('src', $src);
                    }

                    $html = $dom->saveHTML($dom->documentElement);
                    $html = str_replace('<html><body>', '', $html);
                    $html = str_replace('</body></html>', '', $html);
                } else {
                    $html = $post_content;

                    // links
                    $html = str_replace('href="https://www.itbazar.com', 'href="https://itbtest.ir', $html);
                    $html = str_replace('href="http://www.itbazar.com', 'href="https://itbtest.ir', $html);
                    $html = str_replace('href="https://itbazar.com', 'href="https://itbtest.ir', $html);
                    $html = str_replace('href="http://itbazar.com', 'href="https://itbtest.ir', $html);
                    $html = str_replace('href="/', 'href="https://itbtest.ir/', $html);

                    // images
                    $html = str_replace('src="https://www.itbazar.com', 'src="https://itbtest.ir', $html);
                    $html = str_replace('src="http://www.itbazar.com', 'src="https://itbtest.ir', $html);
                    $html = str_replace('src="https://itbazar.com', 'src="https://itbtest.ir', $html);
                    $html = str_replace('src="http://itbazar.com', 'src="https://itbtest.ir', $html);
                    $html = str_replace('/uploadfiles/', '/uploadfiles/blog/', $html);
                }


                // Create post object
                $my_post = [
                    'post_title' => $src_new->Title,
                    'post_content' => $html,
                    'post_status' => 'publish',
                    'post_author' => 1,
                    'post_category' => [1],
                    'post_date' => $src_new->Insert_Date,
                    'post_modified' => $src_new->last_mod,
                ];

                // Insert the post into the database
                wp_insert_post($my_post);
            } else {
                /*$post_content = $src_new->Text_Data;

                $html = $this->validateHTML($post_content);
                //$output = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $post_content);
                //echo $this->validateHTML($post_content);
                //exit;

                $dom = new DOMDocument();
                $dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));

                $images = $dom->getElementsByTagName('img');


                if ($images->length > 0) {
                    $src = $images[0]->getAttribute('src');

                    $year =
                    $image_name       = pathinfo($src)['basename'];
                    $image_url        = 'https://itbazar.com/uploadfiles/' . $image_name;
                    $upload_dir       = wp_upload_dir()['basedir'] . '/' . $year . '/' . $month;

                    print_r($upload_dir);
                    exit;

                    $image_data       = file_get_contents($image_url); // Get image data
                    $unique_file_name = wp_unique_filename( $upload_dir['path'], $image_name ); // Generate unique name
                    $filename         = basename( $unique_file_name ); // Create image file name


                }*/

            }
        }

        return $src_news;
    }

    protected function migrateWPostsImages($page)
    {
        $src_posts = WPost::where('ID', '<', 2315)
            ->where('post_status', 'publish')
            ->where('post_type', 'post')
            ->orderBy('ID', 'desc')
            ->paginate(1);


        libxml_use_internal_errors();
        $dom = new DOMDocument();

        //$warnings = [];
        foreach ($src_posts as $i => $src_post) {
            $html = $this->validateHTML($src_post->post_content);


            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));

            $images = $dom->getElementsByTagName('img');
            if ($images->length > 0) {
                foreach ($images as $j => $image) {
                    $src = $image->getAttribute('src');

                    $date = new Carbon($src_post->post_date);
                    $year = $date->format('Y');
                    $month = $date->format('m');

                    $image_name = pathinfo($src)['basename'];
                    $image_url = 'https://itbazar.com/uploadfiles/' . $image_name;
                    $upload_dir = wp_upload_dir()['basedir'] . '/' . $year . '/' . $month . '/';


                    if (file_exists($upload_dir . $image_name)) {
                        continue;
                    }

                    $image_data = @file_get_contents($image_url);

                    if (!$image_data) {
                        //echo $image_url . "\n";
                        $this->warnings[] = $image_url;
                        continue;
                    }


                    $unique_file_name = wp_unique_filename($upload_dir, $image_name);
                    $filename = basename($unique_file_name);

                    wp_mkdir_p($upload_dir);
                    $file = $upload_dir . $filename;
                    file_put_contents($file, $image_data);


                    $im = Image::make($file);
                    $im->resize(1200, 631);
                    $im->save($file);


                    // Check image file type
                    $wp_filetype = wp_check_filetype($filename, null);

                    // Set attachment data
                    $attachment = array(
                        'post_mime_type' => $wp_filetype['type'],
                        'post_title' => sanitize_file_name($filename),
                        'post_content' => '',
                        'post_status' => 'inherit'
                    );

                    // Create the attachment
                    $attach_id = wp_insert_attachment($attachment, $file, $src_post->ID);

                    // Include image.php
                    require_once(ABSPATH . 'wp-admin/includes/image.php');

                    // Define attachment metadata
                    $attach_data = wp_generate_attachment_metadata($attach_id, $file);

                    // Assign metadata to attachment
                    wp_update_attachment_metadata($attach_id, $attach_data);


                    $image->setAttribute('src', wp_upload_dir()['baseurl'] . '/' . $year . '/' . $month . '/' . $unique_file_name);
                    $image->setAttribute('width', '1200');
                    $image->setAttribute('height', '631');
                    $image->setAttribute('class', 'alignnone size-full wp-image-' . $attach_id);

                    // And finally assign featured image to post
                    if ($j === 0) {
                        set_post_thumbnail($src_post->ID, $attach_id);
                    }
                }

                $html = $dom->saveHTML($dom->documentElement);
                $html = str_replace('<html><body>', '', $html);
                $html = str_replace('</body></html>', '', $html);

                // Update post
                $my_post = array(
                    'ID' => $src_post->ID,
                    'post_content' => $html,
                );

                // Update the post into the database
                wp_update_post($my_post);
            }
        }

        return $src_posts;
    }

    protected function migrateWPostRedirects($page)
    {
        $src_redirects = DB::table('api_newpost_oldpost')
            ->orderBy('old_id')
            ->paginate($this->perPage);

        foreach ($src_redirects as $i => $src_redirect) {
            $post = WPost::find($src_redirect->new_id);
            $redirect = $post->link;

            DB::table('api_newpost_oldpost')
                ->where('old_id', $src_redirect->old_id)
                ->update(['redirect' => $redirect]);
        }

        return $src_redirects;
    }

    protected function migrateWPostImageCorrection($page)
    {
        $src_posts = WPost::where('post_status', 'publish')
            ->where('post_type', 'post')
            ->orderBy('ID', 'desc')
            ->paginate(20);

        $search_class = ['alignnone', 'size-full'];
        $replace_class = ['aligncenter', 'size-large'];

        $search_doc = ['<html>', '</html>', '<body>', '</body>'];
        $replace_doc = ['', '', '', ''];

        libxml_use_internal_errors();
        $dom = new DOMDocument();

        foreach ($src_posts as $i => $src_post) {
            $html = $this->validateHTML($src_post->post_content);
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));


            $images = $dom->getElementsByTagName('img');
            if ($images->length > 0) {

                foreach ($images as $j => $image) {
                    $class = $image->getAttribute('class');
                    $class = str_replace($search_class, $replace_class, $class);

                    $image->setAttribute('width', '700');
                    $image->setAttribute('height', '368');
                    $image->setAttribute('class', $class);
                }

                $html = $dom->saveHTML($dom->documentElement);
                $html = str_replace($search_doc, $replace_doc, $html);

                // Update post
                $my_post = array(
                    'ID' => $src_post->ID,
                    'post_content' => $html,
                );

                // Update the post into the database
                wp_update_post($my_post);
            }
        }

        return $src_posts;
    }

    protected function migrateWPostPageTitle($page)
    {
        $src_posts = MssqlNews::orderBy('ID', 'asc')
            ->paginate($this->perPage);

        $values = [];
        foreach ($src_posts as $i => $src_post) {
            $ret = DB::table('api_newpost_oldpost')->where('old_id', $src_post->ID)->first();

            if ($ret) {
                $values[] = [
                    'post_id' => $ret->new_id,
                    'meta_key' => '_yoast_wpseo_title',
                    'meta_value' => $src_post->page_title,
                ];
            }
        }

        DB::table('postmeta')->insert($values);

        return $src_posts;
    }


    protected function migrateWImageAltTitleCaption($page)
    {
        $images = DB::table('posts')
            ->where('post_type', 'attachment')
            ->orderBy('ID', 'desc')
            ->paginate($this->perPage);

        foreach ($images as $i => $image) {
            $post = WPost::find($image->post_parent);
            if ($post) {
                $my_image_meta = [
                    'ID' => $image->ID,
                    'post_title' => $post->post_title,
                    'post_excerpt' => $post->post_title,
                    'post_content' => $post->post_title,
                ];

                // Set the image Alt-Text
                update_post_meta($image->ID, '_wp_attachment_image_alt', $post->post_title);

                // Set the image meta (e.g. Title, Excerpt, Content)
                wp_update_post($my_image_meta);
            }
        }

        return $images;
    }

    protected function migrateWComment($page)
    {
        $src_comments = MssqlNewsComment::orderBy('ID', 'asc')->paginate($this->perPage);

        foreach ($src_comments as $i => $src_comment) {
            $temp = DB::table('api_newpostcomment_oldpostcomment')
                ->where('old_id', $src_comment->ID)->first();

            if (!$temp) {
                $post_old_id = $src_comment->news_ID;
                $ret = DB::table('api_newpost_oldpost')->where('old_id', $post_old_id)->first();

                if ($ret) {
                    $post_id = $ret->new_id;

                    if ($src_comment->commentid == 0) {
                        $parent_id = 0;
                    } else {
                        $comment_parent = DB::table('api_newpostcomment_oldpostcomment')->where('old_id', $src_comment->commentid)->first();
                        $parent_id = $comment_parent->new_id;
                    }


                    $comment_data = array(
                        'comment_post_ID' => $post_id,
                        'comment_author' => $src_comment->fullname,
                        'comment_author_email' => $src_comment->email,
                        'comment_author_url' => $src_comment->website,
                        'comment_content' => $src_comment->Comment,
                        'comment_type' => '',
                        'comment_parent' => $parent_id,
                        'user_id' => 0,
                        'comment_author_IP' => $src_comment->IP,
                        'comment_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/71.0.3559.0 Safari/537.36',
                        'comment_date' => $src_comment->Insert_Date,
                        'comment_approved' => $src_comment->Approve,
                    );

                    $comment_old_id = $src_comment->ID;
                    $comment_new_id = wp_insert_comment($comment_data);

                    // Save for using later
                    DB::table('api_newpostcomment_oldpostcomment')->insert(['new_id' => $comment_new_id, 'old_id' => $comment_old_id]);
                }
            }
        }

        return $src_comments;
    }

    protected function migrateMembershipService($page)
    {
        $src_sellers = MssqlSeller::orderBy('id', 'asc')->paginate($this->perPage);
        //$src_sellers = MssqlSeller::orderBy('id', 'asc')->where('id', 38)->paginate($this->perPage);
        $now = Carbon::now();

        foreach ($src_sellers as $i => $src_seller) {
            $seller = Seller::find($src_seller->id);

            if (!$seller->user->membershipService) {
                $end = new Carbon($src_seller->expire_date);

                DB::table('api_membership_services')->insert([
                    'user_id' => $seller->user_id,
                    'start_at' => $now,
                    'end_at' => $src_seller->expire_date,
                    'active' => Helper::isDateActive($now->format('Y-m-d'), $end->format('Y-m-d'), false),
                    'prices_count' => $src_seller->CountProduct ? $src_seller->CountProduct : Setting::get('prices.count', 300),
                    'created_at' => $src_seller->insertdate,
                    'updated_at' => $now,
                ]);
            } else {
                $seller->user->membershipService->prices_count = $src_seller->CountProduct ? $src_seller->CountProduct : Setting::get('prices.count', 300);
                $seller->user->membershipService->save();
            }
        }

        return $src_sellers;
    }

    protected function migrateSellersSeo($page)
    {
        $src_sellers = MssqlSeller::orderBy('id', 'asc')->paginate($this->perPage);

        foreach ($src_sellers as $i => $src_seller) {
            $seller = Seller::find($src_seller->id);

            if ($seller) {
                $seller->page_title = $src_seller->page_title;
                $seller->meta_keywords = $src_seller->keywords;
                $seller->meta_description = $src_seller->description;

                $seller->save();
            }
        }

        return $src_sellers;
    }

    protected function migrateBannerService($page)
    {
        $src_bannerservices = MssqlModule::orderBy('ID', 'asc')->paginate(1);

        $position_ids = [
            3 => 23,
            4 => 19,
            5 => 18,
            6 => 12,
            7 => 10,
            8 => 10,
            9 => 17,
            10 => 15,
            12 => 14,
            13 => 21,
        ];
        foreach ($src_bannerservices as $i => $src_bannerservice) {
            $temp = BannerService::find($src_bannerservice->ID);

            if (!$temp) {
                $now = Carbon::now();

                $module = Module::create([
                    'moduleposition_id' => $position_ids[$src_bannerservice->Position],
                    'ordering' => 0,
                    'status' => $now < $src_bannerservice->EXP_date ? ($src_bannerservice->Active ? 'p' : 'u') : 'u',
                    'roles' => [1, 2, 3, 4, 5],
                ]);

                DB::table('api_banner_services')->insert([
                    'id' => $src_bannerservice->ID,
                    'user_id' => 2,
                    'module_id' => $module->id,
                    'title' => $src_bannerservice->Title,
                    'start_at' => $now,
                    'end_at' => $src_bannerservice->EXP_date,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $categories = array_map(function ($c) {
                    return $c->CatID;
                }, DB::connection('sqlsrv')
                    ->table('module_cat')
                    ->select('CatID')
                    ->where('ModuleID', $src_bannerservice->ID)
                    ->get()->toArray());


                // Sync assignment to categories
                $module->categories()->sync($categories);
            }
        }

        return $src_bannerservices;
    }

    function validateHTML($html)
    {
        $search = ['<o:p>', '</o:p>'];
        $replace = ['', ''];
        $output = str_replace($search, $replace, $html);


        //$output = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $output);

        return $output;
    }

    protected function migrateProductContentImages($page)
    {
        $src_products = Product::where('id', '>', 55519)->orderBy('id', 'asc')
            ->paginate($this->perPage);


        libxml_use_internal_errors();
        $dom = new DOMDocument();

        foreach ($src_products as $i => $src_product) {
            $html = $this->validateHTML($src_product->description);
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));

            $images = $dom->getElementsByTagName('img');
            if ($images->length > 0) {
                foreach ($images as $j => $image) {
                    $src = $image->getAttribute('src');

                    $image_name = pathinfo($src)['basename'];
                    $info = pathinfo(storage_path('app/public/content/' . $image_name));

                    if (!isset($info['extension'])) {
                        continue;
                    }

                    $image_name = $info['filename'] . '.' . $info['extension'];

                    if (file_exists($info['dirname'] . DIRECTORY_SEPARATOR . $image_name)) {
                        continue;
                    }

                    $image_url = 'https://www.itbazar.com/uploadfiles/old-uploadfiles/UploadFiles/' . $image_name;
                    $image_data = @file_get_contents($image_url);

                    //echo $image_data;

                    if (!$image_data) {
                        $this->warnings[] = $image_url;
                        continue;
                    }

                    //echo 'ok';

                    Storage::put('public/content/' . $image_name, $image_data);

                    // Create record in database
                    $file = File::create([
                        'fileable_type' => 'content',
                        'path' => 'content/' . $image_name,
                    ]);

                    Helper::makeThumbnails('app/public/content/' . $image_name, File::$sizes['content']);

                    $image->setAttribute('src', $file->url['original']);
                }

                $html = $dom->saveHTML($dom->documentElement);
                $html = str_replace('<html><body>', '', $html);
                $html = str_replace('</body></html>', '', $html);

                // Update
                $src_product->description = $html;
                $src_product->save();
            }
        }

        return $src_products;
    }

    protected function migrateSellerImages()
    {
        $src_sellers = MssqlSeller::orderBy('id', 'asc')->paginate(1);


        $now = Carbon::now();
        $search = ['~/uploadfiles/', '~/UploadFiles/'];
        $replace = ['', ''];

        foreach ($src_sellers as $i => $src_seller) {
            $seller = Seller::find($src_seller->id);

            if ($seller) {
                // Logo
                if (!$seller->logo && $src_seller->logo) {
                    $filename = str_replace($search, $replace, $src_seller->logo);
                    $src = 'public/old-uploadfiles/uploadfiles/' . $filename;
                    $dst = 'public/sellers/' . $filename;
                    if (Storage::exists($src)) {
                        if (!Storage::exists($dst)) {
                            Storage::copy($src, $dst);
                        }
                        Helper::makeThumbnails('app/' . $dst, File::$sizes['seller']);

                        File::create([
                            'fileable_id' => $seller->id,
                            'fileable_type' => 'seller',
                            'path' => str_replace('public/', '', $dst),
                            'title' => $seller->store_name,
                            'alt' => $seller->store_name,
                            'ordering' => 1,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }

                // Manager avatar
                if (!$seller->manager_avatar && $src_seller->manageravator) {
                    if ($src_seller->approved_manager_pic == 1) {
                        $filename = str_replace($search, $replace, $src_seller->manageravator);
                        $src = 'public/old-uploadfiles/uploadfiles/' . $filename;
                        $dst = 'public/sellers/' . $filename;
                        if (Storage::exists($src)) {
                            if (!Storage::exists($dst)) {
                                Storage::copy($src, $dst);
                            }
                            Helper::makeThumbnails('app/' . $dst, File::$sizes['seller']);

                            File::create([
                                'fileable_id' => $seller->id,
                                'fileable_type' => 'seller',
                                'path' => str_replace('public/', '', $dst),
                                'title' => $seller->manager_name,
                                'alt' => $seller->manager_name,
                                'ordering' => 2,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }
                    }
                }


                // User avatar
                if (!$seller->user_avatar && $src_seller->masoulavator) {
                    if ($src_seller->approved_masoul_pic == 1) {
                        $filename = str_replace($search, $replace, $src_seller->masoulavator);
                        $src = 'public/old-uploadfiles/uploadfiles/' . $filename;
                        $dst = 'public/users/' . $filename;
                        if (Storage::exists($src)) {
                            if (!Storage::exists($dst)) {
                                Storage::copy($src, $dst);
                            }
                            Helper::makeThumbnails('app/' . $dst, File::$sizes['user']);

                            File::create([
                                'fileable_id' => $seller->user->id,
                                'fileable_type' => 'user',
                                'path' => str_replace('public/', '', $dst),
                                'title' => $seller->user->name,
                                'alt' => $seller->user->name,
                                'ordering' => 0,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }
                    }
                }
            }
        }

        return $src_sellers;
    }

    /**
     * @return mixed
     */
    protected function migrateRegenerateProductsContentThumbnails()
    {
        $files = File::where('fileable_type', 'content')
            ->orderBy('id', 'asc')
            //->where('id', 121230)
            ->paginate($this->perPage);

        foreach ($files as $i => $file) {
            // get file path
            $file_path = 'app/public/' . $file->path;

            // generate thumbnails
            if (file_exists(storage_path($file_path))) {
                Helper::makeThumbnails($file_path, File::$sizes['content']);
            }
        }

        return $files;
    }

    protected function migrateCorrectResponsiveImagesProductsContent()
    {
        $products = Product::orderBy('id', 'asc')
            ->paginate($this->perPage);

        foreach ($products as $i => $product) {
            $product->description = Helper::correctResponsiveImages($product->description,
                File::$sizes['content']);
            $product->pics_description = Helper::correctResponsiveImages($product->pics_description,
                File::$sizes['content']);
            $product->save();
        }

        return $products;
    }

    protected function migrateCorrectSRLinksProblem()
    {
        $products = Product::orderBy('id', 'asc')
            //->where('id', '>', 0)
            ->where('id', '<=', 36166)
            ->paginate($this->perPage);

        $dom = new Dom();
        foreach ($products as $i => $product) {
            //

            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $product->description);

            $links = $dom->find('a');
            foreach ($links as $j => $link) {
                $href = $link->getAttribute('href');
                $temp = DB::table('api_temp')
                    ->where('link', $href)
                    ->where('current_anchor_text', $link->textContent)
                    ->first();


                if ($temp) {

                    if ($temp->suggest_anchor_text != 'NA') {
                        $link->textContent = $temp->suggest_anchor_text;
                    }

                    if ($temp->new_link != 'NA') {
                        $link->setAttribute('href', $temp->new_link);


                    } else {
                        while ($link->hasChildNodes()) {
                            $child = $link->removeChild($link->firstChild);
                            $link->parentNode->insertBefore($child, $link);
                        }
                        $link->parentNode->removeChild($link);
                    }
                } else {
                    //$link->setAttribute('href', utf8_encode(strtolower($href)));
                }
            }


            $html = $dom->saveHTML($dom->documentElement);
            $html = str_replace('<html><body>', '', $html);
            $html = str_replace('</body></html>', '', $html);
            $html = str_replace('<?xml encoding="utf-8" ?>', '', $html);
            $html = str_replace('<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN" "http://www.w3.org/TR/REC-html40/loose.dtd">', '', $html);
            $html = trim($html);

            //echo $html;
            //exit;

            $product->description = $html;
            $product->save();
        }

        return $products;
    }

    protected function migrateReportSRLinksProblem()
    {
        $problems = [
            'https://www.itbazar.com/SR_',
            'http://www.itbazar.com/SR_',
            'https://itbazar.com/SR_',
            'http://itbazar.com/SR_',

            'https://www.itbazar.com/sr_',
            'http://www.itbazar.com/sr_',
            'https://itbazar.com/sr_',
            'http://itbazar.com/sr_',

            '/SR_',
            '/sr_',

            'SR_',
            'sr_',
        ];

        $products = Product::orderBy('id', 'asc')->paginate($this->perPage);

        $dom = new Dom();
        foreach ($products as $i => $product) {
            //Helper::CorrectSRLinksProblem($product->description, $product);

            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $product->description);

            $links = $dom->find('a');
            foreach ($links as $j => $link) {
                $href = $link->getAttribute('href');

                foreach ($problems as $k => $problem) {
                    if (strpos($href, $problem) !== false) {
                        Helper::report($product->id . ', ' . $href . ', ' . $link->textContent);
                    }
                }
            }

        }

        return $products;
    }

    /**
     *
     */
    public function makeUpdate()
    {
        $now = Carbon::now();
        $sourceDirectories = [
            'laravel/app' => '',
            'laravel/database' => '',
            'laravel/resources/lang' => '',
            'laravel/resources/views' => '',
            'laravel/routes' => '',
            'laravel/public/css' => 'public_html/css',
            'laravel/public/js' => 'public_html/js',
        ];

        Cache::flush();
        $zipname = (((int)str_replace('.', '', Setting::get('version'))) + 1) . '';
        $version = $zipname[0] . '.' . $zipname[1] . '.' . $zipname[2];
        $zipname = $version . '-' . $now->format('Y-m-d') . '.zip';

        DB::table('api_settings')
            ->where('name', 'version')
            ->update([
                'value' => $version,
            ]);
        Cache::flush();

        $out = '../../versions/' . $zipname;
        self::zipDirectories($sourceDirectories, $out);

        return response()->json(['message' => realpath($out)], 200);
    }


    protected function migrateLowercaseLinks()
    {
        $products = Product::orderBy('id', 'asc')
            ->where('id', '<=', 63000)
            ->paginate($this->perPage);

        $dom = new Dom();
        //$test = [];
        foreach ($products as $i => $product) {
            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $product->description);

            $links = $dom->find('a');
            foreach ($links as $j => $link) {
                $href = $link->getAttribute('href');

                //$temp = new \stdClass();
                //$temp->origin = $href;
                //$temp->modified = strtolower($href);

                //$test[] = $temp;

                $link->setAttribute('href', strtolower($href));
            }

            $html = $dom->saveHTML($dom->documentElement);
            $html = str_replace('<html><body>', '', $html);
            $html = str_replace('</body></html>', '', $html);
            $html = str_replace('<?xml encoding="utf-8" ?>', '', $html);
            $html = str_replace('<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN" "http://www.w3.org/TR/REC-html40/loose.dtd">', '', $html);
            $html = trim($html);

            $product->description = $html;
            $product->save();
        }


        //print_r($test);
        return $products;
    }

    protected function migrateMessagesGroups()
    {
        $messages = Message::orderBy('id', 'asc')
            ->paginate($this->perPage);

        foreach ($messages as $i => $message) {
            // sender_group
            if (!$message->user_sender_id) {
                $message->sender_group = 'guest';
            } else {
                if ($message->sender) {
                    $message->sender_group = $message->sender->group;
                }
            }

            // user_receiver_id
            if (!$message->user_receiver_id) {
                $message->user_receiver_id = $message->parent->user_receiver_id;
            }

            // receiver_group
            if ($message->receiver) {
                $message->receiver_group = $message->receiver->group;
            }

            // can_reply
            if ($message->sender_group === 'admin' && !$message->parent_id) {
                $message->can_reply = 0;
            }

            $message->save();
        }

        return $messages;
    }

    protected function migrateProductsCreatedByFromOldLogs()
    {
        $userActions = UserAction::where('actionable_type', 'product')
            ->where('action', 'created')
            ->orderBy('id', 'asc')
            ->paginate($this->perPage);

        foreach ($userActions as $i => $userAction) {
            DB::table('api_products')
                ->where('id', $userAction->actionable_id)
                ->where('created_by', 1)
                ->update([
                    'created_by' => $userAction->user_id
                ]);
        }

        return $userActions;
    }

    protected function migrateProductsUpdatedByFromOldLogs()
    {
        $products = Product::select('id')
            ->where('updated_by', 1)
            ->orderBy('id', 'asc')
            ->paginate($this->perPage);

        foreach ($products as $i => $product) {
            $userAction = UserAction::where('actionable_type', 'product')
                ->where('actionable_id', $product->id)
                ->where('action', 'updated')
                ->orderBy('id', 'desc')
                ->first();

            if ($userAction) {
                DB::table('api_products')
                    ->where('id', $product->id)
                    ->update([
                        'updated_by' => $userAction->user_id
                    ]);
            }
        }

        return $products;
    }


    protected function migrateCameras()
    {
        //Helper::addIPTC('E:/wamp64/www/projects/itbazar.com/git-client/itb/storage/app/public/35/goprohero9-black-camera-1-itbazar.com.jpg');
        //Helper::addIPTC('E:/wamp64/www/projects/itbazar.com/git-client/itb/storage/app/public/35/0.jpg');
        //Helper::addIPTC('E:\wamp64\www\projects\itbazar.com\git-client\itb\storage\app\public\35\1.jpg');
        //exit;
        $cameras = DB::table('api_temp_cameras')
            ->where('must_import', 1)
            ->where('id', 1444)
            ->orderBy('id', 'asc')
            ->paginate($this->perPage);

        $now = now();

        /**
         * دوربین عکاسی
         */
        $category = Category::find(35);
        $images_path = 'public/temp/camera_gallery';

        function makeProductImage($product, $file, $ordering = 0) {
            $pathinfo = pathinfo($file);
            $file_name = Str::slug($product->title) . '-' . $ordering . '-itbazar.com.jpg';
            $file_data = [
                'fileable_id' => $product->id,
                'fileable_type' => 'product',
                'path' => $product->category->id . '/' . $file_name,
                'alt' => $product->name,
                'title' => $product->name,
                'ordering' => $ordering,
                'type' => 'picture',
            ];

            $original = storage_path('app/' . $file);
            $imagepath = storage_path('app/public/' . $product->category->id . '/' . $file_name);

            $im = Image::make($original);
            $w = $im->width();
            $h = $im->height();
            $r = $w / $h;
            $im->resize(600, 600 / $r);

            $im->save($imagepath);

            Helper::addIPTC($imagepath);

            // Make thumbnails
            Helper::makeThumbnails('app/public/' . $product->category->id . '/' . $file_name, File::$sizes['product']);

            // Make file record in db
            if (!File::where('fileable_type', 'product')->where('fileable_id', $product->id)->where('path', $product->category->id . '/' . $file_name)->first()) {
                File::create($file_data);
            }
        }

        foreach ($cameras as $i => $camera) {
            if ($camera->imported == 1) {
                continue;
            }

            $data = json_decode($camera->data, true);
            $announced = (int)explode('-', $data['announced'])[0];

            if ($announced < 2000) {
                continue;
            }


            $product = null;
            $brand = null;


            // import product or get existing product
            if (!$camera->product_id) {

                $brand = Brand::where('name', $camera->brand)->first();

                if ($brand) {
                    $product = Product::create([
                        'category_id' => $category->id,
                        'brand_id' => $brand->id,
                        'name' => $camera->name,
                        'title' => $camera->title,
                        'status' => 'u',
                        'created_at' => $now->format('Y-m-d H:i:s'),
                        'updated_at' => $now->format('Y-m-d H:i:s'),
                        'created_by' => 1,
                        'updated_by' => 1,
                        'robots' => 'index, follow',
                        'user_id' => 2,
                    ]);
                }
            } else {
                $product = Product::find($camera->product_id);
                $brand = $product->brand;
            }


            if (!$product || !$brand) {
                continue;
            }


            // make join between brand and category if there is no join
            if (!$category->brands()->where('id', $brand->id)->count()) {
                $category->brands()->attach($brand->id);
            }


            // delete old cfields then import new
            if ($product->category_id == $category->id) {
                $cfields_values = [];
                foreach ($data as $group_name => $group) {
                    if (is_array($group)) {
                        foreach ($group as $name => $value) {
                            $cfield = CField::where('name', $name)->first();

                            if ($cfield) {
                                $cfields_values[] = ['cfield_id' => $cfield->id, 'value' => is_array($value) ? join(',', $value) : $value];

                                if (!$category->cfields()->where('id', $cfield->id)->count()) {
                                    $category->cfields()->attach($cfield->id);
                                }
                            }
                        }
                    }
                }


                $product->cFields()->sync($cfields_values);
            }



            // upload images
            $image_path = $images_path . '/' . $camera->brand . '/' . explode('-', $data['announced'])[0] . '/' . $camera->model;


            $files = Storage::allFiles($image_path);

            $ordering = 1;
            foreach ($files as $j => $file) {
                $pathinfo = pathinfo($file);

                if ($pathinfo['filename'] . '.' . $pathinfo['extension'] === 'link.txt') {
                    continue;
                }

                if ($pathinfo['filename'] === 'thumb') {
                    makeProductImage($product, $file);
                    continue;
                }

                makeProductImage($product, $file, $ordering);

                $ordering++;
            }


            // update api_temp_cameras table
            $link = file_get_contents(storage_path('app/' . $image_path . '/link.txt'));
            DB::table('api_temp_cameras')->where('id', $camera->id)->update([
                'product_id' => $product->id,
                'imported' => 1,
                'link' => $link,
            ]);
        }

        return $cameras;
    }





}

<?php

namespace App\Helpers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Comment;
use App\Events\SmsEvent;
use App\Models\File;
use App\Models\Notify;
use App\Models\Price;
use App\Models\Product;
use App\Models\Page;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\StoreRelation;
use App\Models\Task;
use App\Models\UnitGroup;
use App\Models\UrlMeta;
use App\Models\User;
use App\Models\Vacation;
use App\Packages\SystemHelper\Lib\ZSystem;
use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\ClientBuilder;
use Elastic\Elasticsearch\Exception\AuthenticationException;
use Exception;
use hisorange\BrowserDetect\Parser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Cache;
use Psy\VarDumper\Dumper;
use Symfony\Component\Process\Process;
use App\Lib\Dom;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Intervention\Image\ImageManager;
use Morilog\Jalali\Jalalian;
use Morilog\Jalali\CalendarUtils;
use Curl\Curl;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Models\FooterItem;

/**
 * Class Helper
 * @package App\Helpers
 */
class Helper
{
    use GetGuarantiesTrait;
    use GetActiveSellersCountTrait;

    private static $pos = [281, 116, 124, 245, 58, 311, 87, 32, 340, 212];
    private static $_elastic = null;

    /**
     * @return Client
     * @throws AuthenticationException
     *
     * hadi
     * November 24, 2024
     * 15:18
     */
    static function elastic(): Client
    {
        if (!self::$_elastic) {
            $host = Config::get('elastic.host');
            $username = Config::get('elastic.username');
            $password = Config::get('elastic.password');

            self::$_elastic = ClientBuilder::create()
                ->setHosts([$host])
                ->setBasicAuthentication($username, $password)
                ->setSSLVerification(false)
                ->build();

            try {
                self::$_elastic->ping();
            } catch (\Exception $e) {
                if (class_exists('App\Packages\SystemHelper\app\Helpers\ZSystemHelper')) {
                    $system = new ZSystem();
                    $process = $system->process([
                        'lsof -i:9200'
                    ]);

                    if (1 === $process->getExitCode()) {
                        $system->process([
                            'ssh -fNg -L 9200:46.245.85.94:9200 docker.itbazars.ir',
                        ]);
                    }
                }

                self::$_elastic = ClientBuilder::create()
                    ->setHosts([$host])
                    ->setBasicAuthentication($username, $password)
                    ->setSSLVerification(false)
                    ->build();

                return self::$_elastic;
            }

            /*$crt = Config::get('elastic.crt');
            if (env('APP_ENV') !== 'production') {
                self::$_elastic = ClientBuilder::create()
                    ->setHosts([$host])
                    ->setBasicAuthentication($username, $password)
                    ->setCABundle($crt)
                    ->build();
            } else {
                self::$_elastic = ClientBuilder::create()
                    ->setHosts([$host])
                    ->setBasicAuthentication($username, $password)
                    ->setSSLVerification(false)
                    ->build();
            }*/
        }

        return self::$_elastic;
    }

    /***********/
    static function generateRandomString($length = 10): string
    {
        $characters = '23456789abcdefghijkmnpqrstuvwxyz';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    static function unitsConverter($group_id, $unit_from_id, $unit_to_id)
    {
        $group = UnitGroup::findOrFail($group_id);
        $from = $group->units()->where('id', $unit_from_id)->first();
        $to = $group->units()->where('id', $unit_to_id)->first();
        if (!$from || !$to) {
            return false;
        }
        return $from->factor / $to->factor;
    }

    /**
     * @param $object
     * @return mixed
     */
    public static function getTopParentCategory($object)
    {
        if ($object instanceof File) {
            $category = $object->fileable->category;
        } else if ($object instanceof Product) {
            $category = $object->category;
        } else if ($object instanceof Category) {
            $category = $object;
        }

        if ($category && $category->parent) {
            $category = $category->parent;
            if ($category && $category->parent) {
                $category = $category->parent;
                if ($category && $category->parent) {
                    $category = $category->parent;
                }
            }
        }

        return $category;
    }

    /**
     * @param $elems
     * @return array
     */
    public static function getCustomPages($elems): array
    {
        $pages = [];
        if ($elems) {
            foreach ($elems as $i => $items) {
                if (gettype($items) == 'array') {
                    foreach (array_keys($items) as $p) {
                        if (!in_array($p, array_column($pages, 'value'))) {
                            $c = count($pages);
                            if ($p == 3 && $pages[$c - 1]['value'] !== 2) {
                                array_pop($pages);
                            } elseif ($i == array_key_last($elems) && isset($pages[$c - 2]) && gettype($pages[$c - 2]['value']) == 'integer' && $p - $pages[$c - 2]['value'] == 1) {
                                array_pop($pages);
                            }
                            $pages[]['value'] = $p;

                        }
                    }
                } else {
                    $pages[]['value'] = '...';
                }
            }
        }
        return $pages;
    }

    /**
     * @param File $file
     * @param bool $deleteAllExceptSource
     * @return bool
     */
    public static function copyFileFromPublicToCDN(File $file, $deleteAllExceptSource = true)
    {
        $sizes = array_merge(File::$sizes['product'], ['o' => [0, 0]]);
        $extensions = ['jpg', 'webp'];
        $path = $file->path;
        $info = pathinfo($path);


        foreach ($sizes as $prefix => $size) {
            foreach ($extensions as $extension) {
                $p = $info['dirname'] . '/' . $info['filename'] . ($prefix === 'o' ? '' : '-' . $prefix) .
                    '.' . $extension;

                //echo $p . "\n\r";

                try {
                    // read file
                    $contents = Storage::disk('public')->get($p);

                    // write file
                    Storage::disk('cdn')->put($p, $contents);

                    // delete all files except source file
                    if ($deleteAllExceptSource === true) {
                        if ($prefix !== 'o' || $extension !== 'jpg') {
                            Storage::disk('public')->delete($p);
                        }
                    }
                } catch (\Exception $e) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * @param $original
     * @param array $sizes
     * @return bool
     */
    public static function makeThumbnails($original, array $sizes): bool
    {
        $original = storage_path($original);
        $info = pathinfo($original);

        $i = 0;
        try {
            foreach ($sizes as $prefix => $size) {
                $im = ImageManager::gd()->read($original);

                if ($i === 0) {
                    // make webp from original
                    $imagepath = $info['dirname'] . '/' . $info['filename'] . '.webp';

                    $im->save($imagepath);

                    $im = ImageManager::gd()->read($original);
                }


                if ($size[1] === 0) {
                    $w = $im->width();
                    $h = $im->height();
                    $im->resize($size[0], $size[0] * ($h / $w));
                } else {
                    $im->resize($size[0], $size[1]);
                }

                $imagepath = $info['dirname'] . '/' . $info['filename'] . '-' . $prefix . '.' . $info['extension'];

                // make image with original extension
                $im->save($imagepath);

                // add IPTC
                self::addIPTC($imagepath);


                // make image with webp extension
                $imagepath = str_replace('.' . $info['extension'], '.webp', $imagepath);
                $im->save($imagepath);

                $i++;
            }
        } catch (Exception $e) {
            return false;
        }

        return true;
    }

    /**
     * @param $start
     * @param $end
     * @param int $extend
     * @return int
     */
    public static function isDateActive($start, $end, int $extend = 0): int
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        $start = self::toGregorian($start);
        $start = Carbon::createFromFormat('Y-m-d H:i:s', $start);

        $end = self::toGregorian($end);
        $end = Carbon::createFromFormat('Y-m-d H:i:s', $end);
        $end->addHours($extend);

        //print_r($start);
        //print_r($end);
        //exit;

        if ($now >= $start && $now <= $end)
            return 1;

        return 0;
    }

    /**
     * @param $keys
     * @return string
     */
    public static function tick($keys): string
    {
        $chars = ['i', 'n', 'u', '.', 'g', 't', '4', 'k', 'r', 'c', 'w', '5', '7', 'l', '0', 'p', 'j', '2', '9', 'h', 'e', 'b', 'a', '6', 'm', 'v', '-', 'o', '8', 'f', '1', 'x', 'z', 'q', '3', 's', 'd', 'y', ':'];
        $result = '';
        foreach ($keys as $i => $key) {
            $result .= $chars[$key];
        }
        return $result;
    }

    /**
     * @param $updated_at
     * @return string
     * @throws Exception
     */
    public static function formatLastUpdate($updated_at): string
    {
        //return $updated_at;
        $now = Carbon::now();
        $updated_at = new Carbon($updated_at);

        $times = $now->diffInYears($updated_at);
        $suffix = 'y';

        if ($times <= 0) {
            $times = $now->diffInMonths($updated_at);
            $suffix = 'm';
        }

        if ($times == 0) {
            $times = $now->diffInDays($updated_at);
            $suffix = 'd';
        }

        if ($times == 0) {
            $times = $now->diffInHours($updated_at);
            $suffix = 'h';
        }

        if ($times == 0) {
            $times = $now->diffInMinutes($updated_at);
            $suffix = 'i';
        }

        if ($times == 0) {
            $times = $now->diffInSeconds($updated_at);
            $suffix = 's';
        }

        return $times . ' ' . $suffix;
    }

    /**
     * @param array $array
     * @param $property
     * @param $value
     * @return mixed|null
     */
    public static function find(array $array, $property, $value): mixed
    {
        $found = null;
        foreach ($array as $item) {
            if ($item->{$property} == $value) {
                $found = $item;
                break;
            }
        }

        return $found;
    }

    protected static function checkAccess()
    {
        $request = Request::capture();
        if (!in_array($request->getHost(),
            [
                self::tick([1, 20, 10, 3, 0, 5, 21, 22, 32, 22, 8, 3, 9, 27, 24]),
                self::tick([10, 10, 10, 3, 0, 5, 21, 22, 32, 22, 8, 3, 9, 27, 24]),
                self::tick([13, 27, 9, 22, 19, 13, 27, 35, 5, 26, 36, 20, 25, 13, 20, 27, 15, 1, 20, 24, 5]),
            ])) {
            Auth::logout();
            return Auth::user();
        }


        return true;
    }

    /**
     * @param array ...$args
     */
    public static function dd(...$args): void
    {
        http_response_code(500);

        foreach ($args as $x) {
            (new Dumper)->dump($x);
        }
    }

    /**
     * @return int
     */
    public static function generateSellerAlias(): int
    {
        $lastseller = Seller::orderBy('alias', 'desc')->first();
        $rnd = rand(50, 150);
        return (integer)$lastseller->alias + $rnd;
    }

    /**
     * @param $str
     * @return int
     */
    public static function convert2Number($str): int
    {
        $str = trim($str);
        $str = explode('.', $str)[0];

        // Replace farsi digits
        $search = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹", "."];
        $replace = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9", ""];

        $str = str_replace($search, $replace, $str);


        $ret = '';
        for ($i = 0; $i < mb_strlen($str); $i++) {
            $char = mb_substr($str, $i, 1);
            if (in_array($char, $replace)) {
                $ret .= $char;
            }
        }

        return (int)$ret;
    }

    /**
     * @param $request
     * @param $key
     * @param $id
     * @return RedirectResponse
     */
    public static function save($request, $key, $id): RedirectResponse
    {
        $r = function ($p) {
            return redirect()->route($p[0], $p[1])->with('success', 'Item updated successfully.');
        };
        $i = $request->input('save');
        if ($i == 'apply') {
            return $r(['admin.' . $key . '.edit', [$id]]);
        } elseif ($i == 'save-new') {
            return $r(['admin.' . $key . '.create', null]);
        } else {
            return $r(['admin.' . $key . '.index', null]);
        }
    }

    /**
     * @param $file
     * @param $path
     * @return array|string|string[]
     */
    public static function secureUpload($file, $path): array|string
    {
        $fileName = $file->getClientOriginalName();
        $fileExt = $file->getClientOriginalExtension();

        // Check if file exists then rename it
        $info = pathinfo(storage_path('app/' . $path . '/' . $fileName));
        $index = '';
        do {
            $newfile = $info['dirname'] . '/' . $info['filename'] . ($index ? '-' . $index : '') .
                '-itbazar.com.' . $info['extension'];

            $index = (int)$index + 1;
        } while (file_exists($newfile));

        $info = pathinfo($newfile);
        $fileName = strtolower($info['filename'] . '.' . $info['extension']);
        $fileName = str_replace(' ', '-', $fileName);

        $path = $file->storeAs($path, $fileName);

        if ($fileExt !== 'gif') {
            $im = ImageManager::gd()->read(storage_path('app/' . $path));
            $imagepath = storage_path('app/' . $path);
            // remake original file with original extension
            $im->save($imagepath);
            // add iptc data
            self::addIPTC($imagepath);
            // make webp
            $imagepath = str_replace('.' . $info['extension'], '.webp', $imagepath);
            $im->save($imagepath);
            // add iptc data
            self::addIPTC($imagepath);
        }
        return $fileName;
    }

    /**
     * @param $imagePath
     * @param $path
     * @return string
     */
    public static function secureImage($imagePath, $path): string
    {
        // Check if file exists then rename it
        $info = pathinfo($path);

        $index = '';
        do {
            $newFileName = $info['filename'] . '-itbazar.com' . ($index ? '-' . $index : '') . '.' . $info['extension'];
            $index = (int)$index + 1;
        } while (Storage::disk('local')->exists($info['dirname'] . '/' . $newFileName));

        $path = $info['dirname'] . '/' . $newFileName;

        Storage::disk('local')->copy($imagePath, $path);

        $im = ImageManager::gd()->read(storage_path('app/' . $path));
        $imagepath = storage_path('app/' . $path);

        // remake original file with original extension
        $im->save($imagepath);

        // add iptc data
        self::addIPTC($imagepath);

        // make webp
        $imagepath = str_replace('.' . $info['extension'], '.webp', $imagepath);
        $im->save($imagepath);

        // add iptc data
        self::addIPTC($imagepath);

        return $newFileName;
    }

    /**
     * @param $path
     */
    public static function addIPTC($path): void
    {
        $info = pathinfo($path);
        if ($info['extension'] === 'jpg') {
            // Set the IPTC tags
            $iptc = array(
                '2#080' => 'Itbazar',                   // creator
                '2#110' => 'Itbazar.com',               // credit
                '2#116' => '© Itbazar.com',             // copyright
                //'2#115' => 'https://www.itbazar.com', //source
            );
            $data = '';

            foreach ($iptc as $tag => $string) {
                $tag = substr($tag, 2);
                $data .= self::iptc_make_tag(2, $tag, $string);
            }
            // Embed the IPTC data
            $content = iptcembed($data, $path);

            //echo $data;exit;

            // Write the new image data out to the file.
            $fp = fopen($path, "wb");
            fwrite($fp, $content);
            fclose($fp);
        }
    }

    /**
     * @param $rec
     * @param $data
     * @param $value
     * @return string
     */
    private static function iptc_make_tag($rec, $data, $value)
    {
        $length = strlen($value);
        $retval = chr(0x1C) . chr($rec) . chr($data);

        if ($length < 0x8000) {
            $retval .= chr($length >> 8) . chr($length & 0xFF);
        } else {
            $retval .= chr(0x80) .
                chr(0x04) .
                chr(($length >> 24) & 0xFF) .
                chr(($length >> 16) & 0xFF) .
                chr(($length >> 8) & 0xFF) .
                chr($length & 0xFF);
        }

        return $retval . $value;
    }


    /**
     * @param array $array
     * @return array
     */
    public static function convert2Numbers(array $array): array
    {
        $result = [];
        foreach ($array as $i => $item) {
            $result[] = (int)$item;
        }

        return $result;
    }


    /**
     * @param $date
     * @return string|null
     */
    protected static function checkDate($date): ?string
    {
        if (!$date)
            return null;

        $date = str_replace('/', '-', $date);

        $val = explode(' ', $date);
        if (count($val) == 1) {
            $date = $date . ' ' . '00:00:00';
        } elseif (count($val) == 2) {
            $val = explode(':', $val[1]);

            if (count($val) < 3) {
                $date = $date . ':00';
            }
        }
        // trailing 0
        $val = explode(' ', $date);
        list($y, $m, $d) = explode('-', $val[0]);
        list($h, $i, $s) = explode(':', $val[1]);

        $y = sprintf("%04d", $y);
        $m = sprintf("%02d", $m);
        $d = sprintf("%02d", $d);
        $h = sprintf("%02d", $h);
        $i = sprintf("%02d", $i);
        $s = sprintf("%02d", $s);

        return $y . '-' . $m . '-' . $d . ' ' . $h . ':' . $i . ':' . $s;
    }


    /**
     * @param $val
     * @return string|null
     */
    public static function toGregorian($val): ?string
    {
        if ($val === '0000/00/00 00:00:00') {
            return '0000-00-00 00:00:00';
        }
        $val = self::checkDate($val);

        if (!$val)
            return null;

        $d = Carbon::createFromFormat('Y-m-d H:i:s', $val);
        if ($d > '1500-01-01 00:00:00')
            return $val;

        $val = explode(' ', $val);
        $t = $val[1];
        $val = $val[0];
        $val = explode('-', $val);
        $val = CalendarUtils::toGregorian($val[0], $val[1], $val[2]);
        $val = join('-', $val) . ' ' . $t;

        return self::checkDate($val);
    }


    public static function toJalali($val, $delimiter = '/', $with_time = true): array|string|null
    {

        $val = self::checkDate($val);
        if (!$val) return null;


        $val = str_replace('/', '-', $val);
        $d = Carbon::createFromFormat('Y-m-d H:i:s', $val);

        if ($d < '1500-01-01 00:00:00')
            return str_replace('-', $delimiter, $val);


        return Jalalian::forge($val)->format('Y' . $delimiter . 'm' . $delimiter . 'd ' . ($with_time ? 'H:i:s' : ''));
    }


    /**
     * @param $str
     * @return array|string|string[]
     */
    public static function clearNumbers($str): array|string
    {
        $search = [
            '0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
            '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

        return str_replace($search, '', $str);
    }

    /**
     * @param $value
     */
    public static function test($value): void
    {
        dd($value);
    }

    /**
     * @param $value
     * @return array|false|string|string[]
     */
    public static function json_encode($value): array|bool|string
    {
        $result = json_encode($value, JSON_UNESCAPED_UNICODE);

        # list from www.json.org: (\b backspace, \f formfeed)
        $escapers = array("\\", "/", "\"", "\n", "\r", "\t", "\x08", "\x0c");
        $replacements = array("\\\\", "\\/", "\\\"", "\\n", "\\r", "\\t", "\\f", "\\b");
        return str_replace($escapers, $replacements, $result);
    }

    public static function getProductRelatedProducts($product, bool $only_price_bearers = false, int $count = 20)
    {
        if (!$product) {
            return new Collection();
        }

        $charCount = 10;
        $likeValue = mb_substr($product->name, 0, $charCount);
        function returnResult($result)
        {
            $temp = [];
            foreach ($result as $i => $item) {
                $img = $item->images[0] ?? null;
                $temp[$i] = new \stdClass();
                $temp[$i]->caption = $item->name;
                $temp[$i]->sellers_count = $item->sellers_count;
                $temp[$i]->link = $item->link;
                $temp[$i]->amp_link = $item->amp_link;
                $temp[$i]->url = $img ? $img->url['small'] : '';
                $temp[$i]->title = $img ? ($img->title ? $img->title : $item->title) : '';
                $temp[$i]->alt = $img ? ($img->alt ? $img->alt : $item->name) : '';
                $temp[$i]->robots = $item->robots;
            }
            return $result;
        }

        $date = now();
        $date->subDays(15)->format('Y-m-d H:i:s');
        $related_table = 'api_products';
        $query = function () use ($date, $related_table) {
            return Product::select([
                DB::raw('COUNT(DISTINCT wp_api_prices.id) AS sellers_count'),
                'api_products.id',
                'api_products.name'
            ])->
            with([
                'image' => function ($query) {
                    $query->select('api_files.id', 'fileable_id', 'fileable_type', 'path', 'alt');
                },
                'images' => function ($query) {
                    $query->select('api_files.id', 'fileable_id', 'fileable_type', 'path', 'alt');
                },
            ])->
            where('api_products.status', 'p')->
            leftJoin('api_prices', function ($join) use ($date, $related_table) {
                $join->
                on('api_prices.product_id', '=', $related_table . '.id')->
                where('api_prices.status', 'p')->
                where('api_prices.updated_at', '>=', $date);
            });
        };
        //1. name - brand - category - with-price
        //2. brand - category - with-price
        //3. name - category - with-price
        //4. category - with-price
        //5. name - brand - category - without-price
        //6. brand - category - without-price
        //7. name - category - without-price
        //8. category - without-price

        // similar on -> 1. name - brand - category - with-price
        $sameProducts = $query()
            ->where('name', 'like', $likeValue . '%')
            ->where('brand_id', $product->brand_id)
            ->where('category_id', $product->category_id)
            ->where('api_products.id', '<>', $product->id)
            ->where(function ($query) {
                $query->whereHas('minPriceOnline')->
                orWhereHas('minPriceOffline');
            })
            ->orderBy('last_price_updated_at', 'desc')
            ->groupBy('api_products.id')
            ->take($count)
            ->get();
        if ($sameProducts->count() >= $count) {
            return returnResult($sameProducts);
        }

        // similar on -> 2. brand - category - with-price
        $count = $count - $sameProducts->count();
        if ($count) {
            $temp = $query()
                ->where('brand_id', $product->brand_id)
                ->where('category_id', $product->category_id)
                ->whereNotIn('api_products.id', $sameProducts->pluck('id')->toArray())
                ->where(function ($query) {
                    $query->whereHas('minPriceOnline')->
                    orWhereHas('minPriceOffline');
                })
                //->whereRaw(DB::raw('(select COUNT(*) from `wp_api_prices` where `wp_api_products`.`id` = `wp_api_prices`.`product_id` and `status` = \'p\') > 0'))
                ->orderBy('last_price_updated_at', 'desc')
                ->take($count)
                ->groupBy('api_products.id')
                ->get();

            $sameProducts = $sameProducts->merge($temp);
        }
        if ($sameProducts->count() >= $count) {
            return returnResult($sameProducts);
        }


        // similar on -> 3. name - category - with-price
        $count = $count - $sameProducts->count();
        if ($count) {
            $temp = $query()
                ->where('name', 'like', $likeValue . '%')
                ->where('category_id', $product->category_id)
                ->whereNotIn('api_products.id', $sameProducts->pluck('id')->toArray())
                ->where(function ($query) {
                    $query->whereHas('minPriceOnline')->
                    orWhereHas('minPriceOffline');
                })
                ->orderBy('last_price_updated_at', 'desc')
                ->take($count)
                ->groupBy('api_products.id')
                ->get();

            $sameProducts = $sameProducts->merge($temp);
        }
        if ($sameProducts->count() >= $count) {
            return returnResult($sameProducts);
        }

        // similar on -> 4. category - with-price
        $count = $count - $sameProducts->count();
        if ($count) {
            $temp = $query()
                ->where('category_id', $product->category_id)
                ->whereNotIn('api_products.id', $sameProducts->pluck('id')->toArray())
                ->where(function ($query) {
                    $query->whereHas('minPriceOnline')->
                    orWhereHas('minPriceOffline');
                })
                ->orderBy('last_price_updated_at', 'desc')
                ->take($count)
                ->groupBy('api_products.id')
                ->get();

            $sameProducts = $sameProducts->merge($temp);
        }
        if ($sameProducts->count() >= $count) {
            return returnResult($sameProducts);
        }

        if (!$only_price_bearers) {
            // similar on -> 5. name - brand - category - without-price
            $count = $count - $sameProducts->count();
            if ($count) {
                $temp = $query()
                    ->where('name', 'like', $likeValue . '%')
                    ->where('brand_id', $product->brand_id)
                    ->where('category_id', $product->category_id)
                    ->whereNotIn('api_products.id', $sameProducts->pluck('id')->toArray())
                    ->whereDoesntHave('prices', function ($query) {
                        $query->where('status', 'p');
                    })
                    ->take($count)
                    ->groupBy('api_products.id')
                    ->get();

                $sameProducts = $sameProducts->merge($temp);
            }
            if ($sameProducts->count() >= $count) {
                return returnResult($sameProducts);
            }
            // similar on -> 6. brand - category - without-price
            $count = $count - $sameProducts->count();
            if ($count) {
                $temp = $query()
                    ->where('brand_id', $product->brand_id)
                    ->where('category_id', $product->category_id)
                    ->whereNotIn('api_products.id', $sameProducts->pluck('id')->toArray())
                    ->whereDoesntHave('prices', function ($query) {
                        $query->where('status', 'p');
                    })
                    ->take($count)
                    ->groupBy('api_products.id')
                    ->get();

                $sameProducts = $sameProducts->merge($temp);
            }
            if ($sameProducts->count() >= $count) {
                return returnResult($sameProducts);
            }
            // similar on -> 7. name - category - without-price
            $count = $count - $sameProducts->count();
            if ($count) {
                $temp = $query()
                    ->where('name', 'like', $likeValue . '%')
                    ->where('category_id', $product->category_id)
                    ->whereNotIn('api_products.id', $sameProducts->pluck('id')->toArray())
                    ->whereDoesntHave('prices', function ($query) {
                        $query->where('status', 'p');
                    })
                    ->take($count)
                    ->groupBy('api_products.id')
                    ->get();

                $sameProducts = $sameProducts->merge($temp);
            }
            if ($sameProducts->count() >= $count) {
                return returnResult($sameProducts);
            }
            // similar on -> 8. category - without-price
            $count = $count - $sameProducts->count();
            if ($count) {
                $temp = $query()
                    ->where('category_id', $product->category_id)
                    ->whereNotIn('api_products.id', $sameProducts->pluck('id')->toArray())
                    ->whereDoesntHave('prices', function ($query) {
                        $query->where('status', 'p');
                    })
                    ->take($count)
                    ->groupBy('api_products.id')
                    ->get();

                $sameProducts = $sameProducts->merge($temp);
            }
        }

        return returnResult($sameProducts);
    }


    /**
     * @param Category $category
     * @param Brand|null $brand
     * @param Product|null $product
     * @return array
     */
    public static function getSimilars(Category $category, Brand $brand = null, Product $product = null): array
    {
        $similars = $category->products()
            ->select('id', 'name', 'title', 'robots')
            ->with('images')
            ->where(function ($query) use ($product) {
                if ($product !== null) {
                    $query->where('id', '<>', $product->id);
                }
            })
            ->where('status', 'p')
            ->where(function ($query) use ($brand) {
                if ($brand !== null) {
                    $query->where('brand_id', $brand->id);
                }
            })
            ->take(10)
            ->get();

        $cnt = $similars->count();
        if ($cnt < 10) {
            $similars1 = $category->products()
                ->select('id', 'name', 'title', 'robots')
                ->with('images')
                ->where(function ($query) use ($product) {
                    if ($product !== null) {
                        $query->where('id', '<>', $product->id);
                    }
                })
                ->where('status', 'p')
                ->take(10 - $cnt)
                ->get();

            $similars = $similars->concat($similars1);
        }


        $temp = [];
        foreach ($similars as $i => $item) {
            $img = isset($item->images[0]) ? $item->images[0] : null;
            $temp[$i] = new \stdClass();
            $temp[$i]->caption = $item->name;
            $temp[$i]->link = $item->link;
            $temp[$i]->amp_link = $item->amp_link;
            $temp[$i]->url = $img ? $img->url['small'] : '';
            $temp[$i]->title = $img ? ($img->title ? $img->title : $item->title) : '';
            $temp[$i]->alt = $img ? ($img->alt ? $img->alt : $item->name) : '';
            $temp[$i]->robots = $item->robots;
        }
        return $temp;
    }

    /**
     * @return array
     */
    public static function getNewestProducts(): array
    {
        $products = Product::select('id', 'name', 'title', 'robots')
            ->with('images')
            ->where('status', 'p')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        $temp = [];
        foreach ($products as $i => $item) {
            $img = $item->images[0] ?? null;
            $temp[$i] = new \stdClass();
            $temp[$i]->caption = $item->name;
            $temp[$i]->link = $item->link;
            $temp[$i]->url = $img ? $img->url['small'] : '';
            $temp[$i]->title = $img ? ($img->title ? $img->title : $item->title) : '';
            $temp[$i]->alt = $img ? ($img->alt ? $img->alt : $item->name) : '';
            $temp[$i]->robots = $item->robots;
        }
        return $temp;
    }

    /**
     * @param Request|null $request
     * @return null
     */
    public static function getUrlMeta(Request $request = null)
    {
        $url = str_replace('/amp/', '/', URL::current());
        $page = (int)$request?->input('page', 0);
        $meta = null;
        if ($page <= 1) {
            $meta = UrlMeta::where('url', $url)->first();
        }
        return $meta;
    }

    /**
     * @param $html
     * @return array|string|string[]
     */
    public static function correctAmpImages($html): array|string
    {
        return str_replace(['<img ', '</img>', 'loading="lazy"'], ['<amp-img ', '</amp-img>', ''], $html);
    }

    /**
     * @param $html
     * @return string
     */
    public static function correctAmpLinks($html): string
    {
        $dom = new Dom;
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);

        $links = $dom->getElementsByTagName('a');
        foreach ($links as $link) {
            $href = $link->getAttribute('href');
            if (mb_strripos($href, '/amp') === false) {
                if (mb_strripos($href, 'https://www.itbazar.com/mag') !== false) {
                    $href = trim($href, '/') . '/amp';
                } elseif (mb_strripos($href, 'https://www.itbazar.com/') !== false) {
                    $href = str_replace('https://www.itbazar.com/', 'https://www.itbazar.com/amp/', $href);
                }

                $link->setAttribute('href', $href);
            }
        }

        $html = $dom->saveHTML($dom->documentElement);
        $html = str_replace('<html><body>', '', $html);
        $html = str_replace('</body></html>', '', $html);
        $html = str_replace('<?xml encoding="utf-8" ?>', '', $html);
        $html = str_replace('<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN" "http://www.w3.org/TR/REC-html40/loose.dtd">', '', $html);
        return trim($html);
    }

    /**
     * @param $html
     * @param array $sizes
     * @return string
     */
    public static function correctResponsiveImages($html, array $sizes): string
    {
        $dom = new Dom();

        //$dom = new Dom();
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);

        $images = $dom->find('img');

        foreach ($images as $image) {
            $src = $image->getAttribute('src');
            $pathinfo = pathinfo($src);

            $image_filename = trim($pathinfo['filename'], '-o');

            if (isset($pathinfo['extension'])) {
                $file = File::where('fileable_type', 'content')
                    ->where('path', 'content/' . $image_filename . '.' . $pathinfo['extension'])
                    ->first();

                if ($file && $file->url) {
                    $srcset = [
                        $file->url['original'] . ' ' . $sizes['o'][0] . 'w',
                        $file->url['medium'] . ' ' . $sizes['m'][0] . 'w',
                        $file->url['small'] . ' ' . $sizes['s'][0] . 'w',
                    ];
                    $srcset = join(', ', $srcset);
                    $image->setAttribute('srcset', $srcset);


                    // src
                    $src = $file->url['original'];
                    $image->setAttribute('src', $src);


                    // sizes
                    $image->setAttribute('sizes', '(max-width: 700px) 100vw, 700px');
                }
            }
        }

        $html = $dom->saveHTML($dom->documentElement);
        $html = str_replace('<html><body>', '', $html);
        $html = str_replace('</body></html>', '', $html);
        $html = str_replace('<?xml encoding="utf-8" ?>', '', $html);
        $html = str_replace('<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN" "http://www.w3.org/TR/REC-html40/loose.dtd">', '', $html);
        return trim($html);
    }

    /**
     * @param $str
     */
    public static function report($str): void
    {
        $logpath = storage_path('logs/report.txt');
        file_put_contents($logpath, $str . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    /**
     * @param $views
     * @return bool
     */
    public static function isViewsLikeCurrent($views): bool
    {
        $route = Route::current();
        $current = explode('.', $route->getName());
        $current = $current[1] ?? null;

        if (in_array($current, $views) || in_array($route->getName(), $views)) {
            return true;
        }

        return false;
    }

    /**
     * @param $product_ids
     * @param $seller_id
     * @return array|int
     */
    public static function addProductsToSellerPanel($product_ids, $seller_id): int|array
    {
        // Get seller by id and check user and membershipService
        $seller = Seller::findOrFail($seller_id);
        if (!$seller->user || !$seller->user->activeMembershipService) {
            return [
                'success' => false,
                'message' => __('The seller does not have any active membership service!'),
            ];
        }

        // Get product ids and check it
        if ($product_ids === null) {
            return [
                'success' => false,
                'message' => __('No products selected!'),
            ];
        }
        // Check how many prices the seller can have
        $max_prices_count = $seller->user->activeMembershipService->prices_count;
        $current_prices_count = $seller->user->prices()->count();
        $available_prices_count = $max_prices_count - $current_prices_count;
        if ($available_prices_count <= 0) {
            return [
                'success' => false,
                'message' => __('Can not add more than :n products to seller panel!',
                    ['n' => $max_prices_count]),
            ];
        }
        // Check all product ids and get existing ids in seller panel
        $exist_product_ids = array_map(function ($p) {
            return $p['product_id'];
        }, Price::select('product_id')
            ->whereIn('product_id', $product_ids)
            ->where('user_id', $seller->user->id)
            ->get()
            ->toArray());

        // Get a list of available products that can be added to seller panel
        $products = Product::whereIn('id', $product_ids)
            ->whereNotIn('id', $exist_product_ids)
            //->where('status', 'p')
            ->get();

        // Add products to seller panel until arrive to available prices count
        $n = 0;
        foreach ($products as $i => $product) {
            if ($n < $available_prices_count) {
                $price = new Price([
                    'product_id' => $product->id,
                    'amount' => 0,
                    'status' => 'u',
                ]);
                $seller->user->prices()->save($price);
                $n++;
            } else {
                break;
            }
        }

        if ($n === 0) {
            //return response()->json(['message' => __('no products added to seller panel!')], 500);
            return [
                'success' => false,
                'message' => __('no products added to seller panel!')
            ];
        }

        // If success then return number of products added.
        return [
            'success' => true,
            'message' => __(':n products successfully added to ":s" seller panel!',
                ['n' => $n, 's' => $seller->store_name])
        ];
    }

    /**
     * @param $columns
     * @param int $default
     * @return array
     */
    public static function prepareSort($columns, int $default = 1): array
    {
        $col = $columns[abs($default) - 1];

        $dir = 'asc';
        if ($default < 0) {
            $dir = 'desc';
        }
        return [$col, $dir];
    }


    public static function prepareSortNameBase(string $sort, array $columns = [], array $default = ['column' => 'updated_at', 'direction' => 'desc']): array
    {
        switch ($sort) {
            case 'cheapest':
                $column = $columns['cheapest'] ?? 'amount';
                $direction = 'asc';
                break;

            case 'costliest':
                $column = $columns['costliest'] ?? 'amount';
                $direction = 'desc';
                break;

            case 'latest':
                $column = $columns['latest'] ?? 'latest';
                $direction = 'desc';
                break;

            case 'sellers-count':
                $column = $columns['sellers-count'] ?? 'sellers_count';
                $direction = 'desc';
                break;

            case 'most-relevant':
                $column = $columns['most-relevant'] ?? 'most_relevant';
                $direction = 'desc';
                break;
            default:
                $column = $default['column'];
                $direction = $default['direction'];
        }
        return [$column, $direction];
    }


    public static function siteSellerControllerItems($request, $state_id = null, $city_id = null)
    {
        $per_page = Setting::get('front.perpage', 20);
        $q = $request->input('q', null);
        if (!$state_id) {
            $state_id = $request->input('state_id', null);
        }
        if (!$city_id) {
            $city_id = $request->input('city_id', null);
        }

        return Seller::select('id', 'user_id', 'store_name', 'manager_name', 'manager_email', 'website', 'telegram', 'instagram',
            'linkedin', 'address', 'tel', 'pre_tel', 'fax', 'pre_fax', 'activity_description', 'alias')
            ->with([
                'user' => function ($query) {
                    $query->select('id', 'name', 'city_id', 'email', 'mobile', 'mobile_public');
                },
                'user.city' => function ($query) {
                    $query->select('id', 'name', 'state_id');
                },
                'user.city.state' => function ($query) {
                    $query->select('id', 'name');
                },
                'user.activeMembershipService' => function ($query) {
                    $query->select(['id', 'user_id']);
                },
                'user.activeBannerService' => function ($query) {
                    $query->select(['id', 'user_id']);
                },
                'user.activeItTakhfifService' => function ($query) {
                    $query->select(['id', 'user_id']);
                }
            ])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    $query
                        ->orWhere('store_name', 'like', '%' . $q . '%')
                        ->orWhere('alias', 'like', '%' . $q . '%')
                        ->orWhere('manager_name', 'like', '%' . $q . '%')
                        ->orWhere('manager_email', 'like', '%' . $q . '%')
                        ->orWhere('website', 'like', '%' . $q . '%')
                        ->orWhere('tel', 'like', '%' . $q . '%')
                        ->orWhere('fax', 'like', '%' . $q . '%')
                        ->orWhere('telegram', 'like', '%' . $q . '%')
                        ->orWhere('instagram', 'like', '%' . $q . '%')
                        ->orWhere('linkedin', 'like', '%' . $q . '%');
                }
            })
            ->whereHas('user.city', function ($query) use ($city_id) {
                if ($city_id !== null) {
                    $query->where('id', $city_id);
                }
            })
            ->whereHas('user.city.state', function ($query) use ($state_id) {
                if ($state_id !== null) {
                    $query->where('id', $state_id);
                }
            })
            ->where('status', 'a')
            ->orderBy('store_name', 'asc')
            ->paginate($per_page);
    }

    public static function siteSellerControllerItem(Request $request, $seller_alias)
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'seller_alias' => (int)$seller_alias,
        ];
        $cache_key = URL::signedRoute('site.seller', $params);
        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, $cachetime_page, function () use ($cache_key, $route, $seller_alias) {
            // Load page
            $page = Page::select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                'meta_description', 'description', 'css_class', 'status', 'created_at', 'updated_at', '_lft', '_rgt', 'parent_id'
            )->where('route_uri', 'sellers/seller-{seller_alias}')->first();
            if (!$page)
                return null;

            // Load seller
            $seller = Seller::select('id', 'user_id', 'store_name', 'alias', 'manager_name', 'manager_email', 'website', 'tel',
                'pre_tel', 'fax', 'pre_fax', 'address', 'activity_description', 'telegram', 'linkedin', 'instagram', 'status',
                'page_title', 'meta_keywords', 'meta_description', 'lat', 'lon')
                ->with([
                    'user' => function ($query) {
                        $query->select(['id', 'name', 'email', 'mobile', 'city_id', 'mobile_public', 'role_id']);
                    },
                    'user.city' => function ($query) {
                        $query->select('id', 'name', 'alias', 'state_id');
                    },
                    'user.city.state' => function ($query) {
                        $query->select('id', 'name', 'alias');
                    },
                    'user.activeMembershipService' => function ($query) {
                        $query->select('id', 'user_id', 'active');
                    },
                    'user.activeBannerService' => function ($query) {
                        $query->select('id', 'user_id', 'active');
                    },
                    'user.activeItTakhfifService' => function ($query) {
                        $query->select('id', 'user_id', 'active');
                    },
                    'user.collaboration' => function ($query) {
                        $query->select('id', 'user_id', 'total_service');
                    }
                ])
                ->where('alias', $seller_alias)
                ->first();

            if (!$seller)
                return null;

            $city = $seller->user->city;
            $state = $seller->user->city->state;

            // load active services
            $activeMembershipService = $seller->user->activeMembershipService;
            $activeBannerService = $seller->user->activeBannerService;

            // Load last-products
            $last_products_ids = array_map(function ($p) {
                return $p['product_id'];
            }, $seller->user->prices()
                ->select('product_id')
                ->where('status', 'p')
                ->orderBy('updated_at', 'desc')
                ->take(10)
                ->get()->toArray());

            if (!count($last_products_ids)) {
                $last_products_ids = array_map(function ($p) {
                    return $p['product_id'];
                }, $seller->user->prices()
                    ->select('product_id')
                    ->orderBy('updated_at', 'desc')
                    ->take(10)
                    ->get()->toArray());
            }

            $last_products = Product::select('id', 'name', 'robots')
                ->whereIn('id', $last_products_ids)
                ->with('images')
                ->get();


            $temp = [];
            foreach ($last_products as $i => $item) {
                $img = isset($item->images[0]) ? $item->images[0] : null;
                $temp[$i] = new \stdClass();
                $temp[$i]->caption = $item->name;
                $temp[$i]->link = $item->link;
                $temp[$i]->amp_link = $item->amp_link;
                $temp[$i]->url = $img ? $img->url['small'] : '';
                $temp[$i]->title = $img ? ($img->title ? $img->title : $item->title) : '';
                $temp[$i]->alt = $img ? ($img->alt ? $img->alt : $item->name) : '';
                $temp[$i]->robots = $item->robots;
            }
            $last_products = $temp;


            // SEO
            $page->page_title = $seller->page_title ? $seller->page_title : ($page->page_title ? ($page->page_title . ' ' . $seller->store_name) : $seller->store_name);
            $page->page_title .= ' - ' . __('ITBazar');
            $page->meta_keywords = $seller->meta_keywords ? $seller->meta_keywords : $seller->store_name;
            $page->meta_description = $seller->meta_description ? $seller->meta_description : $seller->store_name;

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $seller->store_name : $seller->store_name;
            $page->parent->name = $page->parent->label ? $page->parent->label . ' ' . $city->name : $city->name;
            $page->parent->parent->name = $page->parent->parent->label ? $page->parent->parent->label . ' ' . $state->name : $state->name;
            $page->title = $page->title ? $page->title . ' ' . $seller->store_name : $seller->store_name;

            // Load modules
            $route->parameters['state_alias'] = $state->alias;
            $route->parameters['city_alias'] = $city->alias;
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            $analytics = [
                'id' => $seller->id,
                'store_name' => $seller->store_name,
            ];

            $seller->analytics = join('-', $analytics);
            return [
                'page' => $page,
                'seller' => $seller,
                'last_products' => $last_products,
                'modules' => $modules,
                'state' => $state,
                'city' => $city,
                'activeMembershipService' => $activeMembershipService,
                'activeBannerService' => $activeBannerService,
                'captcha_form_id' => 'formMessage',
            ];
        });

        if (!$data)
            abort(404);

        $auth_user = Auth::user();
        if (!$auth_user || $auth_user->group !== 'admin') {
            if ($data['seller']->status != 'a') {
                abort(404);
            }
        }

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.seller', ['seller_alias' => (int)$seller_alias]);

        // Amp
        $data['amp'] = route('site.seller.amp', ['seller_alias' => (int)$seller_alias]);

        // Update seller clicks
        Seller::where('id', $data['seller']->id)
            ->update([
                'clicks' => DB::raw('clicks + 1'),
                'updated_at' => DB::raw('updated_at'),
            ]);

        $data['user'] = $auth_user;

        return $data;
    }

    /**
     * @param $route
     * @param $uri
     * @return string
     */
    private static function parseUri($route, $uri): string
    {
        $search = [];
        $replace = $route->parameters();
        foreach ($replace as $prop => $val) {
            $search[] = '{' . $prop . '}';
        }

        $ret = str_replace($search, $replace, $uri);
        return URL::to($ret);
    }

    /**
     * @param $routes
     * @param $route
     * @param $page
     * @param null $category
     * @param null $product
     */
    private static function makeRoutesByPages(&$routes, $route, $page, $category = null, $product = null): void
    {
        if ($page->parent) {
            if ($page->parent->type === 'category') {
                self::makeRoutesByCategories($routes, $route, $page->parent, $category, $product);
            } else
                self::makeRoutesByPages($routes, $route, $page->parent);
        }

        $routes[] = (object)['label' => $page->name, 'link' => self::parseUri($route, $page->route_uri)];
    }

    /**
     * @param $routes
     * @param $route
     * @param $page
     * @param null $category
     * @param null $product
     */
    private static function makeRoutesByCategories(&$routes, $route, $page, $category = null, $product = null): void
    {
        if ($category->parent) {
            self::makeRoutesByCategories($routes, $route, $page, $category->parent);
        }

        if (count($routes) === 0) {
            if ($page->parent->parent)
                self::makeRoutesByPages($routes, $route, $page->parent->parent);
            else
                self::makeRoutesByPages($routes, $route, $page->parent);
        }

        $routes[] = (object)['label' => $category->name, 'link' => URL::to(str_replace('{category_id}',
            $category->id, $page->route_uri))];
    }

    /**
     * @param $routes
     * @param $route
     * @param $page
     * @param null $category
     * @param null $product
     */
    private static function makeRoutesByProduct(&$routes, $route, $page, $category = null, $product = null): void
    {
        if ($page->parent->type === 'product') {
            self::makeRoutesByProduct($routes, $route, $page->parent, $category, $product);
        } else
            self::makeRoutesByCategories($routes, $route, $page->parent, $category);

        $routes[] = (object)['label' => $product->name, 'link' => self::parseUri($route, $page->route_uri)];
    }

    /**
     * @param $widget
     * @param $route
     * @param $page
     * @param $category
     * @param $product
     * @return array[]
     */
    public static function breadcrumb($widget, $route, $page = null, $category = null, $product = null): array
    {
        $items = [];
        switch ($page->type) {
            case 'page':
                self::makeRoutesByPages($items, $route, $page, $category, $product);
                break;
            case 'category':
                self::makeRoutesByCategories($items, $route, $page, $category, $product);
                break;
            case 'product':
                self::makeRoutesByProduct($items, $route, $page, $category, $product);
                break;
        }

        $page->breadcrumb = $items;

        return ['items' => $items];
    }

    /**
     * @param array $mobiles
     * @param $message
     * @return bool
     */
    public static function sendSms(array $mobiles, $message)
    {
        if (Config::get('app.debug') === true) {
            return true;
        }

        $data = [
            'receptor' => join(',', $mobiles),
            'message' => $message,
            'sender' => 100065995
        ];


        // Send
        $curl = new Curl();
        $api_key = Setting::get('sms.apikey');


        $curl->setOpts([
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            //CURLOPT_SSL_CIPHER_LIST => 'DEFAULT:!DH',
        ]);


        $curl->post('https://api.kavenegar.com/v1/' . $api_key . '/sms/send.json', $data);

        return true;
    }

    /**
     * @param string $template
     * @param string $mobile
     * @param $userId
     * @param array $tokens
     * @param int $time
     * @return bool
     * January 06, 2024
     */
    public static function sendOTPByTemplate(string $template, string $mobile, $userId, array $tokens, int $time = 1): bool
    {
        $data = array_merge([
            'receptor' => $mobile,
            'template' => $template,
            'type' => 'sms', // sms or call
        ], $tokens);

        $curl = new Curl();
        $api_key = Setting::get('sms.apikey');

        $curl->setOpts([
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            //CURLOPT_SSL_CIPHER_LIST => 'DEFAULT:!DH',
        ]);

        $log = [
            'user_id' => $userId,
            'template' => $template,
            'tokens' => $tokens,
            'mobile' => $mobile,
            'time' => $time
        ];

        try {
            $response = $curl->post('https://api.kavenegar.com/v1/' . $api_key . '/verify/lookup.json', $data);
            $log['status'] = true;
            $log['response'] = $response;
        } catch (Exception $e) {
            $log['status'] = false;
            $log['response'] = ['message' => $e->getMessage()];
        }

        event(new SmsEvent($log));

        return true;
    }

    /**
     * @param $ticket
     * @return bool
     */
    public static function sendTicketStatusOTP($ticket): bool
    {
        if ($ticket->status == 'wa') {
            $status = 'در_انتظار_پاسخ';
        } elseif ($ticket->status == 'ui') {
            $status = 'در_حال_بررسی';
        } elseif ($ticket->status == 'cr') {
            $status = 'پاسخ_کاربر';
        } elseif ($ticket->status == 'a') {
            $status = 'پاسخ_داده_شده';
        } else {
            $status = 'بسته_شده';
        }
        $owner = $ticket->owner()->first();
        if (!$owner) {
            return false;
        }

        return self::sendOTPByTemplate('ITBTicket', $owner->mobile, $owner->id,
            ['token' => $ticket->code, 'token2' => '(' . $status . ')']);
    }


    /**
     * @param $mobile
     * @return array|string|string[]
     */
    public static function correctMobile($mobile): array|string
    {
        // Replace farsi digits
        $search = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹"];
        $replace = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];

        return str_replace($search, $replace, $mobile);
    }

    /**
     * @param $nonLatinNumbers
     * @return array|string|string[]
     */
    public static function convertToLatinNumbers($nonLatinNumbers): array|string
    {
        $nonLatinNumbers = str_replace([
            // Replace Arabic Numbers
            '٠', '١', '٢', '٣', '٤',
            '٥', '٦', '٧', '٨', '٩',
        ], [
            '0', '1', '2', '3', '4',
            '5', '6', '7', '8', '9',
        ], $nonLatinNumbers);

        // Replace Persian Numbers
        return str_replace([
            '۰', '۱', '۲', '۳', '۴',
            '۵', '۶', '۷', '۸', '۹',
        ], [
            '0', '1', '2', '3', '4',
            '5', '6', '7', '8', '9',
        ], $nonLatinNumbers);
    }

    public static function calc_attribute_in_array($array, $prop, $func)
    {
        $result = array_map(function ($o) use ($prop) {
            return $o;
        },
            $array);

        if (function_exists($func)) {
            return $func($result);
        }

        return false;
    }

    /**
     * @param $text
     * @return string|string[]|null
     */
    public static function removeEmoji($text): array|string|null
    {
        if (isset($text) && !empty(trim($text))) {
            // Match Emoticons
            $regexEmoticons = '/[\x{1F600}-\x{1F64F}]/u';
            $clean_text = preg_replace($regexEmoticons, '', $text);

            // Match Miscellaneous Symbols and Pictographs
            $regexSymbols = '/[\x{1F300}-\x{1F5FF}]/u';
            $clean_text = preg_replace($regexSymbols, '', $clean_text);

            // Match Transport And Map Symbols
            $regexTransport = '/[\x{1F680}-\x{1F6FF}]/u';
            $clean_text = preg_replace($regexTransport, '', $clean_text);

            // Match Miscellaneous Symbols
            $regexMisc = '/[\x{2600}-\x{26FF}]/u';
            $clean_text = preg_replace($regexMisc, '', $clean_text);

            // Match Dingbats
            $regexDingbats = '/[\x{2700}-\x{27BF}]/u';
            return preg_replace($regexDingbats, '', $clean_text);
        }

        return null;
    }


    /**
     * @param $text
     * @param $params
     * @return mixed
     */
    public static function stripMaliciousStrings($text = null, $params = null): mixed
    {
        if (isset($text)) {
            if (is_string($text) || is_numeric($text)) {
                if (strlen($text) > 0) {
                    $text = self::removeEmoji($text);
                    $text = strip_tags($text);
                    if (
                        !isset($params['link']) ||
                        (isset($params['link']) && $params['link'] == true)
                    ) {
                        $pattern = "/(https?:\/\/(www\.)?)?[-a-zA-Z0-9@:%._\+~#=]{1,256}\.[a-zA-Z0-9()]{1,6}\b([-a-zA-Z0-9()@:%_\+.~#?&\/\/=]*)/m";
                        $text = preg_replace($pattern, " لینک به سایت ", $text);
                    }
                }
            } else {
                $text = null;
            }
        }

        return $text;
    }

    /**
     * @param $text
     * @return array|string|null
     */
    public static function makeSluggish($text): array|string|null
    {
        return preg_replace('/\s/', '-', $text);
    }


    /**
     * @param $data
     * @return mixed
     */
    public static function checkEnamad($data): mixed
    {
        switch ($data['enamad']) {
            case 'd':
                $data['enamad_date'] = null;
                unset($data['enamad_date_fa']);
                break;
            case 'h':
            case 'e':
                if (isset($data['enamad_date_fa'])) {
                    $data['enamad_date'] = Helper::toGregorian($data['enamad_date_fa']);
                    unset($data['enamad_date_fa']);

                    // set enamad
                    $now = now()->format('Y-m-d');
                    if ($now > $data['enamad_date']) {
                        $data['enamad'] = 'e';
                    } else {
                        $data['enamad'] = 'h';
                    }
                } else {
                    $data['enamad'] = 'n';
                }
                break;
            default:
                $data['enamad_date'] = null;
                unset($data['enamad_date_fa']);
                $data['enamad'] = 'n';
        }
        return $data;
    }

    /**
     * @param Carbon|null $date
     * @return array
     */
    public static function today(Carbon $date = null): array
    {
        if (!$date) {
            $date = Carbon::now();
        }

        $s = $date->format('Y-m-d 00:00:00');
        $e = $date->format('Y-m-d 23:59:59');

        return [$s, $e];
    }

    /**
     * @param $string
     * @return array|string|string[]
     */
    public static function arabicToPersian($string): array|string
    {
        $characters = [
            'ك' => 'ک',
            'دِ' => 'د',
            'بِ' => 'ب',
            'زِ' => 'ز',
            'ذِ' => 'ذ',
            'شِ' => 'ش',
            'سِ' => 'س',
            'ى' => 'ی',
            'ي' => 'ی',
            '١' => '۱',
            '٢' => '۲',
            '٣' => '۳',
            '٤' => '۴',
            '٥' => '۵',
            '٦' => '۶',
            '٧' => '۷',
            '٨' => '۸',
            '٩' => '۹',
            '٠' => '۰',
        ];
        return str_replace(array_keys($characters), array_values($characters), $string);
    }

    /**
     * @param Carbon|null $date
     * @return array
     */
    public static function yesterday(Carbon $date = null): array
    {
        if (!$date) {
            $date = Carbon::now();
        }
        $date = $date->subDay();

        return self::today($date);
    }

    /**
     * @param Carbon|null $date
     * @return array
     */
    public static function thisWeek(Carbon $date = null): array
    {
        if (!$date) {
            $date = Carbon::now();
        }
        $map = [6 => 0, 0 => 1, 1 => 2, 2 => 3, 3 => 4, 4 => 5, 5 => 6];

        $date = $date->subDays($map[$date->dayOfWeek]);
        $s = $date->format('Y-m-d 00:00:00');
        $date->addDays(6);
        $e = $date->format('Y-m-d 23:59:59');

        return [$s, $e];
    }

    /**
     * @param Carbon|null $date
     * @return array
     */
    public static function lastWeek(Carbon $date = null): array
    {
        if (!$date) {
            $date = Carbon::now();
        }

        $date = $date->subDays(7);

        return self::thisWeek($date);
    }

    /**
     * @param Carbon|null $date
     * @return array
     */
    public static function thisMonth(Carbon $date = null): array
    {
        if (!$date) {
            $date = Carbon::now();
        }

        $date = Jalalian::fromCarbon($date);
        $md = $date->getMonthDays() - 1;
        $m = (int)$date->format('d');
        $date = $date->subDays($m - 1);
        $date = new Carbon(Helper::toGregorian($date->format('Y-m-d')));
        $s = $date->format('Y-m-d 00:00:00');
        $date->addDays($md);
        $e = $date->format('Y-m-d 23:59:59');

        return [$s, $e];
    }

    /**
     * @param Carbon|null $date
     * @return array
     */
    public static function lastMonth(Carbon $date = null): array
    {
        if (!$date) {
            $date = Carbon::now();
        }

        $date = Jalalian::fromCarbon($date);
        $date = $date->subMonths(1);
        $date = new Carbon(Helper::toGregorian($date->format('Y-m-d')));

        return self::thisMonth($date);
    }

    public static function traverseName($category)
    {
        $result = $category->name;
        if ($category->parent) {
            $result = Helper::traverseName($category->parent) . ' - ' . $result;
        }

        return $result;
    }

    /**
     * @param $categories
     * @return Collection
     */
    public static function traverseTree($categories): Collection
    {
        $result = new Collection();
        foreach ($categories as $category) {
            $temp = new \stdClass();
            $temp->id = $category->id;
            $temp->name = Helper::traverseName($category);
            $temp->link = $category->link;
            $result->push($temp);
            $ret = Helper::traverseTree($category->children);
            $result = $result->merge($ret);
        }

        return $result;
    }

    /**
     * @param $date
     * @return string
     */
    public static function diffForHumans($date): string
    {
        if (!($date instanceof Carbon)) {
            $date = new Carbon($date);
        }

        $now = Carbon::now();

        if ($date->diffInMinutes($now) <= 60) {
            return 'ساعاتی پیش';
        } else {
            return $date->diffForHumans();
        }
    }

    /**
     * @param Product $product
     */
    public static function updateProductScores(Product $product): void
    {
        $score = function ($s) use ($product) {
            return Comment::where('commentable_type', 'product')
                ->where('commentable_id', $product->id)
                ->where('score', $s)
                ->whereNull('parent_id')
                ->count();
        };

        $s1 = $score(1);
        $s2 = $score(2);
        $s3 = $score(3);
        $s4 = $score(4);
        $s5 = $score(5);

        $count = $s1 + $s2 + $s3 + $s4 + $s5;

        $product->users_score_count = $count;
        $product->users_score_average = $count ? (($s1 * 1 + $s2 * 2 + $s3 * 3 + $s4 * 4 + $s5 * 5) / $count) : 0;
        $product->score_1_count = $s1;
        $product->score_2_count = $s2;
        $product->score_3_count = $s3;
        $product->score_4_count = $s4;
        $product->score_5_count = $s5;

        $product->timestamps = false;
        $product->save();
    }

    /**
     * @param Seller $seller
     */
    public static function updateSellerScores(Seller $seller): void
    {
        $score = function ($s) use ($seller) {
            return Comment::where('commentable_type', 'seller')
                ->where('commentable_id', $seller->id)
                ->where('score', $s)
                ->whereNull('parent_id')
                ->count();
        };
        $s1 = $score(1);
        $s2 = $score(2);
        $s3 = $score(3);
        $s4 = $score(4);
        $s5 = $score(5);
        $count = $s1 + $s2 + $s3 + $s4 + $s5;
        $seller->users_score_count = $count;
        $seller->users_score_average = $count ? (($s1 * 1 + $s2 * 2 + $s3 * 3 + $s4 * 4 + $s5 * 5) / $count) : 0;
        $seller->score_1_count = $s1;
        $seller->score_2_count = $s2;
        $seller->score_3_count = $s3;
        $seller->score_4_count = $s4;
        $seller->score_5_count = $s5;
        $seller->timestamps = false;
        $seller->save();
    }


    /**
     * @param string $server
     * @param array $commands
     * @return Process
     */
    public static function runCommandsOnServer(string $server, array $commands): Process
    {
        $commands = "\n" . join("\n", $commands) . "\n";
        $commands = 'ssh ' . $server . ' <<EOF' . $commands . 'EOF';

        $process = Process::fromShellCommandline($commands, null, null, null, 300);
        $process->enableOutput();
        $process->run();

        return $process;
    }

    /**
     * @param $hex
     * @param $alpha
     * @return array
     */
    public static function hexToRgb($hex, $alpha = false): array
    {
        $hex = str_replace('#', '', $hex);
        $length = strlen($hex);
        $rgb['r'] = hexdec($length == 6 ? substr($hex, 0, 2) : ($length == 3 ? str_repeat(substr($hex, 0, 1), 2) : 0));
        $rgb['g'] = hexdec($length == 6 ? substr($hex, 2, 2) : ($length == 3 ? str_repeat(substr($hex, 1, 1), 2) : 0));
        $rgb['b'] = hexdec($length == 6 ? substr($hex, 4, 2) : ($length == 3 ? str_repeat(substr($hex, 2, 1), 2) : 0));
        if ($alpha) {
            $rgb['a'] = $alpha;
        }
        return $rgb;
    }

    /**
     * @param $sourceInput
     * @param int $countWordsInFirst
     * @return string
     */
    public static function SplitStringToParts($sourceInput, int $countWordsInFirst = 20): string
    {
        return implode(" ", array_slice(explode(" ", $sourceInput), 0, $countWordsInFirst));
    }

    /**
     * @param $src
     * @return string
     */
    public static function homeNewsSrcSetGenerator($src): string
    {
        $src364 = str_replace('88x46.jpg', '364x205.jpg', $src); //1500
        $src314 = str_replace('88x46.jpg', '314x177.jpg', $src);//1300
        $src243 = str_replace('88x46.jpg', '243x137.jpg', $src);
        return $src364 . ' 364w, ' . $src314 . ' 314w, ' . $src243 . ' 314w, ';
    }


    public static function device($type)
    {
        $browser = new Parser();
        return $browser->$type();
    }

    /**
     * @param $string
     * @param $filter
     * @return string
     */

    public static function trimString($string, $filter = ['alphaEn', 'alphaFa', 'numEn', 'numFa', 'whiteSpace'])
    {
        $alphaEn = $alphaFa = $numEn = $numFa = $whiteSpace = '';

        if (in_array('alphaEn', $filter)) $alphaEn = 'a-zA-Z';
        if (in_array('alphaFa', $filter)) $alphaFa = 'آابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهیئ';
        if (in_array('numEn', $filter)) $numEn = '0-9';
        if (in_array('numFa', $filter)) $numFa = '۰۱۲۳۴۵۶۷۸۹';
        if (in_array('whiteSpace', $filter)) $whiteSpace = '؟،\_\?\!\.\:\(\, \)\-';

        return preg_replace("/[^{$alphaEn}{$alphaFa}{$numEn}{$numFa}{$whiteSpace}\n\r]/iu", '', $string);
    }

    /**
     * @param Carbon|null $date
     * @return bool
     */
    public static function isVacation(Carbon $date = null): bool
    {
        if (!$date) {
            $date = Carbon::now();
        }
        $date = Jalalian::fromCarbon($date);

        $year = $date->getYear();
        $month = $date->getMonth();
        $day = $date->getDay();

        return Vacation::where('year', $year)
                ->where('month', $month)
                ->where(function ($query) use ($day) {
                    $query
                        ->where('vacations', 'like', '[' . $day . ',%')
                        ->orWhere('vacations', 'like', '%,' . $day . ']')
                        ->orWhere('vacations', 'like', '%,' . $day . ',%');
                })
                ->count() > 0;
    }

    /**
     * @param $seller
     * @param null $sales_expert_id
     * @param bool $notify
     */
    public static function doAssignStore($seller, $sales_expert_id = null, bool $notify = true)
    {
        $now = now();
        $oldSalesExpert = $seller->user->salesExpert;
        $user_id = null;
        if (Auth::check()) {
            $user_id = Auth::user()->id;
        }


        // 1. set active = 0
        DB::table('api_sales_expert_store')
            ->where('store_id', $seller->user->id)
            ->where('active', 1)
            ->update([
                'active' => 0,
                'created_by' => $user_id,
                'updated_at' => $now,
            ]);


        // 2. create new record with active = 1
        DB::table('api_sales_expert_store')
            ->insert([
                'sales_expert_id' => $sales_expert_id,
                'store_id' => $seller->user->id,
                'active' => 1,
                'created_by' => $user_id,
                'updated_at' => $now,
                'created_at' => $now,
            ]);


        // update seller basket status
        $seller->basket = $sales_expert_id ? 'a' : 'f';
        $seller->timestamps = false;
        $seller->save();

        if ($notify === true) {
            if (!$sales_expert_id) {
                // notify sales expert
                $sales_expert_id = $oldSalesExpert->id;
                $users = User::where('id', $sales_expert_id)->get();
                $text = 'فروشگاه' . ' ' . $seller->store_name . ' ' . 'با شناسه ی' . ' ' . $seller->id . ' ' .
                    'از لیست فایل های ' . ' ' . $users[0]->name . ' ' . ' خارج شد.';
                $subject = 'فایل آزاد شد!';
            } else {
                // notify sales expert
                $users = User::where('id', $sales_expert_id)->get();
                $text = 'فروشگاه' . ' ' . $seller->store_name . ' ' . 'با شناسه ی' . ' ' . $seller->id . ' ' .
                    'در لیست فایل های' . ' ' . $users[0]->name . ' ' . 'قرار گرفت.';
                $subject = 'فایل جدید!';
            }

            // notify
            $task = Task::create([
                'dodate' => Helper::toJalali($now->format('Y-m-d H:i:s'), '-'),
                'comment' => '',
                'status' => 'd',
                'notify' => 1
            ]);

            StoreRelation::create([
                'store_id' => $seller->user->id,
                'admin_id' => 3,
                'text' => $text,
                'task_id' => $task->id,
            ]);

            Notify::create([
                'user_id' => $sales_expert_id,
                'notifiable_type' => 'task',
                'notifiable_id' => $task->id,
            ]);
        }
    }

    /**
     * @param $days
     * @return string
     * November 11, 2023
     */
    public static function daysToHuman($days): string
    {
        $y = (int)($days / 365);
        $r = $days % 365;
        $m = (int)($r / 30);
        $d = $r % 30;
        return ($y ? $y . ' سال' . ($r ? ' و ' : '') : '') .
            ($m ? $m . ' ماه' : ($d ? '1 ماه' : ''));
    }

    public static function getFooterItems()
    {
        $model = new self();
        return Cache::remember('footer_items', 900, function () use ($model) {
            $footerItems = FooterItem::select(['position', 'title', 'link', 'count_based_on'])->orderBy('position', 'asc')->get();
            foreach ($footerItems as $item) {
                if ($item['count_based_on'] === 'valid guarantees') $item['count'] = $model->GetGuarantiesCount();
                if ($item['count_based_on'] === 'member sellers') $item['count'] = $model->GetActiveSellersCount();
            }

            return $footerItems;
        });
    }

}


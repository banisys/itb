<?php

namespace App\Lib;

use App\CField;
use App\File;
use App\Helpers\Helper;
use App\Product;
use Carbon\Carbon;
use Carbon\Traits\Creator;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Trait ImportJSONCommand
 * @package App\Lib
 *
 * @deprecated
 */
trait ImportJSONCommand
{

    private $duplicateFileName = 'duplicate.csv';
    private $images = 'images.csv';
    private $mapDBCFieldId = [];
    private $translate_search = [];
    private $translate_replace = [];

    protected function loadTranslation()
    {
        foreach ($this->translate as $key => $value) {
            $this->translate_search[] = $key;
            $this->translate_replace[] = $value;
        }
    }

    protected function mustImport($temp)
    {
        return true;
    }

    protected function convert2products()
    {
        $id = (int) $this->ask('Specify first id?');
        $count = (int) $this->ask('Specify count of records?');

        // load map db => cfields IDs
        $this->loadMapDBCFieldId();

        // load translation
        $this->loadTranslation();

        $temps = DB::table($this->table)->where('id', '>=', $id)->take($count)->get();

        echo "\n";
        $bar = $this->output->createProgressBar($temps->count());
        $bar->start();

        $imported_ids = [];
        $updated_ids = [];
        //dd($temps);
        foreach ($temps as $temp) {
            $bar->advance();


            if ($this->mustImport($temp) === true) {
                $product_ids = array_map(function ($ex) {
                    return $ex->product_id;
                }, DB::table($this->table . '_ex')->where('temp_id', $temp->id)->get()->toArray());

                $product = null;
                if (!count($product_ids)) {
                    // New:
                    $data = [
                        'status' => 'u',
                        'created_by' => 1,
                        'updated_by' => 1,
                        'robots' => 'noindex, follow',
                        'user_id' => 2,
                    ];

                    $data = $this->fillProductData($data, $temp);

                    // check if product exists

                    $product = Product::create($data);
                    DB::table($this->table . '_ex')->insert([
                        'temp_id' => $temp->id,
                        'product_id' => $product->id,
                    ]);

                    $product_ids = [$product->id];
                    $imported_ids[] = $product->id;


                } else {
                    // Exists:
                    $this->updateProductSeo($temp, $product_ids);
                }


                // import images
                if (method_exists($this, 'importProductImages')) {
                    $products = [];

                    if ($product) {
                        $products[] = $product;
                    } else {
                        foreach ($product_ids as $product_id) {
                            $products[] = Product::where('id', $product_id)->first();
                        }
                    }

                    foreach ($products as $product) {
                        //dd($product->images()->count());

                        if (!$product->images()->count()) {
                            $dir = $this->getImagesDirectory($temp);
                            //dd($temp);

                            //dd($dir);
                            if ($dir) {
                                $this->importProductImages($product, $dir);
                            }
                        }
                    }
                }

                //dd($product_ids);

                $this->updateCFields($temp, $product_ids);
                $updated_ids = array_merge($updated_ids, $product_ids);

                //echo "\n\n";
                //dd('Product: ', $product, 'Temp: ', $temp);
            }
        }
        $bar->finish();
        echo "\n\n";

        echo "\nImported: " . count($imported_ids);
        echo "\nProduct Ids: " . join(', ', $imported_ids);
        echo "\nUpdated: " . count($updated_ids);
        echo "\nProduct Ids: " . join(', ', $updated_ids);

        echo "\n\n";
    }

    /**
     * start
     * @throws FileNotFoundException
     */
    private function start()
    {
        if ($this->option('R')) {
            // refresh db
            $this->refreshDB();
        } elseif ($this->option('D')) {
            // duplicate check
            $this->duplicateCheck();
        } elseif ($this->option('C')) {
            // convert to products
            $this->convert2products();
        } else {
            // temp import
            $this->tempImport();
        }
    }

    /**
     * duplicateCheck
     */
    private function duplicateCheck()
    {
        $fileName = $this->duplicateFileName;
        $file = storage_path('app/' . $this->directory . '/' . $fileName);

        if (file_exists($file)) {
            echo "\n";
            $count = DB::table($this->table)->count();
            $bar = $this->output->createProgressBar($count);
            $bar->start();

            if (($handle = fopen($file, "r")) !== false) {
                $head = fgetcsv($handle, 0, "\t");

                while (($record = fgetcsv($handle, 0, ",")) !== false) {
                    $row = DB::table($this->table)->where('url', $record[0])->first();
                    if ($row) {
                        //dd($row);
                        foreach ($record as $i => $link) {
                            if ($i > 0 && $link) {
                                $product_id = (int)str_replace(['https://www.itbazar.com/admin/products/', '/edit'], ['', ''], $link);
                                $temp_id = $row->id;

                                if (!DB::table($this->table . '_ex')
                                    ->where('temp_id', $temp_id)
                                    ->where('product_id', $product_id)->count()) {
                                    DB::table($this->table . '_ex')->insert([
                                        'temp_id' => $temp_id,
                                        'product_id' => $product_id,
                                    ]);
                                }
                            }
                        }
                    }

                    $bar->advance();
                }

                fclose($handle);
            }

            $bar->finish();
        } else {
            echo "\nFile: (" . $fileName . ") not found!";
        }
        echo "\n\n";
    }

    /**
     * @throws FileNotFoundException
     */
    private function refreshDB()
    {
        $user_response = $this->ask('All data will be remove, Are you sure? (yes/no)', 'no');

        if ($user_response === 'yes') {
            Schema::dropIfExists($this->table . '_ex');
            echo "\ntable " . $this->table . "_ex dropped.";
            Schema::dropIfExists($this->table);
            echo "\ntable " . $this->table . " dropped.";

            // create main table
            Schema::create($this->table, function (Blueprint $table) {
                $table->increments('id');

                if (count($this->mapDBObject)) {
                    foreach ($this->mapDBObject as $dbField => $obField) {
                        $table->text($dbField)->nullable();
                    }
                } else {
                    $table->text('url')->nullable();
                }
            });
            echo "\ntable " . $this->table . " created.";

            // create duplicate check table
            Schema::create($this->table . '_ex', function (Blueprint $table) {
                $table->unsignedInteger('temp_id')->index();
                $table->unsignedInteger('product_id')->index();
                $table->foreign('temp_id')->references('id')->on($this->table)->onDelete('restrict');
                $table->foreign('product_id')->references('id')->on('api_products')->onDelete('restrict');
                $table->primary(['temp_id', 'product_id']);
            });
            echo "\ntable " . $this->table . "_ex created.";

            echo "\n\n";

            $this->readMapDBObject();
        } else {
            echo "\n\n Canceled by user!";
            echo "\n\n";
        }
    }

    /**
     * @throws FileNotFoundException
     */
    private function readMapDBObject()
    {
        $files = Storage::disk('local')->files($this->directory);
        $fields = [];
        foreach ($files as $file) {
            $fileinfo = pathinfo($file);

            if (isset($fileinfo['extension']) && $fileinfo['extension'] === 'json') {
                $objects = $this->readJSON($file);

                foreach ($objects as $object) {
                    $this->checkFields($fields, $object);
                }
            }
        }
        ksort($fields);

        echo "\n";
        echo "\nmapDBObject: [\n";
        foreach ($fields as $dbField => $obField) {
            echo "    '" . $dbField . "' => ";
            if (stripos($obField, '[') === 0) {
                echo $obField;
            } else {
                echo "'" . $obField . "'";
            }

            echo ",\n";
        }
        echo ']';
        echo "\n\n";
    }

    /**
     * @param $file
     * @return mixed
     * @throws FileNotFoundException
     */
    private function readJSON($file)
    {
        echo "\nFile: " . $file;
        $content = Storage::disk('local')->get($file);
        $result = json_decode($content, true);
        echo "\nFound: " . count($result) . "\n";
        return $result;
    }

    /**
     * @param $fields
     * @param $object
     * @param null $subFieldName
     */
    private function checkFields(&$fields, $object, $subFieldName = null)
    {
        foreach ($object as $fieldName => $fieldValue) {

            if (is_array($fieldValue) && !$subFieldName) {
                $this->checkFields($fields, $fieldValue, $fieldName);
            } else {
                $newFieldName = $this->cleanDBFieldName($fieldName);

                if ($subFieldName) {
                    $newFieldName = $this->cleanDBFieldName($subFieldName . '_' . $fieldName);
                }

                if (!in_array($newFieldName, $fields)) {
                    if ($subFieldName) {
                        $fields[$newFieldName] = "['" . $subFieldName . "' => '" . $fieldName . "']";
                    } else {
                        $fields[$newFieldName] = $fieldName;
                    }
                }
            }
        }
    }

    /**
     * @param $fieldName
     * @return false|string
     */
    private function cleanDBFieldName($fieldName)
    {
        $result = Str::lower(str_replace(['-', ' ', '&amp;', '(', ')', '.', '/', ':', '#', '*'],
            ['_', '_', 'and', '', '', '', '', '_', 'num', '_'], $fieldName));

        if (strlen($result) > 64) {
            $result = substr($result, 0, 64);
        }

        if ($result === 'id') {
            $result = 'cid';
        }

        return $result;
    }

    /**
     * @param $object
     * @return array
     */
    private function fillData($object)
    {
        $result = [];
        foreach ($this->mapDBObject as $dbField => $obField) {
            if (is_array($obField)) {
                foreach ($obField as $pField => $cField) {
                    $result[$dbField] = $object[$pField][$cField] ?? '';
                    if (is_array($result[$dbField])) {
                        $result[$dbField] = json_encode($result[$dbField]);
                    }
                }
            } else {
                $result[$dbField] = $object[$obField] ?? '';
                if (is_array($result[$dbField])) {
                    $result[$dbField] = json_encode($result[$dbField]);
                }
            }
        }

        return $result;
    }

    /**
     * tempImport
     */
    private function tempImport()
    {
        $files = Storage::disk('local')->files($this->directory);

        $index = 0;
        $dindex = 0;
        $fields = [];
        foreach ($files as $file) {
            $fileinfo = pathinfo($file);

            if (isset($fileinfo['extension']) && $fileinfo['extension'] === 'json') {
                $objects = $this->readJSON($file);

                $kindex = 0;
                foreach ($objects as $object) {
                    if (count($this->mapDBObject)) {
                        if (!DB::table($this->table)->where('url', $object['url'])->count()) {
                            $index++;
                            $kindex++;

                            $data = $this->fillData($object);
                            DB::table($this->table)->insert($data);
                        } else {
                            $record = DB::table($this->table)->where('url', $object['url'])->first();
                            $data = $this->fillData($object);
                            //if ($record->id === 1) {
                                //dd($record);
                            //}
                            //dd($data);
                            DB::table($this->table)->where('id', $record->id)->update($data);
                            //dd($record->id);
                            $dindex++;
                        }
                    }

                    if (($kindex % 5) === 0) {
                        echo ".";
                    }
                }

                echo "\nImported: " . $kindex;
            }
        }

        echo "\n";
        echo "\nDuplicated: " . $dindex;
        echo "\nTotal: " . $index;

        echo "\n\n";


    }

    /**
     * loadMapDBCFieldId
     */
    private function loadMapDBCFieldId()
    {
        $temp = [];
        foreach ($this->mapDBCFieldName as $dbField => $cfieldName) {
            $temp[] = $cfieldName;
        }

        $cfields = CField::select(['id', 'name'])->whereIn('name', $temp)->get();

        foreach ($cfields as $i => $cfield) {
            $this->mapDBCFieldId[$cfield->name] = $cfield->id;
        }
    }

    /**
     * @param $temp
     * @param $product_ids
     */
    private function updateCFields($temp, $product_ids)
    {
        //dd($temp);
        foreach ($product_ids as $i => $product_id) {
            // remove old cfields
            DB::table('api_cfield_product')
                ->where('product_id', $product_id)
                ->delete();

            //dd($product_id);
            // create cfields
            $cfields_value = [];
            foreach ($this->mapDBCFieldName as $dbField => $cfieldName) {
                $cfieldId = $this->mapDBCFieldId[$cfieldName];

                $value = $temp->$dbField;

                $value = str_replace($this->translate_search, $this->translate_replace, $value);

                if (mb_strlen($value) > 0) {
                    $cfields_value[] = [
                        'cfield_id' => $cfieldId,
                        'product_id' => $product_id,
                        'value' => $value,
                    ];
                }
            }

            //dd($cfields_value);
            //dd($this->translate_search, $this->translate_replace, $cfields_value);
            //dd($cfields_value, $this->translate_search, $this->translate_replace);

            DB::table('api_cfield_product')->insert($cfields_value);
            //dd($cfields_value);
            //dd('ok');
        }
    }

    private function importProductImages($product, $dir)
    {
        if (Storage::disk('local')->exists($dir)) {
            $images = Storage::disk('local')->files($dir);

            //dd($images, $dir);
            foreach ($images as $i => $image) {
                $finfo = pathinfo($image);

                $ordering = $i + 1;
                if ($finfo['filename'] === 'thumb') {
                    $ordering = 0;
                }

                // Upload image
                $now = new Carbon(Helper::toGregorian($product->created_at));
                $category = Helper::getTopParentCategory($product);
                $file = Str::slug($product->title) . '.jpg';
                $path = $category->slug . '/' . $now->format('Y') . '/' . $now->format('m');
                $fileName = Helper::secureImage($image, 'public/' . $path . '/' . $file);

                //dd($fileName);
                // Create record in database
                $file = File::create([
                    'fileable_id' => $product->id,
                    'fileable_type' => 'product',
                    'path' => $path . '/' . $fileName,
                    'alt' => $product->name,
                    'title' => $product->name,
                    'ordering' => $ordering,
                ]);

                // Make thumbnails
                Helper::makeThumbnails('app/public/' . $path . '/' . $fileName, File::$sizes['product']);

                // upload images to cdn
                Helper::copyFileFromPublicToCDN($file, true);
            }
        }
    }

    /**
     * @param $object
     * @return null
     */
    protected function getImagesDirectory($object)
    {
        return null;
    }

    protected function updateProductSeo($object, $product_ids)
    {

    }

}


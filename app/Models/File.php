<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ModelCheckHiddenTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;

/**
 * Class File
 * @package App
 */
class File extends Model
{

    use UserActionsObserverableTrait;
    use ModelCheckHiddenTrait;

    protected $table = 'api_files';
    protected $fillable = [
        'fileable_id', 'fileable_type', 'path', 'link',
        'link_target', 'alt', 'title', 'rel', 'ordering', 'type',
        'status', 'description', 'rgb', 'checked_at', 'created_at'
    ];
    protected array $hidden_public = [
        'id',
        'fileable_id',
        'fileable_type',
        'path',
        'title',
        'alt',
    ];

    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if (in_array($sort, [
            'path', 'link',
            'link_target', 'alt', 'title', 'rel', 'ordering', 'type',
            'status', 'description', 'rgb', 'checked_at', 'created_at'
        ])) {
            $query->orderBy($sort, $direction);
        }
    }

    public function scopeFilter($query)
    {
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != '') {
            $query->where(function ($q) use ($queryString) {
                $q->where('path', 'like', '%' . $queryString . '%')
                    ->orWhere('title', 'like', '%' . $queryString . '%')
                    ->orWhere('alt', 'like', '%' . $queryString . '%');
            });
        }

        $fileAbleType = request('fileable_type');
        if (isset($fileAbleType) && trim($fileAbleType) != '') {
            $query->where('fileable_type', $fileAbleType);
        }
        $fileAbleId = request('fileable_id');
        if (isset($fileAbleId) && trim($fileAbleId) != '') {
            $query->where('fileable_id', $fileAbleId);
        }

    }

    protected $appends = ['url'];
    public static array $sizes = [
        // modified at 2019-07-20
        'content' => [
            'o' => [700, 0],      // original
            'm' => [342, 0],      // medium
            's' => [303, 0],      // small
            't' => [150, 0],       // tiny
            'i' => [75, 0],        // icon
        ],
        'product' => [
            //'o' => [0, 0],        // original

            '1x' => [600, 550],     // 1x
            '2x' => [1200, 1100],   // 2x
            '1-5x' => [900, 825],   // 1-5x

            'm' => [290, 266],      // medium       // 328 x 301
            'm-2x' => [580, 532],                   // 656 x 601
            'm-1-5x' => [435, 399],                 // 492 x 451

            's' => [164, 150],      // small
            's-2x' => [328, 300],
            's-1-5x' => [246, 225],

            't' => [98, 90],        // tiny         // 70 x 64
            't-2x' => [196, 180],                   // 140 x 128
            't-1-5x' => [147, 135],                 // 105 x 96

            'i' => [49, 45],        // icon
        ],
        'guaranty' => [
            //'o' => [?, ?],        // original
            'm' => [290, 266],      // medium
            's' => [164, 150],      // small
            't' => [98, 90],        // tiny
            'i' => [49, 45],        // icon
        ],
        'category' => [
            //'o' => [?, ?],        // original
            'm' => [290, 266],      // medium
            's' => [164, 150],      // small
            't' => [98, 90],        // tiny
            'i' => [49, 45],        // icon
        ],
        'module' => [
            //'o' => [?, ?],        // original
            'm' => [290, 266],      // medium
            's' => [164, 150],      // small
            't' => [98, 90],        // tiny
            'i' => [49, 45],        // icon
        ],
        'seller' => [
            //'o' => [?, ?],        // original
            'm' => [290, 266],      // medium
            's' => [164, 150],      // small
            't' => [98, 90],        // tiny
            'i' => [49, 45],        // icon
        ],
        'user' => [
            //'o' => [?, ?],        // original
            'm' => [290, 266],      // medium
            's' => [164, 150],      // small
            't' => [98, 90],        // tiny
            'i' => [49, 45],        // icon
        ],


        // modified at 2020-08-04
        'slideshow' => [
            'xx' => [956, 412],      // desktop-xx
            'el' => [823, 355],      // desktop-el
            'xl' => [730, 315],      // desktop-xl
            'lg' => [610, 263],      // desktop-lg
            'md' => [690, 297],      // tablet
            'sm' => [510, 220],      // mobile
            'tm' => [330, 142],      // mobile
            'im' => [330, 142],      // mobile
        ],

        // modified at 2020-08-10
        'specialsuggestion' => [
            'mu' => [199, 142],
            'si' => [422, 301],
        ],

        'banner' => [
            'xx-h' => [463, 150],       // desktop-xx homepage
            'el-h' => [396, 128],       // desktop-el homepage
            'xl-h' => [350, 113],       // desktop-xl homepage
            'lg-h' => [290, 94],        // desktop-lg homepage
            'md-h' => [330, 107],       // tablet homepage
            'sm-h' => [510, 165],       // mobile homepage
            'tm-h' => [330, 107],       // mobile homepage
            'im-h' => [330, 107],       // mobile homepage

            'xx-p' => [710, 140],       // desktop-xx productpage
            'el-p' => [396, 78],        // desktop-el productpage
            'xl-p' => [350, 69],        // desktop-xl productpage
            'lg-p' => [290, 57],        // desktop-lg productpage
            'md-p' => [330, 65],        // tablet productpage
            'sm-p' => [510, 101],       // mobile productpage
            'tm-p' => [330, 65],        // mobile productpage
            'im-p' => [330, 65],        // mobile productpage
        ],
    ];

    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();
        static::deleting(function ($file) {
            if ($file->fileable_type == 'ad') {
                $pathInfo = pathinfo($file->path);
                if (Storage::disk('ftp')->exists($file->path)) {
                    Storage::disk('ftp')->delete($file->path);
                }
                $sizes = Ad::SIZES;
                foreach ($sizes as $sizeKey => $sizeValue) {
                    $image = $pathInfo['filename'] . '-' . $sizeKey;
                    $image = str_replace($pathInfo['filename'], $image, $file->path);
                    if (Storage::disk('public')->exists($image)) {
                        Storage::disk('public')->delete($image);
                    }
                }
            }
        });
    }

    /**
     * @param string $type
     * @return string
     */
    private function getImageByType(string $type = 'md'): string
    {
        $path = str_replace('.', '[dot]', $this->path);
        $pathInfo = pathinfo($path);
        $path = str_replace('[dot]', '.', $pathInfo['dirname']);
        $fileName = str_replace('[dot]', '.', $pathInfo['filename']);

        $fileName = $fileName . '-' . $type;

        $ftp = 'https://' . config('filesystems.disks.ftp.host');
        return $ftp . '/' . $path . '/' . $fileName;
    }

    /**
     * @return string
     */
    public function getNoImageAttribute(): string
    {
        return '/storage/images/placeholder2.png';
    }

    /**
     * @return string
     */
    public function getImageOriginalAttribute(): string
    {
        $ftp = 'https://' . config('filesystems.disks.ftp.host');
        return $ftp . '/' . $this->path;
    }


    /**
     * @return MorphTo
     */
    public function fileable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return string[]
     */
    private function getProductUrlAttribute(): array
    {

        if (stripos($this->attributes['path'], 'https://') === 0) {
            $original = $this->attributes['path'];
        } else {
            $original = 'https://images.itbazar.com/' . $this->attributes['path'];
        }

        $info = pathinfo($original);

        $d = $info['dirname'];
        $f = $info['filename'];
        return [
            'original' => $d . '/' . $f . '-1x.jpg',
            'original_2x' => $d . '/' . $f . '-2x.jpg',
            'original_1_5x' => $d . '/' . $f . '-1-5x.jpg',

            'medium' => $d . '/' . $f . '-m.jpg',
            'medium_2x' => $d . '/' . $f . '-m-2x.jpg',
            'medium_1_5x' => $d . '/' . $f . '-m-1-5x.jpg',

            'small' => $d . '/' . $f . '-s.jpg',
            'small_2x' => $d . '/' . $f . '-s-2x.jpg',
            'small_1_5x' => $d . '/' . $f . '-s-1-5x.jpg',

            'tiny' => $d . '/' . $f . '-t.jpg',
            'tiny_2x' => $d . '/' . $f . '-t-2x.jpg',
            'tiny_1_5x' => $d . '/' . $f . '-t-1-5x.jpg',

            'icon' => $d . '/' . $f . '-i.jpg',

            'original_webp' => $d . '/' . $f . '-1x.webp',
            'original_webp_2x' => $d . '/' . $f . '-2x.webp',
            'original_webp_1_5x' => $d . '/' . $f . '-1-5x.webp',

            'medium_webp' => $d . '/' . $f . '-m.webp',
            'medium_webp_2x' => $d . '/' . $f . '-m-2x.webp',
            'medium_webp_1_5x' => $d . '/' . $f . '-m-1-5x.webp',

            'small_webp' => $d . '/' . $f . '-s.webp',
            'small_webp_2x' => $d . '/' . $f . '-s-2x.webp',
            'small_webp_1_5x' => $d . '/' . $f . '-s-1-5x.webp',

            'tiny_webp' => $d . '/' . $f . '-t.webp',
            'tiny_webp_2x' => $d . '/' . $f . '-t-2x.webp',
            'tiny_webp_1_5x' => $d . '/' . $f . '-t-1-5x.webp',

            'icon_webp' => $d . '/' . $f . '-i.webp',
        ];
    }


    /**
     * @return array
     */
    private function getBannerUrlAttribute(): array
    {
        if (config('app.debug')) {
            $original = 'https://www.itbazar.com/uploadfiles/' . $this->attributes['path'];
        } else {
            $original = url('uploadfiles/' . $this->attributes['path']);
        }

        $info = pathinfo($original);

        $temp = $info['dirname'] . '/' . $info['filename'] . '{var}' . $info['extension'];

        $sizes = ['xx', 'el', 'xl', 'lg', 'md', 'sm', 'tm', 'im'];
        foreach ($sizes as $size) {
            $result[$size] = str_replace('{var}', '-' . $size . '.', $temp);
        }

        $result['o'] = str_replace('{var}', '.', $temp);

        return $result;
    }

    /**
     * @return array|string[]
     */
    public function getCompletePathAttribute(): array
    {
        if (!isset($this->attributes['path'])) {
            return [
                'original' => '',
                'medium' => '',
                'small' => '',
                'tiny' => '',
                'icon' => '',
            ];
        }

        $original = storage_path('app/public/' . $this->attributes['path']);
        $info = pathinfo($original);

        if ($info['extension'] === 'gif') {
            $result = [
                'original' => $original,
                'medium' => $original,
                'small' => $original,
                'tiny' => $original,
                'icon' => $original,
            ];
        } else {
            $fileName = $info['dirname'] . '/' . $info['filename'];
            $result = [
                'original' => $original,
                'medium' => $fileName . '-m.' . $info['extension'],
                'small' => $fileName . '-s.' . $info['extension'],
                'tiny' => $fileName . '-t.' . $info['extension'],
                'icon' => $fileName . '-i.' . $info['extension'],
            ];
        }

        $this->attributes['complete_path'] = $result;
        return $this->attributes['complete_path'];
    }

    public function setUrlAttribute($value)
    {
        $this->attributes['url']['p'] = $value;
    }

    /**
     * @return array
     */
    public function getUrlAttribute(): array
    {
        if ($this->attributes['fileable_type'] == 'ad') {
            if (!isset($this->attributes['path'])) {
                return [
                    'jpg' => [
                        'xlarge' => $this->no_image,
                        'large' => $this->no_image,
                        'medium' => $this->no_image,
                        'small' => $this->no_image,
                        'tiny' => $this->no_image,
                        'icon' => $this->no_image,
                    ],
                    'webp' => [
                        'xlarge' => $this->no_image,
                        'large' => $this->no_image,
                        'medium' => $this->no_image,
                        'small' => $this->no_image,
                        'tiny' => $this->no_image,
                        'icon' => $this->no_image,
                    ],
                ];
            }

            $xlarge = $this->getImageByType('xl');
            $large = $this->getImageByType('lg');
            $medium = $this->getImageByType('md');
            $small = $this->getImageByType('sm');
            $tiny = $this->getImageByType('tm');
            $icon = $this->getImageByType('im');

            return [
                'jpg' => [
                    'xlarge' => $xlarge . '.jpg',
                    'xlarge2x' => $xlarge . '-2x.jpg',
                    'large' => $large . '.jpg',
                    'large2x' => $large . '-2x.jpg',
                    'medium' => $medium . '.jpg',
                    'medium2x' => $medium . '-2x.jpg',
                    'small' => $small . '.jpg',
                    'small2x' => $small . '-2x.jpg',
                    'tiny' => $tiny . '.jpg',
                    'tiny2x' => $tiny . '-2x.jpg',
                    'icon' => $icon . '.jpg',
                    'icon2x' => $icon . '-2x.jpg',
                ],
                'webp' => [
                    'xlarge' => $xlarge . '.webp',
                    'xlarge2x' => $xlarge . '-2x.webp',
                    'large' => $large . '.webp',
                    'large2x' => $large . '-2x.webp',
                    'medium' => $medium . '.webp',
                    'medium2x' => $medium . '-2x.webp',
                    'small' => $small . '.webp',
                    'small2x' => $small . '-2x.webp',
                    'tiny' => $tiny . '.webp',
                    'tiny2x' => $tiny . '-2x.webp',
                    'icon' => $icon . '.webp',
                    'icon2x' => $icon . '-2x.webp',
                ],
            ];
        } else if ($this->attributes['fileable_type'] == 'it-takhfif') {
            if (config('app.debug')) {
                $original = 'https://www.itbazar.com/uploadfiles/' . $this->attributes['path'];
            } else {
                $original = url('uploadfiles/' . $this->attributes['path']);
            }

            $info = pathinfo($original);

            return [
                'jpg' => [
                    '1x' => $info['dirname'] . '/' . $info['filename'] . '-1x.jpg',
                    '1-5x' => $info['dirname'] . '/' . $info['filename'] . '-1-5x.jpg',
                    '2x' => $info['dirname'] . '/' . $info['filename'] . '-2x.jpg',
                    'im' => $info['dirname'] . '/' . $info['filename'] . '-im.jpg',
                    'tm' => $info['dirname'] . '/' . $info['filename'] . '-tm.jpg',
                ],
                'webp' => [
                    '1x' => $info['dirname'] . '/' . $info['filename'] . '-1x.webp',
                    '1-5x' => $info['dirname'] . '/' . $info['filename'] . '-1-5x.webp',
                    '2x' => $info['dirname'] . '/' . $info['filename'] . '-2x.webp',
                    'im' => $info['dirname'] . '/' . $info['filename'] . '-im.webp',
                    'tm' => $info['dirname'] . '/' . $info['filename'] . '-tm.webp',
                ]
            ];
        } else {
            if (!isset($this->attributes['path'])) {
                return [
                    'original' => '',
                    'medium' => '',
                    'small' => '',
                    'tiny' => '',
                    'icon' => '',
                ];
            }

            // product
            if ($this->attributes['fileable_id'] && $this->attributes['fileable_type'] === 'product') {
                return $this->getProductUrlAttribute();
            }

            // banners
            if ($this->attributes['fileable_id'] && $this->attributes['fileable_type'] === 'module' &&
                $this->fileable && $this->fileable->bannerService) {
                return $this->getBannerUrlAttribute();
            }
            if (config('app.debug')) {
                $original = 'https://www.itbazar.com/uploadfiles/' . $this->attributes['path'];
            } else {
                $original = url('uploadfiles/' . $this->attributes['path']);
            }

            $info = pathinfo($original);

            if ($info['extension'] === 'gif') {
                $medium = $small = $tiny = $icon = $original;
            } else {
                $medium = $info['dirname'] . '/' . $info['filename'] . '-m.' . $info['extension'];
                $small = $info['dirname'] . '/' . $info['filename'] . '-s.' . $info['extension'];
                $tiny = $info['dirname'] . '/' . $info['filename'] . '-t.' . $info['extension'];
                $icon = $info['dirname'] . '/' . $info['filename'] . '-i.' . $info['extension'];

                if ($this->attributes['fileable_id']) {
                    switch ($this->attributes['fileable_type']) {
                        case 'guaranty':
                            break;
                        case 'product':
                            $original = $info['dirname'] . '/' . $info['filename'] . '.' . $info['extension'];
                            break;
                        case 'category':
                        case 'content':
                        case 'module':
                        case 'seller':
                        case 'specialsuggestion':
                            if ($this->attributes['fileable_id'] &&
                                $this->attributes['fileable_type'] === 'module' &&
                                $this->fileable &&
                                $this->fileable->widget &&
                                $this->fileable->widget->widgettype &&
                                $this->fileable->widget->widgettype->name === 'slideshow') {
                                $original = $info['dirname'] . '/' . $info['filename'] . '-o.' . $info['extension'];
                            }
                            if ($this->attributes['fileable_type'] === 'content') {
                                $original = $info['dirname'] . '/' . $info['filename'] . '-o.' . $info['extension'];
                            }
                            break;
                    }
                }
            }

            if ($this->attributes['fileable_id'] &&
                $this->attributes['fileable_type'] === 'module' &&
                $this->fileable &&
                $this->fileable->widget &&
                $this->fileable->widget->widgettype &&
                $this->fileable->widget->widgettype->name === 'slideshow') {
                $temp = $info['dirname'] . '/' . $info['filename'] . '{var}' . $info['extension'];
                $result = ['o' => $original];
                foreach (self::$sizes['slideshow'] as $index => $size) {
                    $result[$index] = str_replace('{var}', '-' . $index . '.', $temp);
                }
            } else if ($this->attributes['fileable_type'] === 'specialsuggestion') {
                $temp = $info['dirname'] . '/' . $info['filename'] . '{var}' . $info['extension'];
                $result = ['o' => $original];
                foreach (self::$sizes['specialsuggestion'] as $index => $size) {
                    $result[$index] = str_replace('{var}', '-' . $index . '.', $temp);
                }
            } else {
                $result = [
                    'original' => $original,
                    'medium' => $medium,
                    'small' => $small,
                    'tiny' => $tiny,
                    'icon' => $icon,
                ];
            }


            if ($this->attributes['fileable_type'] === 'module' &&
                $this->fileable &&
                $this->fileable->bannerService) {
                $temp = $info['dirname'] . '/' . $info['filename'] . '{var}' . $info['extension'];
                $result['o'] = $original;
                foreach (self::$sizes['banner'] as $index => $size) {
                    $result[$index] = str_replace('{var}', '-' . $index . '.', $temp);
                }
            }

            $this->attributes['url'] = $result;
            return $this->attributes['url'];
        }
    }

    /**
     * @return string
     */
    public function getFullPathAttribute(): string
    {
        $this->attributes['full_path'] = Setting::get('cdn.path') . DIRECTORY_SEPARATOR . $this->path;
        return $this->attributes['full_path'];
    }

    /**
     * @return string
     */
    public function getHashidAttribute(): string
    {
        return Hashids::connection('files')->encode($this->attributes['id']);
    }

    public function move($oldpath, $newpath)
    {
        $info_old = pathinfo($oldpath);
        $info_new = pathinfo($newpath);

        $index = '';
        do {
            $newpath = $info_new['dirname'] . '/' .
                $info_new['filename'] . ($index ? '-' . $index : '') . '.' . $info_new['extension'];
            $index = (int)$index + 1;
        } while (Storage::exists('public/' . $newpath));

        $type = 'product';

        if (Storage::exists('public/' . $oldpath)) {
            Storage::move('public/' . $oldpath, 'public/' . $newpath);

            // Remove thumbnails
            $thumbs = [];
            foreach (File::$sizes[$type] as $i => $n) {
                $thumbs[] = 'public/' . $info_old['dirname'] . '/' . $info_old['filename'] . '-' . $i . '.' . $info_old['extension'];
            }

            //dd($thumbs);
            Storage::delete($thumbs);
        }


        // Update
        $this->path = $newpath;
        $this->save();


        // Make thumbnails
        Helper::makeThumbnails('app/public/' . $newpath, File::$sizes[$type]);
    }

    /**
     * @return void
     */
    public function duplicateImages(): void
    {
        $oldpath = $this->path;
        $info = pathinfo($oldpath);


        $index = '';
        do {
            $newpath = $info['dirname'] . '/' .
                $info['filename'] . ($index ? '-' . $index : '') . '.' . $info['extension'];
            $index = (int)$index + 1;
        } while (Storage::exists('public/' . $newpath));


        if (Storage::exists('public/' . $oldpath)) {
            Storage::copy('public/' . $oldpath, 'public/' . $newpath);
        }

        // Update
        $this->path = $newpath;
        $this->save();

        // Make thumbnails
        if ($this->fileable_type === 'specialsuggestion') {
            $type = 'module';
        }

        $fileExt = $info['extension'];
        if ($fileExt !== 'gif') {
            Helper::makeThumbnails('app/public/' . $newpath, File::$sizes[$type]);
        }
    }


}

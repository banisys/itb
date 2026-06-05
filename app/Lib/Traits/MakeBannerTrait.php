<?php

namespace App\Lib\Traits;

use App\Models\File;
use App\Models\ItTakhfifBanner;
use App\Models\TopBanner;
use FFMpeg\Format\Video\X264;
use FFMpeg\Coordinate\Dimension;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

/**
 * Trait MakeBannerTrait
 * @package App\Lib\Traits
 */
trait MakeBannerTrait
{

    protected array $banner_sizes = [
        // slideshow
        'position-8' => [
            'ratio' => 2.32,
            'widths' => [
                'xx' => 956,
                'el' => 823,
                'xl' => 730,
                'lg' => 610,
                'md' => 690,
                'sm' => 510,
                'tm' => 330,
                'im' => 330,
            ]
        ],


        // home page
        'position-10' => [
            'ratio' => 3.09,
            'widths' => [
                'xx' => 463,
                'el' => 396,
                'xl' => 350,
                'lg' => 290,
                'md' => 330,
                'sm' => 510,
                'tm' => 330,
                'im' => 330,
            ],
        ],

        // old
        'position-12' => [
            'ratio' => 1.58,
            'widths' => [
                'xx' => 272,
                'el' => 272,
                'xl' => 272,
                'lg' => 272,
                'md' => 272,
                'sm' => 247,
                'tm' => 157,
                'im' => 157,
            ],

        ],


        // Product & Category & Guaranty & List Pages (top banner)
        'position-14' => [
            'ratio' => 5.07,
            'widths' => [
                'xx' => 710,
                'el' => 610,
                'xl' => 540,
                'lg' => 450,
                'md' => 330,
                'sm' => 510,
                'tm' => 330,
                'im' => 330,
            ],

        ],


        // Product & Category & Guaranty & List Pages (side banner)
        'position-15' => [
            'ratio' => 3.33,
            'widths' => [
                'xx' => 400,
            ],
            'old-ratio' => 3.33,
            'old-widths' => [
                'o' => 400,
            ],
        ],

        // old
        'position-17' => [
            'ratio' => 0.5,
            'widths' => [
                'xx' => 120,
            ],
            'old-ratio' => 0.5,
            'old-widths' => [
                'o' => 120,
            ],
        ],

        // old
        'position-18' => [
            'ratio' => 2,
            'widths' => [
                'xx' => 240,
            ],
            'old-ratio' => 2,
            'old-widths' => [
                'o' => 240,
            ],
        ],

        // old
        'position-19' => [

            'ratio' => 5.07,
            'widths' => [
                'xx' => 710,
                'el' => 610,
                'xl' => 540,
                'lg' => 450,
                'md' => 330,
                'sm' => 510,
                'tm' => 330,
                'im' => 330,
            ],
        ],

        'it-takhfif' => [
            'ratio' => 1.333333333,  # 4/3
            'widths' => [
                '1x' => 213,
                '1-5x' => 320,
                '2x' => 427,
                'im' => 67,
                'tm' => 200,
            ],
        ]
    ];


    /**
     * @param $position
     * @param UploadedFile $file
     * @param string $dir
     * @return array
     */
    public function makeBanner($position, UploadedFile $file, string $dir = 'banners'): array
    {
        $file_name = '';
        $extension = 'jpg';
        $method = 'makeBannerPicture';

        switch ($file->getMimeType()) {
            case 'image/gif':
            case 'video/mp4':
                $extension = 'mp4';
                $method = 'makeBannerVideo';
                break;
        }


        // get file_name
        $ret = $this->getFileName($file, $extension, $position);


        // upload original file
        $file->storeAs('public/' . $dir, $ret['full']);


        // make banner
        $file_name = $this->$method($position, $ret, $dir);

        // remove original file
        //Storage::delete('public/' . $dir . '/' . $ret['full']);

        return [
            'file_name' => $file_name,
            'type' => ($extension === 'mp4') ? 'video' : 'picture',
        ];
    }

    /**
     * @param UploadedFile $file
     * @param $extension
     * @param $position
     * @return array
     */
    private function getFileName(UploadedFile $file, $extension, $position): array
    {
        $file_ext = Str::lower($file->getClientOriginalExtension());
        $now = now();
        $file_name = Str::lower(md5($file->getClientOriginalExtension() . '-' . $now->timestamp));
        return [
            'name' => $file_name,
            'extension' => $file_ext,
            'full' => $file_name . '.' . $file_ext,
        ];
    }

    /**
     * @param UploadedFile $file
     * @param $extension
     * @param $position
     * @return array
     *
     * @deprecated
     */
    private function getFileName1(UploadedFile $file, $extension, $position): array
    {
        $s = ['.' . $file->getClientOriginalExtension(), '-itbazar.com'];
        $r = ['', ''];
        $file_name = Str::slug(str_replace($s, $r, $file->getClientOriginalName()));
        $file_ext = Str::lower($file->getClientOriginalExtension());


        if (isset($this->banner_sizes[$position]['widths'])) {
            foreach ($this->banner_sizes[$position]['widths'] as $postfix => $with) {
                break;
            }
        } else if (isset($this->banner_sizes[$position]['old-widths'])) {
            foreach ($this->banner_sizes[$position]['old-widths'] as $postfix => $with) {
                break;
            }
        }

        // Check if file exists then rename it
        $info = pathinfo(storage_path('app/public/banners/' . $file_name . '-itbazar.com-' . $postfix . '.' . $extension));
        $index = 0;
        do {
            $newfile = $info['dirname'] . DIRECTORY_SEPARATOR . $file_name . ($index ? '-' . $index : '') . '-itbazar.com-' . $postfix . '.' . $extension;
            $index = (int)$index + 1;
        } while (file_exists($newfile));

        $file_name = $file_name . (($index - 1) > 0 ? '-' . ($index - 1) : '');
        return [
            'name' => $file_name,
            'extension' => $file_ext,
            'full' => $file_name . '.' . $file_ext,
        ];
    }

    /**
     * @param $position
     * @param array $file
     * @param string $dir
     * @return string
     */
    private function makeBannerPicture($position, Array $file, string $dir = 'banners'): string
    {
        $make = function ($widths, $ratio) use ($file, $dir) {
            foreach ($widths as $device => $width) {
                $im = ImageManager::gd()->read(storage_path('app/public/' . $dir . '/' . $file['full']));
                $im->resize($width, (int)($width / $ratio));
                $im->save(storage_path('app/public/' . $dir . '/' . $file['name'] . '-itbazar.com-' . $device . '.jpg'));
            }
        };

        // make all sizes
        $ratio = $this->banner_sizes[$position]['ratio'];
        $widths = $this->banner_sizes[$position]['widths'];
        $make($widths, $ratio);

        if (isset($this->banner_sizes[$position]['old-widths'])) {
            $ratio = $this->banner_sizes[$position]['old-ratio'];
            $widths = $this->banner_sizes[$position]['old-widths'];
            $make($widths, $ratio);
        }

        return $file['name'] . '-' . 'itbazar.com.jpg';
    }

    /**
     * @param $position
     * @param array $file
     * @param string $dir
     * @return string
     */
    private function makeBannerVideo($position, Array $file,string $dir = 'banners'): string
    {
        $lowBitrateFormat = (new X264)->setKiloBitrate(40);
        $lowBitrateFormat->setAdditionalParameters(['-pix_fmt', 'yuv420p']);


        // make resized banners
        $make = function ($widths, $ratio) use ($lowBitrateFormat, $file) {
            $max_width = 0;
            $max_device = '';
            foreach ($widths as $device => $width) {
                if (in_array($device, ['xx', 'o'])) {
                    \ProtoneMedia\LaravelFFMpeg\Support\FFMpeg::fromDisk('local')
                        ->open('public/banners/' . $file['full'])
                        ->addFilter(function ($filters) use ($width, $ratio) {
                            $filters->resize(new Dimension($width, (int)($width / $ratio)));
                        })
                        ->export()
                        ->toDisk('local')
                        ->inFormat($lowBitrateFormat)
                        ->save('public/banners/' . $file['name'] . '-' . $device . '.mp4');


                    if ($max_width < $width) {
                        $max_width = $width;
                        $max_device = $device;
                    }
                }
            }

            return ['max_width' => $max_width, 'max_device' => $max_device];
        };


        // make poster file
        $makePoster = function ($width, $device, $ratio) use ($file) {
            \ProtoneMedia\LaravelFFMpeg\Support\FFMpeg::fromDisk('local')
                ->open('public/banners/' . $file['full'])
                ->getFrameFromSeconds(1)
                ->addFilter(function ($filters) use ($width, $ratio) {
                    $filters->resize(new Dimension($width, (int)($width / $ratio)));
                })
                ->export()
                ->toDisk('local')
                ->save('public/banners/' . $file['name'] . '-poster-' . $device . '.jpg');


            $im = ImageManager::gd()->read(storage_path('app/public/banners/' . $file['full']));
            $im->resize($width, (int)($width / $ratio));
            $im->save(storage_path('app/public/banners/' . $file['name'] . '-poster-' . $device . '.jpg'));
        };


        // make all sizes
        if (isset($this->banner_sizes[$position]['widths'])) {
            $ratio = $this->banner_sizes[$position]['ratio'];
            $widths = $this->banner_sizes[$position]['widths'];
            $ret = $make($widths, $ratio);
            $makePoster($ret['max_width'], $ret['max_device'], $ratio);
        }

        if (isset($this->banner_sizes[$position]['old-widths'])) {
            $ratio = $this->banner_sizes[$position]['old-ratio'];
            $widths = $this->banner_sizes[$position]['old-widths'];
            $ret = $make($widths, $ratio);
            $makePoster($ret['max_width'], $ret['max_device'], $ratio);
        }


        return $file['name'] . '.mp4';
    }

    /**
     * @param $position
     * @param $file
     * @param string $dir
     */
    public function createWebps($position, $file,string $dir = 'banners'): void
    {
        $file = str_replace('-itbazar.com', '', $file);
        $path = 'app/public/' . $dir . '/';
        $original = storage_path($path . $file);
        $info = pathinfo($original);
        $file_name = $info['filename'];
        $full_path = $info['dirname'];

        foreach ($this->banner_sizes['it-takhfif']['widths'] as $prefix => $width) {
            $im = ImageManager::gd()->read($original);

            $w = $width;
            $h = $width / $this->banner_sizes['it-takhfif']['ratio'];
            $im->resize($w, $h);
            $imagepath = $full_path . '/' . $file_name . '-itbazar.com-' . $prefix . '.webp';
            $im->save($imagepath);
        }
    }

    /**
     * @param ItTakhfifBanner $itTakhfifBanner
     * @param null $file
     */
    public function makeBannerItTakhfif(ItTakhfifBanner $itTakhfifBanner, $file = null): void
    {
        // Upload and make banner
        $fileSpec = [];
        if ($file !== null) {
            $fileSpec = $this->makeBanner('it-takhfif', $file, 'it-takhfif-banners');
            $this->createWebps('it-takhfif', $fileSpec['file_name'], 'it-takhfif-banners');
        }

        // Create or update file record
        $fileRec = File::where('fileable_id', $itTakhfifBanner->id)->where('fileable_type', 'it-takhfif')->first();
        if (!$fileRec) {
            // New file
            $fileRecData = [
                'fileable_id' => $itTakhfifBanner->id,
                'fileable_type' => 'it-takhfif',
                'path' => 'it-takhfif-banners/' . $fileSpec['file_name'],
                'link' => $itTakhfifBanner->link_image,
                'link_target' => '_blank',
                'alt' => $itTakhfifBanner->title,
                'title' => $itTakhfifBanner->title,
                'rel' => 'nofollow noopener',
                'type' => 'picture',
            ];

            File::create($fileRecData);
        } else {
            $fileRecData = [
                'link' => $itTakhfifBanner->link_image,
                'alt' => $itTakhfifBanner->title,
                'title' => $itTakhfifBanner->title,
            ];

            if (isset($fileSpec['file_name'])) {
                $fileRecData['path'] = 'it-takhfif-banners/' . $fileSpec['file_name'];
            }

            $fileRec->update($fileRecData);
        }
    }

    /**
     * @param $position
     * @param $file
     * @param $dir
     * @return string
     */
    public function createTopBannerWebps($position, $file, $dir = 'top-banners'): string
    {
        $file = str_replace('-itbazar.com', '', $file);
        $path = 'app/public/' . $dir . '/';
        $original = storage_path($path . $file);
        $info = pathinfo($original);
        $file_name = $info['filename'];
        $full_path = $info['dirname'];
        $im = ImageManager::gd()->read($original);
        $imagepath = $full_path . '/' . $file_name . '-itbazar.com.webp';
        $im->save($imagepath);
        return $file_name . '-' . 'itbazar.com.webp';
    }
    private function makeTopBanner($desktopFile,$mobileFile,TopBanner $topBanner = null): array
    {
        $basePath = 'app/public/top-banners/'.$topBanner->id.'/';
        $data = [];
        // upload original file
        if ($desktopFile){
            if ($topBanner->desktop_jpg_url){
                @unlink(storage_path($basePath.$topBanner->desktop_jpg_url));
                @unlink(storage_path($basePath.$topBanner->desktop_webp_url));
            }
            $desktopInfo = $this->saveTopBannerImage($desktopFile,$topBanner->id,'d');
            $data['desktop_jpg_url'] = $desktopInfo['jpg'];
            $data['desktop_webp_url'] = $desktopInfo['webp'];
        }
        if ($mobileFile){
            if ($topBanner->mobile_jpg_url){
                @unlink(storage_path($basePath.$topBanner->mobile_jpg_url));
                @unlink(storage_path($basePath.$topBanner->mobile_webp_url));
            }
            $mobileInfo = $this->saveTopBannerImage($mobileFile,$topBanner->id,'m');
            $data['mobile_jpg_url'] = $mobileInfo['jpg'];
            $data['mobile_webp_url'] = $mobileInfo['webp'];
        }
        return $data;
    }
    private function saveTopBannerImage(UploadedFile $file,$topBannerId,$type): array
    {
        $extension = 'jpg';
        $position = 'top-banner';
        $path = 'public/top-banners/'.$topBannerId.'/';
        $ret = $this->getFileName($file, $extension, $position);
        $jpgFilename = $type.$ret['name'] . '-' . 'itbazar.com.jpg';
        $webpFilename = $type.$ret['name'] . '-' . 'itbazar.com.webp';
        $file->storeAs($path, $jpgFilename);
        $file->storeAs($path, $webpFilename);
        return [
            'jpg' => $jpgFilename,
            'webp' => $webpFilename
        ];
    }
}

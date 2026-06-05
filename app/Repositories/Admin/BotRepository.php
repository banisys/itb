<?php
namespace App\Repositories\Admin;

use App\Models\PythonBot;
use App\Repositories\Base\BaseRepository;

/**
 * Class BotRepository
 * @package App\Repositories\Admin
 */
class BotRepository extends BaseRepository
{

    /**
     * BotRepository constructor.
     * @param PythonBot $model
     */
    public function __construct(PythonBot $model)
    {
        parent::__construct($model);
    }

}

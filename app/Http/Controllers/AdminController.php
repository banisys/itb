<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckActive;
use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\CheckForceLogout;
use App\Http\Middleware\CheckLockDashboard;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;

class AdminController extends Controller
{

    /**
     * @var
     */
    protected $model;
    /**
     * @var
     */
    protected $route;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', CheckForceLogout::class, CheckAdmin::class, CheckActive::class, CheckLockDashboard::class]);
    }

    /**
     * @return array
     * @throws AuthorizationException
     */
    public function create()
    {
        // Check authorization
        $this->authorize('create', $this->model);

        return [];
    }

    /**
     * @param $id
     * @return array
     * @throws AuthorizationException
     */
    public function editData($id)
    {
        // Check authorization
        $this->authorize('update', $this->model);


        $varname = strtolower(explode('\\', $this->model)[2]);
        $item = $this->model::findOrFail($id);

        return [$varname => $item];
    }

    protected function redirect($request, $id, $new = false)
    {
        $msg = 'Item updated successfully.';
        if ($new)
            $msg = 'Item created successfully.';

        $r = function ($p) use ($msg) {
            return redirect()->route($p[0], $p[1])->with('success', $msg);
        };

        $i = $request->input('save');
        if ($i == 'apply') {
            return $r([$this->route . '.edit', [$id]]);
        } elseif ($i == 'save-new') {
            return $r([$this->route . '.create', null]);
        } else {
            return $r([$this->route . '.index', null]);
        }
    }

    /**
     * @return array
     * @throws AuthorizationException
     */
    public function create1(): array
    {
        // Check authorization
        $this->authorize('create', $this->model);

        $self = $this;
        $val = function ($prop, $default = null) use ($self) {
            return $self->val($prop, $default);
        };

        return [
            0 => ['val' => $val],
            1 => method_exists($this, 'loadMergeData') ? $this->loadMergeData() : []
        ];
    }

    /**
     * @param $id
     * @return array
     * @throws AuthorizationException
     */
    public function edit1($id): array
    {
        // Check authorization
        $this->authorize('update', $this->model);


        $varname = strtolower(explode('\\', $this->model)[2]);
        $item = $this->model::find($id);

        if (!$item) {
            abort(404);
        }

        $self = $this;
        $val = function ($prop, $default = null) use ($self, $item) {
            return $self->val($prop, $default, $item);
        };


        return [
            0 => [$varname => $item, 'val' => $val],
            1 => method_exists($this, 'loadMergeData') ? $this->loadMergeData($item) : []
        ];
    }

    /**
     * @param $prop
     * @param $default
     * @param null $object
     * @return mixed|string
     */
    protected function val($prop, $default, $object = null): mixed
    {
        if (!empty(old($prop))) {
            return old($prop);
        }

        if ($object != null) {
            if ($object->$prop === null) {
                return $default;
            } else {
                if ($object->$prop instanceof Collection) {
                    return array_map(function ($c) {
                        return $c['id'];
                    }, $object->$prop->toArray());
                }


                return $object->$prop;
            }
        } else {
            if ($default === null) {
                return '';
            }
        }

        return $default;
    }

}

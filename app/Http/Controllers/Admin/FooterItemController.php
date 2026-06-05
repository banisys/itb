<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\FooterItem;
use Illuminate\Http\Request;

class FooterItemController extends AdminController
{
    public function index(Request $request)
    {
        $this->authorize('_list', FooterItem::class);

        if ($request->wantsJson()) {
            return response(FooterItem::paginate(10));
        }

        return view('admin.footer-items.index');
    }

    public function update($id, Request $request)
    {
        $this->authorize('update', FooterItem::class);

        $data = $request->only([
            'title',
            'link',
            'count_based_on'
        ]);

        FooterItem::find($id)->update($data);

        return response('successfully updated', 201);
    }
}

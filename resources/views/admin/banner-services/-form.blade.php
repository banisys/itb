@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
        ['name' => 'image', 'label' => __('Image')],
        ['name' => 'page_assignment', 'label' => __('Assignment to Pages')],
        ['name' => 'category_assignment', 'label' => __('Assignment to Categories')],
    ]
])

    @slot('details')
        <div class="row">

            <!-- title -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title" class="col-sm-4 col-form-label"><strong>@lang('Widget Title') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="title" id="title" placeholder="@lang('Widget Title')"
                               class="form-control" value="{{ $val('title') }}"/>
                        @if ($errors->has('title'))
                            <span class="text-danger">@lang($errors->first('title'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- user_id -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="user_id" class="col-sm-4 col-form-label"><strong>@lang('Store') *</strong></label>
                    <div class="col-sm-8">

                        <modal-select-seller
                                enable
                                :user="{{ json_encode($user) }}"
                                :selected="{{ isset($seller) ? json_encode($seller) : json_encode(null) }}"
                        >
                        </modal-select-seller>

                        @if ($errors->has('user_id'))
                            <span class="text-danger">@lang($errors->first('user_id'))</span>
                        @endif
                    </div>
                </div>
            </div>



            <!-- moduleposition_id -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="moduleposition_id" class="col-sm-4 col-form-label"><strong>@lang('Position') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <select name="moduleposition_id" id="moduleposition_id" class="form-control"
                                value="{{ $val('x') }}">
                            <option value="">@lang('Select from list')</option>
                            @foreach($allmodulepositions as $moduleposition)
                                <option value="{{ $moduleposition->id }}" {{ ($val('moduleposition_id') == $moduleposition->id) ? 'selected' : '' }}>{{ $moduleposition->name }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('moduleposition_id'))
                            <span class="text-danger">@lang($errors->first('moduleposition_id'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- status -->
            @can('status', 'App\Widget')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="status" class="col-sm-4 col-form-label"><strong>@lang('Status') <span
                                        class="text-danger">*</span></strong></label>
                        <div class="col-sm-8">
                            <div class="row no-gutters">
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" name="status" id="status-p" value="p"
                                               class="custom-control-input" {{ ($val('status', 'u') == 'p') ? 'checked' : '' }} />
                                        <label for="status-p" class="custom-control-label">@lang('Published')</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" name="status" id="status-u" value="u"
                                               class="custom-control-input" {{ ($val('status', 'u') == 'u') ? 'checked' : '' }} />
                                        <label for="status-u" class="custom-control-label">@lang('Unpublished')</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            <!-- start_at -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="start_at"
                           class="col-sm-4 col-form-label"><strong>@lang('Start At') *</strong></label>
                    <div class="col-sm-8">
                        <date-picker name="start_at" type="datetime"
                                     value="{{ (isset($bannerservice) ? $bannerservice->start_at : '') }}"></date-picker>
                        @if ($errors->has('start_at'))
                            <span class="text-danger">@lang($errors->first('start_at'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- end_at -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="end_at"
                           class="col-sm-4 col-form-label"><strong>@lang('End At') *</strong></label>
                    <div class="col-sm-8">
                        <date-picker name="end_at" type="datetime"
                                     value="{{ (isset($bannerservice) ? $bannerservice->end_at : '') }}"></date-picker>
                        @if ($errors->has('end_at'))
                            <span class="text-danger">@lang($errors->first('end_at'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- type -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="type" class="col-sm-4 col-form-label"><strong>@lang('Contract Type') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <select name="type" id="type" class="form-control">
                            <option></option>
                            <option value="new" {{ (isset($bannerservice) && $bannerservice->type === 'new') ? 'selected' : '' }}>@lang('New')</option>
                            <option value="renew" {{ (isset($bannerservice) && $bannerservice->type === 'renew') ? 'selected' : '' }}>@lang('Renew')</option>
                        </select>
                        @if ($errors->has('type'))
                            <span class="text-danger">@lang($errors->first('type'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- roles -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="roles" class="col-sm-2 col-form-label"><strong>@lang('Roles') <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <my-multi-select
                                item-label="name"
                                id="roles"
                                :selected="{{ json_encode($val('roles', array_map(function($r) {return $r['id'];}, $allroles->toArray()))) }}"
                                name="roles[]"
                                :options="{{ $allroles }}">
                        </my-multi-select>
                        @if ($errors->has('roles'))
                            <span class="text-danger">@lang($errors->first('roles'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ordering -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="ordering" class="col-sm-4 col-form-label"><strong>@lang('Ordering') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="number" name="ordering" id="ordering" placeholder="@lang('Ordering')" min="0"
                               class="form-control" value="{{ $val('ordering', 0) }}"/>
                        @if ($errors->has('ordering'))
                            <span class="text-danger">@lang($errors->first('ordering'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- note -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="note" class="col-sm-2 col-form-label"><strong>@lang('Admin note')</strong></label>
                    <div class="col-sm-10">
                        <textarea name="note" id="note" placeholder="@lang('Admin note')"
                                  class="form-control">{{ $val('note', '') }}</textarea>
                    </div>
                </div>
            </div>

        </div>
    @endslot

    @slot('image')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($bannerservice))

                    <admin-file-list
                            fileable-type="module"
                            fileable-id="{{ $bannerservice->module->id }}"
                            :user="{{ json_encode($user) }}"
                    >
                    </admin-file-list>

                @else
                    <div class="alert alert-info">
                        @lang('For uploading image, please first save!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

    @slot('page_assignment')
        <div class="container">
            <div class="form-group row">
                <div class="col-12">
                    <ul class="tree">
                        <?php $traverse_page = function ($pages) use (&$traverse_page, $isCheckedPage) { ?>
                        <?php foreach ($pages as $page) : ?>
                        <li class="custom-control custom-checkbox">
                            <input id="page-{{ $page->id }}" name="pages[]"
                                   {{ $isCheckedPage($page->id) ? 'checked="checked"' : '' }} type="checkbox" value="{{ $page->id }}"
                                   class="custom-control-input">
                            <label for="page-{{ $page->id }}"
                                   class="custom-control-label">{{ $page->name }}</label>

                            <ul>{{ $traverse_page($page->children) }}</ul>
                        </li>
                        <?php endforeach; ?>
                        <?php }; ?>

                        {{ $traverse_page($allpages) }}
                    </ul>
                </div>
            </div>
        </div>
    @endslot

    @slot('category_assignment')
        <?php $traverse_category = function ($categories) use (&$traverse_category, $isCheckedCategory) { ?>
            <?php foreach ($categories as $category) : ?>
                <ul class="{{ $category->parent_id ? '' : 'col-xl-4 col-lg-4 col-md-6 col-sm-6' }}">
                    <li class="custom-control custom-checkbox">
                        <input id="category-{{ $category->id }}" name="categories[]"
                               {{ $isCheckedCategory($category->id) ? 'checked="checked"' : '' }} type="checkbox" value="{{ $category->id }}"
                               class="custom-control-input">
                        <label for="category-{{ $category->id }}"
                               class="custom-control-label">{{ $category->name }}</label>

                            {{ $traverse_category($category->children) }}
                    </li>
                </ul>
            <?php endforeach; ?>
        <?php }; ?>

        <div class="row">
            {{ $traverse_category($allcategories) }}
        </div>

    @endslot

@endcomponent

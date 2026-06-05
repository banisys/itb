@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
        ['name' => 'params', 'label' => __('Params') . ' *'],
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

            <!-- widgettype_id -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="widgettype_id" class="col-sm-4 col-form-label"><strong>@lang('Type') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <select name="widgettype_id" id="widgettype_id" class="form-control">
                            <option value="">@lang('Select from list')</option>
                            @foreach($allwidgettypes as $widgettype)
                                <option value="{{ $widgettype->id }}" {{ ($val('widgettype_id') == $widgettype->id) ? 'selected' : '' }}>{{ $widgettype->name }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('widgettype_id'))
                            <span class="text-danger">@lang($errors->first('widgettype_id'))</span>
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

            <!-- css_class -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="css_class" class="col-sm-4 col-form-label"><strong>@lang('CSS Class')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="css_class" id="css_class" placeholder="@lang('CSS Class')"
                               class="form-control en" value="{{ $val('css_class') }}"/>
                    </div>
                </div>
            </div>

            <!-- show_title -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="show_title" class="col-sm-4 col-form-label"><strong>@lang('Show Title')</strong></label>
                    <div class="col-sm-8">
                        <div class="row no-gutters">
                            <div class="col-sm-6">
                                <div class="custom-control custom-radio">
                                    <input type="radio" name="show_title" id="show_title-1" value="1"
                                           class="custom-control-input" {{ ($val('show_title', 0) == 1) ? 'checked' : '' }} />
                                    <label for="show_title-1" class="custom-control-label">@lang('Yes')</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="custom-control custom-radio">
                                    <input type="radio" name="show_title" id="show_title-0" value="0"
                                           class="custom-control-input" {{ ($val('show_title', 0) == 0) ? 'checked' : '' }} />
                                    <label for="show_title-0" class="custom-control-label">@lang('No')</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- link_title -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="link_title" class="col-sm-4 col-form-label"><strong>@lang('Title Link')</strong></label>
                    <div class="col-sm-8">
                        <input type="url" name="link_title" id="link_title" placeholder="@lang('http://')"
                               class="form-control en" value="{{ $val('link_title') }}"/>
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


    @slot('params')
        @if (isset($widget))
            @include('admin.widgets.types.' . $widget->widgettype->name)
        @else
            <div class="alert alert-warning">
                @lang('Please specify widget type and save it to display params.')
            </div>
        @endif
    @endslot


    @slot('page_assignment')
        <div class="container">
            <div class="form-group row">
                <div class="col-12">
                    <ul class="tree">
                        <?php $traverse = function ($pages) use (&$traverse, $isCheckedPage) { ?>
                        <?php foreach ($pages as $page) : ?>
                        <li class="custom-control custom-checkbox">
                            <input id="page-{{ $page->id }}" name="pages[]"
                                   {{ $isCheckedPage($page->id) ? 'checked="checked"' : '' }} type="checkbox"
                                   value="{{ $page->id }}"
                                   class="custom-control-input">
                            <label for="page-{{ $page->id }}"
                                   class="custom-control-label">{{ $page->name }}</label>

                            <ul>{{ $traverse($page->children) }}</ul>
                        </li>
                        <?php endforeach; ?>
                        <?php }; ?>

                        {{ $traverse($allpages) }}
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
                       {{ $isCheckedCategory($category->id) ? 'checked="checked"' : '' }} type="checkbox"
                       value="{{ $category->id }}"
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



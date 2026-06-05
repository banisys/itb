@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
        //['name' => 'category_assignment', 'label' => __('Assignment to Categories')],
    ]
])

    @slot('details')
        <div class="row">
            <!-- label -->
            <div class="col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="label" class="col-sm-3 col-form-label"><strong>@lang('Name') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-9">
                        <input type="text" name="label" id="label" placeholder="@lang('Name')" class="form-control"
                               value="{{ $val('label') }}"/>
                        @if ($errors->has('label'))
                            <span class="text-danger">@lang($errors->first('label'))</span>
                        @endif
                    </div>
                </div>
            </div>

            {{--
             <div class="col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="label" class="col-sm-3 col-form-label"><strong>نام انگلیسی</strong></label>
                    <div class="col-sm-9">
                        <input @if($val('name')) disabled @endif type="text" name="name" id="label" placeholder="نام انگلیسی" class="form-control"
                               value="{{ $val('name') }}"/>
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>
            --}}

            <!-- unit -->
            <div class="col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="unit" class="col-sm-3 col-form-label"><strong>@lang('Unit (Enter - for nothing)') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-9">
                        <input type="text" name="unit" id="unit" placeholder="@lang('Unit (Enter - for nothing)')"
                               class="form-control" value="{{ $val('unit') }}"/>
                        @if ($errors->has('unit'))
                            <span class="text-danger">@lang($errors->first('unit'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- status -->
            @can('status', 'App\CField')
                <div class="col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="status" class="col-sm-3 col-form-label"><strong>@lang('Status') <span
                                        class="text-danger">*</span></strong></label>
                        <div class="col-sm-3">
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

        </div>
    @endslot

    {{--
    @slot('category_assignment')
        <p>
            چک باکس های
            <span class="text-primary">آبی</span>
            برای محصولات و چک باکس های
            <span class="text-success">سبز</span>
            برای آگهی
        </p>
        <!-- categories -->
        <?php $traverse_category = function ($categories) use (&$traverse_category, $isCheckedCategory, $isForAd) { ?>
        <?php foreach ($categories as $category) : ?>
        <ul class="{{ $category->parent_id ? '' : 'col-xl-4 col-lg-4 col-md-6 col-sm-6' }}">
            <!-- Ad Categories -->
            @if($category->parent_id)
                <li class="custom-control custom-checkbox custom-checkbox-2">
                    <input id="ad-category-{{ $category->id }}" name="ad_categories[]"
                       {{ $isForAd($category->id) ? 'checked="checked"' : '' }} type="checkbox" value="{{ $category->id }}"
                       class="custom-control-input">
                    <label for="ad-category-{{ $category->id }}" class="custom-control-label custom-control-label-2"></label>
                </li>
            @endif
            <!-- Categories -->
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
    --}}

@endcomponent
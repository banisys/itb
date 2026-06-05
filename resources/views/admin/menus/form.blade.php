@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')

        <div class="form-row">
            {{-- name --}}
            <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <label for="name"><strong>@lang('Name') <span class="text-danger">*</span></strong></label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $val('name') }}" />
                @if ($errors->has('name'))
                    <span class="text-danger">@lang($errors->first('name'))</span>
                @endif
            </div>

            {{-- parent_id --}}
            <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <label for="parent_id"><strong>@lang('Parent') <span class="text-danger">*</span></strong></label>
                <div>
                    <select name="parent_id" id="parent_id" class="form-control" value="{{ $val('parent_id') }}">
                        <option value="">@lang('Select from list')</option>
                        @php
                            $parent_id = isset($parent_id) ? $parent_id : $val('parent_id');
                        @endphp

                        <?php $traverse = function ($items, $index = 0) use (&$traverse, $val, $parent_id) { ?>
                        <?php foreach ($items as $item) : ?>
                        <option class="l-{{ $index }}"
                                value="{{ $item->id }}" {{ ($parent_id == $item->id) ? 'selected' : '' }} {{ $item->id === $val('id') ? 'disabled' : ''}}><?php for ($i = 0; $i < $index * 4; $i++) : ?>
                            &nbsp;<?php endfor; ?>{{ $item->name }}</option>

                        {{ $traverse($item->children, $index + 1) }}
                        <?php endforeach; ?>
                        <?php }; ?>
                        {{ $traverse($allParents) }}
                    </select>
                </div>
            </div>

            {{-- ordering --}}
            <div class="form-group col-xl-2 col-lg-2 col-md-6 col-sm-12 col-12">
                <label for="ordering"><strong>@lang('Ordering')</strong></label>
                <input type="number" name="ordering" id="ordering" value="{{ $val('ordering', 0) }}" min="0" class="form-control" />
            </div>
        </div>

        <div class="form-row">
            {{-- link --}}
            <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <label for="link"><strong>@lang('Link')</strong></label>
                <input type="text" name="link" id="link" class="form-control en text-right" value="{{ $val('link') }}" />
            </div>
        </div>

        <div class="form-row">
            {{-- comment --}}
            <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <label for="comment"><strong>@lang('Comment')</strong></label>
                <textarea id="comment" name="comment" class="form-control">{{ $val('comment') }}</textarea>
            </div>
        </div>

        <div class="form-row">
            @can('status', 'App\Models\Menu')
                {{-- status --}}
                <fieldset class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <legend class="col-form-label col-xl-3 col-lg-3 col-md-3 col-sm-2 col-12 pt-0">
                            <strong>@lang('Status')</strong></legend>
                        <div class="col-xl-9 col-lg-9 col-md-9 col-sm-10 col-12">
                            <div class="custom-control custom-radio">
                                <input type="radio" id="status-p" name="status" {{ ($val('status', 'u') === 'p') ? 'checked' : '' }}
                                class="custom-control-input" value="p"/>
                                <label class="custom-control-label" for="status-p">@lang('Published')</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="status-u" name="status" {{ ($val('status', 'u') === 'u') ? 'checked' : '' }}
                                class="custom-control-input" value="u"/>
                                <label class="custom-control-label" for="status-u">@lang('Unpublished')</label>
                            </div>
                        </div>
                    </div>
                </fieldset>
            @endcan
        </div>

    @endslot

@endcomponent

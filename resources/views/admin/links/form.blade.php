@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            <!-- title -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title" class="col-sm-4 col-form-label"><strong>@lang('Title') <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="title" id="title" placeholder="@lang('Title')" class="form-control" value="{{ $val('title') }}" />
                        @if ($errors->has('title'))
                            <span class="text-danger">@lang($errors->first('title'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- link_category_id -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="link_category_id" class="col-sm-4 col-form-label"><strong>@lang('Link Category') <span class="text-danger">*</span></strong></label>
            		<div class="col-sm-8">
            			<select name="link_category_id" id="link_category_id" class="form-control" value="{{ $val('link_category_id') }}">
            				<option value="">@lang('Select from list')</option>
            				@foreach($alllinkcategories as $linkcategopry)
            					<option value="{{ $linkcategopry->id }}" {{ ($val('link_category_id') == $linkcategopry->id) ? 'selected' : '' }}>{{ $linkcategopry->name }}</option>
            				@endforeach
            			</select>
            			@if ($errors->has('link_category_id'))
            				<span class="text-danger">@lang($errors->first('link_category_id'))</span>
            			@endif
            		</div>
            	</div>
            </div>

            <!-- url -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="url" class="col-sm-4 col-form-label"><strong>@lang('Url') <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="url" name="url" id="url" placeholder="@lang('Example: https://www.itbazar.com')" class="form-control en" value="{{ $val('url') }}" />
                        @if ($errors->has('url'))
                            <span class="text-danger">@lang($errors->first('url'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ordering -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="ordering" class="col-sm-4 col-form-label"><strong>@lang('Ordering') <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="number" name="ordering" id="ordering" placeholder="@lang('Ordering')" min="0" class="form-control" value="{{ $val('ordering', 0) }}"/>
                        @if ($errors->has('ordering'))
                            <span class="text-danger">@lang($errors->first('ordering'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- status -->
            @can('status', 'App\Models\Link')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="status" class="col-sm-4 col-form-label"><strong>@lang('Status') <span class="text-danger">*</span></strong></label>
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

        </div>
    @endslot

@endcomponent

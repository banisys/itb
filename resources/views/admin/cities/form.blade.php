@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            <!-- name -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('Name') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="name" id="name" placeholder="@lang('Name')" class="form-control"
                               value="{{ $val('name') }}"/>
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- state_id -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="state_id" class="col-sm-4 col-form-label"><strong>@lang('State') <span class="text-danger">*</span></strong></label>
            		<div class="col-sm-8">
            			<select name="state_id" id="state_id" class="form-control">
            				<option value="">@lang('Select from list')</option>
            				@foreach($allstates as $state)
            					<option value="{{ $state->id }}" {{ ($val('state_id') == $state->id) ? 'selected' : '' }}>{{ $state->name }}</option>
            				@endforeach
            			</select>
            			@if ($errors->has('state_id'))
            				<span class="text-danger">@lang($errors->first('state_id'))</span>
            			@endif
            		</div>
            	</div>
            </div>

            <!-- status -->
            @can('status', 'App\Models\City')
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

        </div>
    @endslot

@endcomponent


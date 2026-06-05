@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('Name') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        @if (isset($comment))
                            {{ Form::text('name', null, ['placeholder' => __('Name'), 'class' => 'form-control', 'id' => 'name']) }}
                        @else
                            <input type="text" value="{{ $user->name }}" disabled="disabled" class="form-control" />
                            <input type="hidden" name="name" value="{{ $user->name }}" />
                        @endif

                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="email" class="col-sm-4 col-form-label"><strong>@lang('Email') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        @if (isset($comment))
                            {{ Form::email('email', null, ['placeholder' => __('Email'), 'class' => 'form-control en', 'id' => 'email']) }}
                        @else
                            <input type="text" value="{{ $user->email }}" disabled="disabled" class="form-control" />
                            <input type="hidden" name="email" value="{{ $user->email }}" />
                        @endif


                        @if ($errors->has('email'))
                            <span class="text-danger">@lang($errors->first('email'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="website"
                           class="col-sm-4 col-form-label"><strong>@lang('Website')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('website', null, ['placeholder' => __('Website'), 'class' => 'form-control en', 'id' => 'website']) }}
                    </div>
                </div>
            </div>

            @can('status', 'App\Comment')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="status" class="col-sm-4 col-form-label"><strong>@lang('Status')</strong></label>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'p', null, ['id' => 'published', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('published', __('Published'), ['class' => 'custom-control-label text-success']) }}
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'u', null, ['id' => 'unpublished', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('unpublished', __('Unpublished'), ['class' => 'custom-control-label text-danger']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="created_at"
                           class="col-sm-4 col-form-label"><strong>@lang('Created At')</strong></label>
                    <div class="col-sm-8">
                        <date-picker name="created_at" type="datetime"
                                     value="{{ (isset($comment) ? $comment->created_at_fa : '') }}"></date-picker>
                    </div>
                </div>
            </div>

            @if (isset($parent))
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="created_at"
                               class="col-sm-4 col-form-label"><strong>@lang('In Reply to')</strong></label>
                        <div class="col-sm-8">
                            <a href="{{ route('admin.comments.edit', ['comment' => $parent->id]) }}" target="_blank">{{ $parent->name }}</a>
                            <input type="hidden" value="{{ $parent->id }}" name="parent_id" />
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="text"
                           class="col-12 col-form-label"><strong>@lang('Text')</strong></label>
                    <my-tiny-mce-editor name="text" class="col-12" id="text"
                                     value="{{ isset($comment) ? $comment->text : '' }}"></my-tiny-mce-editor>
                </div>
            </div>

        </div>
    @endslot

@endcomponent




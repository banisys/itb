@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')

        @if (isset($message))
            <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <fieldset>
                    <legend>@lang('Sender') ( {{ ($message->sender && $message->sender->role) ? $message->sender->role->name : __('Guest') }} )</legend>

                    <div class="row">
                        <!-- name -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="name"
                                       class="col-sm-4 col-form-label"><strong>@lang('Name')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="Name" id="Name" class="form-control" disabled
                                           value="{{ $message->name ? $message->name : ($message->sender ? $message->sender->name : '') }}" />
                                </div>
                            </div>
                        </div>

                        <!-- email -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="email"
                                       class="col-sm-4 col-form-label"><strong>@lang('Email')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="email" id="email" class="form-control" disabled
                                           value="{{ $message->email ? $message->email : ($message->sender ? $message->sender->email : '') }}" />
                                </div>
                            </div>
                        </div>

                        <!-- website -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="website"
                                       class="col-sm-4 col-form-label"><strong>@lang('Website')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="website" id="website" class="form-control" disabled
                                           value="{{ $message->website ? $message->website : (($message->sender && $message->sender->seller) ? $message->sender->seller->website : '') }}" />
                                </div>
                            </div>
                        </div>

                        <!-- mobile -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="mobile"
                                       class="col-sm-4 col-form-label"><strong>@lang('Mobile')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="mobile" id="mobile" class="form-control" disabled
                                           value="{{ $message->mobile ? $message->mobile : ($message->sender ? $message->sender->mobile : '') }}" />
                                </div>
                            </div>
                        </div>

                        <!-- tel -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="tel"
                                       class="col-sm-4 col-form-label"><strong>@lang('TEL')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="tel" id="tel" class="form-control" disabled
                                           value="{{ $message->tel ? $message->tel : (($message->sender && $message->sender->seller) ? $message->sender->seller->tel : '') }}" />
                                </div>
                            </div>
                        </div>

                        <!-- address -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="address"
                                       class="col-sm-4 col-form-label"><strong>@lang('Address')</strong></label>
                                <div class="col-sm-8">
                                    <textarea name="address" id="address" class="form-control" disabled
                                    >{{ $message->address ? $message->address : (($message->sender && $message->sender->seller) ? $message->sender->seller->address : '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <fieldset>
                    <legend>@lang('receiver') ( {{ ($message->receiver && $message->receiver->role) ? $message->receiver->role->name : __('Guest') }} )</legend>

                    <div class="row">
                        <!-- name -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="name"
                                       class="col-sm-4 col-form-label"><strong>@lang('Name')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="Name" id="Name" class="form-control" disabled
                                           value="{{ $message->receiver ? $message->receiver->name : '' }}" />
                                </div>
                            </div>
                        </div>

                        <!-- email -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="email"
                                       class="col-sm-4 col-form-label"><strong>@lang('Email')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="email" id="email" class="form-control" disabled
                                           value="{{ $message->receiver ? $message->receiver->email : '' }}" />
                                </div>
                            </div>
                        </div>

                        <!-- website -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="website"
                                       class="col-sm-4 col-form-label"><strong>@lang('Website')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="website" id="website" class="form-control" disabled
                                           value="{{ ($message->receiver && $message->receiver->seller) ? $message->receiver->seller->website : '' }}" />
                                </div>
                            </div>
                        </div>

                        <!-- mobile -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="mobile"
                                       class="col-sm-4 col-form-label"><strong>@lang('Mobile')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="mobile" id="mobile" class="form-control" disabled
                                           value="{{ $message->receiver ? $message->receiver->mobile : '' }}" />
                                </div>
                            </div>
                        </div>

                        <!-- tel -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="tel"
                                       class="col-sm-4 col-form-label"><strong>@lang('TEL')</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="tel" id="tel" class="form-control" disabled
                                           value="{{ ($message->receiver && $message->receiver->seller) ? $message->receiver->seller->tel : '' }}" />
                                </div>
                            </div>
                        </div>

                        <!-- address -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="address"
                                       class="col-sm-4 col-form-label"><strong>@lang('Address')</strong></label>
                                <div class="col-sm-8">
                                    <textarea name="address" id="address" class="form-control" disabled
                                    >{{ ($message->receiver && $message->receiver->seller) ? $message->receiver->seller->address : '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>

            <hr/>

            <!-- chat-list -->
            <div id="chat-list">
                @foreach ($conversations as $conversation)
                    <div class="card">
                        <div class="card-header">
                            <strong>{{ $conversation->name ? $conversation->name : $conversation->sender->name }} ( {{ ($conversation->sender && $conversation->sender->role) ? $conversation->sender->role->name : __('Guest') }} )</strong>
                            <span dir="ltr" style="font-weight:normal" class="en float-right">{{ $conversation->created_at }}</span>
                        </div>
                        <div class="card-body">
                            {{ $conversation->text }}
                        </div>
                    </div>
                @endforeach
            </div>

            <hr/>

            <!-- reply -->
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="text" class="col-sm-2 col-form-label"><strong>@lang('Reply') <span
                                        class="text-danger">*</span></strong></label>
                        <div class="col-sm-10">
                            <textarea type="text" name="text" id="text" placeholder="@lang('Reply')"
                                      class="form-control" rows="8"></textarea>
                            @if ($errors->has('text'))
                                <span class="text-danger">@lang($errors->first('text'))</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        @else
            <div class="row">
                <!-- subject -->
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="subject" class="col-sm-2 col-form-label"><strong>@lang('Subject') <span
                                        class="text-danger">*</span></strong></label>
                        <div class="col-sm-10">
                            <input type="text" name="subject" id="subject" placeholder="@lang('Subject')"
                                      class="form-control" />
                            @if ($errors->has('subject'))
                                <span class="text-danger">@lang($errors->first('subject'))</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- text -->
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="text" class="col-sm-2 col-form-label"><strong>@lang('Text') <span
                                        class="text-danger">*</span></strong></label>
                        <div class="col-sm-10">
                            <textarea type="text" name="text" id="text" placeholder="@lang('Text')"
                                      class="form-control" rows="8"></textarea>
                            @if ($errors->has('text'))
                                <span class="text-danger">@lang($errors->first('text'))</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

    @endslot

@endcomponent

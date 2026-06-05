@component('layouts.components.messages') @endcomponent


@if (isset($message))
    <div class="row">
        @if ($message->userReport)
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3">
                <table class="table">
                    <thead>
                    <tr>
                        <th>فروشگاه</th>
                        <th>کالا</th>
                        <th>قیمت</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>
                            {{ $message->userReport->price->user->seller->store_name }}
                            <a href="{{ $message->userReport->price->user->seller->link }}"><i class="fa fa-external-link"></i></a>
                        </td>
                        <td>{{ $message->userReport->price->product->name }}
                            <a href="{{ $message->userReport->price->product->link }}"><i class="fa fa-external-link"></i></a></td>
                        <td>
                            {{ number_format($message->userReport->amount) }}
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        @endif

        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <fieldset class="custom-fieldset bg-warning-light p-3">
                <legend>@lang('Sender')
                    ( {{ $message->sender ? __($message->sender->group) : __('Guest') }} )
                    @if ($message->sender->seller)
                        <span>-
                            {{ $message->sender->seller->store_name }}
                            <a href="{{ $message->sender->seller->link }}" target="_blank"><i class="fa fa-external-link"></i></a>
                        </span>
                    @endif
                </legend>

                <div class="row">
                    <!-- id -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="form-group row">
                            <label for="id"
                                   class="col-sm-4 col-form-label"><strong>@lang('Id')</strong></label>
                            <div class="col-sm-8">
                                <input type="text" name="id" id="id" class="form-control" disabled
                                       value="{{ $message->sender ? $message->sender->id : '' }}"/>
                            </div>
                        </div>
                    </div>

                    <!-- name -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="form-group row">
                            <label for="name"
                                   class="col-sm-4 col-form-label"><strong>@lang('Name')</strong></label>
                            <div class="col-sm-8">
                                <input type="text" name="name" id="name" class="form-control" disabled
                                       value="{{ $message->name ? $message->name : ($message->sender ? $message->sender->name : '') }}"/>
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
                                       value="{{ $message->email ? $message->email : ($message->sender ? $message->sender->email : '') }}"/>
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
                                       value="{{ $message->website ? $message->website : (($message->sender && $message->sender->seller) ? $message->sender->seller->website : '') }}"/>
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
                                       value="{{ $message->mobile ? $message->mobile : ($message->sender ? $message->sender->mobile : '') }}"/>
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
                                       value="{{ $message->tel ? $message->tel : (($message->sender && $message->sender->seller) ? $message->sender->seller->tel : '') }}"/>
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
            <fieldset class="custom-fieldset bg-warning-light p-3">
                <legend>@lang('receiver')
                    ( {{ $message->receiver ? __($message->receiver->group) : __('Guest') }} )
                    @if ($message->receiver->seller)
                        <span>-
                            {{ $message->receiver->seller->store_name }}
                            <a href="{{ $message->receiver->seller->link }}" target="_blank"><i class="fa fa-external-link"></i></a>
                        </span>
                    @endif
                </legend>

                <div class="row">
                    <!-- id -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="form-group row">
                            <label for="id"
                                   class="col-sm-4 col-form-label"><strong>@lang('Id')</strong></label>
                            <div class="col-sm-8">
                                <input type="text" name="id" id="id" class="form-control" disabled
                                       value="{{ $message->receiver ? $message->receiver->id : '' }}"/>
                            </div>
                        </div>
                    </div>

                    <!-- name -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="form-group row">
                            <label for="name"
                                   class="col-sm-4 col-form-label"><strong>@lang('Name')</strong></label>
                            <div class="col-sm-8">
                                <input type="text" name="Name" id="Name" class="form-control" disabled
                                       value="{{ $message->receiver ? $message->receiver->name : '' }}"/>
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
                                       value="{{ $message->receiver ? $message->receiver->email : '' }}"/>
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
                                       value="{{ ($message->receiver && $message->receiver->seller) ? $message->receiver->seller->website : '' }}"/>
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
                                       value="{{ $message->receiver ? $message->receiver->mobile : '' }}"/>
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
                                       value="{{ ($message->receiver && $message->receiver->seller) ? $message->receiver->seller->tel : '' }}"/>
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

    <!-- conversations -->
    <div id="chat-list">
        @foreach ($conversations as $conversation)
            <div class="card {{ (in_array($conversation->user_sender_id, [$user->id, 3])) ? 'm' : 'o' }}">
                <div class="card-header">
                    @if ($conversation->user_sender_id === $user->id)
                        <span>@lang('Me')</span>
                        <span class="font-weight-normal text-secondary ml-1">
                            @lang($user->group)
                        </span>
                    @else
                        @if ($conversation->sender)
                            <span>{{ $conversation->sender->name }}</span>
                            <span class="font-weight-normal text-secondary ml-1">
                                @lang($conversation->sender->group)
                            </span>
                        @else
                            <span>{{ $conversation->name }}</span>
                            <span class="font-weight-normal text-secondary ml-1">@lang('Guest')</span>
                            <span class="font-weight-normal text-secondary en ml-1" dir="ltr">
                                {{ $conversation->email }}
                            </span>
                        @endif
                    @endif


                    <span dir="ltr" class="en float-right font-weight-normal">
                        <i class="fa fa-calendar-o"></i>
                        {{ $conversation->created_at }}
                    </span>
                </div>
                <div class="card-body">
                    {!! $conversation->text !!}
                </div>
            </div>
        @endforeach
    </div>

    <!-- text -->
    @if ($message->sender)
        <hr/>

        <div class="form-row">
            {{-- user_sender_id --}}
            <div class="form-group col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                <label for="reply_as"><strong>@lang('Reply as') <span
                                class="text-danger">*</span></strong></label>
                <select id="reply_as" name="reply_as" class="form-control">
                    <option value="me">@lang('Myself') - ({{ $user->name }})</option>
                    <option value="admin">@lang('Site manager')</option>
                </select>
            </div>

            {{-- text --}}
            <div class="form-group col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
                <label for="text"><strong>@lang('Reply') <span
                                class="text-danger">*</span></strong></label>
                <textarea type="text" name="text" id="text"
                          class="form-control" rows="6"></textarea>
            </div>
        </div>
    @endif
@else
    <div class="form-row">
        <!-- user_sender_id -->
        <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <label for="send_as"><strong>@lang('Sender') <span
                            class="text-danger">*</span></strong></label>
            <select id="send_as" name="send_as" class="form-control">
                <option value="me">@lang('Myself') - ({{ $user->name }})</option>
                <option value="admin">@lang('Site manager')</option>
            </select>
        </div>

        <!-- user_receiver_id -->
        <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <label for="user_receiver_id"><strong>@lang('receiver') <span
                            class="text-danger">*</span></strong></label>
            <modal-select-user
                    id="user_receiver_id"
                    placeholder="@lang('Select user')"
                    :user="{{ json_encode($user) }}"
                    :selected="{{ json_encode(null) }}"
            >
            </modal-select-user>
        </div>
    </div>

    <hr/>

    <div class="form-row">
        {{-- can_reply --}}
        <div class="form-group col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
            <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="can_reply"
                       name="can_reply" checked="checked" value="1"/>
                <label class="custom-control-label" for="can_reply">
                    @lang('Chatter can reply on this message')
                </label>
            </div>
        </div>

        {{-- text --}}
        <div class="form-group col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
            <div class="form-row">
                <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <label for="text"><strong>@lang('Subject') <span
                                    class="text-danger">*</span></strong></label>
                    <input type="text" name="subject" id="subject" class="form-control"/>
                </div>
                <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <label for="text"><strong>@lang('Text') <span
                                    class="text-danger">*</span></strong></label>
                    <textarea type="text" name="text" id="text"
                              class="form-control" rows="6"></textarea>
                </div>
            </div>
        </div>
    </div>
@endif
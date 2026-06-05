@component('layouts.components.messages') @endcomponent


@if (isset($message))
    <!-- conversations -->
    <div id="chat-list">
        @foreach ($conversations as $conversation)
            <div class="card {{ ($conversation->user_sender_id === $user->id) ? 'm' : 'o' }}">
                <div class="card-header">
                    @if ($conversation->user_sender_id === $user->id)
                        <span>
                        @lang('Me')
                    </span>
                    @else
                        @if ($conversation->sender)
                            <span>
                            {{ $conversation->sender->name }}
                            </span>
                            @if ($conversation->sender->role_id === 2)
                                <span class="font-weight-normal text-secondary">
                                @lang('Seller')
                            </span>
                            @elseif ($conversation->sender->role_id === 3)
                                <span class="font-weight-normal text-secondary">
                                @lang('User')
                            </span>
                            @endif
                        @else
                            <span>
                            {{ $conversation->name }}
                            </span>
                                <span class="font-weight-normal text-secondary">
                                @lang('Guest')
                            </span>
                                <span class="font-weight-normal text-secondary en" dir="ltr">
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
    @if ($message->sender && $message->can_reply)
        <hr/>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="text" class="col-sm-2 col-form-label"><strong>@lang('Reply') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-10">
                            <textarea type="text" name="text" id="text"
                                      class="form-control" rows="6"></textarea>
                    </div>
                </div>
            </div>
        </div>
    @endif
@else
    <div class="form-row">
        {{-- text --}}
        <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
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


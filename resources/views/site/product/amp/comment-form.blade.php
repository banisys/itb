<div class="product-comments-fo p-3 rounded" id="reply-comment-div">
    @if($title)
        <p class="font-weight-bold mb-3">{{$title}}</p>
    @else
        <p class="font-weight-bold mb-3" [text]="replayCommentTitle"></p>
        <button on="tap:AMP.setState({
            replayCommentText: '',
        }),comment-modal.close" class="btn btn-close"><i class="it it-close"></i></button>
    @endif
    <p class="text-secondary text-sm text-justify">دیدگاه شما بعد از بررسی و در صورت تایید مدیر منتشر خواهد شد. از ایمیل واقعی استفاده کنید تا در صورت نیاز بتوان با شما ارتباط برقرار کرد. ایمیل شما منتشر نمی شود و نزد ما محفوظ است.</p>
    <form method="post" id="{{$title !== null ? 'new-comment-form' : 'reply-comment-form'}}"
          action-xhr="{{ route('site.comments.store') }}"
          target="_top"
          on="submit-success:reply-comment-form.clear,AMP.setState({replayCommentText: ''}),comment-modal.close,success-run.open"
{{--          on="submit-error:reply-comment-form.clear,AMP.setState({replayCommentText: ''})"--}}
          custom-validation-reporting="show-all-on-submit"
    >
        @csrf
        <div>
            <div class="col-xx-7 col-el-7 col-xl-7 col-lg-7 col-12">
                <div class="form-group">
                    @if($title)
                        <textarea name="text" id="{{$title !== null ? 'newCommentText' : 'editCommentText'}}" class="form-control" placeholder="{{$placeholder}}" required style="height: {{$title ? '180' : '100'}}px;resize: none"></textarea>
                    @else
                        <textarea name="text" required id="{{$title !== null ? 'newCommentText' : 'editCommentText'}}"
                                  [text]="replayCommentText ? replayCommentText : ''" class="form-control"
                                  [placeholder]="replayCommentPlaceholder" style="height: 100px;resize: none;"></textarea>
                    @endif
                    <div class="num-fa mt-3 text-secondary text-sm mt-3">یک دیدگاه مفید حداقل از 100  کلمه تشکیل شده است. دیدگاه مفید، بیشتر پسند شده و در ابتدای لیست قرار می گیرد.</div>
                    <span visible-when-invalid="valueMissing" validation-for="{{$title !== null ? 'newCommentText' : 'editCommentText'}}">
                    شرح کامنت خود را بنویسید!
                </span>
                </div>
            </div>
            <div class="col-xx-5 col-el-5 col-xl-5 col-lg-5 col-12">
                <div class="form-group">
                    <input id="{{$title !== null ? 'newName' : 'editName'}}"
                       name="name1" value="{{ $user ? $user->name : '' }}"
                       class="form-control"
                       placeholder="@lang('Name')*"
                       required
                    />
                    <span visible-when-invalid="valueMissing" validation-for="{{$title !== null ? 'newName' : 'editName'}}">
                        نام خود را وارد نمائید!
                    </span>
                </div>
                <div class="form-group">
                    <input
                        id="{{$title !== null ? 'newEmail' : 'editEmail'}}"
                        name="email"
                        type="email"
                        value="{{$user ? $user->email : ''}}"
                        class="form-control" placeholder="@lang('Email')*"
                        required
                    />
                    <span visible-when-invalid="valueMissing" validation-for="{{$title !== null ? 'newEmail' : 'editEmail'}}">
                        ایمیل خود را وارد نمائید!
                    </span>
                </div>
                <div class="form-group">
                    <input
                        value="{{ ($user && $user->seller && $user->seller->website) ? $user->seller->website : '' }}"
                        {{ ($user && $user->seller && $user->seller->website) ? 'readonly' : '' }}
                        class="form-control"
                        placeholder="@lang('Website')"
                        name="website"
                    />
                    @if($title)
                        <div class="pc-fo-sc">
                        @php
                            $items = [
                                ['rate' => 0,'title' => 'امتیاز دهید*'],
                                ['rate' => 1, 'title' => 'افتضاح - متنفرم'],
                                ['rate' => 2, 'title' => 'بد - دوست ندارم'],
                                ['rate' => 3, 'title' => 'متوسط - بد نیست'],
                                ['rate' => 4, 'title' => 'خوب - دوست دارم'],
                                ['rate' => 5, 'title' => 'عالی - عاشقشم']
                            ];
                        @endphp
                        <div class="pc-fo-sc-la font-weight-bold"><span [text]="(scoreText ? scoreText : '{{$items[0]['title']}}')" [class]="classCol ? classCol : ''">{{$items[0]['title']}}</span></div>
                        <div class="pc-fo-sc-st" dir="ltr">
                            <input style="display: none" name="score" required id="{{$title !== null ? 'newScore' : 'editScore'}}" type="text" [value]="scoreRate">
                            @foreach($items as $sc)
                                @if($sc['rate'] > 0)
                                    <i role="button" tabindex="{{$sc['rate']}}" on="tap:AMP.setState({
                                        scoreText: '{{$sc['title']}}',
                                        scoreRate: '{{$sc['rate']}}',
                                        classColi: 'it it-rate star st-col-{{$sc['rate']}}',
                                        classCol: 'st-col-{{$sc['rate']}}'})"
                                       class="it it-rate star st-col-0"
                                       [class]="({{$sc['rate']}} <= scoreRate) ? classColi : 'it it-rate star st-col-0'">
                                    </i>
                                @endif
                            @endforeach
                        </div>

                    </div>
                    @else
                        <input class="d-none" name="score" {{$title !== null ? 'required' : ''}} id="{{$title !== null ? 'newScore' : 'editScore'}}" type="text" value="">
                    @endif
                    @if($title !== null)
                        <span visible-when-invalid="valueMissing" validation-for="{{$title !== null ? 'newScore' : 'editScore'}}">
                            امتیاز خود را وارد نمائید!
                        </span>
                    @endif
                </div>
                <input type="hidden" name="parent_id" value="" [value]="replayCommentId"/>
                <input type="hidden" name="commentable_id" value="{{ $product_id }}"/>
                <input type="hidden" name="commentable_type" value="product"/>
                <div class="text-left row m-0 ltr">
                    <button class="btn btn-primary pr-5 {{!$title ? 'mr-1' : ''}}">
                        ارسال
                    </button>
                    @if(!$title)
                        <button class="btn btn-danger pr-5" type="button" on="tap:reply-comment-form.clear,comment-modal.close">
                            انصراف
                        </button>
                    @endif
                </div>
            </div>
            <div submit-error class="alert alert-danger">
                <template type="amp-mustache">
                    @lang('Error!') @{{message}}
                </template>
            </div>
        </div>
    </form>
</div>
<amp-lightbox id="success-run" layout="nodisplay">
    <div class="lightbox" role="button" tabindex="0" on="tap:success-run.close">
        <div class="alert alert-success form-success">
            !درخواست شما با موفقیت ثبت شد
        </div>
    </div>
</amp-lightbox>
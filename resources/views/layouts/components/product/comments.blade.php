<div id="product-comments" class="part">
    <h3 class="part-title"><i class="fa fa-commenting"></i>
        @lang('User Comments about') {{ $product->name }}</h3>


    <my-comment-form
            recaptcha-sitekey="{{ \App\Models\Setting::get('recaptcha.status', '0') == '1' ? \App\Models\Setting::get('recaptcha.sitekey') : '' }}"
            id="{{ $captcha_form_id }}"
            :user="{{ json_encode($user) }}"
            product-id="{{ $product->id }}">
    </my-comment-form>


    @foreach($comments as $comment)
        <div class="comment-box">
            <div class="comment-date">
                <span class="comment-author">
                    @if ($comment->user)
                        {{ $comment->user->name }} {{ $comment->user->label }}
                    @else
                        {{ $comment->name }}
                    @endif
                </span> @lang('At Date') {{ $comment->created_at }}
            </div>
            <div class="comment-text">
                {!! $comment->text !!}

                @foreach($comment->children as $child)
                    <div class="comment-box">
                        <div class="comment-date">
                            <span class="comment-author">
                                @if ($child->user)
                                    {{ $child->user->name }} {{ $child->user->label }}
                                @else
                                    {{ $child->name }}
                                @endif
                            </span> @lang('At Date') {{ $child->created_at }}
                        </div>
                        <div class="comment-text">
                            {!! $child->text !!}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

<div class="row mb-3" style="min-height: 134px;">
    <div class="col-xx-7 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12">
        <h3 class="product-box-title text-danger">
            <i class="it it-user-feedback mr-1"></i>امتیاز و دیدگاه کاربران
            <span class="text-secondary">{{ $product['name'] }}</span>
        </h3>
    </div>

    @if($product['users_score_average'] > 0)
        <div class="col-xx-5 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12">
            <div class="num-fa product-score-ps p-2">
                
                <div class="ps-gr" dir="ltr">
                    @foreach ([5, 4, 3, 2, 1] as $num)
                        <div class="ps-bc">
                            <div class="ps-bl">{{ $num }}</div>
                            <div class="ps-ba">
                                <product-comments :product="{{ json_encode($product) }}">
                                    <template slot="actions" slot-scope="{getWidth}">
                                        <div :class="['ps-col', 'ps-col-' + {{$num}}]" :style="'width: ' + getWidth({{ $num }}) + '%;'"></div>
                                    </template>
                                </product-comments>
                            </div>
                        </div>
                    @endforeach
                </div>
            

                <div class="ps-nu">
                    <div class="ps-sc">{{ round(($product['users_score_average'] + PHP_FLOAT_EPSILON) * 100) / 100 }}</div>
                    <div class="ps-st" dir="ltr">
                        
                        <div title="'امتیاز {{ round($product['users_score_average'], 2) }} ستاره از 5 ستاره از تعداد {{ $product['users_score_count'] }} رای'">
                            @foreach ([5, 4, 3, 2, 1] as $num)
                                @if($num <= $product['users_score_average'])
                                    <i class="it it-rate star"></i>   
                                @else
                                    <i class="it it-rate-o star-h star">
                                        @if($num === $product['users_score_average'] + 1)
                                            <product-comments :product="{{ json_encode($product) }}">
                                                <template slot="actions" slot-scope="{getStarWidth}">
                                                    <i class="it it-rate star star-c" :style="'width: ' + getStarWidth() + '%;'"></i>
                                                </template>
                                            </product-comments>
                                        @endif
                                    </i>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="ps-co">
                        {{ $product['users_score_count'] }}
                        <i class="it it-user"></i>
                    </div>
                </div>

            
            </div>
        </div>
    @endif
</div>

<div class="product-comments-pc">
    @foreach ($comments as $comment)
        <div class="pc-co p-2 rounded" :id="{{ $comment['id'] }}">
            <div class="pc-av">
                @if(!$comment['avatar'])
                    <i class="it it-avatar"></i>
                @else
                    @if($comment['link'])
                        <a :href="'{{ $comment['link'] }}'" target="_blank">
                            <product-comments>
                                <template slot="actions" slot-scope="{getAvatar}">
                                    <div :style="getAvatar({{ json_encode(array_intersect_key($comment, array_flip(['avatar']))) }})"></div>
                                </template>
                            </product-comments>
                        </a>
                    @else
                        <product-comments>
                            <template slot="actions" slot-scope="{getAvatar}">
                                <div :style="getAvatar({{ json_encode(array_intersect_key($comment, array_flip(['avatar']))) }})"></div>
                            </template>
                        </product-comments>
                    @endif
                @endif
            </div>

            <div class="pc-ma">
                <div class="pc-he">
                    <div class="pc-na font-weight-bold">
                        @if($comment['link'])
                            <a :href="'{{$comment['link']}}'" target="_blank">{{ $comment['name'] }}</a>
                        @else
                            {{ $comment['name'] }}
                        @endif
                    </div>
                    <div class="pc-st" style="height: 35px;width: 70px;">
                        <template v-for="num in [1, 2, 3, 4, 5]">
                            <i v-if="num <= {{$comment['score']}}" class="it it-rate star"></i>
                            <i v-else class="it it-rate-o star-h star"></i>
                        </template>
                    </div>

                    <div class="pc-da num-fa text-sm">{{ $comment['date'] }}</div>

                    <div class="d-flex" style="min-height: 49px;min-width: 100px;">
                        <div class="pc-li">
                            <product-comments>
                                <template slot="actions" slot-scope="{like, getLikeClass, likesCount}">
                                    <button class="btn btn-sm"
                                            @click.prevent="like({{ json_encode(array_intersect_key($comment, array_flip(['id', 'like', 'likes']))) }})">
                                    <span class="num-fa">
                                         <template v-if="likesCount">
                                            <span>@{{likesCount}}</span>
                                         </template>
                                        <template v-else>
                                            {{ $comment['likes'] }}
                                        </template>
                                    </span>
                                        <template v-if="likesCount">
                                            <i class="it it-thumb-up text-danger"></i>
                                        </template>
                                        <template v-else>
                                            <i :class="['it', getLikeClass({{ json_encode(array_intersect_key($comment, array_flip(['like']))) }})]"></i>
                                        </template>
                                    </button>
                                </template>
                            </product-comments>
                        </div>
                        <div class="pc-re ml-4">
                            <product-comments>
                                <template slot="actions" slot-scope="{reply}">
                                    <button class="btn" title="پاسخ به این دیدگاه" @click.prevent="reply({{ json_encode(array_intersect_key($comment, array_flip(['id', 'like']))) }})">
                                        <span class="">پاسخ به دیدگاه</span>
                                        <i class="it it-reply"></i>
                                    </button>
                                </template>
                            </product-comments>
                        </div>
                    </div>


                </div>

                <div class="pc-te">{{ $comment['text'] }}</div>

                <product-comments :product="{{ json_encode($product) }}" :comments="{{ json_encode($comments) }}" user="{{ json_encode($user) }}">
                    <template slot="actions" slot-scope="{selected_id, cancelReply, comment_data}">
                        <div v-if="$store.state.comment_selected_id && $store.state.comment_selected_id === {{$comment['id']}}" class="product-comments-fo p-3 rounded mt-3">
                            <product-comments-form v-model="comment_data" @cancel="cancelReply" parent-id="{{$comment['id']}}"
                                                   title="پاسخ شما به دیدگاه {{$comment['name']}}"
                                                   user="{{json_encode($user)}}"
                                                   text-description="به دیدگاه {{$comment['name']}} اینجا پاسخ دهید.">
                            </product-comments-form>
                        </div>
                    </template>
                </product-comments>
                

                @if(count($comment['children']))
                    <div class="product-comments-ch">

                        @foreach($comment['children'] as $child)
                            <div class="pc-ch-co mt-3 p-2 rounded" id="{{$child['id']}}">
                                <div class="pc-av" style="width: 49px;height: 49px">
                                    @if(!$child['avatar'])
                                        <i class="it it-avatar"></i>
                                    @else   
                                        @if($child['link'])   
                                            <a href="{{$child['link']}}" target="_blank">
                                                <product-comments>
                                                    <template slot="actions" slot-scope="{getAvatar}">
                                                        <div :style="getAvatar({{json_encode($child)}})"></div>
                                                    </template>
                                                </product-comments>
                                            </a>
                                        @else
                                            <product-comments>
                                                <template slot="actions" slot-scope="{getAvatar}">
                                                    <div :style="getAvatar({{json_encode($child)}})"></div>
                                                </template>
                                            </product-comments>
                                        @endif
                                    @endif
                                </div>

                                <div class="pc-ma">
                                    <div class="pc-he">
                                        <div class="pc-na font-weight-bold">
                                            @if($child['link'])   
                                                <a href="{{$child['link']}}" target="_blank">{{ $child['name'] }}</a>
                                            @else
                                                {{ $child['name'] }}
                                            @endif
                                        </div>
                                        <div class="pc-da num-fa text-sm">{{ $child['date'] }}</div>
                                        <div class="pc-li" style="min-height: 49px">
                                            <product-comments>
                                                <template slot="actions" slot-scope="{like, getLikeClass, likesCount}">
                                                    <button class="btn btn-sm"
                                                            @click.prevent="like({{ json_encode($child) }})">
                                                        <span class="num-fa">
                                                             <template v-if="likesCount">
                                                                <span>@{{likesCount}}</span>
                                                             </template>
                                                            <template v-else>
                                                                {{ $child['likes'] }}
                                                            </template>
                                                        </span>
                                                        <template v-if="likesCount">
                                                            <i class="it it-thumb-up text-danger"></i>
                                                        </template>
                                                        <template v-else>
                                                            <i :class="['it', getLikeClass({{ json_encode($child) }})]"></i>
                                                        </template>
                                                    </button>
                                                </template>
                                            </product-comments>
                                            
                                        </div>
                                        <div class="pc-re ml-4" style="min-height: 49px">

                                            <product-comments>
                                                <template slot="actions" slot-scope="{reply}">
                                                    <button class="btn" title="پاسخ به این دیدگاه" @click.prevent="reply({{json_encode($child)}})">
                                                        <span class="">پاسخ به دیدگاه</span>
                                                        <i class="it it-reply"></i>
                                                    </button>
                                                </template>
                                            </product-comments>
                                           
                                        </div>
                                    </div>
                                    <div class="pc-te">{{ $child['text'] }}</div>
        
                                   
        
                                    <product-comments :product="{{ json_encode($product) }}" :comments="{{ json_encode($comments) }}" user="{{ json_encode($user) }}">
                                        <template slot="actions" slot-scope="{cancelReply, selected_id, comment_data}">
                                            <div v-if="$store.state.comment_selected_id && $store.state.comment_selected_id === {{ $child['id'] }}" class="product-comments-fo p-3 rounded mt-3">
                                                <product-comments-form v-model="comment_data" @cancel="cancelReply" parent-id="{{ $child['id'] }}"
                                                                       title="پاسخ شما به دیدگاه {{ $child['name'] }}"
                                                                       user="{{json_encode($user)}}"
                                                                       text-description="به دیدگاه {{ $child['name'] }} اینجا پاسخ دهید.">
                                                </product-comments-form>
                                            </div>
                                        </template>
                                    </product-comments>
                                    
                                    @if(count($child['children']))
                                        <div class="product-comments-ch">

                                            @foreach($child['children'] as $child1)
                                                <div class="pc-ch-co mt-3 p-2 rounded" id="{{$child1['id']}}">
                                                    <div class="pc-av">
                                                        @if(!$child1['avatar'])
                                                            <i class="it it-avatar"></i>
                                                        @else
                                                            @if($child1['link'])
                                                                <a href="{{$child1['link']}}" target="_blank">

                                                                    <product-comments>
                                                                        <template slot="actions" slot-scope="{getAvatar}">
                                                                            <div :style="getAvatar({{json_encode($child1)}})"></div>
                                                                        </template>
                                                                    </product-comments>



                                                                </a>
                                                            @else
                                                                <product-comments>
                                                                    <template slot="actions" slot-scope="{getAvatar}">
                                                                        <div :style="getAvatar({{json_encode($child1)}})"></div>
                                                                    </template>
                                                                </product-comments>
                                                            @endif
                                                        @endif
                                                    </div>
                                                    <div class="pc-ma">
                                                        <div class="pc-he">
                                                            <div class="pc-na font-weight-bold">
                                                                @if($child1['link'])
                                                                    <a href="{{$child1['link']}}" target="_blank">{{ $child1['name'] }}</a>
                                                                @else
                                                                    {{ $child1['name'] }}
                                                                @endif
                                                            </div>
                                                            <div class="pc-da num-fa text-sm">{{ $child1['date'] }}</div>
                                                            <div class="pc-li" style="min-height: 49px">
                                                                <product-comments>
                                                                    <template slot="actions" slot-scope="{like, getLikeClass, likesCount}">
                                                                        <button class="btn btn-sm"
                                                                                @click.prevent="like({{ json_encode($child1) }})">
                                                                            <span class="num-fa">
                                                                                 <template v-if="likesCount">
                                                                                    <span>@{{likesCount}}</span>
                                                                                 </template>
                                                                                <template v-else>
                                                                                    {{ $child1['likes'] }}
                                                                                </template>
                                                                            </span>
                                                                            <template v-if="likesCount">
                                                                                <i class="it it-thumb-up text-danger"></i>
                                                                            </template>
                                                                            <template v-else>
                                                                                <i :class="['it', getLikeClass({{ json_encode($child1) }})]"></i>
                                                                            </template>
                                                                        </button>
                                                                    </template>
                                                                </product-comments>
                                                            </div>
                                                        </div>
                                                        <div class="pc-te">{{ $child1['text'] }}</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif        
                                </div>
                            </div>
                        @endforeach

                    </div>
                @endif
            </div>

        </div>
    @endforeach


    @if(count($comments) >= 15 && request('comment') !== 'all')
        <div class="col-12 text-center mb-3">
            <a href="{{ url()->current() }}?comment=all#product-comments" class="btn btn-more bg-white shadow text-primary">
                نمایش بیشتر <i class="it it-arrow-down"></i>
            </a>
        </div>
    @endif
    


</div>

<div style="@if($isDesktop) min-height: 410px; @else  min-height: 637px; @endif">
    <product-comments :product="{{ json_encode($product) }}" :comments="{{ json_encode($comments) }}" user="{{ json_encode($user) }}">
        <template slot="actions" slot-scope="{selected_id, comment_data}">
            <div v-if="!selected_id" class="product-comments-fo p-3 rounded">
                <product-comments-form v-model="comment_data" user="{{json_encode($user)}}"></product-comments-form>
            </div>
        </template>
    </product-comment>
</div>

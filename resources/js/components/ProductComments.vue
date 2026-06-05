<template>
    <div>
        <slot name="actions" :getWidth="getWidth" :getLikeClass="getLikeClass" :like="like" :reply="reply" :cancelReply="cancelReply" :selected_id="selected_id" 
        :comment_data="comment_data" :getAvatar="getAvatar" :flagLoadMoreComment="flagLoadMoreComment" :loadMoreComment="loadMoreComment" :likesCount="likesCount"></slot>
        <!-- <div v-if="loaded" class="row mb-3">
            <div class="col-xx-7 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12">
                <h3 class="product-box-title text-danger">
                    <i class="it it-user-feedback mr-1"></i>امتیاز و دیدگاه کاربران
                    <span class="text-secondary">{{ product.name }}</span>
                </h3>

            </div>
            <div v-if="product.users_score_average > 0" class="col-xx-5 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12">
                <div class="num-fa product-score-ps p-2">
                    <div class="ps-gr" dir="ltr">
                        <div v-for="num in [5, 4, 3, 2, 1]" class="ps-bc">
                            <div class="ps-bl">{{ num }}</div>
                            <div class="ps-ba">
                                <div :class="['ps-col', 'ps-col-' + num]"
                                     :style="'width: ' + getWidth(num) + '%;'"></div>
                            </div>
                        </div>
                    </div>

                    <div class="ps-nu">
                        <div class="ps-sc">{{ Math.round((product.users_score_average + Number.EPSILON) * 100) / 100 }}</div>
                        <div class="ps-st" dir="ltr">
                            <div
                                :title="'امتیاز ' + (Math.round((product.users_score_average + Number.EPSILON) * 100) / 100) + ' ستاره از 5 ستاره از تعداد ' + product.users_score_count + ' رای'">
                                <template v-for="num in [1, 2, 3, 4, 5]">
                                    <i v-if="num <= (product.users_score_average)" class="it it-rate star"></i>
                                    <i v-else class="it it-rate-o star-h star">
                                        <i v-if="num === parseInt(product.users_score_average) + 1"
                                           class="it it-rate star star-c"
                                           :style="'width: ' + getStarWidth() + '%;'"></i>
                                    </i>
                                </template>
                            </div>
                        </div>
                        <div class="ps-co">
                            {{ product.users_score_count }}
                            <i class="it it-user"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="product-comments-pc">
            <template v-for="comment in resultComments">
                <div class="pc-co p-2 rounded" :id="comment.id">
                    <div class="pc-av">
                        <template v-if="!comment.avatar">
                            <i class="it it-avatar"></i>
                        </template>
                        <template v-else>
                            <template v-if="comment.link">
                                <a :href="comment.link" target="_blank">
                                    <div :style="getAvatar(comment)"></div>
                                </a>
                            </template>
                            <template v-else>
                                <div :style="getAvatar(comment)"></div>
                            </template>
                        </template>
                    </div>
                    <div class="pc-ma">
                        <div class="pc-he">
                            <div class="pc-na font-weight-bold">
                                <template v-if="comment.link">
                                    <a :href="comment.link" target="_blank">{{ comment.name }}</a>
                                </template>
                                <template v-else>
                                    {{ comment.name }}
                                </template>
                            </div>
                            <div class="pc-st">
                                <template v-for="num in [1, 2, 3, 4, 5]">
                                    <i v-if="num <= comment.score" class="it it-rate star"></i>
                                    <i v-else class="it it-rate-o star-h star"></i>
                                </template>
                            </div>
                            <div class="pc-da num-fa text-sm">{{ comment.date }}</div>
                            <div class="pc-li">
                                <button class="btn btn-sm" @click.prevent="like(comment)">
                                    <span class="num-fa">{{ comment.likes }}</span>
                                    <i :class="['it', getLikeClass(comment)]"></i>
                                </button>
                            </div>
                            <div class="pc-re ml-4">
                                <button class="btn" title="پاسخ به این دیدگاه" @click.prevent="reply(comment)">
                                    <span class="">پاسخ به دیدگاه</span>
                                    <i class="it it-reply"></i>
                                </button>
                            </div>
                        </div>

                        <div class="pc-te">{{ comment.text }}</div>

                        <div v-if="selected_id && selected_id === comment.id" class="product-comments-fo p-3 rounded mt-3">
                            <product-comments-form v-model="comment_data" @cancel="cancelReply" :parent-id="comment.id"
                                                   :title="'پاسخ شما به دیدگاه' + ' ' + comment.name"
                                                   :user="user"
                                                   :text-description="'به دیدگاه' + ' ' + comment.name + ' ' + 'اینجا پاسخ دهید.'">
                            </product-comments-form>
                        </div>

                        <div v-if="comment.children.length" class="product-comments-ch">
                            <div v-for="child in comment.children" class="pc-ch-co mt-3 p-2 rounded" :id="child.id">
                                <div class="pc-av">
                                    <template v-if="!child.avatar">
                                        <i class="it it-avatar"></i>
                                    </template>
                                    <template v-else>
                                        <template v-if="child.link">
                                            <a :href="child.link" target="_blank">
                                                <div :style="getAvatar(child)"></div>
                                            </a>
                                        </template>
                                        <template v-else>
                                            <div :style="getAvatar(child)"></div>
                                        </template>
                                    </template>
                                </div>
                                <div class="pc-ma">
                                    <div class="pc-he">
                                        <div class="pc-na font-weight-bold">
                                            <template v-if="child.link">
                                                <a :href="child.link" target="_blank">{{ child.name }}</a>
                                            </template>
                                            <template v-else>
                                                {{ child.name }}
                                            </template>
                                        </div>
                                        <div class="pc-da num-fa text-sm">{{ child.date }}</div>
                                        <div class="pc-li">
                                            <button class="btn btn-sm" @click.prevent="like(child)">
                                                <span class="num-fa">{{ child.likes }}</span>
                                                <i :class="['it', getLikeClass(child)]"></i>
                                            </button>
                                        </div>
                                        <div class="pc-re ml-4">
                                            <button class="btn" title="پاسخ به این دیدگاه" @click.prevent="reply(child)">
                                                <span class="">پاسخ به دیدگاه</span>
                                                <i class="it it-reply"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="pc-te">{{ child.text }}</div>

                                    <div v-if="selected_id && selected_id === child.id" class="product-comments-fo p-3 rounded mt-3">
                                        <product-comments-form v-model="comment_data" @cancel="cancelReply" :parent-id="child.id"
                                                               :title="'پاسخ شما به دیدگاه' + ' ' + child.name"
                                                               :user="user"
                                                               :text-description="'به دیدگاه' + ' ' + child.name + ' ' + 'اینجا پاسخ دهید.'">
                                        </product-comments-form>
                                    </div>

                                    <div v-if="child.children.length" class="product-comments-ch">
                                        <div v-for="child1 in child.children" class="pc-ch-co mt-3 p-2 rounded" :id="child1.id">
                                            <div class="pc-av">
                                                <template v-if="!child1.avatar">
                                                    <i class="it it-avatar"></i>
                                                </template>
                                                <template v-else>
                                                    <template v-if="child1.link">
                                                        <a :href="child1.link" target="_blank">
                                                            <div :style="getAvatar(child1)"></div>
                                                        </a>
                                                    </template>
                                                    <template v-else>
                                                        <div :style="getAvatar(child1)"></div>
                                                    </template>
                                                </template>
                                            </div>
                                            <div class="pc-ma">
                                                <div class="pc-he">
                                                    <div class="pc-na font-weight-bold">
                                                        <template v-if="child1.link">
                                                            <a :href="child1.link" target="_blank">{{ child1.name }}</a>
                                                        </template>
                                                        <template v-else>
                                                            {{ child1.name }}
                                                        </template>
                                                    </div>
                                                    <div class="pc-da num-fa text-sm">{{ child1.date }}</div>
                                                    <div class="pc-li">
                                                        <button class="btn btn-sm" @click.prevent="like(child1)">
                                                            <span class="num-fa">{{ child1.likes }}</span>
                                                            <i :class="['it', getLikeClass(child1)]"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="pc-te">{{ child1.text }}</div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <div class="col-12 text-center mb-3" v-if="comments.length >= 15">
                <span class="btn btn-more bg-white shadow text-primary" v-if="flagLoadMoreComment" @click="loadMoreComment">
                    نمایش بیشتر <i data-v-6f528c12="" class="it it-arrow-down"></i>
                </span>
            </div>
        </div>
        <div v-if="!selected_id" class="product-comments-fo p-3 rounded">
            <product-comments-form v-model="comment_data" :user="user"></product-comments-form>
        </div> -->
    </div>
</template>

<script>
import productCommentsForm from "./ProductCommentsForm";
export default {
    name: "product-comments",
    components: {productCommentsForm},
    data() {
        let self = this;

        return {
            likesCount: 0,
            loaded: false,
            resultComments: null,
            comment_data: {
                commentable_id: null,
                commentable_type: 'product',
                name: null,
                email: null,
                website: null,
                score: null,
                text: null,
                parent_id: null,
            },
            selected_id: null,
            flagLoadMoreComment: true
        };
    },
    props: {
        product: {
            default: null
        },
        comments: {
            default: null
        },
        user: {
            default: null
        },
    },
    methods: {
        fetch() {
            this.comment_data.commentable_id = this.product?.id
            this.loaded = true;
        },
        getWidth(num) {
            let self = this;
            let max = self.product['score_1_count'];
            [5, 4, 3, 2, 1].forEach(function (n) {
                if (max < self.product['score_' + n + '_count']) {
                    max = self.product['score_' + n + '_count'];
                }
            });

            let result = (self.product['score_' + num + '_count'] * 100) / max;
            return result.toFixed();
        },
        getStarWidth() {
            let s = this.product.users_score_average;
            return parseInt((s - parseInt(s)) * 100);
        },
        like(comment) {
            axios.post(`${this.$root.siteUrl}comments/${comment.id}/like`).then(() => {
                if (typeof comment.likes !== "undefined") {
                    comment.likes++
                    this.likesCount = comment.likes
                } else {
                    this.likesCount = 1
                }
            })
        },
        getLikeClass(comment) {
            return comment.like ? 'it-thumb-up text-danger' : 'it-thumb-up-o';
        },
        getAvatar(comment) {
            return 'background-image: url(' + (this.$root.siteUrl + (comment.avatar === 'a' ? 'images/itbazar-logo/itbazar.com-logo-black-121x57.webp' : 'uploadfiles/sellers/' + comment.avatar)) + ')';
        },
        reply(comment) {
            this.$store.state.comment_selected_id = comment.id;
            this.comment_data.parent_id = comment.id;
        },
        cancelReply() {
            this.$store.state.comment_selected_id = null;
        },
        loadMoreComment() {
            let _this = this
            axios.get(`/comments/${this.product.id}`).then(res => {
                _this.resultComments = res.data
                _this.flagLoadMoreComment = false
            })
        },
    },
    mounted() {
        this.resultComments = this.comments
        this.fetch();

        window.CS = this;
    }
}
</script>

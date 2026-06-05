<template>
    <div class="comments">
        <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>

        <div>
            <a :href="$root.siteUrl + 'admin/comments'" class="btn btn-danger ml-1">
                <i class="fa fa-close"></i> بستن
            </a>

            <hr/>
        </div>

        <div v-if="show" class="row">
            <div class="col-xx-9 col-el-8 col-xl-8 col-lg-8 col-12">
                <div class="pc-co mb-3 p-2 rounded">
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
                            <div :class="['pc-na font-weight-bold', comment.status === 'p' ? '' : 'pc-unp']">
                                <span v-if="comment.user && comment.user.seller" title="عنوان فروشگاه">
                                    {{ comment.user.seller.store_name }}
                                </span>
                                <span v-if="comment.user" title="نام کابر">
                                    ( {{ comment.user.name }} )
                                </span>
                                <span v-if="comment.name" class="text-sm text-secondary ml-1" title="نام فرستنده دیدگاه">
                                    {{ comment.name }}
                                </span>


                                <template v-if="comment.user && comment.user.seller && comment.user.seller.website">
                                    <a :href="comment.user.seller.website" target="_blank" rel="nofollow noopener noreferrer"
                                        :title="comment.user.seller.website">
                                        <i class="fa fa-globe fa-lg"></i>
                                    </a>
                                </template>
                                <template v-else-if="comment.website">
                                    <a :href="comment.website" target="_blank" rel="nofollow noopener noreferrer"
                                       :title="comment.website">
                                        <i class="fa fa-globe fa-lg"></i>
                                    </a>
                                </template>
                            </div>
                            <div class="pc-st">
                                <template v-for="num in [1, 2, 3, 4, 5]">
                                    <i v-if="num <= comment.score" class="it it-rate star"></i>
                                    <i v-else class="it it-rate-o star-h star"></i>
                                </template>
                            </div>
                            <div class="pc-da num-fa text-sm">{{ comment.created_at_fa_format }}</div>
                            <div class="pc-li">
                                <span class="num-fa ml-2">{{ comment.likes }}</span>
                                <button class="btn btn-sm" disabled>
                                    <i class="it it-thumb-up-o"></i>
                                </button>
                            </div>

                            <div v-if="$root.can('delete', 'Comment', user)" class="pc-de">
                                <button class="btn btn-sm text-dark" title="حذف" @click.prevent="deleteItem(comment)">
                                    <i class="it it-trash-bin"></i>
                                </button>
                            </div>

                            <div class="pc-re">
                                <button class="btn btn-sm text-dark" title="پاسخ به این دیدگاه" @click.prevent="replyItem(comment)">
                                    <i class="it it-reply"></i>
                                </button>
                            </div>

                            <div class="pc-ed">
                                <button class="btn btn-sm text-dark" title="ویرایش" @click.prevent="editItem(comment)">
                                    <i class="it it-pencil"></i>
                                </button>
                            </div>

                            <div v-if="$root.can('status', 'Comment', user)" class="pc-pu">
                                <button v-if="comment.status === 'p'" class="btn btn-sm text-dark" title="منتشر شده" @click.prevent="unpublishItem(comment)">
                                    <i class="it it-view"></i>
                                </button>
                                <button v-else class="btn btn-sm text-secondary" title="برای انتشار کلیک کنید" @click.prevent="publishItem(comment)">
                                    <i class="it it-not-view"></i>
                                </button>
                            </div>
                        </div>

                        <div :class="['pc-te', comment.status === 'p' ? '' : 'pc-unp']">{{ comment.text }}</div>

                        <div v-if="comment.children.length" class="product-comments-ch">
                            <div v-for="child in comment.children" class="pc-ch-co mt-3 p-2 rounded">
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
                                        <div :class="['pc-na font-weight-bold', comment.status === 'p' && child.status === 'p' ? '' : 'pc-unp']">
                                            <span v-if="child.user && child.user.seller" title="عنوان فروشگاه">
                                                {{ child.user.seller.store_name }}
                                            </span>
                                            <span v-if="child.user" title="نام کابر">
                                                ( {{ child.user.name }} )
                                            </span>
                                            <span v-if="child.name" class="text-sm text-secondary ml-1" title="نام فرستنده دیدگاه">
                                                {{ child.name }}
                                            </span>

                                            <template v-if="child.user && child.user.seller && child.user.seller.website">
                                                <a :href="child.user.seller.website" target="_blank" rel="nofollow noopener noreferrer"
                                                   :title="child.user.seller.website">
                                                    <i class="fa fa-globe fa-lg"></i>
                                                </a>
                                            </template>
                                            <template v-else-if="child.website">
                                                <a :href="child.website" target="_blank" rel="nofollow noopener noreferrer"
                                                   :title="child.website">
                                                    <i class="fa fa-globe fa-lg"></i>
                                                </a>
                                            </template>
                                        </div>

                                        <div class="pc-da num-fa text-sm">{{ child.created_at_fa_format }}</div>

                                        <div class="pc-li">
                                            <span class="num-fa ml-2">{{ child.likes }}</span>
                                            <button class="btn btn-sm" disabled>
                                                <i class="it it-thumb-up-o"></i>
                                            </button>
                                        </div>

                                        <div v-if="$root.can('delete', 'Comment', user)" class="pc-de">
                                            <button class="btn btn-sm text-dark" title="حذف" @click.prevent="deleteItem(child)">
                                                <i class="it it-trash-bin"></i>
                                            </button>
                                        </div>

                                        <div class="pc-re">
                                            <button class="btn btn-sm text-dark" title="پاسخ به این دیدگاه" @click.prevent="replyItem(child)">
                                                <i class="it it-reply"></i>
                                            </button>
                                        </div>

                                        <div class="pc-ed">
                                            <button class="btn btn-sm text-dark" title="ویرایش" @click.prevent="editItem(child)">
                                                <i class="it it-pencil"></i>
                                            </button>
                                        </div>

                                        <div v-if="$root.can('status', 'Comment', user)" class="pc-pu">
                                            <button v-if="comment.status === 'p' && child.status === 'p'" class="btn btn-sm text-dark" title="منتشر شده" @click.prevent="unpublishItem(child)">
                                                <i class="it it-view"></i>
                                            </button>
                                            <button v-else class="btn btn-sm text-secondary" title="برای انتشار کلیک کنید" @click.prevent="publishItem(child)">
                                                <i class="it it-not-view"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div :class="['pc-te', comment.status === 'p' && child.status === 'p' ? '' : 'pc-unp']">{{ child.text }}</div>

                                    <div v-if="child.children.length" class="product-comments-ch">
                                        <div v-for="child1 in child.children" class="pc-ch-co mt-3 p-2 rounded" >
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
                                                    <div :class="['pc-na font-weight-bold', comment.status === 'p' && child.status === 'p' && child1.status === 'p' ? '' : 'pc-unp']">
                                            <span v-if="child1.user && child1.user.seller" title="عنوان فروشگاه">
                                                {{ child1.user.seller.store_name }}
                                            </span>
                                                        <span v-if="child1.user" title="نام کابر">
                                                ( {{ child1.user.name }} )
                                            </span>
                                                        <span v-if="child1.name" class="text-sm text-secondary ml-1" title="نام فرستنده دیدگاه">
                                                {{ child1.name }}
                                            </span>

                                                        <template v-if="child1.user && child1.user.seller && child1.user.seller.website">
                                                            <a :href="child1.user.seller.website" target="_blank" rel="nofollow noopener noreferrer"
                                                               :title="child1.user.seller.website">
                                                                <i class="fa fa-globe fa-lg"></i>
                                                            </a>
                                                        </template>
                                                        <template v-else-if="child1.website">
                                                            <a :href="child1.website" target="_blank" rel="nofollow noopener noreferrer"
                                                               :title="child1.website">
                                                                <i class="fa fa-globe fa-lg"></i>
                                                            </a>
                                                        </template>
                                                    </div>

                                                    <div class="pc-da num-fa text-sm">{{ child1.created_at_fa_format }}</div>

                                                    <div class="pc-li">
                                                        <span class="num-fa ml-2">{{ child1.likes }}</span>
                                                        <button class="btn btn-sm" disabled>
                                                            <i class="it it-thumb-up-o"></i>
                                                        </button>
                                                    </div>

                                                    <div v-if="$root.can('delete', 'Comment', user)" class="pc-de">
                                                        <button class="btn btn-sm text-dark" title="حذف" @click.prevent="deleteItem(child1)">
                                                            <i class="it it-trash-bin"></i>
                                                        </button>
                                                    </div>

                                                    <div class="pc-ed">
                                                        <button class="btn btn-sm text-dark" title="ویرایش" @click.prevent="editItem(child1)">
                                                            <i class="it it-pencil"></i>
                                                        </button>
                                                    </div>

                                                    <div v-if="$root.can('status', 'Comment', user)" class="pc-pu">
                                                        <button v-if="comment.status === 'p' && child.status === 'p' && child1.status === 'p'" class="btn btn-sm text-dark" title="منتشر شده"
                                                                @click.prevent="unpublishItem(child1)">
                                                            <i class="it it-view"></i>
                                                        </button>
                                                        <button v-else class="btn btn-sm text-secondary" title="برای انتشار کلیک کنید" @click.prevent="publishItem(child1)">
                                                            <i class="it it-not-view"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div :class="['pc-te', comment.status === 'p' && child.status === 'p' && child1.status === 'p' ? '' : 'pc-unp']">{{ child1.text }}</div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xx-3 col-el-4 col-xl-4 col-lg-4 col-12 text-center">
                <a :href="comment.commentable.link" target="_blank" :title="comment.commentable.name">
                    <img v-if="comment.commentable.image" :src="comment.commentable.image.url['medium']">
                </a>
                <div class="mt-3">
                    <a :href="comment.commentable.link" target="_blank" class="text-dark font-weight-bold"
                       :title="comment.commentable.name">
                        {{ comment.commentable.name }}
                    </a>
                </div>
                <div class="text-secondary">{{ comment.commentable.title }}</div>
                <div v-if="comment.commentable.users_score_average > 0" class="">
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
                            <div class="ps-sc">{{ comment.commentable.users_score_average }}</div>
                            <div class="ps-st" dir="ltr">
                                <div
                                    :title="'امتیاز ' + comment.commentable.users_score_average + ' ستاره از 5 ستاره از تعداد ' + comment.commentable.users_score_count + ' رای'">
                                    <template v-for="num in [1, 2, 3, 4, 5]">
                                        <i v-if="num <= (comment.commentable.users_score_average)" class="it it-rate star"></i>
                                        <i v-else class="it it-rate-o star-h star">
                                            <i v-if="num === parseInt(comment.commentable.users_score_average) + 1"
                                               class="it it-rate star star-c"
                                               :style="'width: ' + getStarWidth() + '%;'"></i>
                                        </i>
                                    </template>
                                </div>
                            </div>
                            <div class="ps-co">
                                {{ comment.commentable.users_score_count }}
                                <i class="it it-user"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else-if="error404">
            <div class="alert alert-danger">404: یافت نشد!</div>
        </div>

        <!-- commentEditModal -->
        <div class="modal fade" id="commentEditModal" tabindex="-1" role="dialog"
             aria-labelledby="commentEditModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div v-if="selected" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="commentEditModalLabel">
                            ویرایش دیدگاه:
                            <span>
                                <span v-if="selected.user && selected.user.seller">
                                    {{ selected.user.seller.store_name }}
                                </span>
                                <span v-if="selected.user">
                                    ( {{ selected.user.name }} )
                                </span>
                                <span v-if="selected.name" class="text-sm text-secondary ml-1">
                                    {{ selected.name }}
                                </span>
                            </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- role -->
                        <div class="form-group">
                            <div class="form-row">
                                <label class="col-2"><strong>گروه</strong></label>
                                <div class="col-10">
                                    {{ selected.user && selected.user.role ? selected.user.role.name : 'مهمان' }}
                                </div>
                            </div>
                        </div>

                        <template v-if="selected.user">
                            <!-- name -->
                            <div class="form-group">
                                <div class="form-row">
                                    <label class="col-2"><strong>نام</strong></label>
                                    <div class="col-10">
                                        {{ selected.user.name }}
                                    </div>
                                </div>
                            </div>

                            <!-- email -->
                            <div class="form-group">
                                <div class="form-row">
                                    <label class="col-2"><strong>ایمیل</strong></label>
                                    <div class="col-10">
                                        {{ selected.user.email }}
                                    </div>
                                </div>
                            </div>

                            <!-- mobile -->
                            <div class="form-group">
                                <div class="form-row">
                                    <label class="col-2"><strong>موبایل</strong></label>
                                    <div class="col-10">
                                        {{ selected.user.mobile }}
                                    </div>
                                </div>
                            </div>

                            <!-- website -->
                            <div v-if="selected.user.seller" class="form-group">
                                <div class="form-row">
                                    <label class="col-2"><strong>وب سایت</strong></label>
                                    <div class="col-10">
                                        <input type="url" :value="selected.user.seller.website" class="form-control" disabled>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <template v-else>
                            <!-- name -->
                            <div class="form-group">
                                <div class="form-row">
                                    <label for="edit-name" class="col-2"><strong>نام</strong></label>
                                    <div class="col-10">
                                        <input type="text" id="edit-name" v-model="selected.name" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <!-- email -->
                            <div class="form-group">
                                <div class="form-row">
                                    <label for="edit-email" class="col-2"><strong>ایمیل</strong></label>
                                    <div class="col-10">
                                        <input type="email" id="edit-email" v-model="selected.email" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- website -->
                        <div v-if="!selected.user || (selected.user && !selected.user.seller)" class="form-group">
                            <div class="form-row">
                                <label for="edit-website" class="col-2"><strong>وب سایت</strong></label>
                                <div class="col-10">
                                    <input type="url" id="edit-website" v-model="selected.website" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!-- text -->
                        <div class="form-group">
                            <div class="form-row">
                                <label for="edit-text" class="col-2"><strong>متن <span class="text-danger">*</span></strong></label>
                                <div class="col-10">
                                    <textarea id="edit-text" class="form-control" v-model="selected.text" rows="10"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- created_at_fa -->
                        <div class="form-group">
                            <div class="form-row">
                                <label for="edit-created-at-fa" class="col-2"><strong>تاریخ </strong></label>
                                <div class="col-10">
                                    <date-picker id="edit-created-at-fa" v-model="selected.created_at_fa" type="datetime"
                                                 input-class="form-control  en text-left">
                                    </date-picker>
                                </div>
                            </div>
                        </div>

                        <!-- score -->
                        <div v-if="!selected.parent_id" class="form-group">
                            <div class="form-row">
                                <label for="edit-score" class="col-2"><strong>امتیاز کالا</strong></label>
                                <div class="col-10">
                                    <select id="edit-score" class="form-control" v-model="selected.score">
                                        <option value="5">عالی (عاشقشم)</option>
                                        <option value="4">خوب (دوست دارم)</option>
                                        <option value="3">متوسط (بد نیست)</option>
                                        <option value="2">بد (دوست ندارم)</option>
                                        <option value="1">افتضاح (متنفرم)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- likes -->
                        <div class="form-group">
                            <div class="form-row">
                                <label for="edit-likes" class="col-2"><strong>تعداد لایک</strong></label>
                                <div class="col-10">
                                    <input type="number" id="edit-likes" v-model="selected.likes" min="0" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!-- ip -->
                        <div class="form-group">
                            <div class="form-row">
                                <label for="edit-ip" class="col-2"><strong>آی پی</strong></label>
                                <div class="col-10">
                                    {{ selected.ip }}
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal">
                            انصراف
                            <i class="fa fa-close"></i>
                        </button>

                        <button class="btn btn-primary" @click.prevent="editSave(selected)">
                            ذخیره
                            <i class="fa fa-save"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- commentEditModal -->

        <!-- commentReplyModal -->
        <div class="modal fade" id="commentReplyModal" tabindex="-1" role="dialog"
             aria-labelledby="commentReplyModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div v-if="selected" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="commentReplyModalLabel">
                            پاسخ به دیدگاه:
                            <span>
                                <span v-if="selected.user && selected.user.seller">
                                    {{ selected.user.seller.store_name }}
                                </span>
                                <span v-if="selected.user">
                                    ( {{ selected.user.name }} )
                                </span>
                                <span v-if="selected.name" class="text-sm text-secondary ml-1">
                                    {{ selected.name }}
                                </span>
                            </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- text -->
                        <div class="form-group">
                            <div class="form-row">
                                <label for="reply-text" class="col-2"><strong>متن <span class="text-danger">*</span></strong></label>
                                <div class="col-10">
                                    <textarea id="reply-text" class="form-control" v-model="reply.text" rows="10"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- created_at_fa -->
                        <div class="form-group">
                            <div class="form-row">
                                <label for="reply-created-at-fa" class="col-2"><strong>تاریخ </strong></label>
                                <div class="col-10">
                                    <date-picker id="reply-created-at-fa" v-model="reply.created_at_fa" type="datetime"
                                                 input-class="form-control en text-center">
                                    </date-picker>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal">
                            انصراف
                            <i class="fa fa-close"></i>
                        </button>

                        <button class="btn btn-primary" @click.prevent="replySave(selected)">
                            ذخیره
                            <i class="fa fa-save"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- commentReplyModal -->
    </div>
</template>
<script>
import Vue from 'vue'
import VueJalaliMoment from 'vue-jalali-moment'
import datePicker from 'vue-persian-datetime-picker';
Vue.use(VueJalaliMoment);

export default {
    components: {datePicker},
    name: 'admin-comment-edit',
    data() {
        let self = this;

        return {
            show: false,
            error404: false,
            comment: null,
            selected: null,
            reply: {
                text: null,
                created_at_fa : null,
            },
        };
    },
    props: {
        commentId: {
            type: String,
            required: true,
        },
        user: {
            type: Object,
            required: true,
        },
    },
    methods: {
        fetch() {
            let self = this;

            self.$root.loading = true;
            axios['get'](self.$root.siteUrl + 'admin/comments/' + self.commentId + '/edit',)
                .then(function (response) {
                    self.$root.loading = false;
                    self.comment = response.data.comment;
                    if (self.comment) {
                        self.show = true;
                    } else {
                        self.show = false;
                        self.error404 = true;
                    }
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        },
        getWidth(num) {
            let self = this;
            let max = self.comment.commentable['score_1_count'];
            [5, 4, 3, 2, 1].forEach(function (n) {
                if (max < self.comment.commentable['score_' + n + '_count']) {
                    max = self.comment.commentable['score_' + n + '_count'];
                }
            });

            let result = (self.comment.commentable['score_' + num + '_count'] * 100) / max;
            return result.toFixed();
        },
        getStarWidth() {
            let s = this.comment.commentable.users_score_average;
            return parseInt((s - parseInt(s)) * 100);
        },
        getAvatar(comment) {
            return 'background-image: url(' + (this.$root.siteUrl + (comment.avatar === 'a' ? 'images/itbazar-logo/itbazar.com-logo-black-121x57.webp' : 'uploadfiles/sellers/' + comment.avatar)) + ')';
        },
        replyItem(comment) {
            let now = new Date();
            this.selected = comment;
            this.reply.text = '';
            this.reply.created_at_fa = Vue.moment(now.getFullYear() + "/" + (now.getMonth() + 1) + "/" + now.getDate(),
                'YYYY/M/D').locale('fa').format('YYYY/MM/DD') + ' ' + now.getHours() + ':' + now.getMinutes();
            $('#commentReplyModal').modal();
        },
        editItem(comment) {
            this.selected = comment;
            $('#commentEditModal').modal();
        },
        publishItem(comment) {
            let self = this;

            self.$root.loading = true;
            axios['post'](self.$root.siteUrl + 'admin/comments/' + comment.id + '/publish',)
                .then(function (response) {
                    self.$root.loading = false;
                    self.$root.toastr.success(response.data.message);
                    self.fetch();
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        },
        unpublishItem(comment) {
            let self = this;

            self.$root.loading = true;
            axios['post'](self.$root.siteUrl + 'admin/comments/' + comment.id + '/unpublish',)
                .then(function (response) {
                    self.$root.loading = false;
                    self.$root.toastr.success(response.data.message);
                    self.fetch();
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        },
        deleteItem(comment) {
            let self = this;

            self.$swal({
                title: 'حذف شود؟ آیا مطمئن هستید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن!',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.$root.loading = true;
                    axios['delete'](self.$root.siteUrl + 'admin/comments/' + comment.id)
                        .then(function (response) {
                            self.$root.loading = false;
                            self.$root.toastr.success(response.data.message);
                            self.fetch();
                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                        });
                }
            });
        },
        replySave(comment) {
            let self = this;

            self.$root.loading = true;
            axios['post'](self.$root.siteUrl + 'admin/comments/' + comment.id + '/reply', self.reply)
                .then(function (response) {
                    self.$root.loading = false;
                    self.$root.toastr.success(response.data.message);
                    self.fetch();
                    $('#commentReplyModal').modal('hide');
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        },
        editSave(comment) {
            let self = this;

            self.$root.loading = true;
            axios['put'](self.$root.siteUrl + 'admin/comments/' + comment.id, self.selected)
                .then(function (response) {
                    self.$root.loading = false;
                    self.$root.toastr.success(response.data.message);
                    self.fetch();
                    $('#commentEditModal').modal('hide');
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        }
    },
    mounted() {
        this.fetch();
        window.C = this;
    }
}
</script>

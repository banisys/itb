<template>
    <div>
        <div v-if="$root.loading" class="loading-ajax">در حال ارسال اطلاعات...</div>

        <p class="font-weight-bold mb-3">{{ title }}</p>

        <template v-if="!success_message">
            <p class="text-secondary text-sm">ایمیل شما منتشر نمی شود و نزد ما محفوظ است.</p>
            <div class="row">
                <div class="col-xx-7 col-el-7 col-xl-7 col-lg-7 col-12">
                    <div class="form-group">
                        <textarea v-model="comment.text"
                                  :class="['form-control', (errors['text'] ? 'is-invalid' : '')]"
                                  @input="onInput"
                                  :placeholder="textDescription"></textarea>
                        <span v-if="errors['text']" class="text-danger">{{ errors['text'][0] }}</span>
                        <div class="num-fa mt-3 text-secondary text-sm">یک دیدگاه مفید حداقل از 100  کلمه تشکیل شده است. دیدگاه مفید، بیشتر پسند شده و در ابتدای لیست قرار می گیرد.</div>
                    </div>
                </div>
                <div class="col-xx-5 col-el-5 col-xl-5 col-lg-5 col-12">
                    <input type="hidden" v-model="comment.commentable_id" />
                    <div class="form-group">
                        <input name="name1" v-model="comment.name1" class="form-control" :disabled="!!mainUser" @input="onInput"
                               placeholder="نام و نام خانوادگی*" />
                        <span v-if="errors['name']" class="text-danger">{{ errors['name'][0] }}</span>
                    </div>
                    <div class="form-group">
                        <input name="email" v-model="comment.email" class="form-control" :disabled="!!mainUser" @input="onInput"
                               placeholder="ایمیل*" />
                        <span v-if="errors['email']" class="text-danger">{{ errors['email'][0] }}</span>
                    </div>
                    <div class="form-group">
                        <input v-model="comment.website" class="form-control"  @input="onInput" placeholder="وب سایت" />
                    </div>

                    <div v-if="!parentId" class="form-group">
                        <div class="pc-fo-sc">
                            <div :class="['pc-fo-sc-la font-weight-bold', ('st-col-' + overI)]">{{ stars[overI]['title'] }}</div>
                            <div class="pc-fo-sc-st" dir="ltr">
                                <template v-for="i in 5">
                                    <i :class="['it star it-rate', i <= overI ? ('st-col-' + overI) : 'st-col-0']"
                                       @mouseover="onMouseOverStar(i)"
                                       @mouseout="onMouseOutStar" @click="onClickStar(i)"></i>
                                </template>

                                <!--<i v-for="i in 5" class="it it-rate-o star-h star"
                                   @mouseover="onMouseOverStar(i)"
                                   @mouseout="onMouseOutStar"
                                   @click="onClickStar(i)"></i>-->
                            </div>

                        </div>
                        <span v-if="errors['score']" class="text-danger">{{ errors['score'][0] }}</span>
                    </div>
                </div>

            </div>
            <div class="text-right mt-3">
                <button class="btn btn-primary pr-5 pl-5" @click.prevent="send" :disabled="$root.loading || !loaded">
                    ارسال
                </button>
                <button v-if="parentId" class="btn btn-danger pr-5 pl-5" @click.prevent="cancel">
                    انصراف
                </button>
            </div>
        </template>
        <template v-else>
            <div class="alert alert-success">
                {{ success_message }}
            </div>
        </template>
    </div>
</template>

<script>
export default {
    name: "product-comments-form",
    components: {},
    data() {
        let self = this;

        return {
            overI: 0,
            loaded: false,
            success_message: '',
            errors: [],
            stars: {
                '0': {'title': 'امتیاز دهید*'},
                '1': {'title': 'افتضاح - متنفرم'},
                '2': {'title': 'بد - دوست ندارم'},
                '3': {'title': 'متوسط - بد نیست'},
                '4': {'title': 'خوب - دوست دارم'},
                '5': {'title': 'عالی - عاشقشم'},
            },
            comment: {
                name1: null,
                email: null,
                website: null,
                score: null,
                text: null,
                commentable_id: null,
                commentable_type: 'product',
                parent_id: null,
            },
            mainUser: null
        };
    },
    watch: {

    },
    props: {
        value: {
            type: Object,
        },
        title: {
            type: String,
            default() {
                return 'دیدگاه خود را برای ما ارسال فرمایید';
            }
        },
        textDescription: {
            type: String,
            default() {
                return 'نظرتان را در مورد این کالا به دیگران بگویید. آیا خرید این کالا را پیشنهاد می دهید و چرا؟';
            }
        },
        parentId: {
            default() {
                return null
            }
        },
        user: {
        }
    },
    methods: {
        clearErrors() {
            let self = this;

            window.setTimeout(function () {
                self.errors = [];
            }, 7000);
        },
        onInput() {
            this.$emit('input', this.comment);
        },
        send() {
            let self = this
            this.comment.parent_id = this.parentId

            self.$root.loading = true
            axios['post'](self.$root.siteUrl + 'comments', this.comment)
                .then(function (response) {
                    self.$root.loading = false;

                    self.success_message = response.data.message;
                    self.comment.text = null;
                })
                .catch(function (error) {
                    if (error.response.status === 422) {
                        self.errors = error.response.data.errors;
                        self.clearErrors();
                    }

                    self.$root.fireError(error);
                })
        },
        cancel() {
            this.comment.parent_id = null;
            this.$emit('cancel');
        },
        fetch() {
            let self = this
            self.comment = self.value;

            if (self.user) {
                self.comment.name1 = self.mainUser?.name;
                self.comment.email = self.mainUser?.email;
            }

            this.overI = this.comment.score ? this.comment.score : 0;
            this.loaded = true;
        },
        onMouseOverStar(i) {
            this.overI = i;
        },
        onMouseOutStar() {
            this.overI = this.comment.score ? this.comment.score : 0;
        },
        onClickStar(i) {
            this.comment.score = i;
        },
    },
    mounted() {
        this.mainUser = JSON.parse(JSON.parse(this.user))
        this.fetch()
    }
}
</script>
<style scoped>

</style>

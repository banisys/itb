<template>
    <div class="card" @keyup.enter="getData">
        <div class="card-header font-weight-bold">جستجوی کیوورد ها</div>
        <div class="card-body" style="height: 830px">
            <div class="form-row" style="height: 100px">
                <div class="form-group col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-12 col-sm-12 col-tm-12 col-12 mb-0">
                    <label class="mt-2"><strong>زبان</strong></label>
                    <div class="input-group">
                        <select class="form-control" v-model="lang">
                            <option value="">انتخاب زبان</option>
                            <option value="fa">نام فارسی</option>
                            <option value="en">نام انگلیسی</option>
                        </select>
                    </div>
                    <span class="text-danger" v-if="errors.hl">{{ errors.hl[0] }}</span>
                </div>
                <div class="form-group col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-12 col-sm-12 col-tm-12 col-12 mb-0">
                    <label class="mt-2"><strong>مرورگر</strong></label>
                    <div class="input-group">
                        <select class="form-control" v-model="browser">
                            <option value="">انتخاب مرورگر</option>
                            <option value="firefox">FIREFOX</option>
                            <option value="chrome">CHROME</option>
                        </select>
                    </div>
                    <span class="text-danger" v-if="errors.output">{{ errors.output[0] }}</span>
                </div>
                <div class="form-group col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-12 col-sm-12 col-tm-12 col-12 mb-0">
                    <label class="mt-2"><strong>کشور</strong></label>
                    <div class="input-group">
                        <select class="form-control" v-model="country">
                            <option value="">انتخاب کشور</option>
                            <option value="US">United States</option>
                            <option value="IR">Iran</option>
                        </select>
                    </div>
                    <span class="text-danger" v-if="errors.gl">{{ errors.gl[0] }}</span>
                </div>
                <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-12 col-sm-12 col-tm-12 col-12 mb-0">
                    <label class="mt-2"><strong>لیست</strong></label>
                    <div class="input-group">
                        <v-select
                            v-if="!selectRefresh"
                            ref="listSelection"
                            @input="changeText"
                            :options="selections"
                            class="style-chooser"
                            :searchable="true"
                            :placeholder="placeholder"
                            :dense="true"
                            label="word"
                            outlined
                            dir="rtl"
                        >
                            <template slot="no-options">
                                لیست پیشنهادی خالیست!
                            </template>
                            <span slot="noResult">موردی یافت نشد!</span>
                        </v-select>
                        <div class="p-1">
                            <button class="btn btn-danger btn-sm ml-1" @click="deleteSuggestion"><i
                                class="it it-trash-icon"></i></button>
                        </div>
                    </div>
                    <span class="text-danger" v-if="errors.id">{{ errors.id[0] }}</span>
                </div>
                <div class="form-group col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-6 col-sm-6 col-tm-6 col-6 mb-0">
                    <label class="mt-2"><strong>کلمه</strong></label>
                    <div class="input-group">
                        <input class="form-control" v-model="text" placeholder="لطفا کلمه مورد نظر را بنویسید..."/>
                    </div>
                    <span class="text-danger" v-if="errors.q">{{ errors.q[0] }}</span>
                    <span class="text-danger" v-if="errors.word">{{ errors.word[0] }}</span>
                </div>
                <div
                    class="form-group col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-6 col-sm-6 col-tm-6 col-6 text-center">
                    <label class="mt-2"><strong>جستجو / افزودن</strong></label>
                    <div class="btn-group-sm ltr custom-actions">
                        <button class="btn btn-secondary" @click="createSuggestion"><i class="it it-add"></i></button><button class="btn btn-primary" @click="getData"><i class="it it-search"></i></button>
                    </div>
                </div>
            </div>
            <div slot="top" v-if="loadingAjax" class="loading-ajax">در حال جستجو...</div>
            <div class="form-group col-12">
                <div class="input-group">
                    <template v-if="suggestions !== null">
                        <label class="w-100"><strong>نتایج جستجو</strong></label>
                        <table v-if="suggestions.length" v-for="(suggestion,index) in suggestions"
                               class="table-bordered mt-2 text-center col-lg-2 col-md-6 col-sm-12 col-xs-12"
                               style="height: max-content"
                        >
                            <thead>
                            <tr class="pr-1" style="background: lightgray">
                                <td>{{ (index + 1) + ". " + suggestion.head }}</td>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="(suggestionChild,i) in suggestion.children">
                                <td class="pr-1 text-left text-sm">{{ (i + 1) + ". " + suggestionChild }}</td>
                            </tr>
                            </tbody>
                        </table>
                        <span v-else>نتیجه ای یافت نشد</span>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
<style>
.result-div {
    height: 350px !important;
    background: #eeeeee;
}

.style-chooser {
    width: 80%;
}
</style>
<script>
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

export default {
    name: 'admin-laboratory-google-search',
    components: {vSelect},
    data: function () {
        return {
            lang: "fa",
            text: '',
            selectedId: '',
            suggestions: null,
            browser: "chrome",
            country: "IR",
            loadingAjax: false,
            selectRefresh: false,
            errors: [],
            placeholder: 'انتخاب از لیست',
            selections: []
        };
    },
    props: {
        user: {
            type: Object,
            required: true
        },
        favoriteSuggestions: {
            type: Array,
            required: true
        }
    },
    mounted() {
        this.selections = this.favoriteSuggestions
    },
    methods: {

        changeText(val) {
            if (val) {
                this.text = val.word
                this.selectedId = val.id
            } else {
                this.text = ''
                this.selectedId = ''
            }
            this.errors = []
        },
        async deleteSuggestion() {
            this.selectRefresh = true;
            if (!this.selectedId) {
                this.errors["id"] = ["لطفا کلمه مورد نظر را انتخاب کنید"]
            } else {
                let url = this.$root.siteUrl + 'admin/laboratory/google-suggestions/destroy/' + this.selectedId;
                const res = await this.sendRequest(url);
                if (res.status === 200) {
                    this.selections = this.selections.filter(s => s.id !== this.selectedId)
                    this.text = ''
                    this.selectedId = ''
                    this.$root.toastr.success('کلمه مورد نظر با موفقیت از لیست حذف شد')
                    this.errors = []
                } else {
                    if (res.status === 422) {
                        this.errors = res.data.errors
                    } else if (res.status === 403) {
                        this.$root.toastr.error('عدم دسترسی')
                    } else {
                        this.errors = res.data.message
                    }
                }
            }
            this.selectRefresh = false
        },
        async createSuggestion() {
            let data = {
                word: this.text
            }
            let url = this.$root.siteUrl + 'admin/laboratory/google-suggestions/store';
            const res = await this.sendRequest(url, data);
            if (res.status === 200) {
                this.errors = []
                this.selections.push(res.data.suggestion)
                this.$root.toastr.success('کلمه مورد نظر با موفقیت به لیست اضافه شد')
            } else {
                if (res.status === 422) {
                    this.errors = res.data.errors
                } else if (res.status === 403) {
                    this.$root.toastr.error('عدم دسترسی')
                } else {
                    this.errors = res.data.message
                }
            }
        },
        async getData() {
            let data = {
                output: this.browser,
                gl: this.country,
                hl: this.lang,
                q: this.text
            }
            let url = this.$root.siteUrl + 'admin/laboratory/google-research/get-data'
            this.loadingAjax = true
            const res = await this.sendRequest(url, data);
            if (res.status === 200) {
                this.suggestions = res.data
                this.errors = []
            } else {
                if (res.status === 422) {
                    this.errors = res.data.errors
                } else if (res.status === 403) {
                    this.$root.toastr.error('عدم دسترسی')
                } else {
                    this.errors = res.data.message
                }
            }
            this.loadingAjax = false
        },
        async sendRequest(url, data) {
            return await axios.post(url, data)
                .then(response => {
                    return response
                }).catch(err => {
                    return err.response
                })
        }
    },
}
</script>

<style scoped>

</style>

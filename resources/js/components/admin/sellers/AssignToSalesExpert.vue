<template>
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="form-group row">
                <label for="user_id" class="col-sm-3 col-form-label">
                    <strong>تعیین کارشناس فروش </strong>
                </label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <select class="custom-select" id="user_id" v-model="userId">
                            <option value="">از لیست انتخاب کنید!</option>
                            <option value="0">بدون کارشناس</option>
                            <option v-for="item in allSalesExperts" :value="item.value">
                                {{ item.text }}
                            </option>
                        </select>
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button" @click.prevent="assign">ارجاع شود</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</template>

<script>
    export default {
        name: 'admin-sellers-assign-to-sales-expert',
        components: {},
        data () {
            let self = this;

            return {
                userId: '',
            };
        },
        props: {
            'seller-id': {
                type: Number,
                default () {
                    return 0;
                }
            },
            'all-sales-experts': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        methods: {
            assign () {
                let self = this;
                let current_sellerId = self.sellerId;

                //console.log(self.userId);
                //console.log(self.sellerId);

                if (self.userId === '') {
                    self.$swal('خطا!', 'کارشناس فروش جدید را تعیین کنید.', 'error');
                    return false;
                }


                axios['post'](self.$root.siteUrl + 'admin/sellers/' + self.sellerId + '/assign', {sales_expert_id: self.userId})
                    .then(function (response) {
                        self.$root.toastr.success(response.data.message);

                        self.$emit('call-back');
                    })
                    .catch(function (error) {
                        if (error.response) {
                            if (error.response.data && error.response.data.message) {
                                self.$root.toastr.error(error.response.data.message);
                            } else {
                                self.$root.toastr.error(error.response.statusText);
                            }
                        }
                    });
            },
        },
        mounted () {

        }
    }
</script>


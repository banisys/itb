<template>
    <!-- Modal -->
    <div class="modal fade" id="suspendPriceModal" tabindex="-1" role="dialog" aria-labelledby="suspendPriceModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="suspendPriceModalLabel">
                        تعلیق قیمت فروشگاه
                        {{ store }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group row">
                                <label for="cause" class="col-sm-2 col-form-label"><strong>علت <span
                                    class="text-danger">*</span></strong></label>
                                <div class="col-sm-10">
                                    <select class="form-control" id="cause" v-model="cause">
                                        <option value="">از لیست انتخاب کنید!</option>
                                        <option value="fake_down">پایین تر از قیمت قابل تحویل</option>
                                        <option value="fake_up">بالاتر از قیمت واقعی</option>
                                        <option value="stoke">کالای کارکرده</option>
                                        <option value="different">برند متفاوت</option>
                                        <option value="guaranty">عدم تطابق اطلاعات گارانتی</option>
                                        <option value="notexists">عدم موجودی</option>
                                        <option value="notupdate">عدم تطابق قیمت با سایت</option>
                                        <option value="notsame">عدم تحویل کالا با قیمت اعلام شده</option>
                                        <option value="conflict_technical_specifications">عدم تطابق مشخصات فنی</option>
                                        <option value="wronglink">لینک اشتباه</option>
                                        <option value="fake">قیمت غیر واقعی</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr/>

                    <h3>
                        لیست تخلفات قبلی فروشگاه روی کالای
                        {{ product }}
                    </h3>
                    <admin-prices-violations-list
                        :price-id="priceId"
                        :user="user">
                    </admin-prices-violations-list>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" @click.prevent="cancel">انصراف</button>
                    <button class="btn btn-warning" @click.prevent="suspend">
                        تعلیق و اطلاع رسانی به فروشنده
                        <i class="fa fa-minus-circle"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal -->
</template>

<script>
import AdminPricesViolationsList from "./admin/prices/ViolationsList";

export default {
    components: {AdminPricesViolationsList},
    data() {
        let self = this;

        return {
            store: '',
            priceId: 0,
            product: '',
            cause: ''
        };
    },
    props: {
        'user': {
            type: Object,
            required: true,
        }
    },
    computed: {},
    methods: {
        refresh(priceId, store, product) {
            let self = this;

            self.store = store;
            self.priceId = priceId;
            self.product = product;
        },
        cancel() {
            $('#suspendPriceModal').modal('hide');
        },
        suspend() {
            let self = this;

            axios['post'](self.$root.siteUrl + 'admin/prices/' + self.priceId + '/suspend-with-notify', {cause: self.cause})
                .then(function (response) {
                    self.$root.toastr.success(response.data.success);
                    $('#suspendPriceModal').modal('hide');
                })
                .catch(function (error) {
                    if (error.response) {
                        if (error.response.data && error.response.data.error) {
                            self.$root.toastr.error(error.response.data.error);
                        } else {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    }
                });
        },
    },
    mounted() {
        let self = this;
        this.$root.suspendPrice = this;
        //window.OOO1 = this;

        //console.log(this.user);
        /*$('#suspendPriceModal').on('show.bs.modal', function (e) {
            console.log('OK');
        }).on('hidden.bs.modal', function (e) {
            console.log('NOK');
        });*/
    }
}
</script>


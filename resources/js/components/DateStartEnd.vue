<template>
    <div class="row align-items-center no-gutters text-center">

        <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
            <label for="start_at">
                <strong>تاریخ شروع<span v-if="required" class="text-danger"> *</span></strong>
            </label>
            <date-picker v-model="s" type="datetime" :id="start_title" :name="start_title"
                         input-class="form-control en text-center" @change="onChange"></date-picker>
        </div>

        <div class="form-group col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12">
            <div class="pl-1 pr-1">
                <label for="start_at" style="margin-bottom: 1.5rem"> </label>
                <div class="input-group">
                    <input class="form-control text-center" type="number" min="0" @keydown.enter.prevent="calculateEndAt" v-model="d">
                    <div class="input-group-prepend">
                        <button class="btn btn-sm btn-warning" @click.prevent="calculateEndAt">
                            <i class="fa fa-chevron-left fa-lg" style="line-height:27px;"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
            <label for="end_at">
                <strong>تاریخ پایان<span v-if="required" class="text-danger"> *</span></strong>
            </label>
            <date-picker v-model="e" type="datetime" :id="end_title" :name="end_title"
                         input-class="form-control en text-center" @change="onChange"></date-picker>
        </div>

    </div>
</template>

<script>
    import Vue from 'vue';
    import VueJalaliMoment from "vue-jalali-moment";
    Vue.use(VueJalaliMoment);

    import datePicker from 'vue-persian-datetime-picker';

    export default {
        name: 'date-start-end',
        components: {datePicker},
        data() {
            let self = this;

            return {
                d: '',
                s: '',
                e: '',
            };
        },
        props: {
            'required': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            'start_at': {
                type: String,
                default() {
                    return '';
                }
            },
            'end_at': {
                type: String,
                default() {
                    return '';
                }
            },
            'start_title': {
              type: String,
              default() {
                return '';
              }
            },
            'end_title': {
              type: String,
              default() {
                return '';
              }
            },
            'days': {
                type: String,
                default() {
                    return '0';
                }
            }
        },
        computed: {},
        methods: {
            calculateEndAt() {
                let self = this;

                let s = self.s;
                //if (self.service) {
                   // start_at = self.end_at;
                //}

                axios['post'](self.$root.app_url + '/admin/calculate-end-at',
                    {start_at: s, days: self.d})
                    .then(function (response) {
                        self.e = response.data.end_at;

                        self.onChange();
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
            onChange() {
                let self = this;

                self.$emit('change', {
                    start_at: self.s,
                    end_at: self.e,
                    duration: self.d,
                });
            }
        },
        mounted() {
            let self = this;

            //window.BB = this;

            self.s = self.start_at;
            self.e = self.end_at;
            self.d = self.days;

            if (!self.s) {
                let now = new Date();
                self.s = Vue.moment(now.getFullYear() + "/" + (now.getMonth() + 1) + "/" + now.getDate(),
                    'YYYY/M/D').locale('fa').format('YYYY/MM/DD') + ' ' + now.getHours() + ':' + now.getMinutes();

                self.d = 10;
            }
        },
    }
</script>
<style>

</style>


<template>
    <div class="form-row">
        <div class="col-xl-5 col-12 sb-guaranty-right">
            <div class="">
                <div class="form-row">
                    <div class="form-group col-12">
                        <label for="guaranty_field"><strong>فیلد گارانتی در سایت فروشنده</strong></label>
                        <select id="guaranty_field" class="form-control" @input="handleGuaranty">
                            <option value="">از لیست انتخاب کنید</option>

                            <option v-for="att in sbProductAttributes" :value="att.attribute_id ? att.attribute_id : att.attribute_key"
                                    :selected="value.sb_id === att.attribute_id">
                                {{ att.attribute_key }}
                            </option>
                        </select>
                    </div>
                    <div v-if="content" class="form-group col-12">
                        {{ content.sb_value }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-1 col-12 text-center sb-guaranty-middle">
            <i class="fa fa-chevron-left fa-lg"></i>
        </div>
        <div class="col-xl-6 col-12 sb-guaranty-left">
            <div class="">
                <div class="form-row">
                    <div class="form-group col-12">
                        <label for="guaranty_id"><strong>گارانتی</strong></label>
                        <select id="guaranty_id" name="guaranty_id" class="form-control" @input="handleId">
                            <option value="">از لیست انتخاب کنید</option>

                            <option v-for="guaranty in allGuaranties" :value="guaranty.id" :selected="value.id === guaranty.id">
                                {{ guaranty.name }}
                            </option>
                        </select>
                    </div>
                    <div class="form-group col-12">
                        <label for="guaranty_duration"><strong>مدت گارانتی (ماه)</strong></label>
                        <input type="number" id="guaranty_duration" name="guaranty_duration" class="form-control" @input="handleDuration"
                               :value="value.duration">
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'sb-product-guaranty-checker',
    components: {},
    data() {
        let self = this;

        return {
            guaranty_value: null,
            content: this.value,
        };
    },
    props: {
        value: {
            type: Object,
            default() {
                return {
                    id: '',
                    duration: '',
                    sb_product_attribute_id: '',
                    sb_product_attribute_name: '',
                    sb_product_attribute_value: '',
                }
            }
        },
        sbProductAttributes: {
            type: Array,
            default() {
                return [];
            }
        },
        allGuaranties: {
            type: Array,
            required: true,
        },
        sbMapAtributes: {
            type: Array,
            default() {
                return [];
            }
        }
    },
    watch: {
        /*
        sbProduct() {
            let self = this;

            self.content.id = '';
            self.content.duration = '';
            self.content.sb_value = '';
            self.content.sb_name = '';
            self.content.sb_id = '';
        },

        sbMapAttributes() {
            //console.log('sbMapAttributes changed!');
            //console.log(this.value);
            if (!this.value.sb_name) {
                this.loadGuarantyFromMap();
            }
        }*/
    },
    methods: {
        /*loadGuarantyFromMap() {
            let self = this;

            if (!self.value.id && !self.value.duration) {
                let found = self.sbMapAttributes.find(function (el) {
                    return el.attribute_type === 'g';
                });

                if (found) {
                    self.fetch(found.attribute_id);
                }
            }
        },*/
        handleGuaranty(e) {
            let id = e.target.value;

            this.fetch(id);
        },
        handleId(e) {
            this.content.id = e.target.value;
            this.$emit('input', this.content);
        },
        handleDuration(e) {
            this.content.duration = e.target.value;
            this.$emit('input', this.content);
        },
        fetchMap() {
            /*let self = this;

            axios['get'](self.$root.siteUrl + 'admin/sb-products/' + self.sbProduct.id + '/get-sb-map-attributes')
                .then(function (response) {
                    self.sbMapAttributes = response.data.sbMapAttributes;
                    self.loadGuarantyFromMap();
                });*/
        },
        fetch(id) {
            let self = this;

            /*if (!id) {
                self.content = self.value;
                return;
            }*/

            self.content.sb_id = id;
            self.content.id = '';
            self.content.duration = '';
            self.content.sb_value = '';
            self.content.sb_name = '';

            let found = null;

            if (self.$root.isNumeric(id)) {
                found = self.sbProduct.attributes.find(function (att) {
                    return parseInt(att.attribute_id) === parseInt(id);
                });
            } else {
                found = self.sbProduct.attributes.find(function (att) {
                    return att.attribute_key === id;
                });
            }

            if (found) {
                self.content.sb_name = found.attribute_key;
                self.content.sb_value = found.attribute_values.join(',');

                axios['post'](self.$root.siteUrl + 'admin/sb-products/search-guaranty',
                    {
                        sb_value: self.content.sb_value,
                        sb_name: self.content.sb_name,
                        sb_id: self.content.sb_id,
                    })
                    .then(function (response) {
                        if (response.data.guaranty) {
                            self.content.id = response.data.guaranty.id;
                        } else {
                            self.content.id = '';
                        }

                        self.content.duration = response.data.guaranty_duration;

                        //this.$emit('input', this.content);
                    });
            }
        }
    },
    mounted() {
        //this.fetchMap();
        //window.G = this;
    }
}
</script>


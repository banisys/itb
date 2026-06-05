<template>
    <div>
        <!--<input class="form-control" v-bind:value="value" v-on:input="$emit('input', $event.target.value)" />-->


        <div class="card" v-for="(gField, gFieldIndex) in value">
            <div class="card-header"><strong>{{ gField.label }}</strong></div>
            <div class="card-body">

                <table class="table table-sm table-hover product-g-cfields">
                    <tr>
                        <th style="width: 320px;"></th>
                        <th></th>
                        <th></th>
                    </tr>
                    <tbody>
                        <tr v-for="(cField, cFieldIndex) in gField.cfields">
                            <td>
                                <span class="font-weight-bold nowrap">{{ cField.label }}</span>
                                <span title="network_technology" class="text-sm text-secondary en" dir="ltr">
                                    {{ cField.name }}
                                </span>
                            </td>
                            <td>
                                <select class="form-control"
                                        v-on:input="onSelect($event.target.value, gFieldIndex, cFieldIndex)">
                                    <option></option>
                                    <template v-for="(sbAttribute, sbAttributeIndex) in sbAttributes">
                                        <option :disabled="selected.indexOf(sbAttributeIndex) > -1"
                                                v-bind:value="sbAttribute.attribute_id + '_._._' + sbAttribute.attribute_key">
                                            {{ sbAttribute.attribute_key }}
                                        </option>
                                    </template>
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control" v-bind:value="cField.value"
                                       v-on:input="onInput($event.target.value, gFieldIndex, cFieldIndex)" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!--
        <my-list
            :api-url="apiUrlG"
            :fields="fieldsG"
            :user="user"
            :default-custom-actions="[]"
            table-class="table-sm table-sb-product-cfields table-g-cfield"
            :show-top-pagination="false"
            :show-bottom-pagination="false"
            :append-params="{category_id: categoryId}"
            :use-state="false"
            @onLoaded="onGLoaded"
            :show-params-bar="false"
            no-data-template="برای این کتگوری فیلدهای سفارشی ایجاد نشده است!">
            <template slot="card" slot-scope="props">
                <div class="card">
                    <div class="card-header">
                        <strong>{{ props.rowData.label }}</strong>
                    </div>
                    <div class="card-body">
                        <div class="g-cfields product-g-cfields">
                            <my-list
                                :ref="'ctable-'+ props.rowData.id"
                                :api-url="$root.siteUrl + 'admin/g-cfields/' + props.rowData.id + '/sb-product-cfields'"
                                :fields="fieldsC"
                                :user="user"
                                :append-params="{sb_product_id: sbProductId}"
                                :default-custom-actions="[]"
                                table-class="table-sm"
                                :show-top-pagination="false"
                                :show-bottom-pagination="false"
                                :use-state="false"
                                :sort-order="[{field: 'ordering', sortField: 'ordering', direction: 'asc'}]"
                                :show-params-bar="false">

                                <template slot="key" slot-scope="props">
                                    <div class="font-weight-bold nowrap">{{ props.rowData.cfield.label }}</div>
                                    <div class="text-sm text-secondary" :title="props.rowData.cfield.name">
                                        {{ props.rowData.cfield.name.substr(0, 40) }}
                                    </div>
                                </template>

                                <template slot="map" slot-scope="props">
                                    <select class="form-control" @change.prevent="setMapAttribute($event, props.rowData)">
                                        <option></option>
                                        <option v-for="attr in sbProductAttributes" :value="attr.attribute_id + ',' + attr.attribute_key">
                                            {{ attr.attribute_key }}
                                        </option>
                                    </select>
                                </template>

                                <template slot="value" slot-scope="props">
                                    <input type="text" class="form-control" :value="props.rowData.value" />
                                </template>

                                <template slot="value" slot-scope="props">
                                    <input type="text" :value="props.rowData.value" class="form-control"
                                           @change="saveItem(props.rowData, $event)"/>
                                </template>-->
                                <!--
                            </my-list>
                        </div>
                    </div>
                </div>
            </template>
        </my-list>
        -->
        <!--<template v-if="categoryId">
            <template v-if="cFields.length">
                <div class="row">
                    <div v-for="cField in cFields" class="form-group col-xl-6 col-lg-6 col-12">
                        <label><strong>{{ cField.label }}</strong></label>
                        <div class="form-row">
                            <div class="col-6">
                                <select class="form-control" @change="updateAvailableAttributes">
                                    <option value=""></option>
                                    <option v-for="(att, name) in availableAttributes" :value="att.id ? att.id : name">
                                        {{ name }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-6">
                                <input type="text" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
                برای این کتگوری فیلدهای سفارشی ایجاد نشده است!
                <a :href="$root.siteUrl + 'admin/categories/' + categoryId + '/edit'" class="btn btn-primary btn-sm" target="_blank">
                    <i class="fa fa-plus mr-1"></i>
                    ایجاد فیلدهای سفارشی
                </a>
            </template>
        </template>
        <template v-else>
            کتگوری را انتخاب کنید!
        </template>-->
    </div>
</template>

<script>
export default {
    name: 'sb-product-attribute-checker',
    components: {},
    /*model: {
        prop: 'attributes',
        event: 'change'
    },*/
    data() {
        let self = this;

        return {
            value1: {
                type: Array,
                default: [],
            },
            selected: [],
            /*fieldsG: [
                {
                    name: '__slot:card',
                    dataClass: 'p-2',
                },
            ],
            fieldsC: [
                {
                    name: '__slot:key',
                },
                {
                    name: '__slot:map',
                },
                {
                    name: '__slot:value',
                },
            ]*/

            /*show: true,
            cFields: [],
            availableAttributes: {},*/
        };
    },
    props: {
        value: {
            type: Array,
            default: []
        },
        sbAttributes: {
            type: Array,
            default: []
        }
        /*attributes: {
            type: Array,
            default: []
        }*/

        /*categoryId: {
            type: Number,
            required: true,
        },
        user: {
            type: Object,
            required: true,
        },
        sbProductId: {
            type: Number,
            required: true,
        },
        sbProductAttributes: {
            type: Array,
            default() {
                return [];
            }
        },*/


        /*


        sbMapAtributes: {
            type: Array,
            default() {
                return [];
            }
        }*/
    },
    computed: {
        /*apiUrlG: function () {
            return this.$root.siteUrl + 'admin/g-cfields';
        },
        tableG() {
            return this.$children[0] ? this.$children[0].$refs.vuetable : null;
        },*/
    },
    watch: {
        /*categoryId(val) {
            this.fetch();
        }*/
    },
    methods: {
        onSelect(e, gFieldIndex, cFieldIndex) {
            this.value1 = this.value;
            this.value1[gFieldIndex].cfields[cFieldIndex].sb_attribute = e;

            let temp = e.split('_._._');
            let found = this.sbAttributes.find(function(el) {
                return el.attribute_id == temp[0] && el.attribute_key == temp[1];
            })

            if (found) {
                this.value1[gFieldIndex].cfields[cFieldIndex].value = found.attribute_values.join(', ');
            } else {
                this.value1[gFieldIndex].cfields[cFieldIndex].value = '';
            }

            this.$emit('input', this.value1);

            /*if (found) {
                let i = this.sbAttributes.indexOf(found);
                if (this.selected.indexOf(i) === -1) {
                    this.selected.push(i);
                }
            } else {

            }*/
        },
        onInput(e, gFieldIndex, cFieldIndex) {
            this.value1 = this.value;
            this.value1[gFieldIndex].cfields[cFieldIndex].value = e;
            this.$emit('input', this.value1);
        },
        updateAvailableAttributes(e) {
            //console.log(e);
        },
        fetch() {
            /*let self = this;

            window.setTimeout(function () {
                self.tableG.refresh();
            }, 0);*/

            /*let self = this;

            axios['get'](self.$root.siteUrl + 'admin/sb-products/' + self.sbProductId + '/get-c-fields',
                {params: {category_id: val}})
                .then(function (response) {
                    self.cFields = response.data.cFields;
                    self.show = true;
                });*/
        },
        onGLoaded() {
            /*let self = this;

            self.tableG.tableData.forEach(function (el) {
                self.$refs['ctable-' + el.id].refresh();
            });*/
        },

        setMapAttribute(e, item) {
            /*let val = e.target.value;
            val = val.split(',');

            let data = {
                attribute_id: val[0],
                attribute_key: val[1],
                cfield_id: item.cfield_id,
            }

            let found = this.sbProductAttributes.find(function(el){
                return el.attribute_id == val[0];
            });

            if (found) {
                item.value = found.attribute_values.join (', ');
            }
*/
        }
    },

    mounted() {
        //this.value1 = this.value;


        //this.fetch();

        window.SBP1 = this;
        //console.log(this.sbProductAttributes);
        //console.log(this.categoryId);
        //console.log(this.value);
        //console.log(this.sbMapAtributes);
        //this.availableAttributes = this.sbProduct.attributes;
        //
    }
}
</script>
<style scoped>
    .product-g-cfields td {
        border-top: 1px solid #ececec;
    }
</style>

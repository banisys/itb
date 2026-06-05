<template>
    <div>

        <div v-if="$root.can('create', 'Unit')" class="mt-3 pb-4 border-bottom">
            <div class="row">
                <div class="col-sm-8">
                    <input type="text" v-model="name" class="form-control" placeholder="نام گروه را وارد کنید..">
                    <template v-if="errors.hasError('name')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('name') }}
                        </div>
                    </template>
                </div>
                <div class="col-sm-4 d-flex align-items-center">
                    <button @click="onSubmit()" class="btn btn-primary">اضافه کن</button>
                </div>
            </div>
        </div>

        <my-list
                class="mt-3"
                ref="myList"
                :api-url="apiUrl"
                :fields="fields"
                :params="params"
                :user="user"
                :search="true"
                @onLoaded="$emit('refresh', $refs.myList.$refs.vuetable.tableData)"
        >
            <template slot-scope="props" slot="name">
                <item
                        @refresh="onRefresh"
                        :user='user'
                        :row-data="props.rowData"/>
            </template>
        </my-list>
    </div>
</template>

<script>
import mySelect from "../../../../common/mySelect";
import errorbag from "../../../../../errorbag";
import item from "./components/item";

export default {
    name: "index",
    components: {mySelect, item},
    data() {
        return {
            params: {q: ''},
            errors: new errorbag(),
            loading: true,
            name: null,
            fields: [
                {
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                },
                {
                    name: 'id',
                    title: 'شناسه',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    sortField: 'id',
                    width: '10%'
                },
                {
                    name: '__slot:name',
                    title: 'مدیریت نام گروه',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '100%',
                },
            ],
        }
    },
    methods: {
        async onRefresh() {
            await this.$refs.myList.refresh();
        },
        onGroupManagement() {
            $('#attrGroupManagement').modal('show');
        },
        onCFieldValueGroup(v) {
            this.params.c_field_value_group_id = v;
        },
        reformatVSelectData(placeholder, data, type) {
            const vSelectData = {
                placeholder: '',
                clearable: true,
                multiple: type,
                searchable: false,
                showWithPlaceholder: false,
                components: {
                    Deselect: {
                        render: createElement => createElement('span', {
                            attrs: {class: 'it it-close select-close-icon'}
                        },),
                    },
                },
                options: {
                    format: {
                        optionLabelName: 'name',
                        optionValueName: 'id',
                    },
                    data: [
                        {name: 'One', id: 1},
                    ]
                },
                pagination: false,// or pagination:false
            };
            vSelectData.placeholder = placeholder;
            vSelectData.options.data = data;
            if (data.length > 15) {
                vSelectData.searchable = true;
            }
            return vSelectData;
        },
        async onSubmit() {
            this.errors.clearAll();
            this.loading = true;
            try {
                await axios.post('admin/c-field-value-groups', {'name': this.name});
                this.loading = false;
                this.$root.$data.toastr.success('مقدار با موفقیت ذخیره شد!');
                this.$refs.myList.refresh();
            } catch (error) {
                this.loading = false;
                if (error.response.status === 403 || error.response.status === 500) {
                    this.$root.$data.toastr.error(error.response.data.message);
                } else if (error.response.status === 422) {
                    const errors = error.response.data.errors;
                    this.errors.setErrors(errors);
                } else {
                    this.$root.$data.toastr.error('خطا در انجام عملیات!');
                }
            }
        },
    },
    props: {
        user: {
            type: Object,
            required: true
        },
        groups: {
            type: Array,
            default() {
                return [];
            }
        },
    },
    computed: {
        apiUrl: function () {
            return this.$root.siteUrl + 'admin/c-field-value-groups/';
        },
    },
}
</script>

<style scoped>

</style>
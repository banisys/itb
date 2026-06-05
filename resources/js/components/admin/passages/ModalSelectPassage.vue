<template>
    <div>
        <div
                class="modal fade"
                :id="`modalSelectPassage`"
                tabindex="-1"
                role="dialog"
                :aria-labelledby="`modalSelectPassageLabel`"
                aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" :id="'modalSelectPassageLabel'">جستجو و انتخاب پاساژ</h5>
                        <button type="button" class="close"
                                aria-label="Close" data-dismiss="modal">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body mx-auto w-100">
                        <div class="w-100">
                            <my-list
                                    ref="myList"
                                    :api-url="apiUrl"
                                    :fields="fields"
                                    search
                                    :append-params="appendParams"
                                    :filters="filters()"
                            >
                                <span class="font-weight-bolder">آیا مطمئن هستید؟</span><br>
                                <template slot="custom-actions" slot-scope="props">
                                    <button @click="onPassage(props.rowData)" data-dismiss="modal" type="button"
                                            class="btn btn-sm btn-primary">
                                        انتخاب
                                    </button>
                                </template>
                            </my-list>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="passage_id" :value="passageId">
        <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-primary" @click="onModal">
                انتخاب پاساژ
            </button>
            <input :value="selected ? selected.name : ''" class="show-input form-control" type="text" disabled>
        </div>
    </div>
</template>

<script>
export default {
    props: ['states', 'passage'],
    data() {
        return {
            selected: null,
            passageId: null,
            fields: [
                {
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: 'id',
                    title: 'شناسه',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '100px',
                    sortField: 'id',
                },
                {
                    name: 'name',
                    title: 'نام پاساژ',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: 'city.state.name',
                    title: 'استان',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: 'city.name',
                    title: 'شهر',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: 'sellers_count',
                    title: 'تعداد فروشگاه ها',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-center',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
            ],
            appendParams: {city_id: '', q: '', state_id: ''},
        }
    },
    name: "ModalSelectPassage",
    components: {},
    computed: {
        apiUrl: function () {
            return this.$root.siteUrl + 'admin/passages';
        },
    },
    methods: {
        onPassage(data) {
            this.selected = data;
            this.passageId = data.id;
        },
        onModal() {
            $('#modalSelectPassage').modal('show');
        },
        allStates() {
            return this.states.map(({id, name}) => {
                return {value: id, text: name}
            });
        },
        allCities() {
            let cities = [];
            this.states.forEach((state) => {
                cities = cities.concat(state.cities.map(({id, name}) => {
                    return {value: id, text: name, state_id: state.id}
                }));
            });
            return cities;
        },
        filters() {
            return [
                {
                    name: 'state_id',
                    label: 'استان',
                    options: () => {
                        return this.allStates();
                    },
                    relations: [
                        {
                            name: 'city_id',
                            label: 'شهر',
                            options: () => {
                                return this.allCities().filter((el) => {
                                    if (el.state_id === this.appendParams['state_id']) return el;
                                });
                            }
                        },
                    ],
                },
            ]
        },
    },
    mounted() {
        if (this.passage) {
            this.selected = this.passage;
            this.passageId = this.passage.id;
        }
    }
}
</script>

<style scoped>
.show-input {
    width: calc(100% - 110px);
}
</style>
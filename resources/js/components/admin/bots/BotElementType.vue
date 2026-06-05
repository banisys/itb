<template>
    <div class="row">
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="alert alert-info" v-html="helpers[selection]"></div>
        </div>
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div v-if="labels[selection]" class="form-group row">
                <label for="selector"
                       class="col-sm-4 col-form-label"><strong>{{ labels[selection].selector.label }}</strong></label>
                <div class="col-sm-8">
                    <input type="text" dir="ltr"
                           class="form-control"
                           name="selector"
                           :id="selector"
                           :placeholder="labels[selection].selector.placeholder"
                           :value="selector"
                    />
                    <span v-if="errors['selector']" class="text-danger">{{ errors['selector'] }}</span>
                </div>
            </div>
            <template v-if="labels[selection].value">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label"
                           for="selector-type"><strong>{{ labels[selection].value.label }}</strong></label>
                    <div class="col-sm-8 mb-2">
                        <input type="text" dir="ltr" class="form-control" name="attr" :value="attr"/>
                    </div>
                </div>
            </template>
            <div class="form-group row">
                <label class="col-sm-4 col-form-label" for="selector-type"><strong>نوع سلکتور</strong></label>
                <div class="itb-radio-1 col-sm-8">
                    <div v-for="type in types" class="col-6 p-0">
                        <input
                            @click="(e) => selection = e.target.value"
                            class=""
                            :id="type.id"
                            type="radio"
                            name="selector_type"
                            :value="type.value"
                            :checked="selector_type === type.value"
                        />
                        <label :for="type.id">{{ type.name }}</label>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-4 col-form-label" for="stock-selector"><strong>سلکتور موجودی کالا</strong></label>
                <div class="col-sm-8 mb-2">
                    <input type="text" dir="ltr" class="form-control" name="stock_selector" :value="stock_selector"/>
                </div>
            </div>
            <template v-if="labels[stock_selection].value">
                <div class="form-group row">
                    <label
                        class="col-sm-4 col-form-label"><strong>{{ labels[stock_selection].value.label }}</strong></label>
                    <div class="col-sm-8 mb-2">
                        <input type="text" dir="ltr" class="form-control" name="stock_attr" :value="stock_attr"/>
                    </div>
                </div>
            </template>
            <div class="form-group row">
                <label class="col-sm-4 col-form-label" for="stock-selector-type"><strong>نوع سلکتور موجودی کالا</strong></label>
                <div class="itb-radio-1 col-sm-8">
                    <div v-for="stock_type in stock_types" class="col-6 p-0">
                        <input
                            @click="(e) => stock_selection = e.target.value"
                            class=""
                            :id="stock_type.id"
                            type="radio"
                            name="stock_selector_type"
                            :value="stock_type.value"
                            :checked="stock_selector_type === stock_type.value"
                        />
                        <label :for="stock_type.id">{{ stock_type.name }}</label>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-4 col-form-label" for="clean_up"><strong>بررسی معتبر بودن HTML</strong></label>
                <div class="itb-radio-1 col-sm-8">
                    <div v-for="cleanUpStatus in cleanUpStatuses" class="col-6 p-0">
                        <input
                            :id="cleanUpStatus.id"
                            type="radio"
                            name="clean_up"
                            :value="cleanUpStatus.value"
                            :checked="clean_up === cleanUpStatus.value"
                        />
                        <label :for="cleanUpStatus.id" :class="cleanUpStatus.class">{{ cleanUpStatus.name }}</label>
                    </div>
                    <span v-if="errors['clean_up']" class="text-danger">{{ errors['clean_up'] }}</span>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-4 col-form-label" for="active"><strong>وضعیت فعالیت ربات</strong></label>
                <div class="itb-radio-1 col-sm-8">
                    <div v-for="activeStatus in activeStatuses" class="col-6 p-0">
                        <input
                            :id="activeStatus.id"
                            type="radio"
                            name="active"
                            :value="activeStatus.value"
                            :checked="active === activeStatus.value"
                        />
                        <label :for="activeStatus.id" :class="activeStatus.class">{{ activeStatus.name }}</label>
                    </div>
                    <span v-if="errors['active']" class="text-danger">{{ errors['active'] }}</span>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-4 col-form-label" for="fake_bot"><strong>جعل هویت گوگل</strong></label>
                <div class="itb-radio-1 col-sm-8">
                    <div v-for="fakeBotStatuse in fakeBotStatuses" class="col-6 p-0">
                        <input
                            :id="fakeBotStatuse.id"
                            type="radio"
                            name="fake_bot"
                            :value="fakeBotStatuse.value"
                            :checked="fake_bot === fakeBotStatuse.value"
                        />
                        <label :for="fakeBotStatuse.id" :class="fakeBotStatuse.class">{{ fakeBotStatuse.name }}</label>
                    </div>
                    <span v-if="errors['fake_bot']" class="text-danger">{{ errors['fake_bot'] }}</span>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
export default {
    name: "bot-element-type",
    data() {
        return {
            selection: '',
            stock_selection: '',
            helpers: {
                s: `<div dir="ltr" class="en" style="text-align: left;">{type}{name} [{child_type}{child_name}] {index}</div>
              <ul>
                <li>type, child_type = . یا #</li>
                <li>name, child_name = نام کلاس یا نام شناسه</li>
                <li>index = اندیس در آرایه (شروع از 0)</li>
              </ul>
              <div><strong class="text-secondary">مثال 1: </strong> <span class="en" dir="ltr">.right-side-fields td 3</span></div>
              <div><strong class="text-secondary">مثال 2: </strong> <span class="en" dir="ltr">#lblPrice</span></div>
              <div><strong class="text-secondary">مثال 3: </strong> <span class="en" dir="ltr">.js-price-value</span></div>
            `,
                m: `<div>
              <strong class="text-secondary">مثال 1: <'meta property="product:brand" content="وسترن ديجيتال"'></strong>
              <span class="en d-block" dir="ltr">meta key:   property="product:brand"   -   meta attribute: content</span>
            </div>
            <div>
              <strong class="text-secondary">مثال 2: <'meta name="price" content="10000000"'></strong>
              <span class="en d-block" dir="ltr">meta key: name="price"     -   meta attribute: content</span>
            </div>
            `,
                x: `<div>
                <div><strong class="text-secondary">Example1: //*[@id="product-13149"]/div[1]/div[2]/form/div/div[2]/div/div[1]/div[1]/span</strong> <span></span></div>
            </div>
            `,
                a: `<div>
              <strong class="text-secondary">مثال 1: <'script type="application/ld+json"'>{"@graph": {"@type": "Product","price": "10000"}<'/script'></strong>
              <span class="en d-block" dir="ltr">type: @graph=@type=Product   -   index:   price</span>
            </div>`,
            },
            activeStatuses: [
                {id: "active-1", value: "1", name: "فعال", class: ""},
                {id: "active-0", value: "0", name: "غیر فعال", class: "radio-red"},
            ],
            fakeBotStatuses: [
                {id: "fake_bot-1", value: "1", name: "بلی", class: ""},
                {id: "fake_bot-0", value: "0", name: "خیر", class: "radio-red"},
            ],
            cleanUpStatuses: [
                {id: "clean_up-1", value: "1", name: "بلی", class: ""},
                {id: "clean_up-0", value: "0", name: "خیر", class: "radio-red"},
            ],
            types: [
                {id: "selector-type-s", value: "s", name: "selector"},
                {id: "selector-type-m", value: "m", name: "meta"},
                {id: "selector-type-x", value: "x", name: "xpath"},
                {id: "selector-type-a", value: "a", name: "application/json"}
            ],
            stock_types: [
                {id: "stock-selector-type-s", value: "s", name: "selector"},
                {id: "stock-selector-type-m", value: "m", name: "meta"},
                {id: "stock-selector-type-x", value: "x", name: "xpath"},
                {id: "stock-selector-type-a", value: "a", name: "application/json"}
            ],
            labels: {
                s: {selector: {label: 'کد سلکتور HTML', placeholder: 'کد سلکتور؟'}},
                m: {
                    selector: {label: 'meta key', placeholder: 'example: property=>...'},
                    value: {label: 'meta attribute', placeholder: 'example: content'}
                },
                x: {selector: {label: 'آدرس xpath', placeholder: 'example: //*[@id="itbazar"]'}},
                a: {
                    selector: {label: 'Script Type', placeholder: 'example: @graph=>@type'},
                    value: {label: 'Json Index', placeholder: 'example: '}
                },
            },
        }
    },
    props: {
        selector_type: {
            type: String,
            default() {
                return 's';
            }
        },
        active: {
            type: String,
            default() {
                return '1';
            }
        },
        fake_bot: {
            type: String,
            default() {
                return '0';
            }
        },
        clean_up: {
            type: String,
            default() {
                return '1';
            }
        },
        attr: {
            type: String,
            default() {
                return '';
            }
        },
        selector: {
            type: String,
            default() {
                return '';
            }
        },
        stock_selector: {
            type: String,
            default() {
                return '';
            }
        },
        stock_selector_type: {
            type: String,
            default() {
                return 's';
            }
        },
        stock_attr: {
            type: String,
            default() {
                return '';
            }
        },
        errors: {
            required: true,
            default() {
                return '';
            }
        },
    },
    created() {

        this.selection = this.selector_type
        this.stock_selection = this.stock_selector_type
    }
}
</script>

<style scoped>

</style>
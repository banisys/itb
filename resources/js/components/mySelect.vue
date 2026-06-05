<template>
    <div>
        <select v-model="value" class="form-control" :name="name" :id="name" @change="onChange" :disabled="disabled">
            <option v-if="placeholder" value="">{{ placeholder }}</option>
            <option v-else value="" disabled="disabled" hidden="hidden">از لیست انتخاب کنید</option>

            <option value="all" v-if="allcategoriesOption">همه دسته بندی ها</option>

            <slot v-for="opt in options">
                <option :value="opt.id" class="l0" :disabled="selectableParent">{{ opt.name }}</option>
                <slot v-for="opt1 in opt.children">
                    <option :value="opt1.id" class="l1">&nbsp;&nbsp;&nbsp;&nbsp;{{ opt1.name }}</option>
                    <slot v-for="opt2 in opt1.children">
                        <option :value="opt2.id" class="l2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ opt2.name }}</option>
                        <slot v-for="opt3 in opt2.children">
                            <option :value="opt3.id" class="l3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ opt3.name }}</option>
                        </slot>
                    </slot>
                </slot>
            </slot>
        </select>
    </div>
</template>

<script>
    export default {
        name: 'my-select',
        data: function () {
            let self = this;

            return {
                value: self.selected,
            };
        },
        props: {
            disabled: {
                type: Boolean,
                default() {
                    return false;
                }
            },
            'name': String,
            'options': Array,
            'selected': String | Number,
            'placeholder': String,
            'change': Function,
            allcategoriesOption: {
                type: Boolean,
                default() {
                    return false;
                }
            },
            selectableParent: {
                type: Boolean,
                default() {
                    return false;
                }
            },
        },
        methods: {
            onChange: function (e) {
                this.$emit('change', e);
            }
        }
    }
</script>
<style>
    select optgroup {
        color: #000000;
        font-weight: bold;
        font-size: 100%;
    }
    select .l0 {
        color: #000000;
        font-weight: bold;
        font-size: 100%;
    }
    select .l1 {
        font-weight: normal;
        color: #525252;
        font-size: 100%;
    }
    select .l2 {
        font-weight: normal;
        color: #0071d6;
        font-size: 90%;
        font-style: italic;
    }
    select .l3 {
        color: #f00;
    }
</style>

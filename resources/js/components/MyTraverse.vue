<template>
    <ul :class="cssClass">
        <li v-for="item in dataList" :class="['custom-control', 'custom-checkbox', liClass]">
            <input
                   :id="pre + '-' + item.id " type="checkbox" :name="name + '[]'" :value="item.id"
                   :disabled="item.status !== 'p' && value.indexOf(item.id) === -1"
                   :checked="value.indexOf(item.id) !== -1" @change="onChange"
                   class="custom-control-input">
            <label :for="pre + '-' + item.id"
                   :title="item.status !== 'p' ? 'غیر فعال' : ''"
                   :class="item.status !== 'p' ? 'custom-control-label text-decoration-line-through' : 'custom-control-label'">
<!--              {{ item.status === 'p' ? item.name : item.name + ' (غیر فعال)'}} -->
              {{item.name}}
            </label>

            <my-traverse :data-list="item.children" :pre="pre" :name="name" :value="value" @change="onChange1"></my-traverse>
        </li>
    </ul>
</template>

<script>
    export default {
        name: 'my-traverse',
        components: {  },
        data () {
            let self = this;

            return {
                val: [],
            };
        },
        props: {
            value: {
                type: Array,
            },
            dataList: {
                type: Array,
                required: true,
            },
            cssClass: {
                type: String,
                default() {
                    return '';
                }
            },
            liClass: {
                type: String,
                default() {
                    return '';
                }
            },
            pre: {
                type: String,
                required: true,
            },
            name: {
                type: String,
                required: true
            }
        },
        methods: {
            onChange1(e) {
                this.$emit('change', this.val);
            },
            onChange(e) {
                let v = parseInt(e.target.value);
                let c = e.target.checked;

                if (c) {
                    if (this.val.indexOf(v) === -1) {
                        this.val.push(v);
                    }
                } else {
                    if (this.val.indexOf(v) !== -1) {
                        this.val.splice(this.val.indexOf(v), 1);
                    }
                }

                this.$emit('change', this.val);
            },
        },
        mounted() {
            this.val = this.value;
        }
    }
</script>
<style>
    ul.row > li.custom-control {
        border: 1px solid #ccc;
        margin: -1px -1px 0 0;
        padding: 15px 40px 15px 15px;
    }
    .text-decoration-line-through {
      text-decoration: line-through;
    }
</style>


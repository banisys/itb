<template>

        <div class="input-group">
            <select v-model="action" class="form-control" @change="doAction" :disabled="disabled1">
                <option value=""> با موارد انتخاب شده انجام بده: </option>
                <option v-for="item in actions" :value="item.name">{{ item.label }}</option>
            </select>
        </div>

</template>

<script>
    export default {
        name: 'my-batch-actions',
        data: function () {
            let self = this;

            return {
                action: '',
                disabled1: self.disabled
            };
        },
        props: {
            'actions': {
                type: Array,
                required: true,
                default() {
                    return [];
                }
            },
            'disabled': {
                type: Boolean,
                default() {
                    return true;
                }
            },
        },
        watch: {
            disabled: function () {
                this.disabled1 = this.disabled;
            }
        },
        methods: {
            doAction: function () {
                let self = this;

                if (self.action) {
                    self.actions.find(function (action) {
                        if (self.action === action.name) return action;
                    }).callback(self.clear);
                }
            },
            clear: function () {
                this.action = '';
                this.disabled1 = true;
            },
        }
    }
</script>

<style scoped>

</style>
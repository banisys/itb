<template>
    <table class="table table-sm text-center table-responsive-sm table-striped">
        <thead>
        <tr>
            <th style="width: 50%">فروشگاه</th>
            <th style="width: 25%">استان</th>
            <th style="width: 25%">بروزرسانی</th>
        </tr>
        </thead>
        <tbody>
        <template v-for="(item, index) in items">
            <tr v-if="index < visibleCount">
                <td class="text-left"><a :href="item.link">{{ item.name }}</a></td>
                <td>{{ item.state }}</td>
                <td>{{ formatDate(item.updated_at) }}</td>
            </tr>
            <tr v-else-if="expand === true">
                <td class="text-left"><a :href="item.link">{{ item.name }}</a></td>
                <td>{{ item.state }}</td>
                <td>{{ formatDate(item.updated_at) }}</td>
            </tr>
        </template>
        </tbody>
        <tfoot>
        <tr>
            <td colspan="3">
                <button class="btn btn-sm" @click="expand = !expand" :aria-label="expand ? 'Collapse' : 'Expand'"><i :class="'fa ' + (expand ? 'fa-chevron-up' : 'fa-chevron-down')"></i>
                </button>
            </td>
        </tr>
        </tfoot>
    </table>
</template>

<script>
    //
    export default {
        data: function () {
            let self = this;

            return {
                expand: false,
                last_update_labels: {
                    'y': 'سال قبل',
                    'm': 'ماه قبل',
                    'd': 'روز قبل',
                    'h': 'ساعت قبل',
                    'i': 'دقیقه قبل',
                    's': 'ثانیه قبل',
                },
            };
        },
        props: {
            'items': {
                type: Array,
                required: true,
            },
            'count': {
                type: Number,
                default() {
                    return 20;
                }
            },
            'visible-count': {
                type: Number,
                default() {
                    return 5;
                }
            },
        },
        methods: {
            formatDate: function (val) {
                let self = this;
                val = val.split(' ');
                return val[0] + ' ' + self.last_update_labels[val[1]];
            }
        },
        mounted: function () {
            window.Sellers = this;
        }
    }
</script>


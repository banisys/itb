<template>
    <my-list
            :init-data="initData"
            model="Guaranty"
            :api-url="apiUrl"
            :fields="fields"
            :user="null"
            search
            :use-state="false"
            :sort-fields="sortFields"
            :sort-order="sortOrder"
            row-class="col-xl-3 col-lg-3 col-md-4 col-sm-6"
            table-class="table-div"
            :show-top-pagination="false"
            @onLoaded="onLoaded"
    >

        <template slot="card" slot-scope="props">

            <div class="card guaranty-thumb">
                <a :href="props.rowData.link">
                    <div class="caption">{{ props.rowData.name }}</div>


                    <img :src="$root.siteUrl + 'images/' + 'images-bg.png'"
                         :data-src="props.rowData.image.url['small']" :title="props.rowData.image.title"
                         :alt="props.rowData.image.alt" class="thumb lazyload" width="164" height="150" />
                    <noscript><img :src="props.rowData.image.url['small']" :title="props.rowData.image.title"
                                   :alt="props.rowData.image.alt" class="thumb" width="164" height="150" /></noscript>

                    <div class="score" :title="'امتیاز آی تی بازار: ' + props.rowData.score">
                        <i v-for="i in parseInt(props.rowData.score)" class="fa fa-star text-warning"></i>
                        <i v-for="i in (5 - parseInt(props.rowData.score))" class="fa fa-star-o text-secondary"></i>
                    </div>

                    <div class="score" :title="'امتیاز کاربران: ' + props.rowData.users_score_average + ' از تعداد ' + props.rowData.users_score_count + ' رای'">
                        <i v-for="i in parseInt(props.rowData.users_score_average)" class="fa fa-star text-warning"></i>
                        <i v-for="i in (5 - parseInt(props.rowData.users_score_average))" class="fa fa-star-o text-secondary"></i>
                    </div>

                </a>
            </div>

        </template>

    </my-list>
</template>

<script>

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                fields: [
                    {
                        name: '__slot:card',
                        title: '',
                    },
                ],
                sortOrder: [{field: 'id', sortField: '-2', direction: ''}],
                sortFields: [
                    {'sortField': '1', 'text': 'نام گارانتی - صعودی', 'direction': ''},
                    {'sortField': '-1', 'text': 'نام گارانتی - نزولی', 'direction': ''},
                    {'sortField': '2', 'text': 'امتیاز آی تی بازار - صعودی', 'direction': ''},
                    {'sortField': '-2', 'text': 'امتیاز آی تی بازار - نزولی', 'direction': '', 'selected': true},
                ],
            };
        },
        props: {
            initData: {
                type: Object,
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'guaranties';
            },
        },
        methods: {
            onLoaded () {
                $('.vuetable .lazyloaded').each(function (i, el) {
                    lazySizes.loader.unveil(el);
                })
            }
        },
        mounted: function () {
            //jQuery();
            //window.GS = this;
        }
    }
</script>

<template>
    <div>
        <div class="shadow-sm bg-white rounded">
            <h3 class="box-title text-black p-2">
                <i class="it it-news text-primary"></i>
                {{ title }}

                <div class="all-news">
                    <a :href="$root.siteUrl + 'mag/'" class="text-primary">
                        مطالعه دیگر مقالات آی تی در اینجا
                        <i class="it it-arrow-left"></i>
                    </a>
                </div>
            </h3>

            <div class="box-body">
                <div class="row">
                    <template v-for="(article, index) in articles">
                        <div class="col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-12">
                            <div class="news-item p-3">
                                <div class="news-thumb rounded">
                                    <a :href="article.link">
                                        <picture>
                                            <img :src="article.url" loading="lazy" width="88" height="46"
                                                 :alt="article.alt" :title="article.title" />
                                        </picture>
                                    </a>
                                </div>
                                <div class="news-title">
                                    <a :href="article.link">
                                        {{ article.title }}
                                    </a>
                                </div>
                                <a :href="article.link" :title="article.title" class="news-more text-primary">
                                    بیشتر بخوانید <i class="it it-arrow-left text-sm"></i>
                                </a>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="box-footer p-2 text-center">
                <div class="all-news">
                    <a :href="$root.siteUrl + '/mag/'" class="text-primary font-weight-bold">
                        مطالعه دیگر مقالات آی تی در اینجا
                        <i class="it it-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'related-articles',
        components: {},
        data() {
            let self = this;

            return {
                articles: [],
            };
        },
        props: {
            apiUrl: {
                type: String,
                required: true,
            },
            title: {
                type: String,
                default() {
                    return 'مقالات مرتبط';
                }
            }
        },
        methods: {
            fetchData() {
                let self = this;

                axios['get'](self.apiUrl)
                    .then((response) => {
                        self.articles = response.data.related_articles;
                    })
                    .catch((error) => {
                        console.log('related articles loading error!');
                    });
            },
        },
        mounted() {
            this.fetchData();
            //window.RA = this;
        }
    }
</script>


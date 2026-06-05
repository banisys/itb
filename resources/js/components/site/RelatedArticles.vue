<template>
    <div v-if="!feature" class="shadow-sm bg-white rounded mb-3">
        <h3 class="box-title text-black p-2">
            <i class="it it-news text-danger mr-2"></i>
            <span class="text-secondary">{{ title }}</span>
            <div class="all-news">
                <a :href="$store.state.siteUrl + 'mag/'" class="text-primary">
                    مطالعه دیگر مقالات آی تی در اینجا
                    <i class="it it-arrow-left"></i>
                </a>
            </div>
        </h3>
        <div class="box-body" style="min-height: 172px;">
            <div class="row">
                <div v-for="(article, index) in articles" v-bind:key="article.id"
                     class="col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-12">
                    <div class="news-item p-3">
                        <div class="news-thumb rounded">
                            <a :href="article.link">
                                <picture>
                                    <img :src="article.url" loading="lazy" width="88" height="46"
                                         :alt="article.alt" :title="article.title"/>
                                </picture>
                            </a>
                        </div>
                        <div class="news-title">
                            <a :href="article.link">
                                {{ article.title }}
                            </a>
                        </div>
                        <!--
                        <a :href="article.link" :title="article.title" class="news-more text-primary">
                            بیشتر بخوانید <i class="it it-arrow-left text-sm"></i>
                        </a>-->
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-footer p-2 text-center">
            <div class="all-news">
                <a :href="$store.state.siteUrl + '/mag/'" class="text-primary font-weight-bold">
                    مطالعه دیگر مقالات آی تی در اینجا
                    <i class="it it-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
    <div v-else id="news" :class="[(isDesktop ? 'container p-0' : 'pr-3 pl-3'), 'mb-4 mt-4']">
        <h2 class="m-0 mb-2 news-h2">{{ title }}</h2>
        <div v-if="isDesktop" class="row pr-2 pl-2 mt-2">
            <div v-for="(article, index) in articles" class="col-sm-3 pr-1 pl-1" v-bind:key="article.id">
                <div class="bg-white news-box w-100">
                    <div class="news-image-container w-100 overflow-hidden m-auto">
                        <a :href="article.link" :title="article.title">
                            <img width="1200" height="675" class="w-100 h-100"
                                 :srcset="article.url_srcset"
                                 :alt="article.alt"/>
                        </a>
                    </div>
                    <div class="news-text-box">
                        <div class="mt-0 home-news-title-box">
                            <a class="home-news-title" :href="article.link" :title="article.title">
                                {{ article.title }}
                            </a>
                        </div>
                        <div class="news-publish-date text-right num-fa p-2">
                            {{ article.date_fa }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="d-flex overflow-auto">
            <div v-for="(article, index) in articles" class="m-news-box-container" v-bind:key="article.id">
                <div class="bg-white news-box m-news-box">
                    <div class="news-image-container w-100 overflow-hidden m-auto">
                        <a :href="article.link" :title="article.title">
                            <img class="w-100" :srcset="article.url_srcset" :alt="article.alt"/>
                        </a>
                    </div>
                    <div class="p-2 pt-0">
                        <div class="home-news-title-box">
                            <a class="home-news-title m-home-news-title" :href="article.link" :title="article.title">
                                {{ article.title }}
                            </a>
                        </div>
                        <div class="news-publish-date text-right num-fa">
                            {{ article.date_fa }}
                        </div>
                    </div>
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
        return {
            articles: [],
        };
    },
    props: ['parentCategoryName', 'categoryName', 'title', 'feature', 'isDesktop'],
    methods: {
        getData() {
            let url = `/json/articles?wp=1`;
            if (this.feature) {
                url = '/json/articles/new?wp=1';
            }
            axios
                .get(url, {
                    params: {
                        tag_category: this.parentCategoryName,
                        tag_parent_category: this.categoryName
                    }
                })
                .then((response) => {
                    // sort articles by descending id
                    //this.articles = response.data.sort((a, b) => b.id - a.id)
                    this.articles = response.data;
                });
        },
    },
    mounted() {
        this.getData();
    }
}
</script>


<template>
    <div>
        <slot v-if="!loaded"></slot>
        <template v-else-if="!mobile">
            <div class="category-menu-container mt-2">
                <div href="#"
                     id="btn-category-menu"
                     class="d-flex"
                     @click.prevent="$root.showCategoryMenu"
                     @mouseover="$root.showCategoryMenu"
                     @mouseleave="$root.hideCategoryMenu"
                >
                    <div class="ca-menu-btn-icon d-flex justify-content-center align-items-center">
                        <i class="it it-category"></i>
                    </div>
                    <div class="ca-menu-btn-text d-flex justify-content-center align-items-center">
                        دسته بندی
                    </div>
                </div>
                <div id="category-menu"
                     @mouseleave="$root.hideCategoryMenu"
                     @click="$root.showCategoryMenu"
                     @mouseover="$root.showCategoryMenu"
                >
                    <div class="row">
                        <div class="l-1 col main-cats">
                            <div v-for="(category, index) in categories"
                                 :data-id="'#cat-' + category.id" :class="[index === 0 ? 'active' : '']">
                                <a :href="category.link"
                                   @mouseover="$root.showSubCategory('#cat-' + category.id)">
                                    <i :class="['it', 'it-' + category.icon]"></i>
                                    {{ category.name }}
                                </a>
                            </div>
                        </div>


                        <div class="col sub-cats" style="position: relative">
                            <div v-for="(category, index) in categories" :id="'cat-' + category.id" class="sub"
                                 :style="index === 0 ? 'display:block;' : ''">
                                <div class="flex-container">
                                    <template v-for="child in category.children">
                                        <div class="l-2 flex-item">
                                            <a :href="child.link">{{ child.name }}</a>
                                        </div>

                                        <template v-if="child.children.length">
                                            <div v-for="child1 in child.children" class="l-3 flex-item">
                                                <a :href="child1.link">{{ child1.name }}</a>
                                            </div>
                                        </template>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <template v-else>
            <div class="category-sidebar-cover" @click.prevent="$root.closeCategoryMenu()"></div>
            <div class="mobile-category-menu">
                <button class="btn btn-m open-btn" @click.prevent="$root.openCategoryMenu()">
                    <i class="it it-category mit"></i>
                </button>
                <div id="categoryMenuSideBar" class="sidebar shadow bg-white text-left">
                    <h5 class="text-center p-3">
                        دسته بندی ها
                    </h5>
                    <div class="accordion" id="accordionCategories">
                        <div v-for="category in categories" class="top-mobile-category">
                            <div :id="'heading-mcat-'+ category['id'] ">
                                <div class="main-menu-button-box d-flex align-items-center">
                                    <button class="btn btn-block text-left main-menu-button"
                                            type="button" data-toggle="collapse"
                                            :data-target="'#collapse-mcat-'+ category['id']"
                                            aria-expanded="false"
                                            :aria-controls="'collapse-mcat-'+ category['id']">
                                        {{ category['name'] }}
                                    </button>
                                </div>
                            </div>
                            <div :id="'collapse-mcat-' +  category['id']" class="collapse collapse-box"
                                 :aria-labelledby="'heading-mcat-'+ category['id']"
                                 data-parent="#accordionCategories">
                                <ul class="mobile-header-menu">
                                    <li class="d-flex align-items-center ca-parent-link align-items-center">
                                        <a class="d-flex" :href="category['link']" :title="category['name']">
                                            <span>همه ی موارد این دسته</span>
                                            <span class="it it-arrow-left p-0"></span>
                                        </a>
                                    </li>
                                    <template v-for="child in category['children']">
                                        <li :class="[!child['children'].length ? 'd-flex align-items-center' : '']">
                                            <a v-if="!child['children'].length" :href="child['link']">{{
                                                    child['name']
                                                }}</a>
                                            <div v-else class="accordion" id="accordionCategories2">
                                                <div class="top-mobile-category">
                                                    <div :id="'heading-mcat-'+ child['id']">
                                                        <div class="main-menu-button-box d-flex align-items-center">
                                                            <button
                                                                class="btn btn-block text-left main-menu-button sub-ca-btn"
                                                                type="button" data-toggle="collapse"
                                                                :data-target="'#collapse-mcat-'+ child['id'] "
                                                                aria-expanded="false"
                                                                :aria-controls="'collapse-mcat-'+child['id']">
                                                                {{ child['name'] }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div :id="'collapse-mcat-'+ child['id']"
                                                     class="collapse collapse-box"
                                                     :aria-labelledby="'heading-mcat-'+child['id']"
                                                     data-parent="#accordionCategories2">
                                                    <ul class="mobile-header-menu">
                                                        <li class="d-flex align-items-center ca-parent-link align-items-center">
                                                            <a class="d-flex" :href="child['link']"
                                                               :title="child['name']">
                                                                <span>همه ی موارد این دسته</span>
                                                                <span class="it it-arrow-left p-0"></span>
                                                            </a>
                                                        </li>
                                                        <li v-for="sub_child in child['children']"
                                                            class="d-flex align-items-center">
                                                            <a :href="sub_child['link']">{{ sub_child['name'] }}</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>
<script>

export default {
    name: 'categories',
    components: {},
    data() {
        let self = this;

        return {
            loaded: false,
            categories: [],
        };
    },
    props: {
        mobile: {
            type: Boolean,
            default() {
                return false;
            }
        }
    },
    methods: {
        fetch() {
              axios['get'](this.$root.siteUrl + 'api/v1/categories').then((response) => {
                this.categories = response.data.data.categories;
                this.$store.state.categories = response.data.data.categories;
                this.loaded = true;
              });
        },
    },
    mounted() {
        this.fetch();
    },
}
</script>
<style lang="scss" scoped>
#btn-category-menu .ca-menu-btn-icon {
    height: 43px;
    width: 43px;
    background-color: #dc3545;
    color: #fff;
    border-top-right-radius: 5px;
    border-bottom-right-radius: 5px;
    border: 2px solid #dc3545;
    border-left: unset;
}

#category-menu .l-2 a {
    display: unset;
    margin-right: unset;
}
</style>

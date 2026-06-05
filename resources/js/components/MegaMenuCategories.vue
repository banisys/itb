<template>
    <div>
        <span><i class="fa fa-th-list"></i> مشاهده دسته بندی محصولات </span>

        <div v-if="active" class="mega-menu-wrapper" @mouseover="hideSubmenus"></div>

        <div class="mega-menu shadow">


            <ul>
                <li v-for="category in categories">
                    <a :href="category.link" @mouseover="showSubmenu(category)">
                        <img :src="category.image ? category.image.url['icon'] : ''" width="49" height="45"
                             :alt="category.image ? (category.image.alt ? category.image.alt : category.name) : category.name"
                             :title="category.image ? (category.image.title ? category.image.title : category.name) : category.name"
                        />
                        <span class="d-xl-block d-lg-block d-none">{{ category.name }}</span>
                    </a>
                </li>
            </ul>

            <div v-if="active" class="submenu shadow">
                <h3 class="text-left">{{ active.name }}</h3>
                <ul class="row">
                    <li v-for="child in active.children" class="col-xl-3 col-lg-3 col-md-4">
                        <a :href="child.link">{{ child.name }}</a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</template>

<script>
    ///////////
    export default {
        data: function () {
            return {
                active: null,
            };
        },
        props: {
            'categories': Array,
        },
        methods: {
            showSubmenu: function (data) {
                let self = this;

                setTimeout(function() {
                    self.active = data;
                }, 500);

                ///////////////
                //data['display'] = true;
                //this.refresh();
            },
            hideSubmenus: function () {
                let self = this;

                //console.log('hideSubmenus');

                self.active = null;
                /*

                self.categories.forEach(function (el) {
                    el.display = false;
                });

                this.refresh();*/
            },
            refresh: function () {
                this.show = false;
                this.show = true;
            }
        },
        created: function () {
            window.MEGA = this;
        },
        mounted: function () {
            /*console.log(this.categories[0]);
            let self = this;

            window.setTimeout(function () {
                self.categories[0].display = true;
            }, 1000);*/
        }
    }
</script>

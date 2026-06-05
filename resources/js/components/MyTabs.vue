<template>
    <div>
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <template v-for="tab in tabs">
                <li class="nav-item" @click="setActiveTab(tab)">
                    <a :class="['nav-link', activeTabName === tab['name'] ? 'active' : '']" :id="tab['name'] + '-tab'"
                       data-toggle="tab" :href="'#' + tab['name']" role="tab" :aria-controls="tab['name']"
                       :aria-selected="activeTabName === tab['name'] ? 'true' : 'false'" @click.prevent="myVoid">
                        <i v-if="tab['icon']" :class="[tab['icon']]"></i>
                        {{ tab['label']}}
                        <span v-if="tab['label-after']" v-html="tab['label-after']"></span>
                    </a>
                </li>
            </template>
        </ul>

        <div class="tab-content" id="myTabContent">
            <template v-for="tab in tabs">
                <div :class="['tab-pane', 'fade', activeTabName === tab['name'] ? 'show active' : '']"
                     :id="tab['name']" role="tabpanel" :aria-labelledby="tab['name'] + '-tab'">

                    <slot :name="tab['name']"></slot>

                </div>
            </template>
        </div>
    </div>
</template>

<script>
    export default {
        name: "my-tabs",
        data() {
            let self = this;

            return {
                activeTabName: '',
            };
        },
        props: {
            tabs: {
                type: Array,
                default() {
                    return [];
                }
            }
        },
        methods: {
            myVoid() {

            },
            setActiveTab(tab) {
                this.$emit('on-tab-click', tab);
                //console.log(tab);
                //localStorage.setItem('active-tab-name', tab.name);
            }
        },
        mounted: function () {
            //console.log(this.tabs);
            let self = this;
            let activeTabName = localStorage.getItem('active-tab-name');

            if (activeTabName) {
                let found = self.tabs.find(function (el) {
                    if (el.name === activeTabName) return el;
                });

                if (found) {
                    self.activeTabName = activeTabName;
                }
            }

            if (!self.activeTabName) {
                self.tabs.forEach(function (el) {
                    if (el.active) {
                        self.activeTabName = el.name;
                    }
                });
            }
        }
    }
</script>

<style scoped>

</style>

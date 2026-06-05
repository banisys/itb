<template>
    <div class="amf-select closed">
        <a
            class="selected"
            href="#"
            @click.prevent="amfSelectOpen = !amfSelectOpen">{{ placeholder }}</a>
        <template v-if="amfSelectOpen">
            <div class="select-search">
                <input class="form-control" type="text" v-model="selectSearch">
            </div>
            <div class="options">
                <a v-for="seller in sellersFiltered" :href="seller.link">{{seller.text}}</a>
            </div>
        </template>
    </div>
</template>


<script>
    export default {
        name: 'seo-select',
        data() {
            return {
                amfSelectOpen: false,
                selectSearch: '',
                sellers: [{
                    link: 'http://google.com',
                    text: 'felan',
                }, {
                    link: 'http://google.com',
                    text: 'salam',
                }, {
                    link: 'http://google.com',
                    text: 'chetori',
                }, {
                    link: 'http://google.com',
                    text: 'che khabara?',
                }, {
                    link: 'http://google.com',
                    text: 'nistiiiii',
                }, {
                    link: 'http://google.com',
                    text: 'sar nemizani???',
                }]
            }
        },
        props: {
            options: {
                type: Array,
                default() {
                    return [];
                }
            },
            placeholder: {
                type: String,
                default() {
                    return '';
                }
            }
        },
        computed: {
            sellersFiltered: function() {
                let pattern = new RegExp(this.selectSearch);
                return this.sellers.filter(function(seller) {
                    return pattern.test(seller.text);
                })
            }
        }
    }
</script>

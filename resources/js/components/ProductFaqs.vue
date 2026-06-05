<template>
    <div v-if="loaded && faqs.length">
        <div class="accordion product-faqs dsc" id="product-faqs">
            <div v-for="(faq, index) in faqs" class="shadow-sm mb-3 product-faq rounded">
                <div class="" :id="'faq-h-' + index">
                    <h4 class="mb-0">
                        <button :class="['btn btn-lg btn-block text-left', (index === 0 ? '' : 'collapsed')]" type="button" data-toggle="collapse"
                                :data-target="'#collapse-' + index" :aria-expanded="(index === 0)" :aria-controls="'collapse-' + index">
                            <span class="num-fa">{{ index + 1 }}.</span> {{ faq.question }}

                            <i class="it float-right it-circle"></i>
                        </button>
                    </h4>
                </div>


                <div :id="'collapse-' + index" :class="['collapse', (index === 0 ? 'show' : '')]" :aria-labelledby="'faq-h-' + index"
                     data-parent="#product-faqs">
                    <div class="pt-0 pb-3 pl-4 pr-3">
                       {{ faq.answer }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "product-faqs",
    components: {},
    data() {
        return {
            loaded: false,
            json_data: {},
        };
    },
    props: {
        faqs: {
            type: Array,
            default() {
                return [];
            }
        },
    },
    methods: {
        fetch() {
            this.loaded = true;
        }
    },
    mounted() {
        this.fetch();
    }
}
</script>

<style scoped>

</style>

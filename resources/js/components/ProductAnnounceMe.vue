<template>
    <div>
        <button v-if="!value" class="btn btn-outline-primary pr-2 pl-5" @click.prevent="announce">
            <i class="it it-bell-o"></i>
            موجود شد به من اطلاع بده
        </button>
        <button v-else class="btn btn-outline-success pr-2 pl-5" @click.prevent="unannounce">
            <i class="it it-bell-o"></i>
            موجود شد مطلع خواهید شد
        </button>
    </div>
</template>

<script>

export default {
    name: "product-announce-me",
    components: {},
    data() {
        let self = this;

        return {
            loaded: false,
        };
    },
    props: {
        value: {
            type: Boolean,
            default() {
                return false;
            }
        },
        productId: {
            type: Number,
            required: true
        },
    },
    methods: {
        fetch() {
            this.loaded = true;
        },
        announce() {
            let self = this;

            axios['post'](self.$root.siteUrl + 'announces', {product_id: self.productId})
                .then(function (response) {
                    self.$emit('input', true);
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        },
        unannounce() {
            let self = this;

            axios['delete'](self.$root.siteUrl + 'announces', {params: {product_id: self.productId}})
                .then(function (response) {
                    self.$emit('input', false);
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        }
    },
    mounted() {
        this.fetch();
    }
}
</script>

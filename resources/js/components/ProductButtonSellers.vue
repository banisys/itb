<template>
    <div>
        <div v-if="$root.lazy1_loaded" class="product-min-price text-center">
            <div v-if="!$root.old" class="text-secondary text-lg">
                <div class="mb-3">
                    قیمت از
                    <span v-text="$root.min_price.toLocaleString()"
                          class="text-success num-fa text-lg"></span>
                    تومان به بالا
                </div>
                <div>
                    <button class="btn btn-outline-primary" @click.prevent="$root.go2('#pricesAnchor')">
                        مشاهده فروشگاه ها
                        (<span class="num-fa"
                               v-text="$root.online_prices.length + $root.offline_prices.length"></span>)
                    </button>
                </div>
            </div>
            <div v-else class="text-lg">
                <div class="mb-3">
                    ناموجود
                </div>
                <div>
                    <product-announce-me v-model="$root.must_announce" :product-id="productId"></product-announce-me>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import ProductAnnounceMe from "./ProductAnnounceMe";

export default {
    name: "product-button-sellers",
    components: {ProductAnnounceMe},
    data() {
        return {};
    },
    props: {
        productId: {
            type: Number,
            required: true,
        },
    },
}
</script>
<style scoped>

</style>

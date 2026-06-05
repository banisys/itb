<template>
    <div class="container">
        <div id="breadcrumb" class="mb-2">
            <nav>
                <ol class="breadcrumb shadow-sm bg-white">
                    <li class="mr-1 breadcrumb-item bg-white">
                        <a href="/">
                            <i title="آی تی بازار" class="it it-home"></i>
                        </a>
                    </li>
                    <li class="mr-1 breadcrumb-item  bg-white">
                        <a href="/sellers">
                            فروشگاه های عضو
                        </a>
                        <span v-if="state" class="it it-arrow-left"></span>
                    </li>
                    <li v-if="state && city"  class="mr-1 breadcrumb-item bg-white">
                        <a   :href="`/sellers/${state.alias}`" style="cursor: pointer;">
                            فروشگاه های استان
                            {{ state.name }}
                        </a>
                        <span v-if="city" class="it it-arrow-left"></span>
                    </li>
                  <li v-else-if="state"  class="mr-1 breadcrumb-item bg-white">

                      فروشگاه های استان
                      {{ state.name }}

                    <span v-if="city" class="it it-arrow-left"></span>
                  </li>
                    <li v-if="city" class="mr-1 breadcrumb-item  bg-white">

                            فروشگاه های
                            {{ city }}

                    </li>
                </ol>
            </nav>
        </div>
    </div>
</template>

<script>

export default {
    data() {
        return {
            state: '',
            city: ''
        }
    },
    name: "SellerBreadcrumb",
    components: {},
    methods: {
        changeState(state) {
            this.state = state
        },
        changeCity(city) {
            this.city = city
        },
        clickState() {
        }
    },
    mounted() {

    }
}
</script>


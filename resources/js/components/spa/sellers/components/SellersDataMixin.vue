<script>
import store from "@/js/store/store";
import {latLng} from "leaflet";


export default {
    name: "SellersMapDataMixin",
    data() {
        return {
            sellers: [],
            page: 1,
            loading: true,
        }
    },
    methods: {
        checkMap(state, city) {

            if (this.type !== "map") return

            if (this.sellers.length === 1) {

                this.flagLocation = true
                let seller = this.sellers[0]

                setTimeout(() => {
                    state && this.$refs.map.fitBounds(state.bounds)
                    this.$refs.map.setZoom(seller.zoom)
                    this.$refs.map.setCenter(
                        latLng(seller.lat, seller.lon)
                    )
                    this.setGroups(this.sellers)
                }, 50)

            } else {
                this.flagLocation = this.sellers.length > 1 ? true : false

                if (city) {

                    if (this.sellers.length) {

                        this.flagWaiting = true
                        this.setGroups(this.sellers, true);

                    } else {
                        this.$refs.map.setZoom(city.zoom);
                        setTimeout(() => {
                            this.$refs.map.setCenter(
                                latLng(city.lat, city.lon)
                            )
                            this.setGroups(this.sellers);
                        }, 50)
                    }


                } else if (state) {

                    this.$refs.map.fitBounds(state.bounds)

                    setTimeout(() => {
                        this.setGroups(this.sellers)
                    }, 500)

                } else {
                    this.$refs.map.fitBounds([
                        [39.7695, 44.0085],
                        [24.929, 63.243]
                    ])
                    this.setGroups(this.sellers)
                }
            }
        },
        async getData(filter) {
            let _this = this

            store.state.filter = Object.assign({}, store.state.filter, filter)

            await axios.get(`${store.state.siteUrl}sellers?type=${this.type}&page=${this.page}`,
                {
                    params: filter,
                }
            ).then((response) => {
                _this.sellers = this.type === "list" ? response.data.sellers.concat(this.sellers) : response.data.sellers
                _this.checkMap(response.data.state, response.data.city)

                if (!filter?.state_id && !filter?.city_id) $('#statesList').show()
                filter?.q && $('#statesList').hide()
            }).catch((error) => {
                _this.$root.fireError(error)

            }).finally(() => {
                _this.loading = false
            })
        },
    },
    mounted() {
        if (this.$route.name === 'sellers' || store.state.filter?.state_id)
            this.getData(store.state.filter)
    }
}
</script>

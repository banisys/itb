<script>
import _ from "lodash";

export default {
    name: "search-behavior-mixin",
    data: function () {
        return {
            searchedIds: [],
            baseRequestsUrl: window.location.origin + '/api',
        }
    },
    props: {},
    computed: {},
    methods: {
        getUrlParams() {
            const url = new URL(window.location);
            if (url.searchParams.has('bi')) {
                this.searchedIds = url.searchParams.get('bi');
                if (this.searchedIds !== '') {
                    this.searchedIds = this.searchedIds.split("-");
                    this.checkBehavior();
                }
            }
        },
        getLocalStorageParams() {
            this.searchedIds = localStorage.getItem('temporarySearchedIds');
            if (this.searchedIds) {
                this.searchedIds = this.searchedIds.split("-");
                this.checkBehavior();
            }
        },
        async archiveBehavior() {
            try {
                await axios.post(this.baseRequestsUrl + '/search/behavior',
                    {
                        searched_ids: this.searchedIds,
                        product_id: this.product.id
                    });
                localStorage.setItem('archivedSearchedIds', JSON.stringify(this.searchedIds))
                let archivedDataIds = this.localStorageParse('archivedDataIds');
                archivedDataIds.push(this.product.id);
                localStorage.setItem('archivedDataIds', JSON.stringify(archivedDataIds))
            } catch (error) {
            }
        },
        checkBehavior() {
            let archivedSearchedIds = this.localStorageParse('archivedSearchedIds');
            let archivedDataIds = this.localStorageParse('archivedDataIds');
            if (this.searchedIds.length) {
                if (_.isEqual(archivedSearchedIds.sort(), this.searchedIds.sort())) {
                    if (!archivedDataIds.includes(this.product.id)) {
                        this.archiveBehavior();
                    }
                } else {
                    this.archiveBehavior();
                }
            }
        },
        localStorageParse(name) {
            let arr = localStorage.getItem(name);
            if (arr) {
                arr = JSON.parse(arr);
            } else {
                arr = [];
            }
            return arr;
        },
    },
    mounted() {
        this.getLocalStorageParams();
        //this.getUrlParams()
    },
}
</script>

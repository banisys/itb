<template>
    <div>
        <div v-if="showInput">
            <form class="form-inline my-2 my-lg-0"
                  :action="url + '/search_result.aspx'" method="get">
                <input name="q" class="form-control mr-sm-2" type="text"
                       placeholder="دنبال چه می گردید؟" aria-label="Search" style="width: auto;" @blur="showInput = false;">
                <button class="btn btn-info " type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div>
        <div v-else>
            <button v-if="!showInput" class="btn btn-info " @click="showSearchInput"><i class="fa fa-search"></i></button>
            <a v-if="!showInput" :href="url">
                <img title="آی تی بازار" :src="url + '/images/itbazar-mobile-logo.png'" alt="آی تی بازار" width="152" height="42">
            </a>
        </div>
    </div>
</template>

<script>
    export default {
        name: "mobileSearchLogo",
        data () {
            let self = this;

            return {
                showInput: false,
            }
        },
        props: {
            'url': {
                type: String,
                require: true,
            }
        },
        methods: {
            showSearchInput () {
                this.showInput = true;
            },
            hideSearchInput (e) {
                if (e.target.className !== 'modal-cover') {
                    return false;
                }

                this.showInput = false;
            }
        }
    }
</script>

<style scoped>
    .modal-cover {
        background: #00000042;
        position: fixed;
        top: 0px;
        right: 0px;
        left: 0px;
        bottom: 0px;
    }
</style>
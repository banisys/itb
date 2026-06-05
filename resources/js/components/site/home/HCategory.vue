<template>
    <div class="w-100 overflow-auto">

        <div style="width: max-content" class="d-flex h-c-container" v-if="items.length && items.length >= 5">
            <div v-for="data in items" class="h-c-item text-center">
                <a :href="`/sc_${data.id}.aspx`" :title="data.name">
                    <div class="h-c-icon mr-auto ml-auto mt-3 d-flex justify-content-center align-items-center">
                        <span class="it" :class="'it-' + data.icon"></span>
                    </div>
                    <div class="h-c-text mt-2">
                        {{ data.name.length > 15 ?  `${data.name.substring(0, 15)}...` : data.name}}
                    </div>
                </a>
            </div>
        </div>

        <div style="width: max-content" class="d-flex h-c-container" v-else>
            <div v-for="data in $store.state.categories" class="h-c-item text-center">
                <a :href="data.link" :title="data.name">
                    <div class="h-c-icon mr-auto ml-auto mt-3 d-flex justify-content-center align-items-center">
                        <span class="it" :class="'it-' + data.icon"></span>
                    </div>
                    <div class="h-c-text mt-2">
                        {{ data.name }}
                    </div>
                </a>
            </div>
        </div>



      
    </div>
</template>

<script>

export default {
    props: ['items']
}
</script>

<style lang="scss" scoped>
.h-c-container {
    width: max-content;
    height: 175px;
    align-items: center;
}

.h-c-item {
    width: 95px;
    //background-color: white;
    height: 160px;
    margin-left: 15px;
    //border-radius: 15px;
    &:first-child {
        margin-right: 15px;
    }

    //border: solid 1px #dfdfdf;
    .h-c-icon {
        color: gray;
        background-color: white;
        font-size: 40px;
        //border: solid 1px #dfdfdf;
        width: 90px;
        height: 90px;
        border-radius: 15px;
    }

    .h-c-text {
        font-size: 12px;
        font-weight: 500;
        font-stretch: normal;
        font-style: normal;
        line-height: 1.67;
        letter-spacing: normal;
        text-align: center;
        color: #000;
        word-spacing: -1.5px;
        width: max-content;
        margin: auto;
    }
}
</style>

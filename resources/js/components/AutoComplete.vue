<template>
    <div class="input-group mb-3 auto-complete" @blur="showResult = false">
        <input type="text" :id="id" class="form-control" :value="selected ? selected.store_name : (value ? value.store_name : value1)"
               :placeholder="placeholder" @keyup="onKeyUp"
               @click="result.length > 0 ? showResult = true : showResult = false" />
        <input type="hidden" :name="name" :value="selected ? selected.user_id : (value ? value.user_id : '')" />
        <ul v-if="showResult" class="auto-complete-result">
            <li v-for="item in result" @click="select(item)">{{ item.store_name }}</li>
        </ul>
    </div>
</template>

<script>
    export default {
        name: "auto-complete",
        data: function () {
            let self = this;

            return {
                result: [],
                showResult: false,
                selected: null,
                value1: '',
            };
        },
        props: {
            'api-url': {
                type: String,
                required: true
            },
            'id': {
                type: String,
                required: true
            },
            'name': {
                type: String,
                required: true
            },
            'placeholder': {
                type: String,
                default: 'تایپ کنید!'
            },
            'value': {
                type: Object,
                required: true,
            }
        },
        methods: {
            onKeyUp: function (e) {
                let self = this;
                self.selected = null;

                let q = e.target.value;
                self.value1 = q;

                if (q.length < 3)
                    return false;


                // do ajax
                axios['get'](self.apiUrl, {
                    params: {
                        q: q
                    }
                })
                    .then(function (response) {
                        if (response.data) {
                            self.result = response.data.data;
                            self.showResult = true;
                        }
                    })
                    .catch(function (error) {

                    });
            },
            select: function (item) {
                let self = this;

                self.showResult = false;
                self.selected = item;
            },
        },
        created: function () {
            //window.AU = this;
        }
    }
</script>

<style scoped>

</style>
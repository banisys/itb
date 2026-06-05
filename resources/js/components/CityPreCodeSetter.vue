<template>
    <span></span>
</template>

<script>
    export default {
        name: 'city-pre-code-setter',
        data() {
            return {};
        },
        props: {
            data: {
                type: Array,
                required: true,
            },
            citySelector: {
                type: String,
                default() {
                    return '';
                }
            },
            preFaxSelector: {
                type: String,
                default() {
                    return '';
                }
            },
            preTelSelector: {
                type: String,
                default() {
                    return '';
                }
            },
        },
        created() {
            let self = this;

            $(this.citySelector).change(function() {
                let val = '';
                let city_id = parseInt(this.value);

                let found = self.data.find(function(el) {
                    return el.id === city_id;
                });
                if (found) {
                    val = found.code;
                }

                $(self.preFaxSelector).val(val);
                $(self.preTelSelector).val(val);
            });
        }
    }
</script>

<template>
    <div>
        <div :class="cssClass" @click="selectImage" :id="id"></div>
    </div>
</template>

<script>
export default {
    name: 'my-image-input',
    data: function () {
        let self = this;

        return {};
    },
    props: {
        id: {
            type: String,
            required: true,
        },
        cssClass: {
            type: String,
            default() {
                return '';
            }
        },
        value: [String, File, Object],
    },
    watch: {
        value() {
            let self = this;
            //console.log(typeof(self.value));

            if (typeof(self.value) === 'string') {
                $('#' + self.id).css('background-image', 'url("' + self.value + '")');
                //console.log('changed string!');
            } else if (typeof(self.value) === 'object') {
                //console.log(self.value);
                var reader = new FileReader();
                reader.onload = function (event) {
                    $('#' + self.id).css('background-image', 'url("' + event.target.result + '")');
                }
                reader.readAsDataURL(self.value);
                //console.log('changed object!');
            }
        }
    },
    methods: {
        selectImage() {
            let self = this;

            let input = $('<input/>')
                .attr('type', "file")
                .attr('name', "image")
                .attr('id', "image").change(function (e) {
                    if (e.target.files && e.target.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function (event) {
                            $('#' + self.id).css('background-image', 'url("' + event.target.result + '")');
                        }
                        reader.readAsDataURL(e.target.files[0]);

                        self.$emit('input', e.target.files[0]);
                    }
                });

            input.click();
        }
    },
    mounted() {
        //console.log(this.value);
    },
}
</script>
<style>

</style>

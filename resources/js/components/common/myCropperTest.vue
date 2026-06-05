<template>
    <div class="password">
        <!-- preview image -->
        <img :src="previewImage" alt="">
        <!-- preview image -->
        <!-- cropper actions -->
        <button @click="getImageFileBase64Data">get image file base64 data!</button>
        <button @click="getImageFileFormData">get image form data!</button>
        <button @click="$refs.myCropper.$refs.cropper.zoom(2)">zoom</button>
        <button @click="$refs.myCropper.$refs.cropper.move(2,2)">move</button>
        <button @click="$refs.myCropper.$refs.cropper.flip(true,false)">flip</button>
        <button @click="$refs.myCropper.$refs.cropper.rotate(2)">angle</button>
        <!-- cropper actions -->
        <!-- my actions -->
        <my-cropper
            ref="myCropper"
            :options="options"
            @on-change="onCropperChange">
        </my-cropper>
        <!-- my actions -->
        <!-- Load image from local -->
        <div class="button-wrapper">
            <button class="button" @click="$refs.file.click()">
                <input type="file" ref="file" @change="$refs.myCropper.loadImage($event)" accept="image/*">
                Load image
            </button>
        </div>
        <!-- destroy local loaded image -->
        <button @click="$refs.myCropper.destroyImage()">destroy</button>
        <!-- destroy local loaded image -->
    </div>
</template>

<script>
import myCropper from "./myCropper";
export default {
    name: "password",
    components: {
        myCropper
    },
    data() {
        return {
            previewImage: null,
            options: {
                src: 'https://images.unsplash.com/photo-1516382799247-87df95d790b7?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MXx8Y2hlY2t8ZW58MHx8MHx8&w=1000&q=80',
                isCircle: false,
                debounce: false, //=> Related to the changes of real time
                stencilProps: {
                    aspectRatio: 3 / 4,
                    movable: true,
                    resizable: true,
                    //minAspectRatio: 3/4,
                    //maxAspectRatio: 4/6
                },
                //defaultBoundaries:'fill',
                //priority:'visibleArea',
                //defaultVisibleArea:{width: 80,height:50,left:0,top:0,}
                //canvas:{height:256,width:256} => Related to size of final result
                //defaultPosition:{left:100,top:100},
                //defaultSize:{width:100,height:100}
            },
        }
    },
    methods: {
        getImageFileFormData() {
            //let formData = this.$refs.myCropper.getImageFileFormData('cropped-image');
        },
        getImageFileBase64Data() {
            //let file = this.$refs.myCropper.getImageFileBase64Data();
        },
        onCropperChange(result, coordinates) {
            this.previewImage = result;
        },
    },
}
</script>

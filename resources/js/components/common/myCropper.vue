<template>
    <div>
        <slot v-if="!image.src" name="onStart" :loadImage="loadImage"></slot>
        <template v-else>
            <div class="w-100">
                <cropper
                    :style="[options.cropperHeight ? {height: options.cropperHeight + 'px'} : {}]"
                    v-if="options && options.isCircle"
                    ref="cropper"
                    :src="image.src"
                    :stencil-component="$options.components.CircleStencil"
                    :stencil-props="options.stencilProps"
                    @change="onChange"
                    :debounce="options.debounce"
                    :defaultPosition="options.defaultPosition"
                    :defaultSize="options.defaultSize"
                    :defaultVisibleArea="options.defaultVisibleArea"
                    :defaultBoundaries="options.defaultBoundaries"
                    :priority="options.priority"
                />
                <cropper
                    :style="[options.cropperHeight ? {height: options.cropperHeight + 'px'} : {}]"
                    v-else
                    ref="cropper"
                    :src="image.src"
                    :stencil-props="options.stencilProps"
                    @change="onChange"
                    :debounce="options.debounce"
                    :canvas="options.canvas"
                    :defaultPosition="options.defaultPosition"
                    :defaultSize="options.defaultSize"
                    :defaultVisibleArea="options.defaultVisibleArea"
                    :defaultBoundaries="options.defaultBoundaries"
                    :priority="options.priority"
                />
            </div>
        </template>
        <slot v-if="image.src" name="onContinue" :loadImage="loadImage"></slot>
    </div>
</template>

<script>
import {StencilPreview, BoundingBox, DraggableArea} from 'vue-advanced-cropper';
import {CircleStencil, Cropper} from 'vue-advanced-cropper';
import 'vue-advanced-cropper/dist/style.css';

// This function is used to detect the actual image type,
function getMimeType(file, fallback = null) {
    const byteArray = (new Uint8Array(file)).subarray(0, 4);
    let header = '';
    for (let i = 0; i < byteArray.length; i++) {
        header += byteArray[i].toString(16);
    }
    switch (header) {
        case "89504e47":
            return "image/png";
        case "47494638":
            return "image/gif";
        case "ffd8ffe0":
        case "ffd8ffe1":
        case "ffd8ffe2":
        case "ffd8ffe3":
        case "ffd8ffe8":
            return "image/jpeg";
        default:
            return fallback;
    }
}

//<======================================================
export default {
    props: {
        options: {
            type: Object,
            default() {
                return false
            }
        },
    },
    name: "myCropper",
    data() {
        return {
            image: {
                src: null,
                type: null
            },
        }
    },
    components: {
        Cropper,
        CircleStencil,
        StencilPreview,
        BoundingBox,
        DraggableArea,
    },
    methods: {
        getImageFileFormData(imageName) {
            const {canvas} = this.$refs.cropper.getResult();
            if (canvas) {
                const form = new FormData();
                canvas.toBlob(blob => {
                    form.append(imageName, blob);
                }, 'image/jpeg');
                return form;
            }
        },
        getImageFileBase64Data() {
            const {coordinates, canvas,} = this.$refs.cropper.getResult();
            return [canvas.toDataURL(), coordinates];
        },
        loadImage(event) {
            const {files} = event.target;
            if (files && files[0]) {
                if (files[0].size > 1024000) {
                    this.$root.$data.toastr.error('حداکثر حجم مجاز برای بارگذاری 1 مگابایت می باشد.');
                    return
                }
                if (this.image.src) {
                    URL.revokeObjectURL(this.image.src)
                }
                const blob = URL.createObjectURL(files[0]);
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.image = {
                        src: blob,
                        type: getMimeType(e.target.result, files[0].type),
                    };
                };
                reader.readAsArrayBuffer(files[0]);
            }
            setTimeout(() => {
                this.$emit('on-image-loaded', this.image.src)
            }, 1000)
        },


        reset() {
            this.image = {
                src: null,
                type: null
            }
        },
        destroyImage() {
            this.image.src = null;
            this.$emit('on-cropper-change', null, null)
        },


        onChange({coordinates, canvas,}) {
            this.$emit('on-cropper-change', canvas, coordinates)
        },

        onMove(moveEvent) {
            this.$emit('move', moveEvent);
        },
        onMoveEnd() {
            this.$emit('moveEnd');
        },
        onResize(resizeEvent) {
            this.$emit('resize', resizeEvent);
        },
        onResizeEnd() {
            this.$emit('resizeEnd');
        },
        aspectRatios() {
            return {
                minimum: this.aspectRatio || this.minAspectRatio,
                maximum: this.aspectRatio || this.maxAspectRatio,
            };
        },
        change({coordinates, canvas}) {
            console.log(coordinates, canvas)
        }
    },
    computed: {
        optionSrc() {
            return this.options.src;
        }
    },
    watch: {
        optionSrc: {
            handler() {
                this.image.src = this.options.src;
            },
        }
    },
    mounted() {
        console.log(this.options)
        this.image.src = this.options.src;
    }
}
</script>

<style scoped>
.cropper {
    height: 600px;
    width: 600px;
    background: #DDD;
}
</style>

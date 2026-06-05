<template>
    <div>
        <template v-if="file">
            <video v-if="file.type === 'video'" autoplay loop playsinline>
                <source :src="file.url['xx']" type="video/mp4">
            </video>
            <picture v-else>
                <img :src="file.url['xx']" :title="title ? title : file.title" :alt="alt ? alt : file.alt" />
            </picture>
        </template>
    </div>
</template>

<script>
    export default {
        name: 'enhanced-media',
        data() {
            return {};
        },
        props: {
            file: {
                type: Object,
                required: true,
            },
            title: {
                type: String,
                default() {
                    return '';
                }
            },
            alt: {
                type: String,
                default() {
                    return '';
                }
            }
        },
        created() {

        }
    }
</script>

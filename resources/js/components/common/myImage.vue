<template>
  <picture>
    <source v-for="size in sizes"
            :media="mediaGenerator(size)"
            :srcset="srcSetGenerator(size,'jpeg')"
            type="image/jpeg"
    />
    <img
        :src="srcGenerator()"
        :alt="alt">
  </picture>
</template>

<script>
export default {
  name: "ShortcutImg",
  props: ['sizes', 'alt', 'direction', 'alternatives'],
  methods: {
    mediaGenerator(size) {
      let media;
      if (size.minWidth && size.maxWidth) {
        media = `(min-width:${size.minWidth}px) and (max-width:${size.maxWidth}px)`
      } else if (size.minWidth) {
        media = `(min-width:${size.minWidth}px)`
      } else {
        media = `(max-width:${size.maxWidth}px)`
      }
      return media;
    },
    srcSetGenerator(size, type) {
      let direction = this.direction;
      let images = this.alternatives[size['key']];
      let srcSet = '';
      if (typeof images == "object") {
        Object.entries(images).reverse().forEach((v) => {
          let arr = v[0].split('_');
          if (type === 'jpeg') {
            if (arr.length === 1) {
              srcSet = srcSet + direction + v[1] + ' ' + v[0] + ', '
            }
          } else {
            if (arr.includes('webp')) {
              if (arr.length === 2) {
                srcSet = srcSet + direction + v[1] + ' ' + arr[0] + ', '
              }
            }
          }
        });
      }
      return srcSet;
    },
    srcGenerator() {
      let direction = this.direction;
      let images;
      let windowInnerWidth = this.$root.windowInnerWidth;
      let sizes = this.sizes;
      let currentSize;
      sizes.forEach((size) => {
        if (size.minWidth && size.maxWidth) {
          if (windowInnerWidth >= size.minWidth && windowInnerWidth <= size.maxWidth) {
            currentSize = size;
          }
        } else if (size.minWidth) {
          if (windowInnerWidth >= size.minWidth) {
            currentSize = size;
          }
        } else {
          if (windowInnerWidth <= size.maxWidth) {
            currentSize = size;
          }
        }
        if (typeof currentSize !== "undefined") {
          images = this.alternatives[currentSize['key']];
        }
      });
      if (typeof images !== "undefined") {
        let keys = [];
        Object.entries(images).forEach((img) => {
          keys.push(parseInt(img[0]));
        })
        if (Math.min(...keys)) {
          return direction + images[Math.min(...keys) + 'x']
        } else {
          return '';
        }
      } else {
        return '';
      }
    },
  },
}
</script>

<style scoped>

</style>
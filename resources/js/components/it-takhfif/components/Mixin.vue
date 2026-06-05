<script>
export default {
  name: "Mixin",
  methods:{
    onClick(item, color) {
      //this.$root.gtag('event', 'Click', {'event_category': 'Offer', 'event_label': item.analytics[color]});
    },
    onMouseDown(e) {
      this.x = e.screenX;
      this.y = e.screenY;
    },
    onMouseup(e, item, color) {
      let link;
      switch (color) {
        case 'Image':
          link = 'link_image';
          break;
        case 'Orange':
          link = 'link_owner';
          break;
        case 'Green':
          link = 'link_title';
          break;
      }

      if (link) {
        let movement = Math.sqrt(Math.pow(e.screenX - this.x, 2) + Math.pow(e.screenY - this.y, 2));
        if (movement < 1) {
          window.open(item[link]);
        }
      }
    },
    makeSourceSet(image) {
      //console.log(image['1x'] + ', ' + image['1-5x'] + ' 1.5x, ' + image['2x'] + ' 2x')
      return image['1x'] + ', ' + image['1-5x'] + ' 1.5x, ' + image['2x'] + ' 2x';
    },
  },
}
</script>

<style scoped>

</style>
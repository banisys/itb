<template>
  <!--  sideNavOpen: open-->
  <div
      class="slide-bar"
      :class="[open && !desktop ? 'sideNavOpen side-nav bg-white' : !open && !desktop ? 'side-nav bg-white' : '']">
    <slot></slot>
  </div>
</template>

<script>
export default {
  name: "slideBar",
  data() {
    return {
      key: 0,
    }
  },
  props: {
    open: {
      type: Boolean,
      default() {
      }
    },
    desktop: {
      type: Boolean,
      default() {
        return true
      }
    },
  },
  watch: {
    open: function (status) {
      let el = document.querySelector('.slide-bar');
      if (status) {
        this.resetSize();
        el.style.right = 0 + 'px';
      } else {
        let width = el.scrollWidth + 100;
        el.style.right = '-' + width + 'px';
      }
    },
  },
  methods: {
    resetSize() {
      let el = document.querySelector('.slide-bar');
      if (!this.desktop) {
       // el.style.height = window.innerHeight + 'px';
        let width = el.scrollWidth + 100;
        el.style.right = '-' + width + 'px'
      } else {
        //el.style.height = 'max-content'
        el.style.right = null
      }
    },
    onResize() {
      setTimeout(() => {
        this.resetSize();
        this.key = 0;
      }, 200)
    }
  },
  mounted() {
    window.addEventListener('resize', this.onResize);
    this.resetSize()
  },
  beforeDestroy() {
    window.removeEventListener('resize', this.onResize);
  },

}
</script>

<style scoped>
.side-nav {
  /*height: 100%;*/
  width: 100%;
  position: absolute;
  z-index: 1;
  top: 0;
  right: -150000px;
  opacity: 1;
  overflow-x: hidden;
  transition: 0.3s;
}

.sideNavOpen {
  /*height: 100%;*/
  width: 100%;
  position: absolute;
  z-index: 1;
  top: 0;
  right: 0;
  opacity: 1;
  overflow-x: hidden;
  transition: 0.3s;
}
</style>
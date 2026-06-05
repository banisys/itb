<template>
  <div class="position-relative">
    <div class="spinner" v-if="loadingMode"></div>
    <slot :logout="logout"></slot>
  </div>
</template>
<script>
export default {
  name: "logout-seller-mixin",
  data() {
    return {
      loadingMode: false
    }
  },
  methods: {
    async logout() {
      try {
        let url = '';
        if (document.location.href.includes("/seller") && !document.location.href.includes("/admin-messages")) {
          url = 'logout';
        } else {
          url = this.$store.state.siteUrl + 'seller-dashboard/' + 'logout'
        }
        await axios.get(url);
        this.loadingMode = false;
        localStorage.removeItem('token');
        localStorage.removeItem('basicInfos')
        document.location.href = '/seller/logout';
      } catch (error) {
        this.$root.checkAuthorized(error);
      }
    }
  }
}
</script>
<style lang="scss" scoped>
div {
  cursor: pointer;
}

/******************/
.spinner {
  position: absolute;
  left: 40%;
  width: 25px;
  height: 25px;
  top: 3px;
  display: flex;
  justify-content: center;
  align-items: center;
  border: 4px solid #d10808;
  border-radius: 50%;
  border-top-color: transparent;
  animation: spin 1s linear infinite;
}


@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}


</style>
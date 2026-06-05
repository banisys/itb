<template>

</template>

<script>
export default {
  name: "mixin",
  methods: {
    filterById(seller_id) {
      let key = this.$root.app_url + '/admin/crm';

      let st = localStorage.getItem(key);
      st = JSON.parse(st);
      if (st && st.appendParams) {
        for (let attr in st.appendParams) {
          if (st.appendParams.hasOwnProperty(attr)) {
            st.appendParams[attr] = '';
          }
        }
      } else {
        st = {
          appendParams: {},
          currentPage: 1,
          sortOrder: {}
        };
      }

      st.appendParams.q = 'id:' + seller_id;
      localStorage.setItem(key, JSON.stringify(st));

      window.open(key);
    },
  }
}
</script>

<style scoped>

</style>
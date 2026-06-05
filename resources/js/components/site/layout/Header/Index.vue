<template>
  <div>
    <template v-if="extIsDesktop">
      <desktop
          :is-wordpress="isWordpress"
          :group="group"
          :route-name="routeName"
          :user="user"
          :active-sellers-count="activeSellersCount"
      ></desktop>
    </template>
    <template v-else>
      <mobile
          :is-wordpress="isWordpress"
          :group="group"
          :route-name="routeName"
          :user="user"
          :active-sellers-count="activeSellersCount"
      >
      </mobile>
    </template>
  </div>
</template>
<script>
import Desktop from './components/Desktop'
import Mobile from './components/Mobile'

export default {
  name: "SiteHeader",
  components: {Desktop, Mobile},
  props: ['extIsDesktop', 'activeSellersCount', 'user', 'group', 'routeName', 'isWordpress']
}
</script>
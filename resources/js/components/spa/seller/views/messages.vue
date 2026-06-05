<template>
  <div>
    <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'صندوق پیام'"/>
    <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
      <li class="nav-item">
        <a
            @click="type = 'general'"
            class="nav-link position-relative" :class="type === 'general' ? 'active' : ''" id="home-tab"
            role="tab"
            aria-controls="home"
            aria-selected="true">
          <template v-if="$root.$data.generalMessagesCount">
          <span class="item-count position-absolute num-fa d-flex justify-content-center align-items-center">{{
              $root.$data.generalMessagesCount
            }}</span>
          </template>
          پیام های عمومی
        </a>
      </li>
      <li class="nav-item">
        <a
            @click="type = 'system'"
            class="nav-link position-relative" :class="type === 'general' ? '' : 'active'" id="profile-tab"
            role="tab"
            aria-controls="profile"
            aria-selected="false">
          <template v-if="$root.$data.systemMessagesCount">
          <span class="item-count position-absolute num-fa d-flex justify-content-center align-items-center">{{
              $root.$data.systemMessagesCount
            }}</span>
          </template>
            پیام های آی تی بازار
        </a>
      </li>
    </ul>
    <div class="tab-content pt-0" id="myTabContent">
      <div class="tab-pane fade" :class="type === 'general' ? 'show active' : ''" id="general-messages" role="tabpanel"
           aria-labelledby="home-tab">
        <general-messages></general-messages>
      </div>
      <div class="tab-pane fade" :class="type === 'general' ? '' : 'show active'" id="system-messages" role="tabpanel"
           aria-labelledby="profile-tab">
        <system-messages></system-messages>
      </div>
    </div>
  </div>
</template>

<script>
import panelHeader from "../components/panelHeader";
import systemMessages from "../components/systemMessages";
import generalMessages from "../components/generalMessages";

export default {
  name: "messages",
  data() {
    return {
      type: 'general'
    }
  },
  watch: {
    type: {
      handler(v) {
        localStorage.setItem('messages-type', v);
        //this.$router.push('/seller/messages')
      },
      deep: true
    }
  },
  components: {panelHeader, systemMessages, generalMessages},
  props: {
    currentRouteData: {
      type: Object,
      default() {
        return null;
      },
    },
  },
  mounted() {
    let type = localStorage.getItem('messages-type');
    this.type = type ? type : 'general';
  }
}
</script>

<style scoped lang="scss">
.item-count {
  width: 20px;
  height: 20px;
  background-color: #ce1d24;
  border-radius: 50%;
  left: 2px;
  top: 2px;
  color: white;
  font-size: 14px;
}

.nav-link {
  &:hover {
    color: #495057;
  }

  cursor: pointer;
  -webkit-user-select: none;
  -khtml-user-select: none;
  -o-user-select: none;
  user-select: none;
}

/*****************************************/
.message-btn {
  border-top-left-radius: 2.5px;
  border-top-right-radius: 2.5px;
  //border: 1px solid #dfdfdf;
  font-size: 16px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: 2.22;
  letter-spacing: -0.54px;
  text-align: right;
  color: #585858;
  border: 1.5px solid rgba(0, 0, 0, 0.15);
  height: 50px;
  cursor: pointer;
  transition: all 0.5s ease;
}
</style>

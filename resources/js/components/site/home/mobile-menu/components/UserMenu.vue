<template>
  <div class="user-menu-box bg-white position-relative disabled-click">
    <button class="btn btn-m open-btn disabled-click" @click="handleClick()">
      <i class="it it-user-unfilled disabled-click"></i>
    </button>
    <Transition>
      <div v-if="show && group" class="position-absolute bg-white menu-bar disabled-click">
        <a class="dropdown-item disabled-click" :href="dashboard">داشبورد</a>
        <template v-if="group==='admin'">
          <template v-if="group === 'admin'">
            <a class="dropdown-item disabled-click" :href="cache">حذف کش این صفحه</a>
          </template>
        </template>
        <template v-if="group !== 'seller'">
          <a class="dropdown-item disabled-click" :href="logout">خروج</a>
        </template>
        <template v-else>
          <logout-seller-mixin>
            <template slot-scope='{logout}'>
              <a class="dropdown-item disabled-click" @click="logout">خروج</a>
            </template>
          </logout-seller-mixin>
        </template>
      </div>
    </Transition>
  </div>
</template>

<script>
import logoutSellerMixin from "../../../../spa/seller/components/logoutSellerMixin";
export default {
  data() {
    return {
      show: false
    }
  },
  components: {logoutSellerMixin},
  name: "UserMenu",
  props: ['group', 'logout', 'cache', 'dashboard', 'name', 'login', 'register', 'reset'],
  methods: {
    handleClick() {
      if (this.group) {
        this.show = !this.show
      } else {
        $('#otpModal').modal('show');
      }
    }
  },
  mounted() {
    let myEl = document.getElementById('app');
    myEl.addEventListener('click', (e) => {
      if (!e.target.classList.contains('disabled-click')) {
        this.show = false;
      }
    }, false);
  }
}
</script>

<style scoped>
.v-enter-active,
.v-leave-active {
  transition: opacity 0.4s ease;
}

.v-enter-from,
.v-leave-to {
  opacity: 0;
}

.open-btn {
  /*margin-right: 10px;*/
}

.user-menu-box {
  z-index: 5;
}

.menu-bar {
  left: 0;
  top: 42px;
  min-width: 150px;
  border: solid 1px #e1e1e1;
}

.dropdown-item {
  height: 40px;
  line-height: 30px;
  font-size: 13px;
}
</style>

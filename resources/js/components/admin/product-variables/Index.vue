<template>
  <div class="bg-white p-3">

    <ul id="myTab" role="tablist" class="nav nav-tabs mb-3">
      <li class="nav-item">
        <a id="bot-tab"
           data-toggle="tab"
           href="#pills-home"
           role="tab"
           aria-controls="bot"
           class="nav-link"
           :aria-selected="!editMode"
           :class="[!editMode ? 'active' : '']"
        > تعریف متغیر جدید </a>
      </li>
      <li class="nav-item">
        <a id="bot-logs-tab"
           data-toggle="tab"
           href="#pills-profile"
           role="tab"
           aria-controls="bot-logs"
           :aria-selected="editMode"
           class="nav-link"
           :class="[editMode ? 'active' : '']"
        > لیست متغیر ها
        </a>
      </li>
    </ul>
    <div class="tab-content" id="pills-tabContent">
      <div class="tab-pane fade"
           :class="[!editMode ? 'show active' : '']"
           id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
        <variable-definer/>
      </div>
      <div
          :class="[editMode ? 'show active' : '']"
          class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
        <variable-list
            :productId="productId"
        />
      </div>
    </div>
  </div>
</template>

<script>
import VariableDefiner from "./components/VariableDefiner";
import VariableList from "./components/VariableList";

export default {
  name: "Index",
  components: {VariableDefiner, VariableList},
  data() {
    return {
      editMode: false,
      productId: null
    }
  },
  mounted() {
    const url = new URL(window.location);
    if (url.searchParams.has('productId')) {
      this.editMode = true;
      this.productId = url.searchParams.get('productId');
    }
  }
}
</script>

<style scoped>

</style>
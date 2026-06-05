<template>
  <div>
    <ul class="nav nav-pills mb-3 p-3" id="pills-tab" role="tablist">
      <li class="nav-item position-relative">
        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab"
           aria-controls="pills-home" aria-selected="true">احراز مدارک رسمی</a>
        <span v-if="intStatistics.documents" class="position-absolute static-num">{{ intStatistics.documents }}</span>
      </li>
      <li class="nav-item position-relative">
        <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab"
           aria-controls="pills-profile" aria-selected="false">احراز لوگو</a>
        <span v-if="intStatistics.logos" class="position-absolute static-num">{{ intStatistics.logos }}</span>
      </li>
      <li class="nav-item position-relative">
        <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab"
           aria-controls="pills-contact" aria-selected="false">احراز موقعیت مکانی</a>
        <span v-if="intStatistics.lanLonLogs" class="position-absolute static-num">{{ intStatistics.lanLonLogs }}</span>
      </li>
      <li class="nav-item position-relative">
        <a class="nav-link" id="branches-tab" data-toggle="pill" href="#branches" role="tab"
           aria-controls="branches" aria-selected="false">احراز موقعیت مکانی شعبه ها</a>
        <span v-if="intStatistics.branches" class="position-absolute static-num">{{ intStatistics.branches }}</span>
      </li>
    </ul>
    <div class="tab-content p-3" id="pills-tabContent">
      <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
        <documents @count="(v) => {intStatistics.documents = v}" :user="user"></documents>
      </div>
      <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
        <logos @count="(v) => {intStatistics.logos = v}" :user="user"></logos>
      </div>
      <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
        <locations @count="(v) => {intStatistics.lanLonLogs = v}" :user="user"></locations>
      </div>
      <div class="tab-pane fade" id="branches" role="tabpanel" aria-labelledby="branches-tab">
        <branches @count="(v) => {intStatistics.branches = v}" :user="user"></branches>
      </div>
    </div>
  </div>
</template>

<script>
import documents from "./documents/index";
import logos from "./logos/index";
import locations from "./locations/index";
import branches from "./branches/index"
export default {
  name: "admin-infos-verification",
  components: {documents, logos, locations, branches},
  props: ['user', 'statistics'],
  data() {
    return {
      intStatistics: {
        documents: null,
        logos: null,
        lanLonLogs: null,
        branches: null,
      }
    }
  },
  mounted() {
    this.intStatistics.documents = this.statistics.documents;
    this.intStatistics.logos = this.statistics.logos;
    this.intStatistics.lanLonLogs = this.statistics.lanLonLogs;
    this.intStatistics.branches = this.statistics.branches;
  }
}
</script>
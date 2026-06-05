<template>
  <div class="w-100 map-container">
    <div class="alert bg-light-gray mb-2" v-if="branch.status === 'w'">
      تذکر: لطفا از قسمت
      <a style="color: #3085d6;text-decoration: underline;cursor: pointer"
         @click="handleClick('/seller/documents')">بارگذاری مدارک</a>
      ، مدرک اثبات کننده ی اطلاعات
      وارد شده را بارگذاری کنید.
    </div>
    <div class="alert alert-warning mb-2" v-if="branch.status === 's'">
      مدزک شما برای این شعبه بارگذاری شده و در انتظار بررسی توسط کارشناسان است.
    </div>
    <div class="alert alert-success mb-2" v-if="branch.status === 'a'">
      شعبه ی شما با موفقیت تایید شد !
    </div>
    <div class="alert alert-danger mb-2" v-if="branch.status === 'r'">
      شعبه ی شما به دلیل {{ branch.description }} تایید شد !
    </div>
    <input v-model="branch.details.title" type="text" class="form-control w-100 mb-2"
           placeholder="لطفا عنوان شعبه را وارد کنید">
    <div class="map-box">
      <my-map
          :height="200"
          :width="450"
          v-if="showMap"
          @drag="onDrag"
          ref="myMap"
          class="position-relative"
          :markerDraggable="true"
          :lat="branch.details.lat ? branch.details.lat : 35.6833306"
          :lon="branch.details.lon ? branch.details.lon : 51.333332"
          :zoom="branch.details.zoom"/>
    </div>
    <button v-if="!branch.saved" class="mt-3 btn btn-danger" @click="onRemove">حذف شعبه ({{ num }})</button>
    &nbsp;
    <button class="mt-3 btn blue-btn" @click="onStore">ثبت شعبه ({{ num }})</button>
    <!--    <template v-if="count > 1 || saved">-->
    <!--      <button class="mt-2 btn btn-danger" @click="$emit('onRemove',uniqueId)">حذف شعبه</button>-->
    <!--    </template>-->
  </div>
</template>

<script>
import myMap from "../../../MyMap";
import axios from "axios";

export default {
  data() {
    return {
      showMap: false,
      num: 1,
      branch: {
        id: null,
        saved: false,
        status: null,
        uniqueId: null,
        description: null,
        details: {
          title: null,
          lat: null,
          lon: null,
          zoom: 12
        }
      }
    }
  },
  name: "sellerBranch",
  components: {myMap},
  props: ['count'],
  methods: {
    onRemove() {
      if (!this.branch.saved) {
        this.$emit('onRemove', this.branch.uniqueId)
      }
      return false;
      if (this.branch.saved) {
        this.$swal({
          type: "question",
          title: 'آیا مایل به حذف اطلاعات این شعبه هستید؟',
          text: 'در صورت حذف اطلاعات شعبه، هر گونه مدارک ارسالی مربوطه نیز حذف خواهد شد!',
          showCancelButton: true,
          cancelButtonText: 'خیر منصرف شدم',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'بله حذف کن'
        }).then((result) => {
          if (result.value) {
            axios.post('destroy-branch', {id: this.branch.id}).then((response) => {
              this.$emit('onRemove', this.branch.uniqueId)
            }).catch((error) => {
              this.$root.fireError(error);
            });
          }
        })
      } else {
        this.$emit('onRemove', this.branch.uniqueId)
      }
    },
    onStore() {
      this.$swal({
        type: "question",
        title: 'آیا مایل به ثبت و ویرایش اطلاعات شعبه هستید؟',
        text: 'پس از ثبت اطلاعات شعبه باید از قسمت بارگذاری مدارک، مدرک تکمیلی برای اثبات اطلاعات ارسالی بارگذاری گردد.',
        showCancelButton: true,
        cancelButtonText: 'خیر',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'بله'
      })
          .then((result) => {
            if (result.value) {
              let data = {
                'id': this.branch.id,
                'lat': this.branch.details.lat,
                'lon': this.branch.details.lon,
                'title': this.branch.details.title,
                'zoom': this.branch.details.zoom
              };
              if (data.lat && data.lon && data.title && data.zoom) {
                axios.post('edit-branch', data).then((response) => {
                  let branch = response.data.branch;
                  this.branch.saved = true;
                  this.branch.id = branch.id;
                  this.branch.status = branch.status;
                  this.$root.toastr.success('اطلاعات شعبه با موفقیت ثبت شد !');
                  //this.$root.toastr.info('لازم به ذکر است انتشار اطلاعات شعبه های جدید منوط به آپلود مدارک مربوطه از قسمت بارگذاری مدارک می باشد (انتشار بعد از تطبیق و تایید توسط کارشناسان آی تی بازار).');
                }).catch((error) => {
                  this.$root.fireError(error);
                });
              } else {
                this.$root.toastr.error('اطلاعات شعبه ناقص است، لطفا عنوان وارد شده و لوکیشن تنظیم گردد !');
              }
            }
          });
    },
    dBranch() {
      return {
        saved: true,
        status: null,
        description: null,
        uniqueId: null,
        details: {
          title: null,
          lat: null,
          lon: null,
          zoom: 12
        }
      }
    },
    onData(data, num) {
      this.num = num;
      this.showMap = false;
      if (typeof data.details !== "undefined") {
        this.branch = data;
      } else {
        let branch = this.dBranch();
        branch.uniqueId = data.uniqueId;
        branch.id = data.id;
        branch.saved = data.saved;
        this.branch = branch;
      }
      setTimeout(() => {
        this.showMap = true;
      }, 200);
    },
    handleClick(link) {
      this.$emit('close')
      this.$root.$router.push(link)
    },
    onDrag(lat, lon) {
      let mapDetails = this.$refs.myMap.getMapDetails();
      this.branch.details.lat = mapDetails.lat;
      this.branch.details.lon = mapDetails.lon;
      this.branch.details.zoom = mapDetails.zoom;
    },
  },
  watch: {
    branch: {
      handler(v) {
        this.$emit('onData', v);
      },
      deep: true
    },
  }
}
</script>

<style lang="scss" scoped>
.btn-danger {
  background-color: #d10808;
}

.map-container {
  min-height: 290px;
}

.map-box {
  height: 200px;
}
</style>
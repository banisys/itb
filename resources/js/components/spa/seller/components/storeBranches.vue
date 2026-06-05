<template>
  <div>
    <div class="modal fade"
         id="storeBranchesModal"
         tabindex="-1"
         role="dialog"
         aria-labelledby="storeBranchesModalLabel"
         aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-body text-center pt-0">
            <div class="pb-2 overflow-auto" id="tab-container" dir="ltr">
              <ul class="nav nav-tabs mt-3" id="branch" dir="rtl">
                <li v-for="(branch,index) in branches" class="nav-item">
                  <a
                      @click="onBranch(branch,1 + index)"
                      data-toggle="tab"
                      role="tab"
                      :class="[currentBranch.uniqueId === branch.uniqueId ? 'active' : '']"
                      class="nav-link cursor-pointer"
                  >
                    شعبه {{ 1 + index }}
                  </a>
                </li>
                <li class="nav-item">
                  <a
                      @click="onAddNewBranch()"
                      class="nav-link cursor-pointer">
                    <span class="it it-add"></span>
                  </a>
                </li>
              </ul>
            </div>
            <!------------------------------------------------>
            <div class="tab-content pt-0">
              <store-branch
                  ref="storeBranch"
                  :count="branches.length"
                  @onData="(v,uniqueId) => onData(v,uniqueId)"
                  @onRemove="onRemoveBranch"
                  @close="onClose"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import storeBranch from "./storeBranch";
import axios from "axios";

export default {
  data() {
    return {
      tabs: [],
      currentBranch: {uniqueId: null},
      branches: [
        {
          saved: false,
          uniqueId: 'first-branch',
        }
      ],
    }
  },
  name: "storeBranches",
  components: {storeBranch},
  methods: {
    onStore() {
      this.$swal({
        type: "question",
        title: 'آیا مایل به ثبت و ویرایش اطلاعات شعبه ها هستید؟',
        text: 'پس از ثبت اطلاعات شعبه ها باید از قسمت بارگذاری مدارک، مدارک تکمیلی برای اثبات اطلاعات ارسالی بارگذاری گردد.',
        showCancelButton: true,
        cancelButtonText: 'خیر',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'بله'
      })
          .then((result) => {
            if (result.value) {
              let failed = 0;
              let data = [];
              this.branches.forEach((branch) => {
                if (
                    typeof branch.details !== "undefined"
                    &&
                    branch.details.lat
                    &&
                    branch.details.lon
                    &&
                    branch.details.title
                    &&
                    branch.details.zoom
                ) {
                  data.push({
                    'id': branch.uniqueId,
                    'lat': branch.details.lat,
                    'lon': branch.details.lon,
                    'title': branch.details.title,
                    'zoom': branch.details.zoom
                  })
                } else {
                  failed += 1;
                }
                if (data.length) {
                  axios.post('branches', data).then(() => {
                    $('#storeBranchesModal').modal('hide');
                    this.$swal({
                      type: "success",
                      title: 'اطلاعات شعبه ها با موفقیت ثبت شد !',
                      text: 'لازم به ذکر است انتشار اطلاعات شعبه های جدید منوط به آپلود مدارک مربوطه از قسمت بارگذاری مدارک می باشد (انتشار بعد از تطبیق و تایید توسط کارشناسان آی تی بازار).',
                      showCancelButton: false,
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'متوجه شدم'
                    })
                    this.branches = [];
                  }).catch((error) => {
                    this.$root.fireError(error);
                  }).finally(() => {
                  });
                } else {
                  this.$root.toastr.error('اطلاعات شعبات ناقص است، لطفا عنوان وارد شده و لوکیشن تنظیم گردد !');
                }
              });
            }
          });
    },
    onBranch(branch,num) {
      this.currentBranch = branch;
      this.$refs.storeBranch.onData(branch,num)
    },
    onClose() {
      $('#storeBranchesModal').modal('hide');
    },
    onData(data) {
      let obj = this.$root.searchArrObj('uniqueId', data.uniqueId, this.branches);
      if (typeof obj !== "undefined") {
        obj.details = data.details;
        obj.saved = data.saved;
        obj.status = data.status;
        obj.saved = data.saved;
        obj.id = data.id;
      }
    },
    onRemoveBranch(key) {
      if (this.branches.length) {
        let index = this.branches.findIndex((branch) => {
          return branch.uniqueId === key
        });
        this.branches = this.branches.filter((branch) => {
          return branch.uniqueId !== key;
        })
        if (!this.branches.length) {
          this.onAddNewBranch();
          return false;
        }
        let ind = index === 0 ? index : index - 1;
        this.currentBranch = this.branches[ind];
        this.$refs.storeBranch.onData(this.branches[ind],index);
      }
    },
    onAddNewBranch() {
      let uniqueId = this.$root.uniqueId(4);
      //<==
      let newData = {
        uniqueId: uniqueId,
        saved: false,
      };
      this.currentBranch = newData;
      this.branches.push(newData);
      this.$refs.storeBranch.onData(newData,this.branches.length);
    },
    show() {
      $('#storeBranchesModal').modal('show');
      setTimeout(() => {
        this.currentBranch = this.branches[0];
        this.$refs.storeBranch.onData(this.branches[0],1);
      }, 200);
    },
    getBranches() {
      axios.get('get-branches')
          .then((response) => {
            let branches = response.data.branches;
            if (branches.length) {
              this.branches = [];
              branches.forEach((branch) => {
                this.branches.push(
                    {
                      saved: true,
                      status: branch.status,
                      description: branch.description,
                      uniqueId: branch.id,
                      id: branch.id,
                      details: {
                        title: branch.title,
                        lat: branch.lat,
                        lon: branch.lon,
                        zoom: branch.zoom
                      }
                    }
                );
              });
              this.currentBranch = this.branches[0];
            }
          })
          .catch((error) => {

          });
    }
  },
  mounted() {
    this.getBranches();
  }
}
</script>

<style lang="scss" scoped>
.btn-primary {
  background-color: #1a73e8 !important;
}

#branch {
  width: 100%;
  min-width: max-content;
}

.it-add {
  color: grey;
}
</style>
<template>
  <div class="modal fade .SellerModal" :id="`${cKey}SellerModal`" tabindex="-1" role="dialog"
    :aria-labelledby="`${cKey}SellerModalLabel`" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
      <div class="modal-content overflow-auto">
        <div class="modal-header text-center position-relative">
          <button type="button" class="close p-0 position-absolute" data-dismiss="modal" aria-label="Close">
            <span class="it it-close"></span>
          </button>
          <h5 class="modal-title m-auto" :id="`${cKey}SellerModalLabel`">فیلتر</h5>
        </div>
        <div class="modal-body mx-auto w-100">
          <!-- <my-select :value="filter.selected_category_id" class="input-box w-100" :vSelectData="reformatVSelectData('همه ی دسته بندی ها', categories, false,
            {
              optionLabelName: 'name',
              optionValueName: 'id',
            })" @change="(v) => onSelect(v, 'category')">
          </my-select> -->
          <div class="d-flex justify-content-between align-items-center mt-4">
            <span class="check-text">
              فروشگاه های احراز هویت شده
            </span>
            <my-single-scroll-check :value="filter.authenticated" v-model="filter.authenticated" />
          </div>
          <!-- <div class="d-flex justify-content-between align-items-center mt-4">
            <span class="check-text">
              فروشگاه های فعال
            </span>
            <my-single-scroll-check :value="filter.activated" v-model="filter.activated"
              @change="(v) => { activatedSeller(v) }" />
          </div> -->
        </div>
        <div class="modal-footer">
          <button type="button" class="w-100 btn btn-red" data-dismiss="modal" aria-label="Close"
            @click="(v) => { authenticatedSeller(v) }">
            اعمال فیلتر
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VueCropper from "vue-cropperjs";
import mySelect from "../../../common/mySelect.vue";
import mySingleScrollCheck from "../../../common/mySingleScrollCheck.vue";

export default {
  props: ['categories', 'states', 'cKey'],
  data() {
    return {
      counter: 0,
      selectedState: null,
      filter: {
        selected_category_id: null,
        authenticated: false,
        activated: false,
        state_id: null,
      }
    }
  },
  name: "Modal",
  components: { mySelect, VueCropper, mySingleScrollCheck },
  methods: {
    onSelect(v, type) {
      // const url = new URL(window.location)

      if (type === 'category') {
        this.filter.selected_category_id = v;

        // console.log(v);

        this.$parent.onFilter({ 'selected_category_id': v })


        // if (v) {
        //   url.searchParams.set('selected_category_id', v)
        //   window.history.pushState(null, '', url.toString())
        // } else {
        //   url.searchParams.delete('selected_category_id')
        //   window.history.replaceState({}, document.title, url.href)
        // }

      }
    },
    reformatVSelectData(placeholder, data, type) {
      const vSelectData = {
        placeholder: '',
        clearable: true,
        multiple: type,
        searchable: true,
        showWithPlaceholder: false,
        components: {
          Deselect: {
            render: createElement => createElement('span', {
              attrs: { class: 'it it-close select-close-icon' }
            },),
          },
        },
        options: {
          format: {
            optionLabelName: 'name',
            optionValueName: 'id',
          },
          data: [
            { name: 'One', id: 1 },
          ]
        },
        pagination: false,// or pagination:false
      };
      vSelectData.placeholder = placeholder;
      vSelectData.options.data = data;
      if (data.length > 15) {
        vSelectData.searchable = true;
      }
      return vSelectData;
    },
    show() {
      $(`#${this.cKey}SellerModal`).modal('show')
    },
    authenticatedSeller(v) {
      this.$parent.onFilter({ 'authenticated': v })
      // const url = new URL(window.location)
      // url.searchParams.set('authenticated', v)
      // window.history.pushState(null, '', url.toString())
    },
    activatedSeller(v) {
      // const url = new URL(window.location)
      // url.searchParams.set('activated', v)
      // window.history.pushState(null, '', url.toString())
    },
    stringToBool(string) {
      string === 'true' ? true : false
    }
  },
  watch: {
    filter: {
      handler() {
        this.counter = 0;
        if (this.filter.selected_category_id) {
          this.counter += 1;
        }
        if (this.filter.authenticated) {
          this.counter += 1;
        }
        if (this.filter.activated) {
          this.counter += 1;
        }
        if (this.filter.state_id) {
          this.counter += 1;
        }
        this.$emit('onCounter', this.counter);
        this.$emit('onFilter', this.filter);
      },
      deep: true
    }
  },
  mounted() {
    // const urlParams = new URLSearchParams(window.location.search)

    // this.filter.authenticated = this.stringToBool(urlParams.get('authenticated'))
    // this.filter.activated = this.stringToBool(urlParams.get('activated'))

    // this.filter.selected_category_id = urlParams.get('selected_category_id') && parseInt(urlParams.get('selected_category_id'))
  }
}
</script>

<style>
.SellerModal .vs__dropdown-menu {
  height: 200px !important;
}

#desktopSellerModal {
  z-index: 99999 !important;
}
</style>

<style lang="scss" scoped>
.select-states {
  display: none;
}

@media (max-width: 1199px) {
  .select-states {
    display: block;
  }
}

.close {
  top: 0;
  bottom: 0;
}

.modal-content {
  min-height: 400px;
}

.check-text {
  font-size: 14px;
  font-weight: 500;
  color: #373737;
}

.btn-red {
  background-color: #c8041c;
  color: white;
}

.it-close {
  font-size: 15px;
}
</style>
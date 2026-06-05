<template>
  <div class="bg-white p-4">
    <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
    <button class="btn btn-success mb-3" v-if="can('create', 'Passage')" @click="onCreate()">ساخت پاساژ جدید
    </button>
    <div
        class="modal fade"
        :id="`passageModalForm`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`passageModalFormLabel`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content overflow-auto">
          <form @submit.prevent="onSubmit()">
            <div class="modal-header">
              <h5 class="modal-title" :id="`passageModalFormLabel`">
                <template v-if="mode === 'create'">
                  ساخت پاساژ جدید
                </template>
                <template v-else>
                  ویرایش پاساژ ساخته شده
                </template>
              </h5>
            </div>
            <div class="modal-body mx-auto w-100">
              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <input class="form-control"
                           placeholder="نام پاساژ جدید را وارد کنید.." v-model="data.name"
                           type="text">
                    <template v-if="errors.hasError('name')">
                      <div class="invalid-feedback mb-1 d-block">
                        {{ errors.first('name') }}
                      </div>
                    </template>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group">
                    <select class="form-control" v-model="data.city_id">
                      <option value="">انتخاب شهر</option>
                      <optgroup v-for="state in states" :label="state.name">
                        <option v-for="city in state.cities" :value="city.id">{{
                            city.name
                          }}
                        </option>
                      </optgroup>
                    </select>
                    <template v-if="errors.hasError('city_id')">
                      <div class="invalid-feedback mb-1 d-block">
                        {{ errors.first('city_id') }}
                      </div>
                    </template>
                  </div>
                </div>
                <div class="col-sm-12 mb-3">
                  <modal-select-seller
                      placeholder="انتخاب فروشگاه"
                      button-caption="فیلتر فروشگاه"
                      :user="user"
                      :selected="null"
                      @change="onChange"
                      :close-on-select="false"
                      :all-states="allStates()"
                      :all-cities="allCities()"
                  >
                  </modal-select-seller>
                  <!--
                  <modal-select-user
                          :user="user"
                          placeholder="انتخاب کاربر"
                          :selected="sellerId"
                          :close-on-select="false"
                          :all-states="allStates()"
                          :all-cities="allCities()"
                          :role-id="2"
                          :all-roles="[{value: 2,text:'فروشندگان'}]"
                          @change="onChange"
                  >
                  </modal-select-user>
                  -->
                  <template v-if="errors.hasError('user_ids')">
                    <div class="invalid-feedback mb-1 d-block">
                      {{ errors.first('user_ids') }}
                    </div>
                  </template>
                </div>
                <div class="col-sm-12 mb-3">
                  <template v-for="seller in sellers">
                    <button class="btn btn-sm btn-danger m-2" @click="onUserRemove(seller.id)">
                      <span class="it it-close"></span>
                      {{ seller.store_name }}
                    </button>
                  </template>
                </div>
                <div class="col-sm-12">
                  <my-map
                      v-if="showMap"
                      :height="300"
                      ref="myMap"
                      class="position-relative map"
                      :markerDraggable="true"
                      :lat="data.lat ? data.lat : 35.6833306"
                      :lon="data.lon ? data.lon : 51.333332"
                      :zoom="data.zoom ? data.zoom : 12"></my-map>
                  <template
                      v-if="errors.hasError('lat') || errors.hasError('lon')  || errors.hasError('zoom')">
                    <div class="invalid-feedback mb-1 d-block">
                      {{ errors.first('lat') }}
                      {{ errors.first('lon') }}
                      {{ errors.first('zoom') }}
                    </div>
                  </template>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <div>
                <button type="button" class="btn btn-secondary ml-2"
                        data-dismiss="modal">
                  انصراف
                </button>
                <button type="submit" class="btn btn-success">
                  <template v-if="mode === 'create'">
                    ساخت
                  </template>
                  <template v-else>
                    ویرایش
                  </template>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <my-list
        ref="myList"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        search
        :append-params="appendParams"
        :filters="filters()"
    >
      <template slot="custom-actions" slot-scope="props">
        <a v-if="can('update','Passage')" class="btn btn-sm btn-primary" @click="onUpdate(props.rowData)">
          <span class="fa fa-pencil"></span>
        </a>
        <a v-if="can('delete','Passage')" class="btn btn-sm btn-danger"
           @click="onDelete(props.rowData.id)">
          <span class="fa fa-trash"></span>
        </a>
      </template>
      <span class="font-weight-bolder">آیا مطمئن هستید؟</span><br>
    </my-list>
  </div>
</template>

<script>
import mixin from "./mixin";
import myMap from "../../MyMap";
import ModalSelectSeller from "../sellers/ModalSelectSeller";

export default {
  props: ['states'],
  components: {myMap, ModalSelectSeller},
  data() {
    return {
      showMap: true,
      mode: 'create',
      currentPassage: null,
      sellerId: null,
      sellers: [],
      data: {
        id: null,
        name: null,
        lat: null,
        lon: null,
        zoom: null,
        user_ids: [],
        city_id: ''
      },
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: 'id',
          title: 'شناسه',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '100px',
          sortField: 'id',
        },
        {
          name: 'name',
          title: 'نام پاساژ',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'city.state.name',
          title: 'استان',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'city.name',
          title: 'شهر',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'sellers_count',
          title: 'تعداد فروشگاه ها',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-center nowrap',
          width: '1%',
        },
      ],
      appendParams: {city_id: '', q: '', state_id: ''},
    }
  },
  mixins: [mixin],
  name: "passages",
  methods: {
    filters() {
      return [
        {
          name: 'state_id',
          label: 'استان',
          options: () => {
            return this.allStates();
          },
          relations: [
            {
              name: 'city_id',
              label: 'شهر',
              options: () => {
                return this.allCities().filter((el) => {
                  if (el.state_id === this.appendParams['state_id']) return el;
                });
              }
            },
          ],
        },
      ]
    },
    onUserRemove(sellerId) {
      this.sellers = this.sellers.filter((seller) => {
        return seller.id !== sellerId;
      })
    },
    onChange(sellerId, itemSelected) {
      let obj = this.$root.searchArrObj('id', sellerId, this.sellers, true)
      if (typeof obj === "undefined") {
        this.sellers.push(itemSelected)
      }
    },
    allStates() {
      return this.states.map(({id, name}) => {
        return {value: id, text: name}
      });
    },
    allCities() {
      let cities = [];
      this.states.forEach((state) => {
        cities = cities.concat(state.cities.map(({id, name}) => {
          return {value: id, text: name, state_id: state.id}
        }));
      });
      return cities;
    },
    async onSubmit() {
      let url = 'passages';
      let method = 'post';
      if (this.mode === 'create') {
        if (!this.can('create', 'Passage')) {
          return;
        }
      } else {
        if (!this.can('update', 'Passage')) {
          return;
        }
        method = 'put';
        url = url + '/' + this.data.id;
      }
      this.data.user_ids = [];
      this.sellers.forEach((seller) => {
        this.data.user_ids.push(seller.user.id);
      })
      let mapDetails = this.$refs.myMap.getMapDetails();
      if (mapDetails.lat || mapDetails.lon) {
        this.data.lat = mapDetails.lat;
        this.data.lon = mapDetails.lon;
      }
      this.data.zoom = mapDetails.zoom;
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + url, method, this.data)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$refs.myList.$refs.vuetable.reload();
        $(`#passageModalForm`).modal('hide');
      } else {
        this.onError(result.response)
      }
    },
    async onDelete(id) {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/passages/' + id, 'delete');
      if (result.status === 200) {
        this.$root.$data.toastr.success('پاساژ انتخابی با موفقیت حذف شد!');
        this.$refs.myList.$refs.vuetable.reload();
      } else {
        this.onError(result.response)
      }
    },
    dData() {
      return {
        id: null,
        name: null,
        lat: null,
        lon: null,
        zoom: null,
        user_ids: [],
        city_id: ''
      }
    },
    onCreate() {
      this.showMap = false;
      this.mode = 'create';
      this.data = this.dData();
      this.sellers = [];
      this.handleOpen(`#passageModalForm`);
      setTimeout(() => {
        this.showMap = true;
      }, 500)
    },
    onUpdate(data) {
      this.showMap = false;
      this.mode = 'update';
      this.data.name = data.name;
      this.data.lat = data.lat;
      this.data.lon = data.lon;
      this.data.zoom = data.zoom;
      this.data.id = data.id;
      this.data.city_id = data.city_id;
      this.sellers = [];
      this.data.user_ids = [];
      data.sellers.forEach((seller) => {
        this.sellers.push(seller)
        this.data.user_ids.push(seller.user.id)
      })
      setTimeout(() => {
        this.showMap = true;
      }, 500)
      this.handleOpen(`#passageModalForm`);
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/passages';
    },
  },
  mounted() {
    console.log(this.states)
  }
}
</script>

<style scoped>

</style>
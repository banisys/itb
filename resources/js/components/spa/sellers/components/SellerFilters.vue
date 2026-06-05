<template>
  <div class="px-0 pb-2">

    <modal :cKey="cKey" @onCounter="(c) => {
      counter = c;
    }
      " :states="states" @onFilter="() => onFilter" :categories="categories" ref="modal">
    </modal>

    <div class="d-flex justify-content-between">
      <form class="search-form container-fluid" @submit.prevent="onSubmit()">

        <div class="row">
          <div class="col-12 px-0" style="position: relative;">
            <input type="text" class="form-control" placeholder="جستجوی نام فروشگاه" name="q" v-model="q"
                   @keyup="checkEmptyInput($event)" style="border-radius: 8px 8px 0 0;height: 48px"/>
            <button class="btn" type="submit" style="position: absolute;left: 2px;top: 7px;">
              <i class="it it-search" style="font-size: 18px;"></i>
            </button>
          </div>

          <div class="col-5 px-0">
            <my-select :value="form.state_id" class="input-box w-100" :vSelectData="reformatVSelectData(
              cKey === 'desktop' ? 'همه ی استان ها' : 'استان',
              states,
              false,
              {
                optionLabelName: 'name',
                optionValueName: 'id',
              }
            )" @change="(v) => { changeState(v) }" :key="'ttt'"/>

          </div>

          <div class="second-select col-5 px-0">
            <my-select :value="form.city_id" class="input-box w-100" :vSelectData="reformatVSelectData(
              cKey === 'desktop' ? 'همه ی شهر ها' : 'شهر',
              cities,
              false,
              {
                optionLabelName: 'name',
                optionValueName: 'id',
              }
            )" @change="(v) => { changeCity(v) }" :key="'ooo'"/>
          </div>

          <div class="col-2 px-0">
            <div @click="$refs.modal.show()"
                 class="seller-filters-btn position-relative d-flex justify-content-center align-items-center w-100"
                 v-wave>
              <span class="position-absolute counter-box num-fa"> {{ counter }}</span>
              <span class="it it-filter"></span>
              <span class="btn-text"> &nbsp; فیلتر </span>
            </div>
          </div>
        </div>
      </form>


    </div>
  </div>
</template>

<script>
import mySelect from "../../../common/mySelect.vue";
import Modal from "./SellerFiltersModal.vue";

export default {
  props: ["states", "categories", "cKey"],
  data() {
    return {
      counter: 0,
      form: {
        category_id: null,
        q: null,
        state_id: null,
        city_id: null,
        selected_category_id: null,
        authenticated: false,
        activated: false,
      },
      selectedState: null,
      selectedCity: null,
      q: null,
      cities: [],
      aliasState: null,
      flagCity: 1
    };
  },
  name: "Filters",
  components: {mySelect, Modal},
  methods: {
    onSubmit() {
      this.form.q = this.q
    },
    onFilter(v) {
      for (const [key, value] of Object.entries(v)) {
        this.form[key] = value
      }
    },
    reformatVSelectData(placeholder, data, type) {
      const vSelectData = {
        placeholder: "",
        clearable: true,
        multiple: type,
        searchable: true,
        showWithPlaceholder: false,
        components: {
          Deselect: {
            render: (createElement) =>
                createElement("span", {
                  attrs: {
                    class: "it it-close select-close-icon",
                  },
                }),
          },
        },
        options: {
          format: {
            optionLabelName: "name",
            optionValueName: "id",
          },
          data: [{name: "One", id: 1}],
        },
        pagination: false, // or pagination:false
      };
      vSelectData.placeholder = placeholder;
      vSelectData.options.data = data;
      if (data.length > 15) {
        vSelectData.searchable = true;
      }
      return vSelectData;
    },
    checkEmptyInput(e) {
      e.target.value.length === 0 && this.onSubmit()
    },
    changeState(v, from = null) {
      this.form.state_id = v

      if (v) {
        this.selectedState = this.states.filter((state) => state.id === v)
        this.aliasState = this.selectedState[0].alias

        this.$router.push(`/sellers/${this.selectedState[0].alias}`)

        this.cities = this.states.filter((state) => state.id === v)[0].cities
        this.form.city_id = null

        this.$root.$refs.breadcrumb.changeState(this.selectedState[0])
        this.$root.$refs.breadcrumb.changeCity('')

        this.$parent.stateOrCity = 'استان ' +this.selectedState[0]?.name

        $('#statesList').hide()

      } else {
        this.$router.push(`/sellers`)

        this.cities = []
        this.form.city_id = null

        this.$root.$refs.breadcrumb.changeState('')
        this.$root.$refs.breadcrumb.changeCity('')
        this.$parent.stateOrCity = ''
        this.$parent.statesList = true
      }

      from === 'breadcrumb' && location.reload()
    },
    changeCity(v) {
      this.form.city_id = v

      this.aliasState = this.aliasState ?? this.$route.params.state

      if (v) {
        const city = this.cities.filter((city) => city.id === v)
        this.$router.push(`/sellers/${this.aliasState}/${city[0].alias}`)

        this.$root.$refs.breadcrumb.changeCity(city[0].name)
        this.$parent.stateOrCity = 'شهر ' + city[0].name

      } else {

        this.$router.push(`/sellers/${this.aliasState}`)
        this.$root.$refs.breadcrumb.changeCity('')
        this.$parent.stateOrCity = ''
        this.$parent.stateOrCity = this.selectedState ? 'استان ' + this.selectedState[0].name : ''
      }
    }
  },
  watch: {
    form: {
      handler(v) {
        this.$emit("onFilter", v)
      },
      deep: true,
    },
  },
  mounted() {
    if (this.$route.name === 'sellers.state') {
      let stateSelected = this.states.filter((state) => state.alias === this.$route.params.state)

      if (stateSelected[0] == undefined) return

      this.form.state_id = stateSelected[0].id

      this.cities = this.states.filter(state => state.id === this.form.state_id)[0].cities
      this.$root.$refs.breadcrumb.changeState(stateSelected[0])
      this.$parent.stateOrCity = 'استان ' +stateSelected[0].name

      $('#statesList').hide()
    }

    if (this.$route.name === 'sellers.city') {
      let stateSelected = this.states.filter((state) => state.alias === this.$route.params.state)

      if (stateSelected[0] == undefined) return

      this.form.state_id = stateSelected[0].id

      this.cities = this.states.filter((state) => state.id === this.form.state_id)[0].cities

      let citySelected = this.cities.filter((city) => city.alias === this.$route.params.city)

      this.form.city_id = citySelected[0].id

      this.$root.$refs.breadcrumb.changeState(stateSelected[0])
      this.$root.$refs.breadcrumb.changeCity(citySelected[0].name)

      this.$parent.stateOrCity = 'شهر ' +citySelected[0].name

      $('#statesList').hide()
    }
  }
}
</script>

<style>
.vs__dropdown-toggle {
  border-top: unset;
  border-radius: 0;
  border-left: unset;
  border-radius: 0 0 8px 0;
}

.second-select .vs__dropdown-toggle {
  border-radius: 0;
}

.sellers #content ul li {
  padding: 3px 12px;
}
</style>

<style lang="scss" scoped>
.counter-box {
  right: 10px;
  top: 5px;
  width: 20px;
  height: 20px;
  background-color: #c8041c !important;
  border-radius: 5px;
  color: white;
  //color: #c8041c;
  display: flex;
  justify-content: center;
  align-items: center;
}

.seller-search-container {
  width: 100%;

  .seller-search-box {
    //height: 47px;
    border-radius: 5px;
    border: solid 1px #dfdfdf;

    input {
      height: 46px;
      border: unset;
      background-color: transparent;
    }

    .it-search {
      transform: rotateY(180deg);
      font-size: 15px;
      font-weight: bolder;
      color: #989898;
    }
  }
}

.seller-filters-btn {
  width: 100%;
  height: 46px;
  cursor: pointer;
  border: 1px solid #d9d9d9;
  height: 45px;
  border-top: unset;
  border-radius: 0 0 0 8px;
}

@media (max-width: 1299px) {
  .btn-text {
    display: none;
  }

  .seller-filters-btn {
    width: 55px;
  }

  .counter-box {
    right: 0;
    top: 0;
  }

  .select-box {
    display: none;
  }

  //.input-box {
  //  display: none;
  //}
  // .search-form {
  //   width: 55px;
  // }
}
</style>

<style lang="scss">
.seller-search-box .vs__dropdown-toggle {
  border-right: 1px solid #dfdfdf;
  border-left: 1px solid #dfdfdf;
}

.vs__dropdown-option {
  width: 100% !important;
}

.vs__dropdown-option--highlight {
  color: #c8041c;
}
</style>



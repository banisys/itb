<template>
  <div>
    <b-modal class="b-modal" ref="bModal" ok-disabled id="b-modal" size="xl">

      <template #modal-title>
        <h5 class="modal-title">افزودن منابع کرال</h5>
      </template>

      <template>

        <div class="row">
          <div class="col-6">
            <div class="form-group">
              <label>دسته بندی</label>
              <treeselect v-model="formData.category_ids" :normalizer="normalizer" :multiple="true"
                :options="allcategories" />
            </div>
          </div>

          <div class="col-6">
            <div class="form-group">
              <label>website</label>
              <input type="text" class="form-control ltr" v-model="formData.website">
            </div>
          </div>

        </div>
        <hr>
        <div class="row">

          <div class="col-4">
            <div class="form-group">
              <label>title.fa</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.title.fa">
            </div>
          </div>

          <div class="col-4">
            <div class="form-group">
              <label>title.en</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.title.en">
            </div>
          </div>

          <div class="col-4">
            <div class="form-group">
              <label>images.extra.extractor</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.images.extra.extractor">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>images.extra.selector</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.images.extra.selector">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>images.main.extractor</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.images.main.extractor">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>images.main.selector</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.images.main.selector">
            </div>
          </div>


          <div class="col-4 mt-3">
            <div class="form-group">
              <label>attributes.extra.box</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.attributes.extra.box">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>attributes.extra.group</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.attributes.extra.group">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>attributes.extra.name</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.attributes.extra.name">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>attributes.extra.value</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.attributes.extra.value">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>attributes.main.box</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.attributes.main.box">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>attributes.main.group</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.attributes.main.group">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>attributes.main.name</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.attributes.main.name">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>attributes.main.value</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.attributes.main.value">
            </div>
          </div>

          <div class="col-4 mt-3">
            <div class="form-group">
              <label>description</label>
              <input type="text" class="form-control ltr" v-model="formData.params.selectors.description">
            </div>
          </div>
        </div>

      </template>

      <template #modal-footer>
        <div class="w-100">
          <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">انصراف</button>
          <button @click="onSubmit" class="btn btn-success">ثبت</button>
        </div>
      </template>
    </b-modal>

    <b-modal class="b-modal" ref="testModal" ok-disabled id="b-modal" size="xl">

      <template #modal-title>
        <h5 class="modal-title">تست منبع</h5>
      </template>

      <template>

        <div class="row">
          <div class="col-12">
            <div class="form-group">
              <label>لینک صفحه محصول</label>
              <input type="text" class="form-control ltr" v-model="testProductLink">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12 text-right ltr">
            <json-viewer :value="testResult" :expand-depth=100 :expanded="false" copyable boxed sort></json-viewer>
          </div>
        </div>

      </template>

      <template #modal-footer>
        <div class="w-100">
          <button @click="onSubmitTest" class="btn btn-success">ارسال درخواست</button>
        </div>
      </template>
    </b-modal>

    <my-list :fields="fields" api-url="/admin/crawl-resources" table-class="table-responsive table-hover table-sm"
      detail-row-component="bot-detail-row" :user="user" model="Prompt" ref="myList">

      <template slot="top">
        <div class="row">
          <div class="col-12">
            <button class="btn btn-primary mr-3" @click="toggleModal('create')">افزودن</button>
          </div>
        </div>
      </template>


      <template slot="category" slot-scope="props">
        {{ props.rowData.categories[0]?.name }}
      </template>


      <template slot="custom-actions" class="custom-actions" slot-scope="props">

        <a class="btn btn-sm btn-info" title="تست" @click="toggleTestModal(props.rowData)">تست</a>


        <a class="btn btn-sm btn-success" title="ویرایش" @click="toggleModal('edit', props.rowData)">
          <i class="fa fa-pencil"></i>
        </a>
        <a class="btn btn-sm btn-danger" title="حذف" @click="onDelete(props.rowData.id)">
          <i class="fa fa-trash"></i>
        </a>
      </template>

    </my-list>
  </div>
</template>

<script>
import myList from "../../../../components/common/myList"
import { BModal } from 'bootstrap-vue'
import mySelect from "../../../mySelect"
import Treeselect from '@riophae/vue-treeselect'
import '@riophae/vue-treeselect/dist/vue-treeselect.css'
import JsonViewer from "vue-json-viewer";

const defaultParams = {
  "is_csr": false,
  "headless": true,
  "user_agent": "Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)",
  "timeout": 200,
  "window_width": 1920,
  "window_height": 1080,
  "waited_xpath": "",
  "script": "",
  "selectors": {
    "title": {
      "en": "",
      "fa": ""
    },
    "images": {
      "extra": {
        "extractor": "",
        "selector": ""
      },
      "main": {
        "extractor": "",
        "selector": ""
      }
    },
    "attributes": {
      "extra": {
        "box": "",
        "group": "",
        "name": "",
        "value": ""
      },
      "main": {
        "box": "",
        "group": "",
        "name": "",
        "value": ""
      }
    },
    "description": ""
  }
}

export default {
  name: 'crawl-resource-list',
  components: {
    myList,
    BModal,
    mySelect,
    Treeselect,
    JsonViewer
  },
  data: () => ({
    formMode: 'create',
    formData: {
      id: null,
      category_ids: [],
      website: '',
      params: {
        "is_csr": false,
        "headless": true,
        "user_agent": "Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)",
        "timeout": 200,
        "window_width": 1920,
        "window_height": 1080,
        "waited_xpath": "",
        "script": "",
        "selectors": {
          "title": {
            "en": "",
            "fa": ""
          },
          "images": {
            "extra": {
              "extractor": "",
              "selector": ""
            },
            "main": {
              "extractor": "",
              "selector": ""
            }
          },
          "attributes": {
            "extra": {
              "box": "",
              "group": "",
              "name": "",
              "value": ""
            },
            "main": {
              "box": "",
              "group": "",
              "name": "",
              "value": ""
            }
          },
          "description": ""
        }
      },
    },
    fields: [
      {
        name: '__checkbox',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__sequence',
        title: 'ردیف',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: 'website',
        title: 'وبسایت',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__slot:category',
        title: 'دسته بندی',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__slot:custom-actions',
        title: 'عملیات',
        titleClass: 'text-center',
        dataClass: 'text-center nowrap',
      },
      {
        name: 'id',
        title: 'شناسه',
        sortField: 'id',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
    ],
    multiSelectVal: [],
    testSelectedID: null,
    testProductLink: '',
    testResult: {},
    normalizer(node) {
      return {
        label: node.name,
      }
    },
  }),
  props: ['user', 'allcategories'],
  methods: {
    toggleModal(formMode, rowData = {}) {
      this.formMode = formMode
      if (formMode === 'create') {

        this.multiSelectVal = []
        this.formData.id = null
        this.formData.website = ''
        this.formData.params = defaultParams


      } else {

        this.multiSelectVal = rowData.categories
        this.formData.id = rowData.id
        this.formData.website = rowData.website
        console.log(JSON.parse(rowData.params));

        this.formData.params = JSON.parse(rowData.params)

      }

      this.$refs.bModal.show()
    },
    onSubmit() {
      axios.post('admin/crawl-resources', this.formData).then(() => {
        this.$refs.myList.refresh()
        this.$refs.bModal.hide()
      })
    },
    onDelete(id) {
      let self = this
      this.$swal({
        title: 'حذف شود؟ آیا مطمئن هستید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'انصراف',
      }).then(result => {
        if (result.value) {
          self.loadingAjax = true
          axios.delete(`admin/crawl-resources/${id}`).then(() => {
            self.$refs.myList.refresh()
            self.loadingAjax = false
            self.$root.toastr.success('با موفقیت حذف شد.')
          })
        }
      })
    },
    toggleTestModal(rowData) {

      this.testSelectedID = rowData.id

      this.$refs.testModal.show()
    },
    onSubmitTest() {

      let _this = this

      axios.get('admin/crawl-resources/test', {
        params: {
          resource_id: this.testSelectedID,
          productLink: this.testProductLink
        }
      }).then(res => {

        _this.testResult = res.data

      })
    },
  },
  watch: {
    multiSelectVal: {
      handler(v) {
        let arr = []
        if (v && v.length) {
          v.forEach((i) => {
            if (typeof i.id !== "undefined") {
              arr.push(i.id)
            }
          })
        }
        this.formData.category_ids = arr
      },
      deep: true
    },
  },
  computed: {
  },
  mounted() {

  }
}
</script>

<style>
.btn-search {
  border-radius: 6px 0 0 6px;
  height: 45px;
}

.input-search {
  min-height: 45px;
  border-radius: 0 5px 5px 0;
}

#b-modal___BV_modal_backdrop_ {
  opacity: .6;
}
</style>

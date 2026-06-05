<template>
  <div>
    <b-modal class="b-modal" ref="bModal" ok-disabled id="b-modal" size="xl">
      <template #modal-title>
        <h5 class="modal-title">افزودن پرامپت</h5>
      </template>
      <template>
        <div class="row">
          <div class="col-6">
            <div class="form-group">
              <label>دسته بندی</label>
              <treeselect v-model="formData.category_ids" :normalizer="normalizer" :multiple="true"
                          :options="allcategories"/>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label>سکشن</label>
              <select class="form-control" v-model="formData.section">
                <option value="" disabled="disabled" hidden="hidden">انتخاب کنید...</option>
                <option value="general">general</option>
                <option value="title.en">title.en</option>
                <option value="title.fa">title.fa</option>
                <option value="page_title">page_title</option>
                <option value="images.extra">images.extra</option>
                <option value="images.main">images.main</option>
                <option value="attributes">attributes</option>
                <option value="attributes.extra.group">attributes.extra.group</option>
                <option value="attributes.extra.name">attributes.extra.name</option>
                <option value="attributes.extra.value">attributes.extra.value</option>
                <option value="attributes.main.group">attributes.main.group</option>
                <option value="attributes.main.name">attributes.main.name</option>
                <option value="attributes.main.value">attributes.main.value</option>
                <option value="description">description</option>
                <option value="meta.description">meta.description</option>
                <option value="meta.keywords">meta.keywords</option>
                <option value="pros_and_cons.pros">pros_and_cons.pros</option>
                <option value="pros_and_cons.cons">pros_and_cons.cons</option>
              </select>
            </div>
          </div>
          <div class="col-12">
            <div class="form-group" style="min-height: 500px !important;">

              <my-tiny-mce-editor v-if="showEditor" v-model="formData.text" id="description"/>

<!--              <Editor v-if="showEditor" ref="editor" api-key="yydlaqbx21xidxqrmeat1o660i1urd4r7d6o1k39akv7zs0s"-->
<!--                      v-model="formData.text" :init="init"/>-->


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

    <b-modal class="b-modal" ref="bModalTest" ok-disabled id="b-modal" size="xl">
      <template #modal-title>
        <h5 class="modal-title">تست پرامپت</h5>
      </template>
      <template>
        <div class="row">
          <div class="col-6">
            <div class="form-group">
              <label>دسته بندی</label>
              <my-select @change="formDataTest.category_id = parseInt($event.target.value)"
                         :options="this.allcategories.slice(1)" :selected="formDataTest.category_id"
                         selectableParent="true"/>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label>سکشن</label>
              <select class="form-control" v-model="formDataTest.section">
                <option value="" disabled="disabled" hidden="hidden">انتخاب کنید...</option>
                <option value="all">all section</option>
                <option value="general">general</option>
                <option value="title.en">title.en</option>
                <option value="title.fa">title.fa</option>
                <option value="page_title">page_title</option>
                <option value="images.extra">images.extra</option>
                <option value="images.main">images.main</option>
                <option value="attributes">attributes</option>
                <option value="attributes.extra.group">attributes.extra.group</option>
                <option value="attributes.extra.name">attributes.extra.name</option>
                <option value="attributes.extra.value">attributes.extra.value</option>
                <option value="attributes.main.group">attributes.main.group</option>
                <option value="attributes.main.name">attributes.main.name</option>
                <option value="attributes.main.value">attributes.main.value</option>
                <option value="description">description</option>
                <option value="meta.description">meta.description</option>
                <option value="meta.keywords">meta.keywords</option>
              </select>
            </div>
          </div>
          <div class="col-12">
            <div v-html="formDataTest.text" class="pt-3 pr-4 pb-3 pr-4"
                 style="min-height: 300px;max-height: 500px;overflow-y: auto;background-color: rgb(250,250,250)"></div>
          </div>
        </div>
      </template>
      <template #modal-footer>
        <div class="w-100">
          <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">انصراف</button>
          <button @click="onSubmitTest" class="btn btn-success">ایجاد متن پرامپت</button>
        </div>
      </template>
    </b-modal>
    <my-list :append-params="appendParams" :show-sorting="false"
             :per-pages="[{text:'نمایش تا 10 نتیجه',value:10},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
             :fields="fields" api-url="/admin/prompts" table-class="table-responsive table-hover table-sm"
             detail-row-component="bot-detail-row" :user="user" model="Prompt" ref="myList">

      <template slot="top">
        <div class="row">
          <div class="col-12">
            <button class="btn btn-primary mr-3" @click="toggleModal('create')">ساخت</button>
            <button class="btn btn-info mr-3" @click="toggleModalTest">تست</button>
          </div>
        </div>
      </template>
      <template slot="text" slot-scope="props">
        <div
            style="width: 250px; height: 20px;background-color: rgb(250,250,250); overflow: hidden;text-overflow: ellipsis;text-wrap: nowrap"
            class="m-auto">{{ props.rowData.text }}
        </div>
      </template>
      <template slot="category" slot-scope="props">
        {{ props.rowData.all_categories === 1 ? 'همه دسته بندی ها' : props.rowData.categories[0]?.name }}
      </template>
      <template slot="section" slot-scope="props">
        {{ props.rowData.section === null ? 'عمومی' : props.rowData.section }}
      </template>
      <template slot="custom-actions" class="custom-actions" slot-scope="props">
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
import {BModal} from 'bootstrap-vue'
import mySelect from "../../../mySelect"
import Treeselect from '@riophae/vue-treeselect'
import '@riophae/vue-treeselect/dist/vue-treeselect.css'
// import Editor from "@tinymce/tinymce-vue";
import MyTinyMceEditor from "@/js/components/tinymce/myTinyMceEditor.vue";
export default {
  components: {
    //Editor,
    myList,
    BModal,
    mySelect,
    Treeselect,
    MyTinyMceEditor
  },
  data() {
    let useDarkMode = false;
    return {
      formMode: 'create',
      showEditor: false,
      appendParams: {
        per_page: 10
      },
      // init: {
      //   selector: 'textarea#open-source-plugins',
      //   plugins: 'preview code fullscreen searchreplace autolink autosave save directionality visualblocks visualchars link lists table charmap anchor codesample wordcount help quickbars emoticons',
      //   menubar: false,
      //   toolbar: "undo redo | blocks fontsize | bold italic underline | alignleft aligncenter alignright | ltr rtl | bullist numlist outdent indent | link codesample charmap | fullscreen preview code",
      //   autosave_ask_before_unload: true,
      //   autosave_interval: '30s',
      //   autosave_prefix: 'prompt-{path}{query}-{id}-',
      //   autosave_restore_when_empty: true,
      //   autosave_retention: '5m',
      //   height: 500,
      //   content_style: 'body { font-family:Tahoma,Helvetica,Arial,sans-serif; font-size:16px; line-height:1.6; direction:rtl; }',
      //   quickbars_selection_toolbar: 'bold italic underline | h2 h3 blockquote | codesample charmap',
      //   toolbar_mode: 'sliding',
      //   contextmenu: 'link table',
      //   skin: useDarkMode ? 'oxide-dark' : 'oxide',
      //   content_css: useDarkMode ? 'dark' : 'default',
      //   noneditable_class: 'mceNonEditable',
      //   directionality: 'rtl',
      // },
      formData: {
        id: null,
        category_ids: [],
        section: '',
        text: '',
      },
      formDataTest: {
        category_id: '',
        section: '',
        text: ''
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
          name: '__slot:text',
          title: 'متن',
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
          name: '__slot:section',
          title: 'سکشن',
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
      normalizer(node) {
        return {
          label: node.name,
        }
      },
      multiSelectVal: []
    }
  },
  props: ['user', 'allcategories'],

  methods: {
    toggleModal(formMode, rowData = {}) {
      this.showEditor = false;
      this.formMode = formMode
      if (formMode === 'create') {
        this.multiSelectVal = []
        this.formData.id = null
        this.formData.category_id = ''
        this.formData.section = ''
        this.formData.text = ''
      } else {
        this.multiSelectVal = rowData.categories
        if (rowData.all_categories === 1) {
          const exists = this.multiSelectVal.find(item => item.id === 'all')
          if (!exists) {
            this.multiSelectVal.push({'id': 'all', 'name': 'همه دسته بندی ها'})
          }
        }
        this.formData.id = rowData.id
        this.formData.section = rowData.section === null ? 'general' : rowData.section
        this.formData.text = rowData.text || ''
      }
      this.$refs.bModal.show()
      this.$nextTick(() => {
        this.showEditor = true
      })
    },
    onSubmit() {
      axios.post('admin/prompts', this.formData).then(() => {
        this.$refs.myList.refresh()
        this.$refs.bModal.hide()
      })
    },
    onSubmitTest() {
      axios.post('admin/prompts/test', this.formDataTest).then(res => {
        this.formDataTest.text = res.data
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
          axios.delete(`admin/prompts/${id}`).then(() => {
            self.$refs.myList.refresh()
            self.loadingAjax = false
            self.$root.toastr.success('با موفقیت حذف شد.')
          })
        }
      })
    },
    toggleModalTest() {
      this.$refs.bModalTest.show()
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
  computed: {},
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
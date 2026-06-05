<template>
  <div class="p-3">
    <my-list ref="myList" api-url="/admin/footer/items" :fields="fields">
      <template slot="count_based_on" slot-scope="props">
        {{ translateCountBasedOn(props.rowData.count_based_on) }}
      </template>
      
      <template slot="position" slot-scope="props">
        {{ props.rowData.position <= 5 ? 'راست' : 'چپ' }}
      </template>

      <template slot="custom-actions" slot-scope="props">
        <button @click="onEditBtn(props.rowData)" class="btn btn-sm btn-success" title="ویرایش">
          <i class="fa fa-pencil"></i>
        </button>
      </template>
    </my-list>

    <div class="modal fade" :id="`footerItemModal`" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content overflow-auto">
          <form @submit.prevent="onSubmit()">
            <div class="modal-header">
              <h5 class="modal-title">ویرایش</h5>
            </div>
            <div class="modal-body mx-auto w-100">
              <div class="form-group">
                <input v-model="data.title" class="form-control" type="text">
                <input v-model="data.link" class="form-control text-right my-3 ltr" type="text">
                <select title="تعداد" class="form-control" v-model="data.count_based_on">
                  <option value="null">هیچکدام</option>
                  <option class="text-truncate text-dark" value="valid guarantees">گارانتی های معتبر</option>
                  <option class="text-truncate text-dark" value="member sellers">فروشگاه های عضو</option>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
              <button type="submit" class="btn btn-success">ویرایش</button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
export default {
  name: 'footer-items',
  data() {
    return {
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          width: '5%',
        },
        {
          name: 'title',
          title: 'عنوان',
          width: '10%',
        },
        {
          name: 'link',
          title: 'لینک',
          titleClass: 'text-right',
          dataClass: 'text-right',
          width: '20%',
        },
        {
          name: '__slot:count_based_on',
          title: 'تعداد',
          width: '10%',
        },
        {
          name: '__slot:position',
          title: 'جایگاه در فوتر',
          width: '5%',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-center nowrap',
          width: '5%',
        },
      ],
      data: {
        title: null,
        link: null,
        count_based_on: null
      },
    }
  },
  methods: {
    translateCountBasedOn(en) {
      let fa = ''

      switch (en) {
        case 'valid guarantees':
          fa = 'گارانتی های معتبر'
          break
        case 'member sellers':
          fa = 'فروشگاه های عضو'
          break
      }
      return fa
    },
    handleOpen(id) {
      $(id).modal('show');
    },
    onEditBtn(item) {
      this.data = item
      this.handleOpen(`#footerItemModal`)
    },
    onSubmit() {
      axios.put(`/admin/footer/items/${this.data.id}`, this.data)
        .then(() => {
          $(`#footerItemModal`).modal('hide');
        })
    },
  }
}
</script>

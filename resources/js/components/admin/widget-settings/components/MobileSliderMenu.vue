<template>
  <div class="container">
    <div class="alert alert-info">
       برای نمایش دادن دسته بندی های انتخاب شده حداقل انتخاب پنج مورد دسته بندی الزامی است.
    </div>
    <div class="row">
      <div class="col-sm-3">
        <my-select
            class="category-my-select"
            @change="(v) => {form.id = v.target.value}"
            :options="allcategories"
            :selected="form.id"
            placeholder="انتخاب دسته بندی"
        />
        <div class="invalid-feedback d-block">
          <div v-if="errors.hasErrors('id')">
            {{ errors.first('id') }}
          </div>
        </div>
      </div>
      <div class="col-sm-3">
        <my-select-2
            class="input-box w-100"
            :vSelectData="reformatVSelectData('انتخاب آیکون',values,false,false,false)"
            @change="(v) => {form.icon = v}"
        />
        <div class="invalid-feedback d-block">
          <div v-if="errors.hasErrors('icon')">
            {{ errors.first('icon') }}
          </div>
        </div>
      </div>
      <div class="col-sm-3">
        <input
            style="min-height: 45px"
            class="form-control text-center" type="number" v-model="form.ordering" placeholder="اولویت">
        <div class="invalid-feedback d-block">
          <div v-if="errors.hasErrors('ordering')">
            {{ errors.first('ordering') }}
          </div>
        </div>
      </div>
      <div class="col-sm-3">
        <button class="btn btn-success" @click="onSubmit">افزودن</button>
      </div>
    </div>
    <div class="row" v-if="list.length">
      <div class="container mt-5">
        <table class="table table-bordered">
          <thead>
          <tr>
            <th class="text-center">دسته بندی</th>
            <th class="text-center">آیکون</th>
            <th class="text-center">ترتیب بندی</th>
            <th class="text-center">عملیات</th>
          </tr>
          </thead>
          <tbody>
          <template v-for="item in list">
            <tr>
              <td class="text-center">{{ item.name }}</td>
              <td class="text-center"><span :class="`it it-${item.icon}`"></span></td>
              <td class="text-center">{{ item.ordering }}</td>
              <td class="text-center">
                <button @click="onDestroy(item.id)" class="btn btn-danger">حذف</button>
              </td>
            </tr>
          </template>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import myList from '../../../myList'
import mySelect from "../../../mySelect";
import mySelect2 from "@/js/components/common/mySelect";
import AxiosMixin from "@/js/components/common/axiosMixin";

export default {
  mixins: [AxiosMixin],
  props: ['allcategories'],
  components: {
    myList,
    mySelect,
    mySelect2
  },
  data: () => ({
    list: [],
    form: {
      id: '',
      ordering: null,
      icon: null
    },
    values: [
      {name: `<span class="it it-guaranty-2"></span>`, code: 'guaranty-2'},
      {name: `<span class="it it-calendar"></span>`, code: 'calendar'},
      {name: `<span class="it it-cart-2"></span>`, code: 'cart-2'},
      {name: `<span class="it it-sim-card"></span>`, code: 'sim-card'},
      {name: `<span class="it it-description-2"></span>`, code: 'description-2'},
      {name: `<span class="it it-hashtag-square-o"></span>`, code: 'hashtag-square-o'},
      {name: `<span class="it it-history"></span>`, code: 'history'},
      {name: `<span class="it it-horn"></span>`, code: 'horn'},
      {name: `<span class="it it-link"></span>`, code: 'link'},
      {name: `<span class="it it-phone-3"></span>`, code: 'phone-3'},
      {name: `<span class="it it-price"></span>`, code: 'price'},
      {name: `<span class="it it-product-2"></span>`, code: 'product-2'},
      {name: `<span class="it it-question-circle-o"></span>`, code: 'question-circle-o'},
      {name: `<span class="it it-shield-star"></span>`, code: 'shield-star'},
      {name: `<span class="it it-star-circle"></span>`, code: 'star-circle'},
      {name: `<span class="it it-title"></span>`, code: 'title'},
      {name: `<span class="it it-urgent"></span>`, code: 'urgent'},
      {name: `<span class="it it-about-us"></span>`, code: 'about-us'},
      {name: `<span class="it it-advertising"></span>`, code: 'advertising'},
      {name: `<span class="it it-advertising-unit"></span>`, code: 'advertising-unit'},
      {name: `<span class="it it-alert"></span>`, code: 'alert'},
      {name: `<span class="it it-arrow-down"></span>`, code: 'arrow-down'},
      {name: `<span class="it it-arrow-down-fill"></span>`, code: 'arrow-down-fill'},
      {name: `<span class="it it-arrow-left"></span>`, code: 'arrow-left'},
      {name: `<span class="it it-aumento-de-ventas"></span>`, code: 'aumento-de-ventas'},
      {name: `<span class="it it-bag"></span>`, code: 'bag'},
      {name: `<span class="it it-camera"></span>`, code: 'camera'},
      {name: `<span class="it it-cancel"></span>`, code: 'cancel'},
      {name: `<span class="it it-card"></span>`, code: 'card'},
      {name: `<span class="it it-cart"></span>`, code: 'cart'},
      {name: `<span class="it it-category"></span>`, code: 'category'},
      {name: `<span class="it it-cctv"></span>`, code: 'cctv'},
      {name: `<span class="it it-compare-prices"></span>`, code: 'compare-prices'},
      {name: `<span class="it it-computer"></span>`, code: 'computer'},
      {name: `<span class="it it-conciencia"></span>`, code: 'conciencia'},
      {name: `<span class="it it-contact-us"></span>`, code: 'contact-us'},
      {name: `<span class="it it-criticism-unit"></span>`, code: 'criticism-unit'},
      {name: `<span class="it it-customer-network"></span>`, code: 'customer-network'},
      {name: `<span class="it it-description"></span>`, code: 'description'},
      {name: `<span class="it it-direct-selling"></span>`, code: 'direct-selling'},
      {name: `<span class="it it-discount"></span>`, code: 'discount'},
      {name: `<span class="it it-uniE929"></span>`, code: 'uniE929'},
      {name: `<span class="it it-uniE92A"></span>`, code: 'uniE92A'},
      {name: `<span class="it it-down"></span>`, code: 'down'},
      {name: `<span class="it it-electronic"></span>`, code: 'electronic'},
      {name: `<span class="it it-email"></span>`, code: 'email'},
      {name: `<span class="it it-Question-icon-75"></span>`, code: 'Question-icon-75'},
      {name: `<span class="it it-facebook"></span>`, code: 'facebook'},
      {name: `<span class="it it-fax"></span>`, code: 'fax'},
      {name: `<span class="it it-gadget"></span>`, code: 'gadget'},
      {name: `<span class="it it-game-console"></span>`, code: 'game-console'},
      {name: `<span class="it it-guaranty"></span>`, code: 'guaranty'},
      {name: `<span class="it it-home"></span>`, code: 'home'},
      {name: `<span class="it it-instagram"></span>`, code: 'instagram'},
      {name: `<span class="it it-laptop"></span>`, code: 'laptop'},
      {name: `<span class="it it-linkedin"></span>`, code: 'linkedin'},
      {name: `<span class="it it-list"></span>`, code: 'list'},
      {name: `<span class="it it-location"></span>`, code: 'location'},
      {name: `<span class="it it-mobile"></span>`, code: 'mobile'},
      {name: `<span class="it it-multimedia"></span>`, code: 'multimedia'},
      {name: `<span class="it it-network"></span>`, code: 'network'},
      {name: `<span class="it it-service"></span>`, code: 'service'},
      {name: `<span class="it it-new-product-unit"></span>`, code: 'new-product-unit'},
      {name: `<span class="it it-news"></span>`, code: 'news'},
      {name: `<span class="it it-notification"></span>`, code: 'notification'},
      {name: `<span class="it it-office-mashin"></span>`, code: 'office-mashin'},
      {name: `<span class="it it-online-market"></span>`, code: 'online-market'},
      {name: `<span class="it it-phone"></span>`, code: 'phone'},
      {name: `<span class="it it-phone-2"></span>`, code: 'phone-2'},
      {name: `<span class="it it-printer"></span>`, code: 'printer'},
      {name: `<span class="it it-print2"></span>`, code: 'print2'},
      {name: `<span class="it it-product"></span>`, code: 'product'},
      {name: `<span class="it it-rate"></span>`, code: 'rate'},
      {name: `<span class="it it-reply-o"></span>`, code: 'reply-o'},
      {name: `<span class="it it-rules"></span>`, code: 'rules'},
      {name: `<span class="it it-sales-cash"></span>`, code: 'sales-cash'},
      {name: `<span class="it it-sales-end-user"></span>`, code: 'sales-end-user'},
      {name: `<span class="it it-sales-government"></span>`, code: 'sales-government'},
      {name: `<span class="it it-sales-location"></span>`, code: 'sales-location'},
      {name: `<span class="it it-search"></span>`, code: 'search'},
      {name: `<span class="it it-server"></span>`, code: 'server'},
      {name: `<span class="it it-share"></span>`, code: 'share'},
      {name: `<span class="it it-software"></span>`, code: 'software'},
      {name: `<span class="it it-specificities"></span>`, code: 'specificities'},
      {name: `<span class="it it-store"></span>`, code: 'store'},
      {name: `<span class="it it-support-unit"></span>`, code: 'support-unit'},
      {name: `<span class="it it-tablet"></span>`, code: 'tablet'},
      {name: `<span class="it it-telegram"></span>`, code: 'telegram'},
      {name: `<span class="it it-time"></span>`, code: 'time'},
      {name: `<span class="it it-twitter"></span>`, code: 'twitter'},
      {name: `<span class="it it-up"></span>`, code: 'up'},
      {name: `<span class="it it-user"></span>`, code: 'user'},
      {name: `<span class="it it-user-feedback"></span>`, code: 'user-feedback'},
      {name: `<span class="it it-user-login"></span>`, code: 'user-login'},
      {name: `<span class="it it-account"></span>`, code: 'account'},
      {name: `<span class="it it-view"></span>`, code: 'view'},
      {name: `<span class="it it-uniE960"></span>`, code: 'uniE960'},
      {name: `<span class="it it-uniE961"></span>`, code: 'uniE961'},
      {name: `<span class="it it-uniE962"></span>`, code: 'uniE962'},
      {name: `<span class="it it-warranty"></span>`, code: 'warranty'},
      {name: `<span class="it it-website"></span>`, code: 'website'},
      {name: `<span class="it it-arrow-up"></span>`, code: 'arrow-up'},
      {name: `<span class="it it-category-list"></span>`, code: 'category-list'},
      {name: `<span class="it it-aparat"></span>`, code: 'aparat'},
      {name: `<span class="it it-back"></span>`, code: 'back'},
      {name: `<span class="it it-arrow-right"></span>`, code: 'arrow-right'},
      {name: `<span class="it it-not-view"></span>`, code: 'not-view'},
      {name: `<span class="it it-add_box"></span>`, code: 'add_box'},
      {name: `<span class="it it-add_circle_outline"></span>`, code: 'add_circle_outline'},
      {name: `<span class="it it-add_circle"></span>`, code: 'add_circle'},
      {name: `<span class="it it-add"></span>`, code: 'add'},
      {name: `<span class="it it-cancel1"></span>`, code: 'cancel1'},
      {name: `<span class="it it-check_circle_outline"></span>`, code: 'check_circle_outline'},
      {name: `<span class="it it-check_circle"></span>`, code: 'check_circle'},
      {name: `<span class="it it-clock"></span>`, code: 'clock'},
      {name: `<span class="it it-close"></span>`, code: 'close'},
      {name: `<span class="it it-done1"></span>`, code: 'done1'},
      {name: `<span class="it it-fingerprint"></span>`, code: 'fingerprint'},
      {name: `<span class="it it-publish"></span>`, code: 'publish'},
      {name: `<span class="it it-remove_circle_outline"></span>`, code: 'remove_circle_outline'},
      {name: `<span class="it it-remove_circle"></span>`, code: 'remove_circle'},
      {name: `<span class="it it-remove"></span>`, code: 'remove'},
      {name: `<span class="it it-rotate_left"></span>`, code: 'rotate_left'},
      {name: `<span class="it it-rotate_right"></span>`, code: 'rotate_right'},
      {name: `<span class="it it-bitcoin"></span>`, code: 'bitcoin'},
      {name: `<span class="it it-enamad"></span>`, code: 'enamad'},
      {name: `<span class="it it-screen-share"></span>`, code: 'screen-share'},
      {name: `<span class="it it-review"></span>`, code: 'review'},
      {name: `<span class="it it-trash-bin"></span>`, code: 'trash-bin'},
      {name: `<span class="it it-sort"></span>`, code: 'sort'},
      {name: `<span class="it it-pencil"></span>`, code: 'pencil'},
      {name: `<span class="it it-filter"></span>`, code: 'filter'},
      {name: `<span class="it it-extend"></span>`, code: 'extend'},
      {name: `<span class="it it-new-ad"></span>`, code: 'new-ad'},
      {name: `<span class="it it-my-ads"></span>`, code: 'my-ads'},
      {name: `<span class="it it-time-2"></span>`, code: 'time-2'},
      {name: `<span class="it it-store-2"></span>`, code: 'store-2'},
      {name: `<span class="it it-check"></span>`, code: 'check'},
      {name: `<span class="it it-liftup"></span>`, code: 'liftup'},
      {name: `<span class="it it-speed"></span>`, code: 'speed'},
      {name: `<span class="it it-uniE98C"></span>`, code: 'uniE98C'},
      {name: `<span class="it it-uniE98D"></span>`, code: 'uniE98D'},
      {name: `<span class="it it-zoom-in"></span>`, code: 'zoom-in'},
      {name: `<span class="it it-thumb-up"></span>`, code: 'thumb-up'},
      {name: `<span class="it it-thumb-up-o"></span>`, code: 'thumb-up-o'},
      {name: `<span class="it it-black-white"></span>`, code: 'black-white'},
      {name: `<span class="it it-bell-o"></span>`, code: 'bell-o'},
      {name: `<span class="it it-compare"></span>`, code: 'compare'},
      {name: `<span class="it it-heart"></span>`, code: 'heart'},
      {name: `<span class="it it-heart-o"></span>`, code: 'heart-o'},
      {name: `<span class="it it-warning"></span>`, code: 'warning'},
      {name: `<span class="it it-wifi"></span>`, code: 'wifi'},
      {name: `<span class="it it-battery"></span>`, code: 'battery'},
      {name: `<span class="it it-diaphragm"></span>`, code: 'diaphragm'},
      {name: `<span class="it it-display"></span>`, code: 'display'},
      {name: `<span class="it it-mobile-ram"></span>`, code: 'mobile-ram'},
      {name: `<span class="it it-storage"></span>`, code: 'storage'},
      {name: `<span class="it it-avatar"></span>`, code: 'avatar'},
      {name: `<span class="it it-reply"></span>`, code: 'reply'},
      {name: `<span class="it it-cpu"></span>`, code: 'cpu'},
      {name: `<span class="it it-tablet-screen-size"></span>`, code: 'tablet-screen-size'},
      {name: `<span class="it it-dialer-sip"></span>`, code: 'dialer-sip'},
      {name: `<span class="it it-disc"></span>`, code: 'disc'},
      {name: `<span class="it it-flash-on"></span>`, code: 'flash-on'},
      {name: `<span class="it it-frequancy"></span>`, code: 'frequancy'},
      {name: `<span class="it it-two-side-paper"></span>`, code: 'two-side-paper'},
      {name: `<span class="it it-volume-up"></span>`, code: 'volume-up'},
      {name: `<span class="it it-laptop-screen-size"></span>`, code: 'laptop-screen-size'},
      {name: `<span class="it it-like-o"></span>`, code: 'like-o'},
      {name: `<span class="it it-verified"></span>`, code: 'verified'},
      {name: `<span class="it it-circle-up"></span>`, code: 'circle-up'},
      {name: `<span class="it it-circle-down"></span>`, code: 'circle-down'},
      {name: `<span class="it it-mobile-screen-size"></span>`, code: 'mobile-screen-size'},
      {name: `<span class="it it-computer-ram"></span>`, code: 'computer-ram'},
      {name: `<span class="it it-hdd"></span>`, code: 'hdd'},
      {name: `<span class="it it-ssd"></span>`, code: 'ssd'},
      {name: `<span class="it it-lan"></span>`, code: 'lan'},
      {name: `<span class="it it-storage1"></span>`, code: 'storage1'},
      {name: `<span class="it it-download"></span>`, code: 'download'},
      {name: `<span class="it it-hdmi"></span>`, code: 'hdmi'},
      {name: `<span class="it it-robot"></span>`, code: 'robot'},
      {name: `<span class="it it-move"></span>`, code: 'move'},
      {name: `<span class="it it-merge"></span>`, code: 'merge'},
      {name: `<span class="it it-microphone"></span>`, code: 'microphone'},
      {name: `<span class="it it-night-vision"></span>`, code: 'night-vision'},
      {name: `<span class="it it-noise-canceling"></span>`, code: 'noise-canceling'},
      {name: `<span class="it it-touch"></span>`, code: 'touch'},
      {name: `<span class="it it-convert"></span>`, code: 'convert'},
      {name: `<span class="it it-desktop-windows"></span>`, code: 'desktop-windows'},
      {name: `<span class="it it-usb-c"></span>`, code: 'usb-c'},
      {name: `<span class="it it-usb"></span>`, code: 'usb'},
      {name: `<span class="it it-sort-icon"></span>`, code: 'sort-icon'},
      {name: `<span class="it it-list2-icon"></span>`, code: 'list2-icon'},
      {name: `<span class="it it-card-icon"></span>`, code: 'card-icon'},
      {name: `<span class="it it-warning-icon"></span>`, code: 'warning-icon'},
      {name: `<span class="it it-logout-icon"></span>`, code: 'logout-icon'},
      {name: `<span class="it it-external-link-outline-icon"></span>`, code: 'external-link-outline-icon'},
      {name: `<span class="it it-more"></span>`, code: 'more'},
      {name: `<span class="it it-compare"></span>`, code: 'compare'},
      {name: `<span class="it it-violation-icon"></span>`, code: 'violation-icon'},
      {name: `<span class="it it-product-icon-75"></span>`, code: 'product-icon-75'},
      {name: `<span class="it it-view-icon"></span>`, code: 'view-icon'},
      {name: `<span class="it it-upload-icon"></span>`, code: 'upload-icon'},
      {name: `<span class="it it-trash-icon"></span>`, code: 'trash-icon'},
      {name: `<span class="it it-update-icon"></span>`, code: 'update-icon'},
      {name: `<span class="it it-user-icon"></span>`, code: 'user-icon'},
      {name: `<span class="it it-showing-product-icon"></span>`, code: 'showing-product-icon'},
      {name: `<span class="it it-shopping-icon"></span>`, code: 'shopping-icon'},
      {name: `<span class="it it-profile-icon"></span>`, code: 'profile-icon'},
      {name: `<span class="it it-list-icon"></span>`, code: 'list-icon'},
      {name: `<span class="it it-category-list"></span>`, code: 'category-list'},
      {name: `<span class="it it-message-icon"></span>`, code: 'message-icon'},
      {name: `<span class="it it-password-icon"></span>`, code: 'password-icon'},
      {name: `<span class="it it-open-mail-icon"></span>`, code: 'open-mail-icon'},
      {name: `<span class="it it-power-icon"></span>`, code: 'power-icon'},
      {name: `<span class="it it-price2-icon"></span>`, code: 'price2-icon'},
      {name: `<span class="it it-price-icon"></span>`, code: 'price-icon'},
      {name: `<span class="it it-edit-icon"></span>`, code: 'edit-icon'},
      {name: `<span class="it it-expire-icon"></span>`, code: 'expire-icon'},
      {name: `<span class="it it-bot-icon-75"></span>`, code: 'bot-icon-75'},
      {name: `<span class="it it-filter-icon"></span>`, code: 'filter-icon'},
      {name: `<span class="it it-info-icon"></span>`, code: 'info-icon'},
      {name: `<span class="it it-info-outline-icon"></span>`, code: 'info-outline-icon'},
      {name: `<span class="it it-link-icon"></span>`, code: 'link-icon'},
      {name: `<span class="it it-back-circle2-icon"></span>`, code: 'back-circle2-icon'},
      {name: `<span class="it it-diagram"></span>`, code: 'diagram'},
    ],
  }),
  methods: {
    reformatVSelectData(placeholder, data, type, format, clearable) {
      let intClearable = true;
      if (typeof clearable !== undefined) {
        intClearable = clearable;
      }
      const vSelectData = {
        placeholder: '',
        clearable: intClearable,
        multiple: type,
        searchable: false,
        showWithPlaceholder: true,
        components: {
          Deselect: {
            render: createElement => createElement('span', {
              attrs: {class: 'it it-close select-close-icon'}
            },),
          },
        },
        options: {
          format: {
            optionLabelName: 'name',
            optionValueName: 'code',
          },
          data: [
            {name: `<span class="it it-1"></span>`, code: 1},
          ]
        },
        pagination: false,
      };
      vSelectData.placeholder = placeholder;
      vSelectData.options.data = data;
      if (data.length > 15) {
        //vSelectData.searchable = true;
      }
      if (format) {
        vSelectData.options.format = format;
      }
      return vSelectData;
    },
    async getSettings() {
      let result = await this.onAxios(this.baseUrl, 'get')
      if (result.status === 200) {
        this.list = result.response.data;
      } else {
        this.onError(result.response)
      }
    },
    async onSubmit() {
      let result = await this.onAxios(this.baseUrl, 'put', this.form)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$emit('close');
        await this.getSettings();
      } else {
        this.onError(result.response)
      }
    },
    async onDestroy(v) {
      let result = await this.onAxios(`${this.baseUrl}/destroy`, 'post', {
        id: v
      })
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت حذف شد!');
        this.$emit('close');
        await this.getSettings();
      } else {
        this.onError(result.response)
      }
    },
  },
  computed: {
    baseUrl() {
      return `${this.$root.siteUrl}admin/widget-settings/mobile-slider-menu`;
    }
  },
  mounted() {
    console.log(this.allcategories)
    this.getSettings();
  }
}
</script>

<style>
.vs__dropdown-menu .it {
  font-size: 20px;
}

.category-my-select .form-control {
  min-height: 45px;
}
</style>

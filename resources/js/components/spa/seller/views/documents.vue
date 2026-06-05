<template>
  <div>
    <panel-header
        :icon="currentRouteData ? currentRouteData.icon : ''"
        :title="page_header_title"
    />
    <div class="w-100 overflow-auto mt-1 mb-3 mt-3">
      <h1 class="alert-box bg-light-gray m-0 text-left">
        <span v-html="page_description"></span>
      </h1>
    </div>
    <div class="row" v-if="pageInfos">
      <div class="col-12   col-xx-3 col-xl-4 col-sm-6 mb-3">
        <document-uploads
            :require="[{name:'national_code',failed:'پرکردن شماره ملی مسئول فروش الزامی است!'}]"
            :image="typeof pageInfos.docs['national_card'] !== 'undefined' ? pageInfos.docs['national_card'] : false"
            :old-extra-input="typeof pageInfos.docs['national_card'] !== 'undefined' && pageInfos.docs['national_card'][0]['national_code'] ? pageInfos.docs['national_card'][0]['national_code'] : ''"
            class="d-none"
            request-to="seller-documents"
            image-count="1"
            type="national_card"
            label="کارت ملی مسئول فروش الزامی است!">
          <template slot-scope="{extraInput , validationErrors}">
            <input
                class="form-control font-size-10 text-center"
                type="text"
                name="national_code"
                v-model="extraInput.national_code"
                placeholder="شماره ملی مسئول فروش را وارد نمائید."
                maxlength="10">
            <div class="invalid-feedback mb-1" v-if="validationErrors.length">
                                <span v-for="error in validationErrors">
                                    {{ error }}
                                </span>
            </div>
          </template>
          <ul class="list-unstyled text-left p-0 mb-2 document-card-attentions" slot="attentions">
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
            </li>
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> تصویر باید رنگی باشد.</small>
            </li>
          </ul>
        </document-uploads>
      </div>
      <div class="col-12   col-xx-3 col-xl-4 col-sm-6 mb-3">
        <!--:old-extra-input="{{ json_encode(['business_license_expiration_date' => old('business_license_expiration_date', isset($docs['business_license'][0]['expiration_date']) ? $docs['business_license'][0]['expiration_date'] : '')]) }}"-->
        <document-uploads
            :require="[{name:'business_license_expiration_date',failed:'پرکردن تاریخ انقضای جواز کسب الزامی است!'}]"
            :image="typeof pageInfos.docs['business_license'] !== 'undefined' ? pageInfos.docs['business_license'] : false"
            class="d-none"
            request-to="seller-documents"
            image-count="1"
            type="business_license"
            label="جواز کسب یا روزنامه رسمی">
          <template slot-scope="{extraInput , validationErrors}">
            <date-picker
                input-format="YYYY-MM-DD"
                format="jYYYY/jMM/jDD"
                v-model="extraInput.business_license_expiration_date"
                input-class="text-center ltr"
                placeholder="تاریخ انقضای جواز کسب">
            </date-picker>
            <div class="invalid-feedback mb-1" v-if="validationErrors.length">
                                <span v-for="error in validationErrors">
                                    {{ error }}
                                </span>
            </div>
          </template>
          <ul class="list-unstyled text-left p-0 document-card-attentions m-0" slot="attentions">
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
            </li>
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> تصویر باید رنگی باشد.</small>
            </li>
          </ul>
        </document-uploads>
      </div>
      <div class="col-12   col-xx-3 col-xl-4 col-sm-6 mb-3">
        <!--:old-extra-input="{{ json_encode(['address' => old('address', isset($docs['address_document'][0]['address']) ? $docs['address_document'][0]['address'] : '')]) }}"-->
        <document-uploads
            :require="[{name:'address',failed:'پرکردن آدرس الزامی است!'}]"
            :image="(typeof pageInfos.docs['address_document'] !== 'undefined') ? pageInfos.docs['address_document'] : false"
            class="d-none"
            request-to="seller-documents"
            image-count="1"
            type="address_document"
            label="اجاره نامه، سند مالکیت"
        >
          <template slot-scope="{extraInput , validationErrors}">
			     	<textarea
                class="form-control document-extra-input"
                name="address"
                v-model="extraInput.address"
                placeholder="نشانی"
                rows="2">
                    </textarea>
            <div class="invalid-feedback mb-1" v-if="validationErrors.length">
                                <span v-for="error in validationErrors">
                                    {{ error }}
                                </span>
            </div>
          </template>


          <!--{{ old('address', $docs['address'] ?? '') }}-->
          <ul class="list-unstyled text-left p-0 mb-2 document-card-attentions" slot="attentions">
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
            </li>
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> یک مدرک جهت احراز آدرس پستی (دقیق)</small>
            </li>
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> تصویر باید رنگی باشد.</small>
            </li>
          </ul>
        </document-uploads>
      </div>
      <div class="col-12   col-xx-3 col-xl-4 col-sm-6 mb-3">
        <!-- :old-extra-input="{{ json_encode(['agency_expiration_date' => old('agency_expiration_date', isset($docs['agency'][0]['expiration_date']) ? $docs['agency'][0]['expiration_date'] : '')]) }}"-->
        <document-uploads
            :require="[{name:'agency_expiration_date',failed:'پرکردن تاریخ انقضای مجوز نمایندگی الزامی است!'}]"
            :image="typeof pageInfos.docs['agency'] !== 'undefined' ? pageInfos.docs['agency'] : false"
            class="d-none"
            request-to="seller-documents"
            image-count="4"
            type="agency"
            label="مجوز نمایندگی"
        >
          <template slot-scope="{extraInput , validationErrors}">
            <date-picker
                input-format="YYYY-MM-DD"
                format="jYYYY/jMM/jDD"
                v-model="extraInput.agency_expiration_date"
                input-class="text-center ltr"
                placeholder="تاریخ انقضای مجوز">
            </date-picker>
            <div class="invalid-feedback mb-1" v-if="validationErrors.length">
                                <span v-for="error in validationErrors">
                                    {{ error }}
                                </span>
            </div>
          </template>
          <ul class="list-unstyled text-left p-0 mb-2 document-card-attentions" slot="attentions">
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
            </li>
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> حداکثر 4 تصویر قابل بارگذاری است.</small>
            </li>
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> تصویر باید رنگی باشد.</small>
            </li>
          </ul>
        </document-uploads>
      </div>

      <!---------------------------------->
      <template v-if="pageInfos.branches.length">
        <div class="col-sm-12 mt-2">
          <h3 class="pt-2 pb-2">
            اثبات موقعیت مکانی شعبه ها:
          </h3>
        </div>
        <div v-for="(branch,index) in pageInfos.branches" class="col-12 col-xx-3 col-xl-4 col-sm-6 mb-3">
          <branch-upload
              @uploaded="getPageInfos"
              :require="[{name:'address',failed:'پرکردن آدرس الزامی است!'}]"
              :document="branch.document ? branch.document : false"
              request-to="seller-documents"
              :type="'address_document'"
              :label="branch.title"
              :branch-id="branch.id"
          />
        </div>
      </template>
      <!---------------------------------->

      <template v-if="pageInfos.docsHistory.length">
        <div class="col-12">
          <previous-documents :docs-history="pageInfos.docsHistory"></previous-documents>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import documentUploads from "../../../DocumentUploads";
import panelHeader from "../components/panelHeader";
import datePicker from "vue-persian-datetime-picker";
import previousDocuments from "../../../PreviousDocuments";
import branchUpload from "../components/branchUpload";
export default {
  name: "documents",
  data() {
    return {
      pageInfos: null,
      page_header_title: 'بارگذاری مدارک جهت دریافت نشان اعتماد (آیکون تیک آبی ' + '<i class="it it-verified text-primary"></i>' + ')',
      page_description: 'با بارگذاری مدارک احراز هویت و دریافت نشان اعتماد (' + '<i class="it it-verified text-primary"></i>' + ') میتوانید احساس امنیت را در خریداران تقویت کنید.'
    }
  },
  components: {
    documentUploads,
    panelHeader,
    datePicker,
    previousDocuments,
    branchUpload
  },
  methods: {
    branchLabel(title) {
      return title
    },
    async getPageInfos() {
      try {
        this.$root.$data.generalLoadingMode = true;
        await axios.get('seller-documents').then(response => {
          this.pageInfos = response.data;
          //"docs" => []
          //"docsHistory" => []
        });
        this.$root.$data.generalLoadingMode = false;
      } catch (e) {
        this.$root.checkAuthorized(e);
      }
    },
  },
  mounted() {
    this.getPageInfos();
  },
  props: {
    currentRouteData: {
      type: Object,
      default() {
        return null;
      },
    },
  },
}
</script>

<style scoped>
h1 {
  font-size: 15px;
}
</style>
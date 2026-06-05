<template>
  <div>
    <panel-header @onIcon="onBack()" :icon="'it it-back rotate'" :title="'پشتیبانی'">
      <template slot="side" v-if="currentData">
        <button :disabled="currentData.status === 'c'" class="btn btn-outline-danger close-btn m-0" @click="onClose" v-wave>
          بستن تیکت
        </button>
      </template>
    </panel-header>
    <template v-if="currentData">
      <div class="row">
        <div class="mt-3 col-xx-6 col-xl-6 col-md-12 col-tm-12">
          <div class="details-box w-100 d-flex align-items-center">
            <div>موضوع</div>
            <div>
              {{ currentData.subject }}
            </div>
          </div>
        </div>
        <div class="mt-3 col-xx-6 col-xl-6 col-md-12 col-tm-12">
          <div class="details-box w-100 d-flex align-items-center">
            <div>دپارتمان</div>
            <div>
              {{ currentData.department }}
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="mt-3 col-xx-6 col-xl-6 col-md-12 col-tm-12">
          <div class="details-box w-100 d-flex align-items-center">
            <div>تاریخ ایجاد</div>
            <div><span dir="ltr">{{ currentData.created_at }}</span></div>
          </div>
        </div>
        <div class="mt-3 col-xx-6 col-xl-6 col-md-12 col-tm-12">
          <div class="details-box w-100 d-flex align-items-center">
            <div>وضعیت تیکت</div>
            <div>{{ statuses[currentData.status]['text'] }}</div>
          </div>
        </div>
      </div>
    </template>
    <div v-if="currentData" class="textarea-box position-relative">
          <textarea @keyup.enter="onReply" v-model="text" class="chat-placeholder"
                    placeholder="پیام خود را اینجا بنویسید" cols="30"
                    rows="10"></textarea>
      <div @click="onReply"
           class="send-btn btn btn-primary position-absolute d-flex justify-content-center align-items-center">
        ارسال پیام
      </div>
    </div>
    <div class="invalid-feedback" v-if="errors.hasErrors('text')">
      <div v-if="errors.hasErrors('text')">
        {{ errors.first('text') }}
      </div>
    </div>
    <div class="w-100 chats-box" :style="[currentData && !currentData.canReply ? {height: '610px'} : {}]">
      <template v-if="currentData">
        <div v-if="currentData.status === 'c'" class="w-100 closed-box position-relative">
          <div class="position-absolute line"></div>
          <div class="closed-txt bg-white">بسته شده</div>
          <star-rating
              class="star-rating-box"
              :animate="true"
              :star-size="20"
              :read-only="true"
              :active-color="[
                                   '#ce1d24',
                                   '#ff9e00',
                                   '#e9bc00',
                                   '#66b31d',
                                   '#0c812a',
                                   ]"
              :active-border-color="
                               [
                                   '#F6546A',
                                   '#a8c3c0'
                                   ]"
              :border-width="4"
              :star-points="[23,2, 14,17, 0,19, 10,34, 7,50, 23,43, 38,50, 36,34, 46,19, 31,17]"
              :clearable="true"
              :rounded-corners="true"
              :show-rating="false"
              v-model="currentData.score"
          ></star-rating>
        </div>
        <div v-if=" currentData.data" v-for="message in currentData.data" class="chat-box w-100 d-flex mt-3"
             :class="message.own ? 'own-chat-box' : 'other-chat-box'">
          <div class="text-box">
            <div class="text-content-box position-relative">
              <span v-html="message.text"></span>
              <span class="position-absolute time-box">
                  <template v-if="!message.own">
                    {{ message.department }}
                    |
                  </template>
                <span class="num-fa" dir="ltr">
                  {{ message.created_at }}
                </span>
              </span>
            </div>
          </div>
        </div>
      </template>
    </div>
    <!------------------------------------->
    <my-modal
        :modal-key="'new-ticket-modal'"
        :open="showModal"
        :show-type="'slideDown'"
    >
      <div class="col-xx-6 col-el-8 col-xl-9 col-lg-9 col-sm-10 col-tm-12" id="alert">
        <div class="row pricing-form-box">
          <pop-up-header-box @close="showModal = !showModal" title="بستن تیکت (امتیازدهی به پاسخگویی)"/>
          <div class="col-sm-12 pricing-form-box-body">
            <form v-on:submit.prevent="handelSubmit">
              <div class="row">
                <div class="form-group mb-3  col-sm-12 ">
                  <label class="custom-label">امتیاز شما به نحوه پاسخگویی</label>
                  <div class="text-center w-100 d-flex justify-content-center">
                    <star-rating :animate="true"
                                 :star-size="35"
                                 :active-color="[
                                   '#ce1d24',
                                   '#ff9e00',
                                   '#e9bc00',
                                   '#66b31d',
                                   '#0c812a',
                                   ]"
                                 :active-border-color="
                               [
                                   '#F6546A',
                                   '#a8c3c0'
                                   ]"
                                 :border-width="4"
                                 :star-points="[23,2, 14,17, 0,19, 10,34, 7,50, 23,43, 38,50, 36,34, 46,19, 31,17]"
                                 :clearable="true"
                                 :rounded-corners="true"
                                 :show-rating="false"
                                 v-model="score"
                    ></star-rating>
                  </div>
                </div>
              </div>
              <div class="row  mt-4">
                <div class="form-group col-md-12 text-right">
                  <button type="submit" class="btn btn-outline-danger mr-2">
                  <span>
                      بستن تیکت
                  </span>
                  </button>
                  <button @click="showModal = !showModal" type="button" class="btn btn-secondary" v-wave>انصراف</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </my-modal>
    <!------------------------------------->
  </div>
</template>

<script>
import panelHeader from "../components/panelHeader";
import axios from "axios";
import errorBag from '../errorbag'
import myModal from "../components/myModal";
import popUpHeaderBox from "../components/popUpHeaderBox";
import StarRating from 'vue-star-rating'

export default {
  data() {
    return {
      score: null,
      showModal: false,
      statuses: {
        wa: {
          explain: 'waiting for an answer',
          color: '#ff333b',
          text: 'در انتظار پاسخ'
        },
        ui:
            {
              explain: 'under investigation',
              color: '#f67d04',
              text: 'در حال بررسی'
            },
        cr:
            {
              explain: 'customer response',
              color: '#0282b2',
              text: 'پاسخ مشتری'
            },
        a:
            {
              explain: 'answered',
              color: '#02a52c',
              text: 'پاسخ داده شده'
            },
        c:
            {
              explain: 'closed',
              color: '#8b8b8b',
              text: 'بسته شده'
            },
      },
      text: null,
      errors: new errorBag,
      ticketId: null,
      //chats: null,
      currentData: null,
      //text: ''
    }
  },
  components: {
    'star-rating': StarRating,
    'panel-header': panelHeader,
    'my-modal': myModal,
    'pop-up-header-box': popUpHeaderBox,
  },
  name: "messagingBox",
  methods: {
    handelSubmit() {
      if (!this.score) {
        this.$root.toastr.error('لطفا به نحوه ی پاسخگویی به تیکت امتیاز دهید!');
        return false;
      }
      this.$root.$data.generalLoadingMode = true;
      axios.post('ticket/' + this.ticketId + '/close', {score: this.score})
          .then(() => {
            this.$root.$data.generalLoadingMode = false;
            this.onMessages();
            this.showModal = false;
          })
          .catch((error) => {
            this.$root.$data.generalLoadingMode = false;
            this.$root.checkAuthorized(error);
            if (error.response && error.response.status === 422) {
              const errors = error.response.data.errors;
              this.errors.setErrors(errors);
            } else if (error.response.status === 403 || error.response.status === 500) {
              this.$root.$data.toastr.error(error.response.data.message);
            } else if (error.response && error.response.status === 404) {
              this.$router.push('/seller/tickets');
            } else {
              this.$root.$data.toastr.error('خطا در انجام عملیات!');
            }
          });
    },

    onClose() {
      this.showModal = true;
    },
    onBack() {
      this.$router.push('/seller/tickets')
    },
    async onReply() {
      this.errors.clearAll();
      this.$root.$data.generalLoadingMode = true;
      try {
        await axios.post('ticket/' + this.ticketId + '/replay', {text: this.text});
        this.$root.$data.generalLoadingMode = false;
        this.text = null;
        await this.onMessages();
      } catch (error) {
        this.$root.$data.generalLoadingMode = false;
        this.$root.checkAuthorized(error);
        if (error.response && error.response.status === 422) {
          const errors = error.response.data.errors;
          this.errors.setErrors(errors);
        } else if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.message);
        } else if (error.response && error.response.status === 404) {
          //await this.$router.push('/seller/tickets');
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
    },
    async onMessages() {
      this.$root.$data.generalLoadingMode = true;
      try {
        let response = await axios.get('ticket/' + this.ticketId + '/messages');
        this.currentData = response.data;
        this.$root.$data.generalLoadingMode = false;
        await this.$root.checkStatistics();
      } catch (error) {
        /*
        this.$root.$data.generalLoadingMode = false;
        this.$root.checkAuthorized(error);
        if (error.response && error.response.status === 404) {
          await this.$router.push('/seller/messages');
        } else if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.chat);
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
        */
      }
    },
  },
  mounted() {
    this.ticketId = this.$route.params.id;
    this.onMessages();
  }
}
</script>

<style lang="scss" scoped>
.star-rating-box {
  margin: auto;
  width: max-content;
  z-index: 14;
  position: absolute;
  left: 0;
  right: 0;
  bottom: -15px;
}

.closed-txt {
  position: absolute;
  left: 0;
  right: 0;
  top: -15px;
  width: 120px;
  margin: auto;
  height: 30px;
  font-size: 16px;
  color: gray;
}

.closed-box {
  text-align: center;
  font-size: 18px;
  font-weight: 500;
  height: 25px;
  margin: 25px 0 35px 0;

  .line {
    left: 0;
    right: 0;
    width: 100%;
    border-top: 1px dashed lightgray;
  }
}

.cursor-pointer {
  cursor: pointer;
}

.invalid-feedback {
  font-size: 14px;
  height: 24px;
  margin: 0;
}

.custom-label {
  position: relative;
}

label {
  font-size: 16px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: normal;
  letter-spacing: normal;
  text-align: right;
  color: #000;
}

.pricing-form-box-body {
  padding: 22px 0;
}

.pricing-form-box {
  width: 100%;
  direction: rtl;
  height: max-content;
  padding: 0 10px;
}

#alert {
  z-index: 50;
  border-radius: 5px;
  display: -webkit-box;
  display: -moz-box;
  display: -ms-flexbox;
  display: -webkit-flex;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: white;
  margin: auto;
  min-height: max-content;
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

.close-btn {
  //border:1px solid #d10808;
 // color: #d10808;
  //background-color: white;
}

//.close-btn:focus {
//  outline-style: unset;
//  box-shadow: unset;
//}

.details-box {
  height: 50px;
  border-radius: 5px;
  background-color: #f9f9f9;

  div {
    &:nth-child(1) {
      font-size: 16px;
      font-weight: 500;
      font-stretch: normal;
      font-style: normal;
      line-height: 1.94;
      letter-spacing: -0.48px;
      text-align: right;
      color: #989898;
      min-width: 120px;
      display: flex;
      align-items: center;
      padding: 0 15px;
      width: max-content;
      border-left: 1px solid gray;
      height: 30px;

    }

    &:nth-child(2) {
      width: calc(100% - 100px);
      padding: 0 15px;
      font-size: 14px;
      color: #3d3c3c;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
  }

}

/************************************/
.send-btn {
  left: 10px;
  bottom: 10px;
}

.textarea-box {
  height: max-content;
}

.time-box {
  font-size: 12px;
  font-weight: 500;
  line-height: 1.67;
  text-align: left;
  color: #757575;
  bottom: 5px;
  left: 15px;
}

.chat-box:nth-child(1) {
  margin-top: 0 !important;
}

.avatar-box {
  width: 35px;
  min-height: 95px;

  img {
    border-radius: 50%;
  }
}


.own-chat-box {
  justify-content: start;

  .text-box {
    .text-content-box {

      background-color: #badcff;
    }
  }
}

.other-chat-box {

  justify-content: end;

  .text-box {
    .text-content-box {
      background-color: #eff7ff;
    }
  }
}

.text-box {
  width: 90%;

  .text-content-box {
    //width: 90%;
    min-height: 95px;
    padding: 10px 10px 30px 10px;
    border-radius: 10px;
  }
}

textarea:focus, input:focus {
  outline: none;
}

.chat-placeholder {
  width: 100%;
  height: 160px;
  padding: 10px;
  border-radius: 10px;
  border: solid 1px #d1d1d1;
  background-color: #fff;
  margin-top: 15px;
}

.sender-txt-box {
  font-size: 14px;
  line-height: 1.69;
  color: #989898;

  div {
    min-width: 90px;
    height: 30px;
    margin: 0 9px 0 0;
    padding: 2px 8px;
    border-radius: 5px;
    background-color: #f6f6f6;
    width: max-content;
  }
}

.title-box {
  min-height: 40px;
  padding: 10px 0;
  border-bottom: 1px solid #f1f1f1;
}

.chats-box {
  overflow-y: auto;
  height: 505px;
  padding-top: 10px;
  margin-bottom: 15px;
}

.chats-box::-webkit-scrollbar {
  display: none;
}

.chats-box {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

</style>

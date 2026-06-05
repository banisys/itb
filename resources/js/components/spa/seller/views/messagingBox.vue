<template>
  <div>
    <panel-header @onIcon="onBack()" :icon="'it it-back rotate'" :title="'صندوق پیام'"/>
    <template v-if="data">
      <div class="title-box">
        <div class="row">
          <div class="col-lg-8 col-sm-7 col-tm-12 d-flex align-items-center">
            <div class="w-100 d-flex align-items-center">
              {{ data.subject }}
            </div>
          </div>
          <div class="col-lg-4 col-sm-5 col-tm-12 d-flex justify-content-center align-items-center">
            <div class="w-100 d-flex justify-content-end align-items-center sender-txt-box">
              مخاطب
              <div class="d-flex justify-content-center align-items-center">{{ data.audience_name }}</div>
            </div>
          </div>
        </div>
      </div>
      <template v-if="data.audience_group !== 'admin' && data.can_reply">
        <div class="textarea-box position-relative">
          <textarea @keyup.enter="onReply" v-model="text" class="chat-placeholder"
                    placeholder="پیام خود را اینجا بنویسید" cols="30"
                    rows="10"></textarea>
          <div @click="onReply"
               class="send-btn position-absolute d-flex justify-content-center align-items-center"><span
              class="it it-send"></span></div>
        </div>
        <div class="invalid-feedback">
          <div v-if="errors.hasErrors('text')">
            {{ errors.first('text') }}
          </div>
        </div>
      </template>
      <div class="w-100 chats-box">
        <div v-if="chats" v-for="chat in chats" class="chat-box w-100 d-flex mt-2"
             :class="chat.own ? 'own-chat-box' : 'other-chat-box'">
          <div class="text-box">
            <div class="text-content-box position-relative">
              <span v-html="chat.text"></span>
              <span class="position-absolute time-box">{{ chat.created_at }}</span>
            </div>
          </div>
        </div>
        <div class="w-100 text-center"
             v-if="data && data.lastPage > currentPage">
          <button class="show-more btn" @click="showMore()" v-wave>نمایش بیشتر</button>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import panelHeader from "../components/panelHeader";
import axios from "axios";
import errorBag from '../errorbag'

export default {
  data() {
    return {
      chats: [],
      errors: new errorBag,
      chatId: null,
      currentPage: 1,
      data: null,
      text: ''
    }
  },
  components: {
    'panel-header': panelHeader
  },
  name: "messagingBox",
  methods: {
    showMore() {
      this.currentPage += 1;
      this.onChats();
    },
    onBack() {
      this.$router.push('/seller/messages')
    },
    async onReply() {
      this.errors.clearAll();
      this.$root.$data.generalLoadingMode = true;
      try {
        await axios.post('chats/' + this.chatId, {text: this.text});
        this.$root.$data.generalLoadingMode = false;
        this.text = null;
        this.currentPage = 1;
        await this.onChats();
      } catch (error) {
        this.$root.$data.generalLoadingMode = false;
        this.$root.checkAuthorized(error);
        if (error.response && error.response.status === 422) {
          const errors = error.response.data.errors;
          this.errors.setErrors(errors);
        } else if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.message);
        } else if (error.response && error.response.status === 404) {
          await this.$router.push('/seller/messages');
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
    },
    async onChats() {
      this.$root.$data.generalLoadingMode = true;
      try {
        let response = await axios.get('chats/' + this.chatId + '/?page=' + this.currentPage);
        let resFullData = response.data;
        if (this.currentPage === 1) {
          this.chats = resFullData.chats;
        } else {
          this.chats = this.chats.concat(resFullData.chats);
        }
        this.data = resFullData;
        this.$root.$data.generalLoadingMode = false;
        await this.$root.checkStatistics();
      } catch (error) {
        this.$root.$data.generalLoadingMode = false;
        this.$root.checkAuthorized(error);
        if (error.response && error.response.status === 404) {
          await this.$router.push('/seller/messages');
        } else if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.chat);
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
    },
  },
  mounted() {
    this.chatId = this.$route.params.id;
    this.onChats();
  }
}
</script>

<style lang="scss" scoped>
.show-more {
  margin-top: 15px;
  height: 50px;
  padding: 10px 15px;
  background-color: #1a73e8;
  color: white;
}

.send-btn {
  width: 34px;
  height: 34px;
  background-color: #f6f6f6;
  border-radius: 50%;
  left: 10px;
  bottom: 10px;
  color: #1a73e8;
  cursor: pointer;
}

.textarea-box {
  height: max-content;
}

.time-box {
  font-size: 14px;
  font-weight: 300;
  line-height: 1.71;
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

      background-color: #fce0d0;
    }
  }
}

.other-chat-box {

  justify-content: end;

  .text-box {
    .text-content-box {
      background-color: #fef7f3;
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
}

.chats-box::-webkit-scrollbar {
  display: none;
}

.chats-box {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

</style>

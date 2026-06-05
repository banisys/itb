<template>
  <b-modal
      centered
      no-enforce-focus
      class="b-modal"
      ref="bModal"
      ok-disabled
      size="lg"

  >
    <template #modal-title>
      <div style="color: mediumpurple">
        <span class="it it-bot-icon-75" style="font-size: 20px"></span>
        هوش مصنوعی
      </div>
    </template>
    <div dir="ltr" class="prompt-body" v-if="showPromptBody">
      <slot name="prompt-body"></slot>
      <template v-if="selectedOptions.length">
        {{ optionsConnectionText }}
        <br>
        <button @click="onSelectedOption(index)" class="additional-prompt-button shadow  mt-3 m-2 btn"
                v-for="(selectedOption,index) in selectedOptions">
          {{ selectedOption }}
          <br>
        </button>
      </template>
    </div>
    <div class="clearfix"></div>
    <div dir="ltr" class="text-right">
      <template v-if="options.length" v-for="(options,index) in options">
        <button @click="onOption(index)" class="additional-prompt-button shadow mt-3 m-2 btn">
          {{ options }}
        </button>
      </template>
    </div>
    <template v-if="response">
      <div class="mt-3" dir="ltr" v-for="choice in response.choices"
           style="width: 85%;background-color: mediumpurple;text-align: left;border-radius: 15px;padding: 10px;color: white">
        {{ choice.message.content }}
      </div>
    </template>
    <template #modal-footer>
      <div class="w-100 text-right">
        <button style="background-color: mediumpurple" class="btn text-white ml-2" @click="onOpenAI">حدس بزن
        </button>
        <slot name="footer"></slot>
      </div>
    </template>
  </b-modal>
</template>
<script>

import {BModal} from "bootstrap-vue";

export default {
  data() {
    return {
      response: null,
      options: this.prompt.options,
      selectedOptions: [],
      optionsConnectionText: "Consider the following points:"
    }
  },
  components: {BModal},
  props: {
    prompt: {
      type: Object,
      default() {
        return {
          static: null,
          dynamic: null,
          options: []
        };
      }
    },
    showPromptBody: {
      type: Boolean,
      default() {
        return false;
      }
    }
  },
  watch: {
    prompt: {
      deep: true,
      handler(v) {
        this.options = v.options
      }
    }
  },
  computed: {
    apiUrl() {
      return this.$root.siteUrl + 'admin/openai';
    },
  },
  methods: {
    onSelectedOption(index) {
      this.options.push(this.selectedOptions[index])
      this.selectedOptions.splice(index, 1);
    },
    onOption(index) {
      this.selectedOptions.push(this.options[index])
      this.options.splice(index, 1);
    },
    onOpenAI() {
      let prompt = `${this.prompt.static} ${this.prompt.dynamic} ${this.selectedOptions.length ? '. ' + this.optionsConnectionText + ' ' + this.selectedOptions.join(' , ') : ''}`
      this.$root.loading = true;
      axios['post'](this.apiUrl, {
        prompt: prompt
      })
          .then((response) => {
            this.response = response.data;
            this.$emit('onResponse', this.response);
          })
          .catch((error) => {
            this.response = error.response.data;
          })
          .finally(() => {
            this.$root.loading = false;
          });
    },
  }
}
</script>

<style scoped>
.additional-prompt-button {
  padding: 10px 15px;
  background-color: #feeeff;
  border-radius: 15px;
  width: max-content;
}

.prompt-body {
  width: 85%;
  background-color: #feeeff;
  text-align: left;
  border-radius: 15px;
  padding: 10px;
  float: left;
}
</style>
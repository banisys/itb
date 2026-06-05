<template>
  <div class="modal fade" :id="id" tabindex="-1" role="dialog" :aria-labelledby="id + '-label'"
       aria-hidden="true" :style="'z-index:' + zIndex + ';'">
    <div :class="['modal-dialog', position, size]" role="document">
      <div :class="['modal-content', cssClass]">
        <div class="modal-header">
          <h5 class="modal-title" :id="id + '-label'">
            {{ title }}
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div :class="['modal-body', bodyClass]">
          <slot></slot>
        </div>
        <div v-if="showConfirmButton || showCancelButton" class="modal-footer" dir="ltr">
          <template v-if="showCancelButton">
            <button class="btn btn-danger" @click.prevent="cancel" data-dismiss="modal">
              {{ cancelButtonLabel }}
              <i class="fa fa-close"></i>
            </button>
          </template>
          <template v-if="showConfirmButton">
            <button class="btn btn-primary" @click.prevent="confirm" :disabled="$root.loading">
              {{ confirmButtonLabel }}
              <i v-if="confirmButtonIcon" :class="['fa', confirmButtonIcon]"></i>
            </button>
          </template>
          <slot name="footer"></slot>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'modal',
  components: {  },
  data () {
    let self = this;

    return {

    };
  },
  props: {
    'id': {
      type: String,
      required: true,
    },
    'title': {
      type: String,
      default () {
        return '';
      },
    },
    'size': {
      type: String,
      default () {
        return '';
      },
    },
    'css-class': {
      type: String,
      default () {
        return '';
      },
    },
    'body-class': {
      type: String,
      default () {
        return '';
      },
    },
    'position': {
      type: String,
      default () {
        return 'modal-dialog-top';
      },
    },
    'show-cancel-button': {
      type: Boolean,
      default () {
        return true;
      },
    },
    'show-confirm-button': {
      type: Boolean,
      default () {
        return true;
      },
    },
    'z-index': {
      type: String,
      default () {
        return '1059';
      },
    },
    'confirm-button-label': {
      type: String,
      default () {
        return 'تایید';
      },
    },
    'confirm-button-icon': {
      type: String,
      default () {
        return '';
      },
    },
    'cancel-button-label': {
      type: String,
      default () {
        return 'بستن';
      },
    }
  },
  methods: {
    show () {
      $('#' + this.id).modal();
      this.$emit('show');
    },
    cancel () {
      this.$emit('cancel');
    },
    confirm () {
      let self = this;

      this.$emit('confirm', function() {
        $('#' + self.id).modal('hide');
      });
    },
  },
  mounted () {

  }
}
</script>
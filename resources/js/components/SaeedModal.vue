<template>
    <div class="modal fade" :id="id" tabindex="-1" role="dialog" :aria-labelledby="id + '-label'"
         aria-hidden="true" :style="'z-index:' + zIndex + ';'">
        <div :class="['modal-dialog', position, size]" role="document">
            <div :class="['modal-content', cssClass]">
              <div class="d-flex p-3 dir-rtl">
                <slot name="header"></slot>
              </div>

                <div :class="['modal-body', bodyClass]">
                    <slot></slot>
                </div>
                <div v-if="showFooter" class="modal-footer" dir="ltr">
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
            id: {
                type: String,
                required: true,
            },
            size: {
                type: String,
                default () {
                    return '';
                },
            },
            cssClass: {
                type: String,
                default () {
                    return '';
                },
            },
            bodyClass: {
                type: String,
                default () {
                    return '';
                },
            },
            position: {
                type: String,
                default () {
                    return 'modal-dialog-top';
                },
            },
            zIndex: {
                type: String,
                default () {
                    return '1059';
                },
            },
          showFooter: {
            type: Boolean,
            default () {
              return false;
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
<style lang="scss" scoped>
  .modal-content{
    background: #f8f8f8;
  }
  .dir-rtl {
    direction: rtl;
  }
</style>

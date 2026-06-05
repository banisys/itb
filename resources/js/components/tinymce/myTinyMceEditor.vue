<template>
  <div dir="rtl">
    <!--    <vue-tiny-mce-editor-->
    <!--        :id="id"-->
    <!--        :other_options="options"-->
    <!--        v-model="content"-->
    <!--    ></vue-tiny-mce-editor>-->
    <!--    api-key="yydlaqbx21xidxqrmeat1o660i1urd4r7d6o1k39akv7zs0s"-->
        <Editor v-if="showEditor"
                ref="editor"
                v-model="content"
                :init="options"
                api-key="no-api-key"
        />
<!--    <Editor-->
<!--        ref="editor"-->
<!--        v-model="content"-->
<!--        api-key="no-api-key"-->
<!--        :init="{-->
<!--      height: 500,-->
<!--      menubar: false,-->
<!--      plugins: 'code link lists table wordcount preview fullscreen',-->
<!--      toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | code link preview fullscreen',-->
<!--      forced_root_block: 'p',  // اینو اصلاح کن-->
<!--      // skin: false,-->
<!--      content_css: false,-->
<!--      license_key: 'gpl',-->
<!--      skin_url: '/tinymce/skins/ui/oxide',-->
<!--    }"-->
<!--    />-->
    <modal-select-file
        :id="'selectFileModal-' + id"
        @change="insertMedia"
    >
    </modal-select-file>
    <input type="hidden" :name="name" v-model="content" @change="onChange">
  </div>
</template>

<script>
// import VueTinyMceEditor from 'vue-tinymce-editor';
import ModalSelectFile from "../admin/files/ModalSelectFile.vue";
import Editor from '@tinymce/tinymce-vue';

// import Editor from '@tinymce/tinymce-vue';

// Core
import 'tinymce/tinymce';
import 'tinymce/icons/default';
import 'tinymce/themes/silver';
import 'tinymce/models/dom';

// Plugins (فقط همونایی که نیاز داری)
import 'tinymce/plugins/code';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/table';
import 'tinymce/plugins/wordcount';
import 'tinymce/plugins/preview';
import 'tinymce/plugins/fullscreen';
import 'tinymce/plugins/searchreplace';
import 'tinymce/plugins/autolink';
import 'tinymce/plugins/autosave';
import 'tinymce/plugins/save';
import 'tinymce/plugins/directionality';
import 'tinymce/plugins/visualblocks';
import 'tinymce/plugins/visualchars';
import 'tinymce/plugins/charmap';
import 'tinymce/plugins/anchor';
import 'tinymce/plugins/codesample';
import 'tinymce/plugins/help';
import 'tinymce/plugins/quickbars';
import 'tinymce/plugins/emoticons';


//plugins: 'preview code fullscreen searchreplace autolink autosave save directionality visualblocks visualchars link lists table charmap anchor codesample
// wordcount help quickbars emoticons',

export default {
  components: {Editor, ModalSelectFile},
  data() {
    return {
      showEditor: false,
      content: '',
      editor: null,
    };
  },
  props: {
    height: {
      type: Number,
      default() {
        return 460;
      }
    },
    id: {
      type: String,
      required: true,
    },
    name: {
      type: String,
      default() {
        return '';
      }
    },
    value: {
      type: String,
      default() {
        return '';
      }
    },
    frontendLink: {
      type: Object,
      default() {
        return null;
      }
    },
  },
  watch: {
    content() {
      //console.log('content change');
      this.$emit('input', this.content);
    },
    value() {
      this.content = this.value;
      //this.$emit('input', this.content);
      //console.log('value change');
    },
  },
  methods: {
    onChange(e) {

      this.$emit('input', this.content);
    },
    insertMedia(file) {
      let self = this;

      //console.log('insertMedia');
      //console.log(file);
      //console.log(self.editor);
      $('#selectFileModal-' + self.id).modal('hide');
      self.editor.focus();

      let img = new Image();
      img.onload = function () {
        self.editor.selection.setContent('<img src="' + file.url['original'] + '" width="' +
            this.width + '" height="' + this.height + '" alt="' + (file.alt ? file.alt : '') +
            '" title="' + (file.title ? file.title : '') + '" />');
      };
      img.src = file.url['original'];
    }
  },
  mounted() {
    window.setTimeout(() => {
      this.content = this.value;
      this.showEditor = true
    }, 100);
  },
  computed: {
    options() {
      let useDarkMode = false;
      let siteUrl = window.location.origin
      return {
        // base_url: `${siteUrl}/tinymce`,
        // suffix: '.min',
        // skin_url: `${siteUrl}/tinymce/skins/ui/oxide`,
        //content_css: '/tinymce/skins/content/default/content.css',


        forced_root_block: 'p',  // اینو اصلاح کن
        // skin: false,
        license_key: 'gpl',
        skin_url: '/dist/tinymce/skins/ui/oxide',



        selector: 'textarea#open-source-plugins',
        plugins: 'preview code fullscreen searchreplace autolink autosave save directionality visualblocks visualchars link lists table charmap anchor codesample wordcount help quickbars emoticons',
        menubar: false,
        toolbar: "undo redo | blocks fontsize | bold italic underline | alignleft aligncenter alignright | ltr rtl | bullist numlist outdent indent | link codesample charmap | fullscreen preview code | frontendLink mediaManager",
        autosave_ask_before_unload: true,
        autosave_interval: '30s',
        autosave_prefix: 'prompt-{path}{query}-{id}-',
        autosave_restore_when_empty: true,
        autosave_retention: '5m',
        height: 500,
        content_style: 'body { font-family:Tahoma,Helvetica,Arial,sans-serif; font-size:16px; line-height:1.6; direction:rtl; }',
        quickbars_selection_toolbar: 'bold italic underline | h2 h3 blockquote | codesample charmap',
        toolbar_mode: 'sliding',
        contextmenu: 'link table',
        skin: useDarkMode ? 'oxide-dark' : 'oxide',
        content_css: useDarkMode ? 'dark' : 'default',
        noneditable_class: 'mceNonEditable',
        directionality: 'rtl',

        // تنظیمات اضافه‌شده از options قبلی
        extended_valid_elements: "img[class|src|style|alt|title|width|height|name|loading=lazy]",
        force_br_newlines: true,
        force_p_newlines: true,
        convert_newlines_to_brs: false,
        relative_urls: false,
        remove_script_host: false,

        setup: (editor) => {
          // نگه‌داشتن رفرنس به ادیتور
          this.editor = editor;

          // frontendLink
          if (this.frontendLink !== null) {
            editor.ui.registry.addButton('frontendLink', {
              icon: "link",
              tooltip: "لینک به این محتوا",
              onAction: () => {
                editor.focus();
                let content = editor.selection.getContent();
                editor.selection.setContent(
                    '&nbsp;<a href="' + this.frontendLink.url +
                    '" title="' + this.frontendLink.title + '">' + content + '</a>&nbsp;'
                );
              }
            });
          }

          // mediaManager
          editor.ui.registry.addButton('mediaManager', {
            icon: "image",
            tooltip: "رسانه",
            onAction: () => {
              $('#selectFileModal-' + this.id).modal();
            }
          });
        }
      }
    }
    // options() {
    //   return {
    //     extended_valid_elements: "img[class|src|style|alt|title|width|height|name|loading=lazy]",
    //     directionality: 'rtl',
    //     height: this.height,
    //     toolbar: 'customInsertButton',
    //     toolbar2: 'frontendLink, mediaManager',
    //     forced_root_block: false,
    //     force_br_newlines: true,
    //     force_p_newlines: true,
    //     convert_newlines_to_brs: false,
    //     relative_urls: false,
    //     remove_script_host: false,
    //     setup: (editor) => {
    //       this.editor = editor;
    //       // frontendLink
    //       if (this.frontendLink !== null) {
    //         editor.addButton('frontendLink', {
    //           type: "button",
    //           icon: "link",
    //           tooltip: "لینک به این محتوا",
    //           onclick: (e) => {
    //             editor.focus();
    //             let content = editor.selection.getContent();
    //             editor.selection.setContent('&nbsp;<a href="' + this.frontendLink.url +
    //                 '" title="' + this.frontendLink.title + '">' + content + '</a>&nbsp;');
    //           }
    //         });
    //       }
    //       // mediaManager
    //       editor.addButton('mediaManager', {
    //         type: "button",
    //         icon: "image",
    //         tooltip: "رسانه",
    //         onclick: (e) => {
    //           $('#selectFileModal-' + this.id).modal();
    //         }
    //       });
    //     },
    //   }
    // }
  }
}
</script>

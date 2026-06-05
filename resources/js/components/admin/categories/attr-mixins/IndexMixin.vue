<script>
import mySelect from "../../../common/mySelect";
import axiosMixin from "../../../common/axiosMixin";

export default {
  components: {mySelect},
  mixins: [axiosMixin],
  props: {
    user: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      isModalOpen: false,
      modelId: null,
      currentRowData: null,
      stringValues: [],
      stringGroups: [],
      attrType: null,
      numericUnits: {},
      attrTypes: [
        {
          value: 'numeric',
          name: 'عددی (سیستم واحدی)'
        },
        {
          value: 'string',
          name: 'رشته ای (سیستم مقداری)'
        },
        {
          value: 'boolean',
          name: 'بولین (سیستم صفر و یکی)'
        }
      ],
    }
  },
  methods: {
    handleOpen(id) {
      $(id).modal('show');
    },

    getUnitIndicator(data) {
      let names = [];
      if (this.numericUnits) {
        if (data.unit_groups.length) {
          data.unit_groups.forEach((unit_group) => {
            let obj1 = this.$root.searchArrObj('id', unit_group.unit_group_id, this.numericUnits);
            if (typeof obj1 != "undefined") {
              let units = obj1.units;
              let obj2 = this.$root.searchArrObj('id', unit_group.indicator_unit_id, units);
              if (typeof obj2 != "undefined") {
                names.push(obj2.name);
              }
            }
          })
        }
      }
      return names.join(' , ')
    },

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
            optionValueName: 'id',
          },
          data: [
            {name: '1', id: 1},
          ]
        },
        pagination: false,
      };
      vSelectData.placeholder = placeholder;
      vSelectData.options.data = data;
      if (data.length > 15) {
        vSelectData.searchable = true;
      }
      if (format) {
        vSelectData.options.format = format;
      }
      return vSelectData;
    },

    async getValues() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'c-field-values?all=true&res_format=with-groups', 'get')
      if (result.status === 200) {
        let list = result.response.data.values;
        list.forEach((v) => {
          v.name = v.value;
        });
        this.stringValues = list;
        this.stringGroups = result.response.data.groups;
      } else {
        this.onError(result.response)
      }
    },

    async getUnits() {
      try {
        let response = await axios.get(this.$root.siteUrl + 'admin/unit-groups');
        this.numericUnits = response.data;
      } catch (err) {
        if (err && err.status === 422) {
          const errors = err.data.errors;
          this.errors.setErrors(errors);
        } else if (err.status === 403) {
          this.$root.$data.toastr.error(err.data.message);
        } else {
          this.$root.$data.toastr.error('خطای غیر منتظره!');
        }
      }
    },

    onRefresh() {
      this.$emit('refresh', this.currentTableId);
      $(`#` + this.modelId).modal('hide');
    },

    onClose(e) {
      let id = e.target.id;
      if (id === 'attrManagement' || id === 'attrManagementBtn') {
        this.isModalOpen = false;
        $(`#` + this.modelId).modal('hide');
      }
    },

    onAttr(data, id, modelId) {
      this.currentTableId = id;
      this.currentRowData = data;
      this.attrType = this.currentRowData.type;
      /*********/
      this.modelId = modelId;
      this.isModalOpen = true;
      this.handleOpen('#' + modelId)
      /*********/
    },

    async onAttrType(v) {
      this.attrType = v;
    },
  },
  mounted() {
    this.getValues();
    this.getUnits();
  }
}
</script>

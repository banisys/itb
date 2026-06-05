<template>
    <div @dblclick="test">
        <multi-select
                :disabled="disabled1 === 1"
                :id="id"
                v-model="value"
                :options="options"
                :multiple="true"
                track-by="id"
                :showLabels="false"
                :hide-selected="true"
                :preserve-search="true"
                :placeholder="tempPlaceholder"
                :custom-label="customLabel"
				:max="max"
				@select="$emit('optionSelected', $event)"
				@remove="$emit('optionRemoved', $event)">
			<span v-if="maxElements.length > 0" class="d-none" slot="maxElements">{{ maxElements }}</span>
			<span v-if="noOptions.length > 0" slot="noOptions">{{ noOptions }}</span>
			<span v-if="noResult.length > 0" slot="noResult">{{ noResult }}</span>
        </multi-select>
        <select :name="name" multiple style="display:none;">
            <option v-for="selected in value" :value="selected.id" selected></option>
        </select>
    </div>
</template>

<script>
    import multiSelect from 'vue-multiselect';

    export default {
        name: "my-multi-select",
        components: { multiSelect },
        data: function () {
            let self = this;

            return {
                value: [],
                disabled1: 0,
				tempPlaceholder: '',
            };
        },
        props: {
            'id': String,
            'name': String,
            'options': Array,
            'selected': Array,
            'item-label': String,
            'disabled': {
                type: Number,
                default () {
                    return 0;
                }
            },
			'max': {
            	type: Number,
			},
			'placeholder': {
            	type: String,
				default() {
            		return 'تایپ کنید';
				}
			},
			'max-elements': {
            	type: String,
				default() {
            		return '';
				}
			},
			'no-options': {
            	type: String,
				default() {
            		return 'موردی یافت نشد.';
				}
			},
			'no-result': {
            	type: String,
				default() {
            		return 'موردی یافت نشد.';
				}
			},
			'placeholder-toggleable': {
            	type: Boolean,
				default() {
            		return false;
				}
			}
        },
        methods: {
            customLabel: function (option) {
                return this.itemLabel ? option[this.itemLabel] : option.title;
            },
            test () {
                this.disabled1 = false;
            }
        },
        mounted: function () {
            let self = this;
            self.value = self.options.filter(function (el) {

                let selected = [];
                self.selected.forEach(function (el1) {
                    if (typeof(el1) === 'object') {
                        selected.push(parseInt(el1.id));
                    } else {
                        selected.push(parseInt(el1));
                    }
                });

                if (selected.indexOf(el.id) !== -1) return el;
            });

            self.disabled1 = self.disabled;

			this.tempPlaceholder = this.placeholder;
        },
		watch: {
        	value: {
        		handler(data) {
        			let self = this;
        			if(self.placeholderToggleable) {
						if(data.length > 0) {
							self.tempPlaceholder = '';
						} else {
							self.tempPlaceholder = self.placeholder;
						}
					}
        			if(data.length >= self.max) {
        				$('.multiselect__content-wrapper').css({
							'display': 'none !important',
							'visibility': 'hidden',
							'height': '0',
							'border': 'none'
        				});
					} else {
        				$('.multiselect__content-wrapper').css({
							'display': 'display !important',
							'visibility': 'visible',
							'height': 'unset',
							'border': 'unset'
        				});
					}
				},
				deep: true
			}
		}
    }

</script>

<style src="vue-multiselect/dist/vue-multiselect.min.css"></style>
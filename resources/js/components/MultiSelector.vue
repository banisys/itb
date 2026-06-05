<template>
    <div class="multi-selector-container">
        <div v-if="suggest_state" class="multi-selector-wrapper" @click.prevent="hideSuggest"></div>
        <div class="multi-selector-input">
            <input :id="id" type="text" class="form-control" placeholder="تایپ کنید!" autocomplete="off"
                   @keyup="suggest"/>
            <div v-if="suggest_state" class="multi-selector-suggest shadow">
                <div class="multi-selector-suggest-item" v-for="item in filtered" @click.prevent="selectItem(item)">
                    {{ item.name }}
                </div>
            </div>
        </div>
        <div class="multi-selector-result">
            <div v-for="item in selected" class="multi-selector-result-item">
                <a :href="item.link" target="_blank">
                    <i class="fa fa-external-link"></i>
                </a>
                {{ item.name }}
                <i class="fa fa-trash float-right" @click.prevent="removeItem(item)"></i>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'multi-selector',
    components: {},
    data() {
        let self = this;

        return {
            suggest_state: false,
            selected: [],
            filtered: [],
            remaining: [],
        };
    },
    props: {
        id: {
            type: String,
            required: true,
        },
        dataSource: {
            type: Array,
            default() {
                return [];
            }
        },
        value: {
            type: Array,
            default() {
                return [];
            }
        }
    },
    methods: {
        suggest(e) {
            this.suggestFetch();
            this.showSuggest();
        },
        suggestFetch() {
            let self = this;
            let str = $('#' + this.id).val();
            self.filtered = self.remaining.filter(function (el) {
                if (el.name.search(str) >= 0) {
                    return el;
                }
            });
        },
        showSuggest() {
            this.suggest_state = true;
            $('#' + this.id).addClass('shadow multi-selector-focus');
        },
        hideSuggest() {
            this.suggest_state = false;
            $('#' + this.id).removeClass('shadow multi-selector-focus').val('');
        },
        selectItem(item) {
            let self = this;

            self.selected.push(item);
            self.remaining.splice(self.remaining.indexOf(item), 1);
            self.suggestFetch();
            self.$emit('input', self.selected);
        },
        removeItem(item) {
            let self = this;

            self.remaining.push(item);
            self.selected.splice(self.selected.indexOf(item), 1);
            self.suggestFetch();
            self.$emit('input', self.selected);
        }
    },
    mounted() {
        let self = this;
        let found;

        self.value.forEach(function (el) {
            self.selected.push(el);
        });

        self.dataSource.forEach(function (el) {
            found = self.selected.find(function (el1) {
                return el1.id === el.id;
            });

            if (!found) {
                self.remaining.push(el);
            }
        });

        //console.log('p');
        //console.log(this.value);
        //window['mm' + this.id] = this;
    }
}
</script>
<style scoped>
.multi-selector-result {
    margin-top: 0.375rem;
    border: 1px solid #ced4da;
    background: #dddddd;
    color: #555555;
    border-radius: 0.25rem;
    min-height: 6rem;
    max-height: 10rem;
    overflow: auto;
}

.multi-selector-suggest {
    border-right: 1px solid #80d8ff;
    border-left: 1px solid #80d8ff;
    border-bottom: 1px solid #80d8ff;
    margin-top: -2px;
    background: #ffffff;
    border-bottom-right-radius: 0.25rem;
    border-bottom-left-radius: 0.25rem;
    position: absolute;
    width: 100%;
    min-height: 2rem;
    max-height: 7rem;
    overflow: auto;
}

.multi-selector-input {
    position: relative;
    z-index: 2;
}

.multi-selector-container {

}

.multi-selector-wrapper {
    background: transparent;
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    z-index: 1;
}

.multi-selector-focus {
    border-color: #80d8ff;
}

.multi-selector-suggest-item {
    cursor: default;
    padding: 0.375rem 0.75rem;
}

.multi-selector-suggest-item:hover {
    background: #dddddd;
}

.multi-selector-result-item {
    cursor: default;
    padding: 0.375rem 0.75rem;
}

.multi-selector-result-item:hover {
    background: #cccccc;
}
.multi-selector-result .fa-trash:hover {
    color: #000000;
}
</style>


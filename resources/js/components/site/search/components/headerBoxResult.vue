<template>
  <div class="pl-0 pr-0 w-100">

    <div class="w-100 bg-white p-2">
      <div class="w-100" style="border-bottom: 1px solid #007bff"></div>
    </div>


    <template v-if="searchResultData.categories && searchResultData.categories.length" class="w-100">
      <div class="pt-2 pb-2">
        <a :href="`search?parent_category_id=${searchResultData.categories[0].category.parent_id}&category_id=${searchResultData.categories[0].category.id}`"
           class="d-flex">
          <div class="text-center" style="width: 50px">
            <i class="it it-category" :style="{color:iconColor}"></i>
          </div>
          <div class="font-md" style="width: calc(100% - 50px)">
            همه کالاهای {{ searchResultData.categories[0].category.name }}
          </div>
        </a>
      </div>
      <template v-for="cat in searchResultData.categories">
        <a :href="`search?q=${cat.keyword}&parent_category_id=${cat.category.parent_id}&category_id=${cat.category.id}`"
           class="d-flex pt-2 pb-2">
          <div class="text-center" style="width: 50px"><i class="it it-search" :style="{color:iconColor}"></i></div>
          <div style="width: calc(100% - 50px)">
            <div class="w-100 font-md">
              {{ cat.keyword }}
            </div>
            <div class="w-100 font-md">
              <span class="text-gray">در دسته </span>
              <span class="text-primary">
                {{ cat.category.name }}
              </span>
            </div>
          </div>
        </a>
      </template>
      <div class="w-100 p-2">
        <div class="w-100 border-bottom w-100"></div>
      </div>
    </template>
    <template v-if="searchResultData.auto_complete && searchResultData.auto_complete.length">
      <a v-for="c in searchResultData.auto_complete"
         class="d-flex align-items-center pt-2 pb-2 text-black"
         style="min-height: 50px"
         :href="'/search?q=' + c.keyword"
      >
        <div class="text-center" style="width: 50px"><i class="it it-search" :style="{color:iconColor}"></i></div>
        <div style="width: calc(100% - 100px)">
          <span class="font-md">{{ c.keyword }}</span>
        </div>
        <div class="text-center" style="width: 50px">
          <i class="it it-external-link-outline-icon" :style="{color:iconColor}"></i>
        </div>
      </a>
    </template>

    <div v-if="intMySearches.length && searchResultData.auto_complete && searchResultData.auto_complete.length"
         class="w-100 p-2">
      <div class="w-100 border-bottom w-100"></div>
    </div>


    <div class="w-100 d-flex  pt-2" v-if="intMySearches.length">
      <div style="width: 50px" class="text-center">
        <i class="it it-clock" :style="{color:iconColor}"></i>
      </div>
      <div style="width: calc(100% - 50px)">
        <div class="d-flex">
          <div style="width: calc(100% - 50px)">
            <div class="font-md font-weight-bold">آخرین جستجوهای شما</div>
          </div>
          <div @click="onRemoveSearchHistory" class="text-center cursor-pointer" style="width: 50px;">
            <i class="it it-trash-bin"></i>
          </div>
        </div>
        <div style="position: relative" :class="isDesktop ? '' : 'pr-0 pl-0'">
          <div id="your-searches" :class="['display-flex',  'mt-2' , isDesktop ? 'overflow-hidden' : 'overflow-auto']">
            <a v-for="s in intMySearches"
               class="inline-flex justify-content-between mt-2 text-black w-max-content item-row"
               :class="['mb-3']"
               :href="'/search?q=' + s"
            >
              <span class="font-md" style="white-space: nowrap;margin: 0 0.25rem">{{ s }}</span>
              <div class="text-right display-flex align-items-center" :style="{color:iconColor}">
                <i class="it it-arrow-left  ml-1 custom-font-icon" style="font-size: 12px"></i>
              </div>
            </a>
            <div
                :class="showElem('your-searches')"
                class="next display-flex align-items-center text-center mr-1 p-2 trends-arrows trends-arrows-left"
                @click="(e) => showHandler('left',e)"
            >
              <i class="it it-arrow-left" style="
              font-size: 12px;width: max-content"></i>
            </div>
            <div
                @click="(e) => showHandler('right',e)"
                class="display-flex align-items-center text-center p-2 trends-arrows trends-arrows-right display-none"
            >
              <i style="font-size: 12px;width: max-content" class="it it-arrow-right custom-font-icon"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!--    <div v-else-if="searchResultData.banner" class="p-2">-->
    <!--      <div v-for="ban in searchResultData.banner" :style="{height:isDesktop ? '300px': '260px',textAlign: 'center'}">-->
    <!--        <picture>-->
    <!--          <source :srcset="ban.webp_image" type="image/webp">-->
    <!--          <img :src="ban.image"-->
    <!--               class="rounded shadow-sm"-->
    <!--               :height="isDesktop ? 260 : 240"-->
    <!--               :width="isDesktop ? 400 : 350"-->
    <!--               :alt="ban.title"-->
    <!--               :title="ban.title"-->
    <!--          />-->
    <!--        </picture>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--    <div v-if="!searchResultData.auto_complete && searchResultData.trends && searchResultData.trends.length"-->
    <!--         class="pt-2 pb-2">-->
    <!--      <div class="display-flex flex-row align-items-center  mb-1">-->
    <!--        <div class="" :style="{color:iconColor}">-->
    <!--          <i class="it it-heart-o"></i>-->
    <!--        </div>-->
    <!--        <span class="font-md ml-3 font-weight-bold">جستجوهای پرطرفدار</span>-->
    <!--      </div>-->
    <!--      <div style="position: relative" :class="isDesktop ? 'pr-4 pl-4' : 'pr-0 pl-0'">-->
    <!--        <div id="trends" :class="['display-flex',  'mb-3' , isDesktop ? 'overflow-hidden' : 'overflow-auto']">-->
    <!--          <a v-for="trend in searchResultData.trends"-->
    <!--             class="inline-flex justify-content-between mt-2 text-black w-max-content item-row"-->
    <!--             :href="trend.url.uri"-->
    <!--          >-->
    <!--            <span class="font-md" style="">{{ trend.keyword }}</span>-->
    <!--            <div class="text-right display-flex align-items-center" :style="{color:iconColor}">-->
    <!--              <i class="it it-arrow-left ml-1 custom-font-icon"></i>-->
    <!--            </div>-->
    <!--          </a>-->
    <!--          <div-->
    <!--              :class="showElem('trends')"-->
    <!--              class="display-flex align-items-center text-center p-2 trends-arrows trends-arrows-left"-->
    <!--              @click="(e) => showHandler('left',e)"-->
    <!--          >-->
    <!--            <i class="it it-arrow-left custom-font-icon"></i>-->
    <!--          </div>-->
    <!--          <div-->
    <!--              @click="(e) => showHandler('right',e)"-->
    <!--              class="display-flex align-items-center text-center p-2 trends-arrows trends-arrows-right display-none"-->
    <!--          >-->
    <!--            <i class="it it-arrow-right custom-font-icon"></i>-->
    <!--          </div>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->
  </div>
</template>
<script>
export default {
  name: "header-box-result",
  data() {
    return {
      showModal: false,
      showLeftArrow: false,
      showRightArrow: false,
      my_searches: [],
      intMySearches:[]
    }
  },
  props: {
    q: {
      type: String,
      default() {
        return null
      }
    },
    searchResultData: {
      type: Object,
      default() {
        return {}
      }
    },
    onChangeQuery: {
      required: true
    },
    iconColor: {
      type: String,
      default() {
        return '#989898'
      }
    },
    isDesktop: {
      type: Boolean,
      default() {
        return true
      }
    }
  },
  methods: {
    showElem(elemId) {
      if (this.isDesktop) {
        const elem = $('#' + elemId)
        if (elem.length) {
          if (elem[0].scrollWidth > elem[0].clientWidth) {
            return 'display-block'
          } else {
            return 'display-none'
          }
        }


      } else {
        return 'display-none'
      }

    },
    showHandler(dir, elem) {
      const parentEl = elem.currentTarget.parentElement

      if (parentEl) {
        const scrollWidth = parentEl.scrollWidth
        const clientWidth = parentEl.clientWidth
        const scrollLeft = parentEl.scrollLeft
        const c = $('#' + parentEl?.getAttribute("id"))
        const leftPos = c.scrollLeft()
        const prev = c.children('.trends-arrows-right')
        const next = c.children('.trends-arrows-left')
        if ((scrollWidth - clientWidth + scrollLeft) < 300) {
          next?.addClass('display-none')
          next?.removeClass('display-block')
        }
        if (-scrollLeft < 300) {
          prev?.addClass('display-none')
          prev?.removeClass('display-block')
        }
        if (dir === 'left') {
          prev?.removeClass('display-none')
          prev?.addClass('display-block')
          c.animate({scrollLeft: leftPos - 300}, 500);
        } else {
          next?.removeClass('display-none')
          next?.addClass('display-block')
          c.animate({scrollLeft: leftPos + 300}, 500);
        }

      }
    },
    onRemoveSearchHistory() {
      localStorage.removeItem('my_searches')
      this.my_searches = []
    },
  },
  watch: {
    my_searches: {
      deep: true,
      handler(value) {
        let intMySearches = [];
        if(Array.isArray(value)){
          value.forEach((v)=>{
            if(this.q !== v){
              intMySearches.push(v)
            }
          })
        }
        this.intMySearches = intMySearches;
      }
    }
  },
  mounted() {
    const old_searches = localStorage.getItem('my_searches')
    let s = []
    if (old_searches) {
      s = JSON.parse(old_searches)
    }
    const url = new URL(window.location);
    if (url.searchParams.has('q')) {
      let q = url.searchParams.get('q');
      if (!s.includes(q)) {
        s.push(q)
      }
    }
    localStorage.setItem('my_searches', JSON.stringify(s))
    this.my_searches = s
  }
}

</script>


<style lang="scss" scoped>


.desktop-search-bar .it, .tablet-search-bar .it, .mobile-search-bar .it {
  font-size: 18px;
  color: rgb(152, 152, 152);
}

.it-trash-bin {
  font-size: 20px !important;
}

.it-external-link-outline-icon {
  font-size: 16px !important;
}

.display-block {
  display: block !important;
}

.display-none {
  display: none !important;
}

.custom-font-icon {
  font-size: 12px;
  width: max-content
}

.item-row a {
  white-space: nowrap;
  margin: 0 0.25rem
}

.item-row {
  border: 1px solid #e0e0e2;
  border-radius: 10rem;
  height: 40px;
  padding: 0.5rem;
  width: max-content;
  min-width: max-content;
  margin-left: 0.25rem;
}

.custom-divider {
  height: 1px;
  background: #e0e0e2;
  width: 100%;
}

.custom-input span {
  opacity: 0.7;
}

.custom-search-input input:focus {
  outline: none;
  box-shadow: none;
}

.display-flex {
  display: flex;
}

.trash {
  position: absolute;
  top: 2px;
  left: 10px;
  cursor: pointer;
}

.inline-flex {
  display: inline-flex;
}

.trends-arrows-left {
  left: 0;
}

.trends-arrows-right {
  right: 0;
}

.trends-arrows {

  top: 0.5rem;
  cursor: pointer;
  height: 40px;
  width: 40px;
  justify-content: center;
  position: absolute;
  background: #ffffff;
  border: 1px solid #e0e0e2;
  border-radius: 50%;
}

.dir-ltr {
  direction: rtl;
}

.trends {
  margin: 1rem 0 0 1rem;
  border-top: 1px solid #e0e0e2;
  scroll-behavior: smooth;
}

.trends-row {
  display: flex;
  flex-direction: row;
}

.text-black {
  color: #212529;
}

.text-blue {
  color: #19bfd3;
}

.text-gray {
  color: #81858b;
}

.text-red {
  color: #ff333c;
}

.font-md {
  font-size: 1rem;
}
</style>
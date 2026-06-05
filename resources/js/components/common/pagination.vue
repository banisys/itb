<template>
  <div :class="css.containerBoxClass">
    <div v-if="paginationData && paginationData.last_page > 1" :class="css.wrapperMainBoxClass">
      <div :class="css.mainBoxClass">
        <a @click="!isOnFirstPage ? loadPage(paginationData.current_page-1) : false"
           :class="['btn-nav', css.linkClass, isOnFirstPage ? css.disabledClass : '']">
          <i v-if="css.icons.next != ''" :class="[css.icons.prev]"></i>
          <span v-else>&nbsp;&lsaquo;</span>
        </a>
        <template v-if="notEnoughPages">
          <template v-for="n in totalPage">
            <a @click="loadPage(n)"
               :class="[css.pageClass, isCurrentPage(n) ? css.activeClass : '']"
               v-html="n">
            </a>
          </template>
        </template>
        <template v-else>
            <template v-if="onEachSide > 1 && paginationData.current_page>(onEachSide*2)-1 || onEachSide === 1 && paginationData.current_page>(onEachSide*2)">
                <a @click="loadPage(1)"
                   :class="[css.pageClass]"
                   v-html="1">
                </a>
                <span v-if="paginationData.current_page>(onEachSide*2)-1">
                    ...
                </span>
            </template>
          <template v-for="n in windowSize">
            <a @click="loadPage(windowStart+n-1)"
               :class="[css.pageClass, isCurrentPage(windowStart+n-1) ? css.activeClass : '']"
               v-html="windowStart+n-1">
            </a>
          </template>
            <template v-if="onEachSide > 1  && paginationData.current_page<=paginationData.last_page - (onEachSide*2 - 1) || onEachSide ===1 && paginationData.current_page<=paginationData.last_page - (onEachSide*2)">
               <span>
                    ...
               </span>
                <a
                    @click="loadPage(paginationData.last_page)"
                    :class="[css.pageClass]"
                    v-html="paginationData.last_page">
                </a>
            </template>
        </template>
        <a @click="!isOnLastPage ? loadPage( paginationData.current_page+1) : false"
           :class="['btn-nav', css.linkClass, isOnLastPage ? css.disabledClass : '']">
          <i v-if="css.icons.next != ''" :class="[css.icons.next]"></i>
          <span v-else>&rsaquo;&nbsp;</span>
        </a>
      </div>
    </div>
    <!--<div :class="css.wrapperInfoBoxClass" v-if="paginationData">-->
    <!--<div :class="css.infoBoxClass">-->
    <!--{{paginationData.total}}-->
    <!--مورد یافت شد-->
    <!--</div>-->
    <!--</div>-->
  </div>
</template>

<script>
export default {
  props: {
    css: {
      type: Object,
      default() {
        return {
          wrapperClass: 'ui right floated pagination menu',
          activeClass: 'active large',
          disabledClass: 'disabled',
          pageClass: 'item',
          linkClass: 'icon item',
          paginationClass: 'ui bottom attached segment grid',
          paginationInfoClass: 'left floated left aligned six wide column',
          dropdownClass: 'ui search dropdown',
          icons: {
            first: 'angle double left icon',
            prev: 'left chevron icon',
            next: 'right chevron icon',
            last: 'angle double right icon',
          }
        }
      }
    },
    onEachSide: {
      type: Number,
      default() {
        return 2
      }
    },
    paginationData: {
      type: [Object],
      default() {
        return {}
      }
    },
  },
  data: function () {
    return {
      eventPrefix: 'pagination:',
    }
  },
  computed: {
    totalPage() {
      return this.paginationData === null
          ? 0
          : this.paginationData.last_page
    },
    isOnFirstPage() {
      return this.paginationData === null
          ? false
          : this.paginationData.current_page === 1
    },
    isOnLastPage() {
      return this.paginationData === null
          ? false
          : this.paginationData.current_page === this.paginationData.last_page
    },
    notEnoughPages() {
      return this.totalPage < (this.onEachSide * 2) + 4
    },
    windowSize() {
      return this.onEachSide * 2 + 1;
    },
    windowStart() {
      if (!this.paginationData || this.paginationData.current_page <= this.onEachSide) {
        return 1
      } else if (this.paginationData.current_page >= (this.totalPage - this.onEachSide)) {
        return this.totalPage - this.onEachSide * 2
      }

      return this.paginationData.current_page - this.onEachSide
    },
  },
  methods: {
    loadPage(page) {
      this.$emit(this.eventPrefix + 'change-page', page)
      $("html, body").animate({
        scrollTop: 0
      }, "slow");
    },
    isCurrentPage(page) {
      return page === this.paginationData.current_page
    },
    setPaginationData(paginationData) {
      this.paginationData = paginationData
    },
    resetData() {
      this.paginationData = null
    }
  }
}
</script>

<style lang="scss" scoped>
a {
  text-decoration: unset;
  color: black;
}

.pagination-container {
  padding: 30px 0;
  position: relative;
  margin: auto;
}

.pagination-main-box {
  width: max-content;
  height: 40px;
  font-size: 14px;
  line-height: 40px;
  border-radius: 2px;
  justify-content: center;
  align-items: center;
  display: flex;
  border: 1px solid #ededed;
  margin: auto;
}

.pagination-info-box {
  font-size: 14px;
  font-weight: 500;
  font-stretch: normal;
  font-style: normal;
  line-height: normal;
  letter-spacing: normal;
  text-align: center;
  color: #585858;
  min-width: 130px;
  width: max-content;
  height: 40px;
  border-radius: 5px;
  box-shadow: 0 10px 20px 0 rgba(0, 0, 0, 0.05);
  background-color: #fff;
  justify-content: center;
  align-items: center;
  display: flex;
  border: 1px solid #ededed;
  padding: 5px 10px;
}

@media (min-width: 788px) {
  .pagination-info-box {
    position: absolute;
    left: 0;
    top: 0;
  }
}

@media (max-width: 788px) {
  .pagination-info-box {
    margin: 15px auto 15px auto;
  }
}

@media (max-width: 768px) {
  .brand-column-title, .brand-column-body {
    display: none;
  }

  .pricing-text-box {
    display: none !important;
  }

  .changing-price-box, .recording-price-box {
    width: max-content !important;
  }
}

.disabled-pagination-arrow-box {
  background-color: #ededed;
}

.active-pagination-number-box {
  background-color: white;
  color: #ce1d24 !important;
}

.pagination-btn {
  cursor: pointer;
  display: flex;
  justify-content: center;
  align-items: center;
  min-width: 30px;
  width: max-content;
  height: 30px;
  margin: 0 5px;
  font-size: 1rem;
}

.pagination-number-box {
  /*border-radius: 50%;*/
}

.pagination-arrow-box:hover {
  background-color: #ededed;
}

.pagination-arrow-box {
  font-size: 1.1rem;
  border-radius: 2px;
}
</style>

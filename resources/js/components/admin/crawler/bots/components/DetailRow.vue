<template>
  <div class="card bg-secondary detail-row">
    <div class="card-body">
      <div class="row mt-4">
        <div class="col-12">
          <label>تنظیمات درایور</label>
          <div class="row text-right" dir="rtl">
            <div class="col-lg-4">
              <div class="form-group">
                <label>website-type</label>
                <div class="form-control ltr">
                  {{ params.is_csr }}
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label>useragent</label>
                <div class="form-control ltr">
                  {{ params.user_agent }}
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label>window-width</label>
                <div class="form-control ltr">
                  {{ params.window_width }}
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label>window-height</label>
                <div class="form-control ltr">
                  {{ params.window_height }}
                </div>
              </div>
            </div>
            <div class="col-lg-4 text-right">
              <div class="form-group">
                <label>waited-xpath</label>
                <div class="form-control ltr">
                  {{ params.waited_xpath }}
                </div>
              </div>
            </div>
            <div class="col-lg-4 text-right">
              <div class="form-group">
                <label>timeout</label>
                <div class="form-control ltr">
                  {{ params.timeout }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-12">
          <label>تنظیمات سلکتور دسته بندی</label>
          <div class="row text-right" dir="rtl">
            <div class="col-12">
              <div class="form-group">
                <label>selector</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.selector }}
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 mt-4">
          <label>تنظیمات سلکتور محصولات دسته بندی</label>
          <div class="row text-right" dir="rtl">
            <div class="col-lg-3">
              <div class="form-group">
                <label>box</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.product.box }}
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>image</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.product.image }}
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>link</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.product.link }}
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>title</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.product.title }}
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>price</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.product.price }}
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>next-page</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.product.next_page }}
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>pagination-pattern</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.product.pagination_pattern }}
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>xpath404</label>
                <div class="form-control ltr">
                  {{ params.selectors.category.product.xpath404 }}
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 mt-4">
          <label>تنظیمات سلکتور قیمت در صفحه محصول</label>
          <div class="row">
            <div class="col-12 mt-2">
              <label dir="ltr">(element) تنظیمات</label>
              <div class="row text-right" dir="ltr">
                <div class="col-6">
                  <div class="form-group">
                    <label>selector</label>
                    <div class="form-control ltr">
                      {{ params.selectors.price.element.selector }}
                    </div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="form-group">
                    <label>xpath</label>
                    <div class="form-control ltr">
                      {{ params.selectors.price.element.xpath }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12 mt-2">
              <label dir="ltr">(json_keys) تنظیمات</label>
              <div class="row text-right" dir="ltr">
                <div class="col-6">
                  <div class="form-group">
                    <label>key</label>
                    <div class="form-control ltr">
                      {{ params.selectors.price.json_keys.key }}
                    </div>
                  </div>
                </div>
                <div class="col-6">
                  <div class="form-group">
                    <label>type</label>
                    <div class="form-control ltr">
                      {{ params.selectors.price.json_keys.type }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-lg-4">
          <div class="form-group">
            <label>مرحله</label>
            <div class="form-control ltr">
              {{ params.stage }}
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>وضعیت</label>
            <div class="form-control ltr">
              {{ params.status }}
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>واحد پول</label>
            <div class="form-control ltr">
              {{ params.currency }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'bot-detail-row',
  props: {
    rowData: {
      type: Object,
      required: true
    },
    rowIndex: {
      type: Number
    }
  },
  computed: {
    params() {
      return this.rowData.params;
    }
  },
}
</script>

<style scoped>
.form-control {
  min-height: 40px;
  height: max-content;
}

.detail-row::before {
  display: none !important;
}
</style>

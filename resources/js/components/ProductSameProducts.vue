<template>
  <div class="shadow-sm bg-white rounded psp" id="same-products">
    <h5 class="psp-ti">{{ title }}</h5>
    <div class="psp-bo">
      <div v-for="product in products" class="psp-pr">
        <a :href="product.link" target="_blank">
          <picture>
            <source :srcset="makeSourceset(product.image, 'small_webp')"
                    type="image/webp">
            <source :srcset="makeSourceset(product.image, 'small')"
                    type="image/jpg">

            <img v-if="product.image" :src="product.image['url']['small']"
                 class="psp-im"
                 :alt="product.name" :title="product.name"
                 width="164" height="150">
          </picture>
        </a>
        <div class="psp-de">
          <div class="psp-na"><a :href="product.link" target="_blank">{{ product.name }}</a></div>
          <div class="psp-pc">
            <span class="psp-prc num-fa">{{ product.price.toLocaleString() }}</span>
            <span class="text-sm text-secondary">تومان</span>
          </div>
          <div class="psp-co num-fa">
            <i class="it it-store"></i>
            <span>{{ product.sellers_count }} فروشگاه</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  name: "product-same-products",
  props: {
    title: {
      type: String,
      default() {
        return 'کالاهای مشابه';
      }
    },
    products: {
      type: Array,
      default() {
        return [];
      }
    }
  },
  methods: {
    makeSourceset(image, size) {
      return image.url[size] + ', ' + image.url[size + '_1_5x'] + ' 1.5x, ' + image.url[size + '_2x'] + ' 2x';
    }
  }
}
</script>
<style scoped>

/** im **/
@media (max-width: 359px) {
  .psp-pr {
    min-width: 90%;
    border: 1px solid #eeeeee;
    border-radius: 5px;
    margin-left: 10px;
  }
}

/** tm **/
@media (min-width: 360px) and (max-width: 575px) {
  .psp-pr {
    min-width: 89%;
    border: 1px solid #eeeeee;
    border-radius: 5px;
    margin-left: 10px;
  }
}

/** sm **/
@media (min-width: 576px) and (max-width: 767px) {
  .psp-pr {
    min-width: 88%;
    border: 1px solid #eeeeee;
    border-radius: 5px;
    margin-left: 10px;
  }
}

/** md **/
@media (min-width: 768px) and (max-width: 991px) {
  .psp-pr {
    min-width: 47%;
    border: 1px solid #eeeeee;
    border-radius: 5px;
    margin-left: 10px;
  }
}

.psp {
  padding: 10px;
}

.psp-ti {
  padding: 0 0 8px 0;
  border-bottom: 1px solid #eee;
  font-size: 16px;
}

.psp-bo {
  display: flex;
  overflow-x: auto;
}

.psp-pr {
  width: 33.33%;
  display: flex;
  padding: 0 5px;
}

.psp-de {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  margin-right: 16px;
  font-size: 90%;
}

.psp-na {
  font-weight: 500;
  width: 100%;
}

.psp-na a {
  color: #646464;
}

.psp-pc {
  width: 100%;
}

.psp-prc {
  font-weight: bold;
  font-size: 19px;
}

.psp-co {
  display: flex;
  align-items: center;
  color: #888888;
  width: 100%;
  line-height: 30px;
}

.psp-co .it {
  margin-left: 5px;
}


</style>

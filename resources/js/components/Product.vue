<template>
  <div>
    <!--        <script v-if="faqs_json_data" type="application/ld+json" v-text="faqs_json_data"></script>-->
    <!--        <script v-if="json_data" type="application/ld+json" v-text="json_data"></script>-->
  </div>
</template>
<script>
import behaviorMixin from "./site/search/components/behaviorMixin";

export default {
  name: "product",
  mixins: [behaviorMixin],
  components: {},
  data() {
    return {
      faqs_json_data: null,
      json_data: null,
      sort_field: 'updated_timestamp',
      direction: 'desc',
    };
  },
  props: {
    product: {
      type: Object,
      required: true
    },
    brand: {
      type: Object,
      required: true
    },
    images: {
      type: Array,
      default() {
        return [];
      }
    }
  },
  methods: {
    load_faqs_json_data() {
      let self = this;

      let result = null;
      if (self.$root.faqs.length) {
        result = {
          '@context': 'https://schema.org',
          '@type': 'FAQPage',
          'mainEntity': []
        };

        self.$root.faqs.forEach(function (faq) {
          result['mainEntity'].push({
            '@type': 'Question',
            'name': faq.question,
            'acceptedAnswer': {
              '@type': 'Answer',
              'text': faq.answer
            }
          });
        });
      }

      return result;
    },
    load_json_data() {
      let self = this;

      //console.log( self.$root.online_prices);
      //console.log( self.$root.offline_prices);

      let result = {
        '@context': 'http://schema.org',
        '@type': 'Product',
        'description': self.product.meta_description,
        'name': self.product.name,
        'alternateName': self.product.title,
        'sku': self.product.id,
        'brand': {
          '@type': 'Brand',
          'name': self.brand.name
        },
      };

      // mpn
      if (self.product.part_number) {
        result.mpn = self.product.part_number;
      }

      // image
      if (self.images.length) {
        result.image = [];

        self.images.forEach(function (image) {
          result.image.push(image.url['original']);
        });
      }

      // offers
      if (!self.$root.old && !self.$root.last_price) {
        let offer;
        let all_prices = self.$root.online_prices.length ? self.$root.online_prices : self.$root.offline_prices;
        if (all_prices.length) {
          result.offers = {
            '@type': 'AggregateOffer',
            'lowPrice': self.$root.min_price * 10,
            'highPrice': self.$root.max_price * 10,
            'priceCurrency': 'IRR',
            'itemCondition': 'https://schema.org/NewCondition',
            'availability': 'https://schema.org/' + (self.$root.old ? 'OutOfStock' : 'InStock'),
            'offerCount': all_prices.length,
            'priceValidUntil': self.$root.prices_valid_until
          };

          if (all_prices.length) {
            result.offers.offers = [];

            all_prices.forEach(function (price) {
              offer = {
                '@type': 'Offer',
                'price': price.amount * 10,
                'priceCurrency': 'IRR',
                'name': price.store,
                'itemCondition': 'http://schema.org/NewCondition',
                'availability': 'http://schema.org/InStock',
                'url': self.$root.siteUrl + 'p_' + self.product.id + '.aspx',
              };

              result.offers.offers.push(offer);
            });
          }
        }
      } else {
        result.offers = {
          "@type": "Offer",
          "availability": "https://schema.org/OutOfStock",
          "price": self.$root.last_price * 10,
          "priceCurrency": "IRR",
          'url': self.$root.siteUrl + 'p_' + self.product.id + '.aspx',
        };
      }

      // review
      if (self.$root.comments.length) {
        // rating
        result.aggregateRating = {
          '@type': 'AggregateRating',
          'ratingValue': self.product.users_score_average,
          'ratingCount': self.product.users_score_count
        };

        result.review = [];
        self.$root.comments.forEach(function (comment) {
          result.review.push({
            '@type': 'Review',
            'author': {
              '@type': 'Person',
              'name': comment.name,
              'datePublished': comment.date_en,
              'reviewRating': {
                '@type': 'Rating',
                'bestRating': '5',
                'ratingValue': comment.score,
                'worstRating': '0'
              },
            },
            'description': comment.text,
          });
        });
      }

      return result;
    },
    fetch() {
      // lazy = 1
      axios['get'](this.$root.siteUrl + 'p_' + this.product.id + '.aspx?ctrl=ajax&lazy=1')
          .then((response) => {
            this.$root.prices_snapshot = response.data.prices_snapshot;
            this.$root.online_prices = response.data.online_prices;
            this.$root.real_time = response.data.real_time;
            this.$root.offline_prices = response.data.offline_prices;
            this.$root.comments = response.data.comments;
            this.$root.min_price = response.data.min_price;
            this.$root.max_price = response.data.max_price;
            this.$root.is_favorite = response.data.is_favorite;
            this.$root.must_announce = response.data.must_announce;
            this.$root.user = response.data.user;
            this.$root.faqs = response.data.faqs;
            this.$root.old = response.data.old;
            this.$root.role = response.data.role;
            this.$root.prices_valid_until = response.data.prices_valid_until;
            this.$root.price = response.data.price;
            this.$root.last_price = response.data.last_price;
            this.$root.lazy1_loaded = true;
            // lazy = 4
            if (response.data.old) {
              axios['get'](this.$root.siteUrl + 'p_' + this.product.id + '.aspx?ctrl=ajax&lazy=4')
                  .then((response) => {
                    this.$root.same_products = response.data.same_products;
                    this.$root.lazy4_loaded = true;
                  });
            }
          });
      // lazy = 2
      axios['get'](this.$root.siteUrl + 'p_' + this.product.id + '.aspx?ctrl=ajax&lazy=2')
          .then((response) => {
            this.$root.related_top_products = response.data.related_top_products;
            this.$root.banners = response.data.banners;
            this.$root.it_takhfif = response.data.it_takhfif;
            this.$root.lazy2_loaded = true;
          });
    },
  },
  mounted() {
    this.$root.$on('sort-prices', function (data) {
      console.log('here')
      this.$root.sort_field = data.sort_field
      this.$root.direction = data.direction
      let direction = data.direction
      let sort_field = data.sort_field
      if (direction === 'asc') {
        this.$root['online_prices'].sort((a, b) => (a[sort_field] > b[sort_field]) ? 1 : ((b[sort_field] > a[sort_field]) ? -1 : 0));
        this.$root['offline_prices'].sort((a, b) => (a[sort_field] > b[sort_field]) ? 1 : ((b[sort_field] > a[sort_field]) ? -1 : 0));
      } else {
        this.$root['online_prices'].sort((a, b) => (a[sort_field] < b[sort_field]) ? 1 : ((b[sort_field] < a[sort_field]) ? -1 : 0));
        this.$root['offline_prices'].sort((a, b) => (a[sort_field] < b[sort_field]) ? 1 : ((b[sort_field] < a[sort_field]) ? -1 : 0));
      }
    })
    // window.P = this;
    this.fetch();
  }
}
</script>
<style scoped>

</style>

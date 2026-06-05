<template>
  <div>
    <script v-if="faqs_json_data" type="application/ld+json" v-text="faqs_json_data"></script>
  </div>
</template>

<script>
export default {
  name: "SiteFaqData",
  data() {
    return {
      faqs_json_data: null
    }
  },
  props: {
    'faqs': {
      type: Array,
      required: true
    }
  },
  methods: {
    load_faqs_json_data() {
      let result = null;
      if (this.faqs.length) {
        result = {
          '@context': 'https://schema.org',
          '@type': 'FAQPage',
          'mainEntity': []
        };

        this.faqs.forEach(function (faq) {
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
  },
  mounted() {
    this.faqs_json_data = this.load_faqs_json_data();
  }
}
</script>

<style scoped>

</style>
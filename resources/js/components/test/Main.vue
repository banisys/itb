<template>
    <div>
        Main
        <slot name="all">
            <slot :prices="result.prices" :comments="result.comments"></slot>
        </slot>
    </div>
</template>

<script>
export default {
    name: "test-main",
    data() {
        return {
            result: {
                prices: [],
                comments: [],
                faqs: [],
            }
        };
    },
    methods: {
        fetch() {
            let self = this;
            self.result.faqs = { "@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [ { "@type": "Question", "name": "چه کارتریجی برای پرینتر کانن MF3010 می توان استفاده کرد؟", "acceptedAnswer": { "@type": "Answer", "text": "برای پرینتر لیزری Canon MF3010 می توانید از کارتریج شماره 725 کانن استفاده کنید." } } , { "@type": "Question", "name": "کارتریج پرینتر لیزری i-SENSYS MF3010 کانن ماهانه چند برگ را پرینت می کند؟", "acceptedAnswer": { "@type": "Answer", "text": "به طور متوسط امکان چاپ 1600 برگ توسط تونر کارتریج پرینتر لیزری کانن MF3010 وجود دارد ولی به این نکته نیز دقت داشته باشید که هر چه محتوای رنگی در صفحه بیشتر باشد، این تعداد کمتر خواهد شد." } } , { "@type": "Question", "name": "پرینتر Canon MF3010 از چه ویندوزهایی پشتیبانی می کند؟", "acceptedAnswer": { "@type": "Answer", "text": "استفاده از پرینتر MF3010 کانن برای ویندوز های 32 بیتی قابل استفاده می باشد." } } , { "@type": "Question", "name": "آیا پرینتر کانن MF3010 را می توانیم برای سیستم عامل های مک استفاده کنیم؟", "acceptedAnswer": { "@type": "Answer", "text": "بله، این پرینتر لیزری کانن علاوه بر پشتیبانی از سیستم عامل ویندوز، با سیستم عامل Mac OS X نیز سازگاری دارد." } } , { "@type": "Question", "name": "از چه نوع کاغذی می توانیم برای پرینتر لیزری Canon i-SENSYS MF3010 استفاده کنیم؟", "acceptedAnswer": { "@type": "Answer", "text": "برای پرینتر لیزری Canon i-SENSYS MF3010 می توانید از کاغذهای Plain Paper, Heavy, Bond Paper, Label, Small Document , Monarch, ISO-C5 و ISO-B5 استفاده کنید." } } , { "@type": "Question", "name": "آیا پرینتر لیزری i-SENSYS امکان چاپ رنگی را دارد؟", "acceptedAnswer": { "@type": "Answer", "text": "خیر، این مدل از پرینتر کانن فقط قابلیت چاپ اسناد با رنگ مشکی را دارا می باشد." } } , { "@type": "Question", "name": "سرعت چاپ در پرینتر MF3010 چقدر می باشد؟", "acceptedAnswer": { "@type": "Answer", "text": "کاربر می تواند با استفاده از پرینتر لیزری MF3010 کانن در هر دقیقه 18 برگ سیاه و سفید یک رو را چاپ کند." } } ] };
            self.result.comments = [];
            self.result.prices = [];
        },
    },
    mounted() {
        let self = this;

        window.setTimeout(function () {
            self.fetch();
        }, 2000);
    }
}
</script>

<style scoped>

</style>
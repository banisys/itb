<template>
    <div class="header-logo-desktop">
        <a :href="$root.siteUrl">
            <picture>
                <source :srcset="webp" type="image/webp">
                <source :srcset="png" type="image/png">
                <img
                    :src="simple"
                    :srcset="png"
                    loading="lazy"
                    :width="desktop ? d.w : m.w" :height="desktop ? d.h : m.h"
                    alt="آی تی بازار" title="آی تی بازار"/>
            </picture>
        </a>
    </div>
</template>
<script>

export default {
    name: 'logo',
    data() {
        let self = this;

        return {
            pre: self.$root.siteUrl + 'dist/images/itbazar-logo/itbazar.com-logo-black-',
            d: {
                w: '121',
                h: '57',
            },
            m: {
                w: '79',
                h: '37',
            },
            src: {
                webp: ['.webp', '-1-5x.webp 1.5x', '-2x.webp 2x'],
                png: ['.png', '-1-5x.png 1.5x', '-2x.png 2x'],
            },
        }
    },
    props: {
        desktop: {
            type: Boolean,
            default() {
                return false;
            }
        }
    },
    computed: {
        webp() {
            return this.getSrc('webp');
        },
        png() {
            return this.getSrc('png');
        },
        simple() {
            return this.pre + this.src.png[0];
        }
    },
    methods: {
        getSrc(type) {
            let res = [];
            let self = this;

            this.src[type].forEach(function (el) {
                res.push(self.pre + (self.desktop ? (self.d.w + 'x' + self.d.h) : (self.m.w + 'x' + self.m.h)) + el);
            });
            return res.join(', ');
        }
    }
}
</script>



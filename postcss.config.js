const postCssPurge = require('@fullhuman/postcss-purgecss');

module.exports = {
    plugins: [
        postCssPurge({
            safelist: [
                /mce-/,
                /multiselect/,
                /modal/,
                /swal2/,
                /swal2-/,
                /cr/,
                /cropper/,
                /line-/,
                /point-/,
                /leaflet-/,
                /vs__/,
                /vs--/,
                /radial-/,
                /vue-/,
                /hooper/,
                /is-/,
                /dropdown-menu-desktop/,
                /fa-/,
                /vpd-/,
                /category-brand-prices/,
                /category-products/,
                /category-brand-products/,
                /toast/,
                /city-sellers/,
                /back2Top/,
                /mvp-site/,
                /alert-/,
                /pt-lg-5/,
                /p-lg-5/,
                /mt-lg-5/,
                /px-lg-5/,
                /pl-lg-5/,
                /pr-lg-5/,
                /px-5/,
                /wp-caption-text/,
                /aligncenter/,
                /oxy-howto-/,
                /wp-feature-image/,
                /laravel-footer/,
                /my-carousel/,
                /swagger-/,
                /wp-block-image/,
            ],
            contentFunction: (sourceInputFile) => {
                const vuePath = /\.vue(\?.+)?$/;
                if (vuePath.test(sourceInputFile)) {
                    return [sourceInputFile.replace(vuePath, '.vue')];
                }
                return ['resources/js/**/*.vue', 'resources/views/**/*.blade.php'];
            },
        }),
    ],
};
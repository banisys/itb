<template>
    <div class="map-sizing" dir="ltr" style="position: relative;">
        <template v-if="showMap">
            <l-map style="border-radius: 10px" ref="map" class="bg-white map-sizing" :bounds="bounds"
                   :max-bounds="maxBounds"
                   :options="mapOptions">
                <l-tile-layer :url="url"></l-tile-layer>
            </l-map>
        </template>

        <div class="d-flex justify-content-center align-items-center" v-if="!flagLocation" style="width: 100%;height: 100%;background: rgba(0, 0, 0, 0.542);position: absolute;top: 0;left: 0;z-index: 990;
      border-radius: 10px;">
            <h1 style="color: white;">
                هیچ موقعیت مکانی ثبت نشده است
            </h1>
        </div>

        <div class="d-flex justify-content-center align-items-center" v-if="flagWaiting" style="width: 100%;height: 100%;background: rgb(255, 255, 255);position: absolute;top: 0;left: 0;z-index: 990;
      border-radius: 10px;">
            <div class="loader"></div>
        </div>
    </div>
</template>

<script>
import L from "leaflet";
import {
    LMap,
    LTileLayer,
    LMarker,
    LPopup,
    LTooltip,
    LFeatureGroup,
    LIcon,
    LControl,
} from "vue2-leaflet";
import "leaflet";
import "leaflet/dist/leaflet.css";
import {latLng, latLngBounds} from "leaflet";
import SellersDataMixin from "./SellersDataMixin.vue";
import "leaflet.markercluster/dist/MarkerCluster.css";
import "leaflet.markercluster/dist/leaflet.markercluster.js";

export default {
    mixins: [SellersDataMixin],
    name: "SellersMap",
    components: {
        LMap,
        LTileLayer,
        LMarker,
        LPopup,
        LTooltip,
        LFeatureGroup,
        LIcon,
        LControl,
    },
    data() {
        return {
            type: "map",
            center: latLng(32.704, 54.338),
            bounds: latLngBounds([
                [39.7695, 44.0085],
                [24.929, 63.243]
            ]),
            maxBounds: latLngBounds([
                [39.7695, 44.0085],
                [24.929, 63.243]
            ]),
            url: "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
            mapOptions: {
                zoomSnap: 0,
                attributionControl: false,
            },
            attribution:
                '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors',
            withPopup: latLng(47.41322, -1.219482),
            withTooltip: latLng(47.41422, -1.250482),
            currentZoom: 11.5,
            currentCenter: latLng(47.41322, -1.219482),
            showParagraph: false,
            showMap: true,
            minZoom: window.innerWidth > 1199 ? 5.6 : 4.3,
            markers: null,
            flagLocation: true,
            flagWaiting: true,
            finalConnections: [],
            defaultConnections: {
                mobile: {
                    title: 'موبایل',
                    icon: 'mobile',
                    link: true,
                    color: '#1a73e8',
                    value: null,
                    show: 'value',
                    dir: 'ltr',
                    tel: true
                },
                website: {
                    title: 'وبسایت',
                    icon: 'website',
                    link: true,
                    color: '#1a73e8',
                    value: null,
                    show: 'value',
                    dir: 'ltr'
                },
                instagram: {
                    title: 'اینستاگرام',
                    icon: 'instagram',
                    link: true,
                    color: '#FD1D1D',
                    value: null,
                    show: 'value',
                    dir: 'ltr'
                },
                linkedin: {
                    title: 'لینکدین',
                    icon: 'linkedin',
                    link: true,
                    color: '#0e76a8',
                    value: null,
                    show: 'value',
                    dir: 'ltr'
                },
                telegram: {
                    title: 'تلگرام',
                    icon: 'telegram',
                    link: true,
                    color: '#229ED9',
                    value: null,
                    show: 'value',
                    dir: 'ltr'
                },
                tel: {
                    title: 'تلفن',
                    icon: 'phone-2',
                    link: false,
                    color: '#1a73e8',//temp
                    value: null,
                    show: 'value',
                    dir: 'ltr'
                },
                fax: {
                    title: 'فکس',
                    icon: 'fax',
                    link: false,
                    color: '#800080',//temp
                    value: null,
                    show: 'value',
                    dir: 'ltr'
                },
                manager_name: {
                    title: 'مدیر',
                    icon: 'user-icon',
                    link: false,
                    color: '#1a73e8',
                    value: null,
                    show: 'title-value',
                    dir: 'rtl'
                },
                operator_name: {
                    title: 'مسئول',
                    icon: 'user-icon',
                    link: false,
                    color: '#1a73e8',
                    value: null,
                    show: 'title-value',
                    dir: 'rtl'
                },
                manager_email: {
                    title: 'ایمیل مدیر',
                    icon: 'email',
                    link: false,
                    color: '#08851b',
                    value: null,
                    show: 'title-value',
                    dir: 'rtl',
                    email: true
                },
                operator_email: {
                    title: 'ایمیل مسئول',
                    icon: 'email',
                    link: false,
                    color: '#08851b',
                    value: null,
                    show: 'title-value',
                    dir: 'rtl',
                    email: true
                },
                city: {
                    title: 'شهر',
                    icon: 'sales-location',
                    link: false,
                    color: '#dc3545',
                    value: null,
                    show: 'title-value',
                    dir: 'rtl'
                },
                address: {
                    title: 'آدرس',
                    icon: 'location',
                    link: false,
                    color: '#dc3545',
                    value: null,
                    show: 'title-value',
                    dir: 'rtl'
                }
            },
        };
    },
    methods: {
        onEachFeature(feature, layer) {
            let popupContent = `
    <form class="popup-form">
      <div class="form-group">
        <label class="mb-0" for="comment">Comment:</label>
        <textarea class="form-control" rows="4" class="comment">${feature.properties.id}</textarea>
      </div>
      <div class="d-flex">
        <button class="btn btn-outline-info btn-sm">Save</button>
        <button class="delete-button btn btn-outline-danger btn-sm ml-auto">
           Delete
        </button>
      </div>
    </form>
    `;

            if (feature.properties && feature.properties.popupContent) {
                popupContent += feature.properties.popupContent;
            }

            layer.bindPopup(popupContent).on("popupopen", () => {
                $(".delete-button").on("click", (e) => {
                    e.preventDefault();
                    alert(`now delete layer with id ${feature.properties.id}`);
                });
            });
        },
        setGroups(sellers, fitBounds = false) {
            let self = this;
            const map = this.$refs.map.mapObject;

            if (this.markers) map.removeLayer(this.markers);

            if (sellers && sellers.length) {
                let addressPoints = [];
                sellers.forEach((i) => {
                    addressPoints.push([i.lat, i.lon, i.store_name, i.url]);
                })

                let markers = L.markerClusterGroup();
                for (let i = 0; i < addressPoints.length; i++) {
                    let a = addressPoints[i];
                    let title = a[2];
                    let marker = L.marker(new L.LatLng(a[0], a[1]), {
                        title: title,
                    });

                    let popup = `<span class="popup-title cursor-pointer">${title}</span>`;
                    marker.bindPopup(popup).on("popupopen", () => {
                        $(".popup-title").on("click", async e => {

                            e.preventDefault();
                            window.open(self.$root.siteUrl + a[3], '_blank');

                        })
                    })

                    markers.addLayer(marker);
                }
                this.markers = markers
                map.addLayer(markers)

                if (fitBounds) {
                    map.fitBounds(markers.getBounds())

                    setTimeout(() => {
                        map.setZoom(map.getZoom() - 0.4)
                        this.flagWaiting = false
                    }, 500)
                }

            }
        },
        zoomUpdate(zoom) {
            this.currentZoom = zoom;
        },
        centerUpdate(center) {
            this.currentCenter = center;
        },
        showLongText() {
            this.showParagraph = !this.showParagraph;
        },
        innerClick() {
            if (this.sellers.length === 1) {
                window.open(this.sellers[0].url, "_blank");
            }
        },
    },
    mounted() {
        setTimeout(() => {
            this.flagWaiting = false
        }, 1000);
        L.Icon.Default.imagePath = this.$root.siteUrl + 'dist/images/';
    }
};
</script>

<style>
.leaflet-top {
    z-index: 900;
}

.leaflet-popup-content {
    font-family: "IRANSansFA", serif;
}

.marker-cluster div {
    font-family: "IRANSansFA", serif !important;
}

.marker-cluster-small {
    background-color: rgba(181, 226, 140, 0.6);
}

.marker-cluster-small div {
    background-color: rgba(110, 204, 57, 0.6);
}

.marker-cluster-medium {
    background-color: rgba(241, 211, 87, 0.6);
}

.marker-cluster-medium div {
    background-color: rgba(240, 194, 12, 0.6);
}

.marker-cluster-large {
    background-color: rgba(253, 156, 115, 0.6);
}

.marker-cluster-large div {
    background-color: rgba(241, 128, 23, 0.6);
}

/* IE 6-8 fallback colors */
.leaflet-oldie .marker-cluster-small {
    background-color: rgb(181, 226, 140);
}

.leaflet-oldie .marker-cluster-small div {
    background-color: rgb(110, 204, 57);
}

.leaflet-oldie .marker-cluster-medium {
    background-color: rgb(241, 211, 87);
}

.leaflet-oldie .marker-cluster-medium div {
    background-color: rgb(240, 194, 12);
}

.leaflet-oldie .marker-cluster-large {
    background-color: rgb(253, 156, 115);
}

.leaflet-oldie .marker-cluster-large div {
    background-color: rgb(241, 128, 23);
}

.marker-cluster {
    background-clip: padding-box;
    border-radius: 20px;
}

.marker-cluster div {
    width: 30px;
    height: 30px;
    margin-left: 5px;
    margin-top: 5px;

    text-align: center;
    border-radius: 5px;
    font: 12px "Helvetica Neue", Arial, Helvetica, sans-serif;
}

.marker-cluster span {
    line-height: 30px;
}
</style>

<style lang="scss" scoped>
.map-sizing {
    height: 700px;
}

@media (max-width: 1199px) {
    .map-sizing {
        height: 250px;
    }
}
</style>
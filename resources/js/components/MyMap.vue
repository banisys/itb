<template>
  <div class="w-100" :style="[height ? {height: height + 'px'} : '400px',width ? {width: width + 'px'} : '400px']"
       v-if="center['lat'] > -1">
    <l-map
        ref="map"
        :zoom="zoom"
        :center="center"
        :options="mapOptions"
        @update:center="centerUpdate"
    >
      <l-tile-layer :url="url" :attribution="attribution"/>
      <l-marker
          :lat-lng="center" :icon="icon" :draggable="markerDraggableInt"
          @drag="updateCoordinates"
      ></l-marker>
    </l-map>
  </div>
</template>

<script>
import 'leaflet/dist/leaflet.css';
import {icon, latLng} from "leaflet";
import {LIcon, LMap, LMarker, LTileLayer} from "vue2-leaflet";

export default {
  name: "MyMap",
  components: {LMap, LTileLayer, LMarker, LIcon},
  data() {
    return {
      cLat: null,
      cLng: null,
      center: [-1, -1],
      url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
      attribution: 'ITBazar | &copy; <a href="http://osm.org/copyright">OpenStreetMap</a>',
      icon: icon({
        iconUrl: "/dist/images/map-marker.svg",
        iconSize: [32, 37],
        iconAnchor: [16, 37]
      }),
      mapOptions: {
        zoomSnap: 0.5
      },
      markerDraggableInt: true,
    };
  },
  props: [
    'lat',
    'lon',
    'zoom',
    'markerDraggable',
    'height',
    'width'
  ],
  mounted() {
    this.latInt = this.lat;
    this.lngInt = this.lon;

    if (typeof this.markerDraggable === 'boolean') {
      this.markerDraggableInt = this.markerDraggable;
    }
    // this.center = latLng(this.latInt, this.lngInt);
    this.center = {lat: this.latInt, lng: this.lngInt};
  },
  methods: {
    getMapDetails() {
      return {
        zoom: this.$refs.map.mapObject.getZoom(),
        lat: this.cLat,
        lon: this.cLng,
      }
    },
    reformat(lat, lon, draggable) {
      this.latInt = lat;
      this.lngInt = lon;
      if (typeof this.markerDraggable === 'boolean') {
        this.markerDraggableInt = draggable;
      }
      this.center = latLng(this.latInt, this.lngInt);
    },
    updateCoordinates(data) {
      let latLng = data.latlng;
      if ($('#lat').length) {
        $('#lat').val(latLng.lat);
      }
      if ($('#lon').length) {
        $('#lon').val(latLng.lng);
      }
      this.cLng = latLng.lng;
      this.cLat = latLng.lat;
      this.$emit('drag', latLng.lat, latLng.lng);
    },

    centerUpdate(center) {
      //this.center = center;
    },
  },
};
</script>

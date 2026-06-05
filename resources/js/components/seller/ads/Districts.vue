<template>
	<div>
		<select name="city_id" autocomplete="off" @change="setCity">
			<option value="">شهر را انتخاب نمائید</option>
			<optgroup v-for="state in states" :key="state.id" :label="state.name">
				<option
					v-for="city in state.cities"
					:key="city.id"
					:value="city.id"
					:selected="city.id == oldCityId">
					{{city.name}}
				</option>
			</optgroup>
		</select>
		<select name="district_id" id="districts" v-show="districts.length > 1">
			<option value="">محله را انتخاب نمائید</option>
			<option
				v-for="district in districts"
				:key="district.id"
				:value="district.id"
				:selected="district.id == oldDistrictId || district.id == selectedDistrict">
				{{district.name}}
			</option>
		</select>
	</div>	
</template>

<script>
	export default {
		props: {
			states: {
				type: Array,
				default() {
					return [];
				}
			},
			oldCityId: {
				default() {
					return '';
				}
			},
			oldDistrictId: {
				default() {
					return '';
				}
			},
		},
		data() {
			return {
				districts: [],
				selectedDistrict: '',
			}
		},
		methods: {
			setCity(e) {
				let cityId = e.target != undefined ? e.target.value : e;
				if(cityId != null) {
					let thisD = this;
					this.states.forEach(function(state) {
						state.cities.forEach(function(city) {
							if(city.id == cityId) {
								thisD.districts = city.districts;
								if(city.districts.length == 1) {
									thisD.selectedDistrict = city.districts[0].id;
								}
							}
						});
					});
				}
			}
		},
		mounted() {
			this.setCity(this.oldCityId);
		}
	}
</script>

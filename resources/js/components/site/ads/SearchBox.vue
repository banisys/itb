<template>
<div class="input-group search-box">
	<input type="text"
		   class="form-control"
		   placeholder="جستجوی آگهی"
		   v-model="searchString"
		   @input="findAds"
		   @paste="findAds">
	<div class="input-group-append">
		<button class="btn"
				type="button"
				@click="searchAll"><i class="it it-search it-flip-horizontal"></i></button>
	</div>
	<ul class="list-unstyled search-result" v-if="searchResult.length">
		<li v-for="item in searchResult">
			<a :href="item.url">
				{{ item.title }}
				<span class="in-category">در دسته بندی {{ item.in_category }}</span>
			</a>
		</li>
	</ul>

	<p class="rtl" v-else-if="notFound != ''">{{ notFound }}</p>
</div>
</template>

<script>
export default {
	name: "SearchBox",
	data() {
		return {
			searchString: '',
			searchResult: [],
			idle: true,
			notFound: '',
		}
	},
	methods: {
		findAds() {
			let self = this;
			let title = self.searchString.replace(/(^\s+|\s+$)/g, '');
			if(title == '') {
				this.searchResult = [];
			} else {
				if(self.idle) {
					self.idle = false;
					setTimeout(function () {
						title = self.searchString.replace(/(^\s+|\s+$)/g, '');
						axios.get('/ads/search?ti=' + title, {})
							.then(function (response) {
								self.searchResult = response.data;
								if(response.data.length == 0) {
									self.notFound = 'موردی یافت نشد!';
								}
							})
							.catch(function (error) {
								self.$root.fireError(error);
							})
							.then(function () {
								self.idle = true;
							});
					}, 1000);
				}
			}
		},
		searchAll() {
			location.href = '/ads?ti=' + this.searchString;
		},
	}
}
</script>
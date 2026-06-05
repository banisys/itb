<template>
	<div>
		<label>برچسبها میتوانند باعث بیشتر دیده شدن آگهی شما شوند</label>
		<input type="text" name="tags_string" :value="tagsString">
		<input
			type="text"
			placeholder="برچسبها را با فاصله از هم جدا کنید"
			@input="filterTags">
		<div id="found-tags">
			<ul>
				<li v-for="tag in foundTags" :key="tag.id" @click="addTag(tag)">
					{{ tag.name }}
				</li>
			</ul>
			<input v-for="tag in tags" type="hidden" name="tags[]" :value="tag.id">
		</div>
	</div>
</template>

<script>
	export default {
		props: [
			'oldTags',
			'oldTagsString',
			'allTags'
		],
		data() {
			return {
				tagsString: '',
				foundTags: [],
				tags: [],
				tag: ''
			}
		},
		mounted() {
			if(this.oldTags.length) {
				for(let oT = 0; oT < this.oldTags.length; oT++) {
					let tagId = this.oldTags[oT];
					let tag = this.getTag(tagId);
					if(tag.length) {
						this.tags.push(tag[0]);
					}
				}

				this.tagsString = this.oldTagsString;
			}
		},
		methods: {
			getTag(tagId) {
				let tag = this.allTags.filter((tag) => tag.id == tagId);

				return tag;
			},
			filterTags(e) {
				let searchedTag = e.target.value;
				let filteredTags = [];

				if(searchedTag.trim() !== '') {
					filteredTags = this.allTags.filter((tag) => new RegExp('^' + searchedTag, 'i').test(tag.name));
				}

				this.foundTags = filteredTags;
			},
			addTag(tag) {
				if(this.tags.indexOf(tag) === -1) {
					this.tags.push(tag);
				}

				this.refreshTagsString();
			},
			removeTag(tag) {
				this.tags.splice(this.tags.indexOf(tag), 1);

				this.refreshTagsString();
			},
			refreshTagsString() {
				let tagsString = '';
				let savedTags = [];
				for(let t = 0; t < this.tags.length; t++) {
					if(this.tags[t].name != undefined) {
						tagsString += this.tags[t].name + ' ';
					}

					savedTags.push(this.tags[t].id);
				}

				this.tagsString = tagsString;
			},
		},
	}
</script>

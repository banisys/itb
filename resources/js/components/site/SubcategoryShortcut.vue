<template>
	<div>
		<div class="subcategory-shortcut d-flex mb-3 text-nowrap overflow-auto pb-2">
	        <a v-for="subcategory in subcategories" :href="subcategory.url" class="px-2 py-1 bg-white rounded">
		        {{ subcategory.name }}
	        </a>
	    </div>
	</div>
</template>

<script>

	import ShowMore from '../ShowMore';

    export default {
        components: {ShowMore},
        data () {
            return {};
        },
        props: ['subcategories', 'category'],
        methods: {},
        computed: {},
    }
</script>

<style scoped>
	h3 {
		font-size: 100%;
	}
	.subcategory-shortcut > a {
		font-size: 12px;
		margin-left: 8px;
	}
</style>

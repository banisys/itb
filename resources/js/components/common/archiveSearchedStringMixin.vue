<script>
export default {
    name: "archiveSearchedStringMixin",
    data: function () {
        return {
            searchedIds: [],
        }
    },
    methods:{
        async archiveSearchedString(q) {
            try {
                let searchedString = localStorage.getItem('searchedString');
                if (!searchedString) {
                    searchedString = {
                        searched: {
                            searchedSentences: [],
                            searchedWords: [],
                        },
                        suspended: [],
                    };
                } else {
                    searchedString = JSON.parse(searchedString)
                }
                searchedString.suspended = [];
                let txt = q;
                txt = txt.replace(/\s+/g, ' ').trim();
                const arr = txt.split(" ");
                if (!searchedString.searched.searchedSentences.includes(txt) && arr.length > 1) {
                    searchedString.searched.searchedSentences.push(txt);
                    searchedString.suspended.push(txt);
                }
                Array.from(arr).forEach((item) => {
                    if (!searchedString.searched.searchedWords.includes(item)) {
                        searchedString.searched.searchedWords.push(item);
                        searchedString.suspended.push(item);
                    }
                });
                if (searchedString.suspended.length) {
                    let response = await axios.post(this.$store.state.siteUrl + '/api' + '/search/searched',
                        {
                            suspended: searchedString.suspended,
                            searched: q
                        },);
                    this.searchedIds = response.data.ids;
                    localStorage.setItem('searchedString', JSON.stringify(searchedString))
                }
            } catch (error) {}
        },
    }
}
</script>
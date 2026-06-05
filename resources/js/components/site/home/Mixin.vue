<script>
import axios from "axios";
export default {
  name: "mixin",
  data() {
    return {
      loading: '',
      hData: null,
    }
  },
  methods: {
    getData() {
      axios.get(this.apiUrl).then((r) => {
        this.hData = r.data.data;
      }).catch((e) => {
        //~
      }).finally(() => {
        this.loading = false;
      });
    }
  },
  mounted() {
    this.getData();
  },
}
</script>
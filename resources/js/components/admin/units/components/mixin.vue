<script>
import errorbag from "../../../spa/seller/errorbag";

export default {
    name: "mixin",
    data() {
        return {
            errors: new errorbag(),
            loading: false,
        }
    },
    methods: {
        async onAxios(url, type, data) {
            try {
                this.errors.clearAll();
                this.loading = true;
                let response = await axios[type](url, data)
                this.loading = false;
                return {status: 200, response: response};
            } catch (error) {
                this.loading = false;
                return {status: error.response.status, response: error.response};
            }
        },

        onError(response) {
            if (response && response.status === 422) {
                const errors = response.data.errors;
                this.errors.setErrors(errors);
            } else if (response.status === 403) {
                this.$root.$data.toastr.error(response.data.message);
            } else {
                this.$root.$data.toastr.error('خطای غیر منتظره!');
            }
        },

        can: function (action, model) {
            return this.$root.can(action, model, this.user);
        },

        handleOpen(id) {
            $(id).modal('show');
        },
    },
    props: {
        user: {
            type: Object,
            required: true
        },
    },
}
</script>
<template>
    <div>

    </div>
</template>

<script>
    export default {
        props: {
            'type': String,
            'message': String,
            'positionClass': String,
        },
        mounted: function () {
            let self = this;

            self.$root.toastr.options.positionClass = self.positionClass || 'toast-top-left';

            // Sow message
            if (self.message) {
                switch (self.type) {
                    case 'error':
                        self.$root.toastr.error(self.message);
                        break;
                    case 'warning':
                        self.$root.toastr.warning(self.message);
                        break;
                    default:
                        self.$root.toastr.success(self.message);
                }
            }
        },
    }
</script>

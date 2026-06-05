<template>
    <div>
        <button class="btn btn-sm pr-0" type="button">
            <span @click="open" class="text-truncate cursor-pointer">ورود | عضویت</span>
        </button>
    </div>
</template>

<script>
export default {
    name: "Index",
    methods: {
        open() {
            $('#otpModal').modal('show');
        },

        close() {
            $('#otpModal').modal('hide');
        },
    }
}
</script>
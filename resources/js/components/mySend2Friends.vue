<template>
    <div class="send-2-friends">
        <div class="card">
            <div class="card-body">
                <div class="row">

                    <div class="col-12">
                        <div class="form-group row">
                            <label for="name" class="col-sm-4 col-form-label"><strong>نام شما
                                <span class="text-danger">*</span></strong></label>
                            <div class="col-sm-8">
                                <input type="text" id="name" name="name" class="form-control" placeholder="نام و نام خانوادگی" />
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group row">
                            <label for="email" class="col-sm-4 col-form-label"><strong>ایمیل دوست شما
                                <span class="text-danger">*</span></strong></label>
                            <div class="col-sm-8">
                                <input type="text" id="email" name="email" class="form-control en" placeholder="ایمیل" />
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-footer">
                <div class="row no-gutters form-buttons">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                        <button class="btn btn-primary"><i class="fa fa-rocket"></i> ارسال</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        data: function () {
            let self = this;

            return {

            };
        },
        props: {

        },
        methods: {

        }
    }
</script>

<template>
    <modal
            id="admin-crm-help-modal"
            title="راهنما"
            size="modal-lg"
    >
        <div class="row">
            <div class="col-12">
                <h5>روش های مختلف جستجو:</h5>

                                            <div class="alert alert-info">
                                                <h6>جستجوی شناسه</h6>
                                                <p dir="ltr" style="text-align:left;font-weight:bold;">id:1</p>
                                                <p>فروشنده با شناسه 1 را نمایش می دهد.</p>
                                            </div>

                                            <div class="alert alert-info">
                                                <h6>جستجوی تعداد کالا</h6>
                                                <p dir="ltr" style="text-align:left;font-weight:bold;">product:=300</p>
                                                <p>فروشنده هایی که تعداد 300 کالا را قیمت گذاری کرده اند نمایش می دهد.</p>
                                                <p dir="ltr" style="text-align:left;font-weight:bold;">product:<300</p>
                                                <p>فروشنده هایی که کمتر از 300 کالا را قیمت گذاری کرده اند نمایش می دهد.</p>
                                                <p dir="ltr" style="text-align:left;font-weight:bold;">product:>300</p>
                                                <p>فروشنده هایی که بیشتر از 300 کالا را قیمت گذاری کرده اند نمایش می دهد.</p>
                                            </div>

                                            <div class="alert alert-info">
                                                <h6>جستجوی آخرین بروزرسانی قیمت</h6>
                                                <p dir="ltr" style="text-align:left;font-weight:bold;">update:=10</p>
                                                <p>فروشنده هایی که 10 روز از آخرین بروزرسانی قیمت هایشان میگذرد را نمایش می دهد.</p>
                                                <p dir="ltr" style="text-align:left;font-weight:bold;">update:<10</p>
                                                <p>فروشنده هایی که کمتر از 10 روز از آخرین بروزرسانی قیمت هایشان میگذرد را نمایش می
                                                    دهد.</p>
                                                <p dir="ltr" style="text-align:left;font-weight:bold;">update:>10</p>
                                                <p>فروشنده هایی که بیشتر از 10 روز از آخرین بروزرسانی قیمت هایشان میگذرد را نمایش می
                                                    دهد.</p>
                                            </div>
            </div>
        </div>
    </modal>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-crm-help',
        components: {Modal},
        data() {
            let self = this;

            return {};
        },
    }
</script>

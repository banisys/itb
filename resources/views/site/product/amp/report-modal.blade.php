
<div class="report-modal-popup report-modal-modal report-modal-show"
     style="display: flex;">
    @if($role == 'A')
    <div class="report-modal-header">
        <h2 class="report-modal-title" id="report-modal-title" style="display: flex;">
            <i class="it it-warning ml-1" style="font-size: 1.3rem"></i> گزارش تخلف فروشگاه</h2>
    </div>
    <form
        id="report-form"
        action-xhr="{{route('site.user-reports.store')}}"
        method="post"
        on="submit-success:report-form.clear,report-modal.close,success-run.open"
    >
        @csrf
        <input type="hidden" name="price_id" [value]="priceId" />
        <div class="report-modal-content">
            <div id="report-modal-content" class="d-block">لطفا شرح تخلف فروشگاه را بنویسید.</div>
            <textarea class="report-modal-textarea d-flex" name="text" [text]="reportText ? reportText : ''"></textarea>
        </div>
        <div class="report-modal-footer " style="display: flex;">
            <button class="btn btn-danger" id="report">
                <i class="it it-warning" style="font-size: 0.9rem"></i>
                ثبت گزارش
            </button>
            <button class="btn btn-secondary mr-1" id="cancel" type="button" on="tap:report-modal.close">انصراف</button>
        </div>
        <div submit-error>
            <template type="amp-mustache">
                <div class="p-2 m-2 alert alert-danger form-error">
                    @lang('Error!')@{{error}}
                </div>
            </template>
        </div>
    </form>
    @else
        <span tabindex="0" role="button" class="amp-lightbox-dismiss" on="tap:report-modal.close">&times;</span>
        <div class="report-modal-header">
            <div>
                <i class="it it-info-outline-icon text-warning" style="font-size: 3rem"></i>
            </div>
            برای ثبت گزارش تخلف ابتدا،
            <b><a href="{{route('login')}}" class="text-primary" target="_blank">به حساب کاربری خود وارد شوید! <i class="it it-external-link-outline-icon"></i></a></b>
        </div>
{{--        <div class="report-modal-footer text-center">--}}
{{--            <button class="btn btn-primary mr-1" id="cancel" type="button" on="tap:report-modal.close">بستن</button>--}}
{{--        </div>--}}
    @endif
</div>


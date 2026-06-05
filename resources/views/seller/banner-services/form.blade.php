@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'order_detail', 'label' => __('Order Detail'), 'active' => true],
        ['name' => 'payment_detail', 'label' => __('Payment Detail')],
        ['name' => 'service_detail', 'label' => __('Service Detail')],
    ]
])

    @slot('order_detail')
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label"><strong>@lang('.')</strong></label>
                    <div class="col-sm-8">
                    </div>
                </div>
            </div>
        </div>
    @endslot

    @slot('payment_detail')
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label"><strong>@lang('.')</strong></label>
                    <div class="col-sm-8">
                    </div>
                </div>
            </div>
        </div>
    @endslot

    @slot('service_detail')
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label"><strong>@lang('.')</strong></label>
                    <div class="col-sm-8">
                    </div>
                </div>
            </div>
        </div>
    @endslot

@endcomponent




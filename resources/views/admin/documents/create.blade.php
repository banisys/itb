@extends('layouts.app')

@section('content')
    <div class="container">
        <div id="document-uploads-form">
            <h1 class="h5 text-right mb-5">
                <i class="it it-warranty text-success"></i> بارگذاری مدارک جهت دریافت نشان برتر
            </h1>
            <input class="form-control" ref="documents_user_id" type="text" placeholder="کاربر">
            <div class="row">
                <document-uploads
                    :image="{{ isset($docs['national_card']) ? json_encode($docs['national_card']) : json_encode(false) }}"
                    image-count="1"
                    type="national_card"
                    label="کارت ملی مسئول فروش"
                    :old-extra-input="{{ json_encode(['national_code' => old('national_code', isset($docs['national_card'][0]['national_code']) ? $docs['national_card'][0]['national_code'] : '')]) }}">

                    <input
                        slot-scope="{ extraInput }"
                        class="form-control font-size-10 text-center"
                        type="text"
                        name="national_code"
                        v-model="extraInput.national_code"
                        placeholder="شماره ملی مسئول فروش را وارد نمائید."
                        maxlength="10">
                    <ul class="list-unstyled text-right p-0 mb-4" slot="attentions">
                        <li>
                            <i class="fa fa-check text-danger font-size-12"></i>
                            <small class="document-card-attentions">حداکثر حجم مجاز 1 مگابایت می باشد.</small>
                        </li>
                    </ul>
                </document-uploads>
            </div>
        </div>
    </div>
@endsection

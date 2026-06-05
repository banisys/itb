@extends('layouts.front')

@section('content')
<div class="container">
	<div id="document-uploads-form">
		<h1 class="h5 text-nowrap text-left mb-sm-3 mb-md-4">
			<i class="it it-warranty text-success"></i>
			<span> بارگذاری مدارک جهت دریافت نشان برتر</span>
			<span> با بارگذاری مدارک میتوانید از مزایای ویژه آی تی بازار بهره‌مند شوید</span>
		</h1>
		<div class="row">
			<div class="col-12 col-sm-6 col-lg-3 mb-3">
				<document-uploads :image="{{ isset($docs['national_card']) ? json_encode($docs['national_card']) : json_encode(false) }}"
                    class="d-none"
					request-to="/seller/documents"
					image-count="1"
					type="national_card"
					label="کارت ملی مسئول فروش"
					:old-extra-input="{{ json_encode(['national_code' => old('national_code', isset($docs['national_card'][0]['national_code']) ? $docs['national_card'][0]['national_code'] : '')]) }}">

					<input slot-scope="{ extraInput }"
						class="form-control font-size-10 text-center"
						type="text"
						name="national_code"
						v-model="extraInput.national_code"
						placeholder="شماره ملی مسئول فروش را وارد نمائید."
						maxlength="10">
					<ul class="list-unstyled text-left p-0 mb-4 document-card-attentions" slot="attentions">
						<li>
							<i class="fa fa-info text-primary fa-sm"></i>
							<small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
						</li>
                        <li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> تصویر باید رنگی باشد.</small>
						</li>
					</ul>
				</document-uploads>
			</div>
			<div class="col-12 col-sm-6 col-lg-3 mb-3">
				<document-uploads :image="{{ isset($docs['business_license']) ? json_encode($docs['business_license']) : json_encode(false) }}"
                    class="d-none"
					request-to="/seller/documents"
					image-count="1"
					type="business_license"
					label="جواز کسب یا روزنامه رسمی"
					:old-extra-input="{{ json_encode(['business_license_expiration_date' => old('business_license_expiration_date', isset($docs['business_license'][0]['expiration_date']) ? $docs['business_license'][0]['expiration_date'] : '')]) }}">

					<date-picker slot-scope="{ extraInput }"
						input-format="YYYY-MM-DD"
						format="jYYYY/jMM/jDD"
						v-model="extraInput.business_license_expiration_date"
						input-class="text-center ltr"
						placeholder="تاریخ انقضای جواز کسب">
					</date-picker>

					<ul class="list-unstyled text-left p-0 mb-4 document-card-attentions" slot="attentions">
						<li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
						</li>
                        <li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> تصویر باید رنگی باشد.</small>
						</li>
					</ul>
				</document-uploads>
			</div>
			<div class="col-12 col-sm-6 col-lg-3 mb-3">
				<document-uploads :image="{{ isset($docs['address_document']) ? json_encode($docs['address_document']) : json_encode(false) }}"
                    class="d-none"
					request-to="/seller/documents"
					image-count="1"
					type="address_document"
					label="اجاره نامه، سند مالکیت"
					:old-extra-input="{{ json_encode(['address' => old('address', isset($docs['address_document'][0]['address']) ? $docs['address_document'][0]['address'] : '')]) }}">
					<textarea slot-scope="{ extraInput }"
						class="form-control document-extra-input"
						name="address"
						v-model="extraInput.address"
						placeholder="نشانی"
						rows="2">{{ old('address', $docs['address'] ?? '') }}</textarea>

					<ul class="list-unstyled text-left p-0 mb-0 document-card-attentions" slot="attentions">
						<li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
						</li>
						<li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> یک مدرک جهت احراز آدرس پستی (دقیق)</small>
						</li>
                        <li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> تصویر باید رنگی باشد.</small>
						</li>
					</ul>
				</document-uploads>
			</div>
			<div class="col-12 col-sm-6 col-lg-3 mb-3">
				<document-uploads :image="{{ isset($docs['agency']) ? json_encode($docs['agency']) : json_encode(false) }}"
                    class="d-none"
					request-to="/seller/documents"
					image-count="4"
					type="agency"
					label="مجوز نمایندگی"
					:old-extra-input="{{ json_encode(['agency_expiration_date' => old('agency_expiration_date', isset($docs['agency'][0]['expiration_date']) ? $docs['agency'][0]['expiration_date'] : '')]) }}">

					<date-picker slot-scope="{ extraInput }"
						input-format="YYYY-MM-DD"
						format="jYYYY/jMM/jDD"
						v-model="extraInput.agency_expiration_date"
						input-class="text-center ltr"
						placeholder="تاریخ انقضای مجوز">
					</date-picker>

					<ul class="list-unstyled text-left p-0 mb-0 document-card-attentions" slot="attentions">
						<li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
						</li>
						<li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> حداکثر 4 تصویر قابل بارگذاری است.</small>
						</li>
                        <li>
                            <i class="fa fa-info text-primary fa-sm"></i>
                            <small class="text-secondary"> تصویر باید رنگی باشد.</small>
						</li>
					</ul>
				</document-uploads>
			</div>
		</div>

		{{-- <document-uploads-multiple
			:image="{{ isset($docs['agencies']) ? json_encode($docs['agencies']) : json_encode(false) }}"
			type="agency"
			label="مجوز نمایندگی"
			confirmation-status="{!! $docs['agency_status'] ?? false !!}"
			description="{{ $docs['agency_description'] ?? false }}">
			<ul class="list-unstyled text-left p-0 mb-0" slot="attentions">
				<li>
					<i class="fa fa-check text-danger font-size-12"></i>
					<small class="document-card-attentions"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
				</li>
				<li>
					<i class="fa fa-check text-danger font-size-12"></i>
					<small class="document-card-attentions"> حداکثر 4 تصویر قابل بارگذاری است.</small>
				</li>
			</ul>
		</document-uploads-multiple> --}}

		@if(count($docsHistory))
			<hr>
			<previous-documents :docs-history="{{ json_encode($docsHistory) }}"></previous-documents>
		@endif
	</div>
</div>
@endsection

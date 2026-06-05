<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ':attribute باید تائید شود.',
    'active_url' => ':attribute نشانی معتبری نیست.',
    'after' => ':attribute باید زمانی بعد از :date باشد.',
    'after_or_equal' => ':attribute باید زمانی بعد از :date باشد و یا برابر آن.',
    'alpha' => ':attribute باید تنها شامل حروف باشد.',
    'alpha_dash' => ':attribute باید تنها شامل حروف، اعداد، و خط تیره باشد.',
    'alpha_num' => ':attribute باید تنها شامل حروف و اعداد باشد.',
    'array' => ':attribute باید یک آرایه باشد.',
    'before' => ':attribute باید زمانی قبل از :date باشد.',
    'before_or_equal' => ':attribute باید زمانی قبل از :date باشد و یا برابر آن.',
    'between' => [
        'numeric' => ':attribute باید عددی بین :min و :max باشد.',
        'file' => 'حجم :attribute باید بین :min و :max کیلوبایت باشد.',
        'string' => 'تعداد نویسه های :attribute باید بین :min تا :max باشد.',
        'array' => 'تعداد موارد داخل :attribute باید بین :min تا :max باشد.',
    ],
    'boolean' => ':attribute باید مقدار "true" و یا "false" باشد.',
    'confirmed' => ':attribute و تکرار آن یکسان نیست.',
    'date' => ':attribute تاریخ نامعتبری است.',
    'date_format' => 'فرمت :attribute باید به این شکل باشد: :format.',
    'different' => ':attribute و :other باید متفاوت از یکدیگر باشند.',
    'digits' => ':attribute باید عددی و طول آن :digits عدد باشد.',
    'digits_between' => 'طول :attribute باید بین :min و :max عدد باشد.',
    'dimensions' => 'ابعاد :attribute صحیح نیست.',
    'distinct' => ':attribute مقدار تکراری دارد.',
    'email' => ':attribute باید یک آدرس ایمیل معتبر باشد.',
    'exists' => ':attribute نامعتبر است.',
    'file' => ':attribute باید یک پرونده(فایل) باشد.',
    'filled' => ':attribute نمیتواند بدون مقدار باشد.',
    'image' => ':attribute باید یک تصویر باشد.',
    'in' => ':attribute نامعتبر است.',
    'in_array' => ':attribute باید یکی از مقادیر :other باشد.',
    'integer' => ':attribute باید عددی باشد.',
    'ip' => ':attribute نامعتبر است.',
    'ipv4' => ':attribute باید آی پی ورژن 4 باشد.',
    'ipv6' => ':attribute باید آی پی ورژن 6 باشد.',
    'json' => ':attribute باید json باشد.',
    'max' => [
        'numeric' => 'طول :attribute نمیتواند بیش از :max عدد باشد.',
        'file' => ':attribute نمیتواند بیش از :max کیلوبایت باشد.',
        'string' => ':attribute نمیتواند بیش از :max نویسه باشد.',
        'array' => ':attribute نمیتواند بیش از :max آیتم داشته باشد.',
    ],
    'mimes' => ':attribute باید پرونده ای(فایل) با فرمتهای :values باشد.',
    'mimetypes' => ':attribute باید پرونده ای(فایل) با فرمتهای :values باشد.',
    'min' => [
        'numeric' => 'طول :attribute نمیتواند کمتر از :min عدد باشد.',
        'file' => ':attribute نمیتواند کمتر از :min کیلوبایت باشد.',
        'string' => ':attribute نمیتواند کمتر از :min نویسه باشد.',
        'array' => ':attribute نمیتواند کمتر از :min آیتم داشته باشد.',
    ],
    'not_in' => ':attribute نامعتبر است.',
    'numeric' => ':attribute باید عددی باشد.',
    'present' => ':attribute الزامی است.',
    'regex' => ':attribute نامعتبر است.',
    'required' => ':attribute الزامی است.',
    'required_if' => ':attribute الزامی است.',
    'required_unless' => ':attribute الزامی است.',
    'required_with' => ':attribute الزامی است.',
    'required_with_all' => ':attribute الزامی است.',
    'required_without' => ':attribute الزامی است.',
    'required_without_all' => ':attribute الزامی است.',
    'same' => ':attribute و :other باید یکسان باشد.',
    'size' => [
        'numeric' => ':attribute باید :size باشد.',
        'file' => ':attribute باید :size کیلوبایت باشد.',
        'string' => ':attribute باید :size نویسه داشته باشد.',
        'array' => ':attribute must contain :size items.',
    ],
    'string' => 'مقدار :attribute باید رشته ای باشد.',
    'timezone' => ':attribute صحیح نیست.',
    'unique' => ':attribute باید یکتا باشد.',
    'uploaded' => 'خطا در بارگذاری :attribute.',
    'url' => ':attribute نامعتبر است.',
    'unique_mobile' => 'این "موبایل" در سیستم ثبت شده است! یک موبایل دیگر وارد کنید.',
    'national_code' => 'شماره ملی وارد شده صحیح نیست!',
    'sbbot' => [
        'unique' => 'این فروشگاه ربات سایت خوان دارد!',
    ],
    'fqdn' => 'آدرس وب سایت اشتباه است!',
    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'publish_date' => [
            'date_format' => 'فرمت :attribute اشتباه است.',
            'before' => ':attribute حداکثر میتواند تا 30 روز بعد از امروز باشد.',
            'after' => ':attribute باید بعد از امروز باشد.',
        ],
        'ad_expiration_date' => [
            'date_format' => 'فرمت :attribute اشتباه است.',
            'before' => 'تاریخ :attribute حداکثر میتواند تا 90 روز بعد از امروز باشد.',
        ],

        /*'mobile' => [
            'regex' => 'موبایل وارد شده صحیح نیست، لطفا از اعداد لاتین استفاده نمائید.',
        ],*/
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes' => [
        'national_code' => 'شماره ملی',
        'store_name' => 'نام فروشگاه',
        'user_name' => 'نام مسئول',
        'user_email' => 'ایمیل مسئول',
        'user_mobile' => 'موبایل',
        'tel' => 'تلفن',
        'user_city_id' => 'شهر',
        'address' => 'آدرس',
        'activity_description' => 'شرح فعالیت',
        'telegram' => 'تلگرام',
        'instagram' => 'اینستاگرام',
        'linkedin' => 'لینکدین',
        'website' => 'وب سایت',
        'currency' => 'واحد پول',
        'bot_url' => 'لینک',
        'manager_email' => 'ایمیل مدیر',
        'comment' => 'توضیحات',
        'name' => 'نام',
        'city_id' => 'شهر',
        'mobile' => 'موبایل',
        'birth_date' => 'تاریخ تولد',
        'manager_name' => 'نام مدیریت',
        'password' => 'رمز عبور',
        'ret_password' => 'تکرار رمز عبور',
        'old_password' => 'پسورد کنونی',
        'code' => 'کد فعال سازی',
        'expiration_date' => 'تاریخ انقضا',
        'agency_expiration_date' => 'تاریخ انقضای مجوز',
        'business_license_expiration_date' => 'تاریخ انقضای جواز کسب',
        'user_id' => 'آیدی کاربر',
        'type' => 'نوع',
        'address_document' => 'مدرک احراز آدرس',
        'agency' => 'مجوز',
        'national_card' => 'کارت ملی',
        'business_license' => 'جواز کسب',
        'title' => 'عنوان',
        'category_id' => 'دسته بندی',
        'guaranty_id' => 'گارانتی',
        'guaranty_duration' => 'مدت گارانتی',
        'district_id' => 'محله',
        'ad_type' => 'نوع آگهی',
        'price' => 'قیمت',
        'price_type' => 'نوع معامله',
        'urgent' => '«فوری بودن»',
        'liftup' => 'آسانسور',
        'special' => '«ویژه بودن»',
        'genuineness' => 'اصالت محصول',
        'product_condition' => 'وضعیت محصول',
        'can_answer_from' => '«زمان پاسخگویی از»',
        'can_answer_to' => '«زمان پاسخگویی تا»',
        'publish_date' => 'تاریخ انتشار',
        'ad_expiration_date' => 'تاریخ انقضای آگهی',
        'brand_id' => 'برند',
        'brand_name' => 'نام برند',
        'other_brand_name' => 'نام برند',
        'product_id' => 'مدل',
        'product_name' => 'نام مدل',
        'other_product_name' => 'نام مدل',
        'cfields' => '«ویژگیها»',
        'cfields.*' => '«ویژگیها»',
        'images' => 'تصاویر',
        'images.*' => 'تصاویر',
        'sell_reason' => 'دلیل فروش',
        'description' => 'توضیحات',
        'link' => 'لینک',
        'tags' => 'برچسب ها',
        'payment_type' => 'روش پرداخت',
        'email' => 'ایمیل',
        'gender' => 'جنسیت',
        'new_password' => 'رمز عبور جدید',
        'score' => 'امتیاز',
        'date_of_birth' => 'تاریخ تولد',
        'married' => 'وضعیت تأهل',
        'education' => 'میزان تحصیلات',
        'certificate' => 'مدرک تحصیلی',
        'position' => 'سمت مورد نظر',
        'resume' => 'رزومه',
        'text' => 'متن',
        'contact_subject_id' => 'موضوع پرسش',
        'contact_department_id' => 'واحد پرسش',
        'subject_id' => 'موضوع پرسش',
        'department_id' => 'واحد پرسش',
        'question' => 'شرح پرسش',
        //<=============
        'string_values_type' => 'نوع مقادیر رشته ای',
        'values_ids' => 'مقادیر',
        'boolean_zero_equal' => 'مقادیر',
        'boolean_one_equal' => 'مقادیر',
        'unit_group_id' => 'گروه واحدها',
        'indicator_unit_id' => 'واحد شاخص',
        'units_ids' => 'واحدها',
        'unit_show_type' => 'نوع نمایش واحد',
        'unit_id' => 'واحد',
        'unit_value' => 'مقدار واحد',
        'value' => 'مقدار',
        'string_value' => 'مقدار رشته ای',
        'string_equivalent' => 'معادل رشته ای',
        'boolean_status' => 'بولین',

        'carousels_count' => 'تعداد کروسل ها',
        'products_carousel_count' => 'تعداد محصولات نمایشی در هر کروسل',
        'unpinned_selected_categories' => 'دسته بندی های پین نشده',
        'pinned_selected_categories' => 'دسته بندی های پین شده',

        'color' => 'رنگ',
        'unit_with_space' => 'نمایش با فاصله',
        'selected_units' => 'واحد های انتخاب شده',
        'symbol' => 'نماد',
        //<=============
        'answer' => 'شرح پاسخ',
        'find' => 'جستجوی عبارت',
        'alt' => 'متن جایگزین',
        'status' => 'وضعیت',
        'mobile_jpg' => 'تصویر jpg موبایل',
        'desktop_jpg' => 'تصویر jpg دسکتاپ',
        'username' => 'نام کاربری',
        'newPassword' => 'رمز عبور جدید',
        'code_melli'=>'کد ملی',
        'postal_code'=>'کد پستی',
        'call_number'=>'شماره تلفن',
    ],

];

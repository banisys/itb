@component('layouts.components.messages') @endcomponent
<admin-top-banner-form
    type="{{$type}}"
    :form-data.item="{{ json_encode($top_banner)}}"
></admin-top-banner-form>

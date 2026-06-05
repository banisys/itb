@can('_list', 'App\SpecialSuggestion')
    <admin-special-suggestion-list
            :user="{{ json_encode($user) }}"
            :widget-id="{{ $widget->id }}"
    >
    </admin-special-suggestion-list>
@else
    <div class="alert alert-danger">@lang('Access Limitation!')</div>
@endcan
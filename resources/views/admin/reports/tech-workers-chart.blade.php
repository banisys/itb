@extends('layouts.back')

@section('content')
    @can('onlyown', 'App\Models\Report')
        <h1>عملکرد فنی خودم</h1>
        <div class="card">
            <div class="card-body">
                <admin-report-tech-workers-chart
                    :user="{{ $user }}"
                    :my="true"
                    :all-users="{{json_encode([$user])}}"
                >
                </admin-report-tech-workers-chart>
            </div>
        </div>
    @elsecan('tech-workers-chart', 'App\Report')
        <h1>عملکرد کارشناسان فنی</h1>
        <div class="card">
            <div class="card-body">
                <admin-report-tech-workers-chart
                        :user="{{ $user }}"
                        :all-users="{{json_encode($all_users)}}">
                </admin-report-tech-workers-chart>
            </div>
        </div>
    @endcan
@endsection
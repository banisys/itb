@extends('layouts.front')

@section('content')
    <div class="container-fluid">
        <h1 class="page-title">{{ $page->title }}</h1>

        <div class="alert alert-danger">
            <p>
            موقتا امکان واریز آنلاین وجه وجود ندارد. لطفا با واحد بازرگانی (داخلی <span class="num-fa en">109</span>) تماس بگیرید.
            </p>

            <p>            تلفن:
                <span class="num-fa en">
                    88951633 21 98+
                </span>
            </p>
        </div>
    </div>
@endsection

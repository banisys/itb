@extends('layouts.front')

@section('content')

  <sellers-page-breadcrumb ref="breadcrumb"></sellers-page-breadcrumb>

  @if ($modules['position-14']->count())
    <div class="container">
      <div id="banners-position-14" class="mt-4 mb-4">
        <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
          position="position-14">
        </banner>
      </div>
    </div>
  @endif

  <div class="container box1 my-3 py-2" style="border: none;box-shadow: none">
    <div id="content">
      <div style="min-height: 75vh">
        <div class="d-flex justify-content-center align-items-center" id="loaderContainer"
          style="width: 100%;height: 75vh;background: rgb(255, 255, 255)">
          <div class="loader"></div>
        </div>
        <sellers-page ref="sellersPage" :categories="{{ json_encode($categories) }}" :states="{{ json_encode($states) }}"
          :user="{{ json_encode($user) }}" key="fff">

          @if (\Request::getRequestUri() === '/sellers' || \Request::getRequestUri() === '/sellers/')
            <div class="row mt-3 pt-md-5 text-center text-md-left" id="statesList">
              @foreach ($states as $state)
                <div class="col-12">
                  <section>
                    <header>
                      <h2 class="title" style="background: #f1f1f1;padding: 4px 0;border-radius: 7px;">
                        <a style="color: #3a3a3a"
                          href="{{ url('/sellers' . '/' . $state->alias) }}">{{ $state->name }}</a>
                      </h2>
                    </header>

                    <div class="p-3">
                      @foreach ($state->cities as $city)
                        @if ($cnt = $city->sellers_count)
                          <a href="{{ url('/sellers' . '/' . $state->alias . '/' . $city->alias) }}" class="mb-3 ml-2"
                            style="color: black;border: 1px solid #cecece;display: inline-block;text-align: center;border-radius: 10px;padding: 4px 0;">
                            <div
                              style="display: inline-block;border-left: 1px solid #cecece;width: 100px;font-size: 16px;vertical-align: super;">
                              {{ $city->name }}
                            </div>
                            <div style="display: inline-block;text-align: center;width: 70px">
                              <p class="m-0" style="color: #c8041c;font-weight: bold"> {{ $cnt }}</p>
                              <p class="m-0" style="font-size: 0.7rem;color: #7d7d7d">فروشگاه</p>
                            </div>
                          </a>
                        @endif
                      @endforeach
                    </div>

                  </section>
                </div>
              @endforeach
            </div>
          @endif

        </sellers-page>
      </div>
    </div>
  </div>

@endsection

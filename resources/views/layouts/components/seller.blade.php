@if (isset($style) && $style === 'card')
    <div class="card">
        <div class="card-header">
            <h2>
                <a href="{{ route('site.seller', ['seller_alias' => $seller->alias]) }}">
                    {{ $seller->store_name }}
                </a>
            </h2>
        </div>
        <div class="card-body">
            @endif

            <div class="row">

                <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                    <div class="row">

                        @if (\Illuminate\Support\Facades\Auth::check())
                            @if (\Illuminate\Support\Facades\Auth::user()->group === 'admin')
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                                    @lang('Sales Expert'): </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    {{ $seller->user->sales_expert ? $seller->user->sales_expert->name : 'بدون کارشناس' }}
                                </div>

                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                                    @lang('Panel expire time'): </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12 en">
                                    {{ $seller->user->membershipService ? $seller->user->membershipService->end_at : '' }}
                                </div>
                            @endif
                        @endif


                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-user text-secondary"></i>
                            @lang('Manager Name'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $seller->manager_name }}
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-envelope text-secondary"></i>
                            @lang('Manager Email'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            @if (Auth::check())
                                {{ $seller->manager_email }}
                            @else
                                <a title="@lang('For viewing email, first login.')" href="{{ route('login') }}"
                                   rel="nofollow">******</a>
                            @endif
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-user text-secondary"></i>
                            @lang('Operator Name'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $seller->user->name }}
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-envelope text-secondary"></i>
                            @lang('Operator Email'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            @if (Auth::check())
                                {{ $seller->user->email }}
                            @else
                                <a title="@lang('For viewing email, first login.')" href="{{ route('login') }}"
                                   rel="nofollow">******</a>
                            @endif
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-globe text-secondary"></i>
                            @lang('Website'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            <a href="{{ $seller->website }}" rel="nofollow noopener"
                               @click="gtag('event', 'Click', {'event_category': 'SellerSite', 'event_label': '{{ $seller->analytics }}'})"
                               target="_blank">{{ $seller->website }}</a>
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-share text-secondary"></i>
                            @lang('Social Networks'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            @if ($seller->telegram)
                                <a href="{{ $seller->telegram }}" rel="nofollow noopener"
                                   title="{{ __('Telegram') . ' ' . $seller->store_name }}" target="_blank" class="mr-2"
                                   @click="gtag('event', 'Click', {'event_category': 'SellerTelegram', 'event_label': '{{ $seller->analytics }}'})">
                                    <i class="fa fa-telegram fa-lg"></i> @lang('Telegram')</a>
                            @endif
                            @if ($seller->instagram)
                                <a href="{{ $seller->instagram }}" rel="nofollow noopener"
                                   title="{{ __('Instagram') . ' ' . $seller->store_name }}" target="_blank"
                                   class="mr-2"
                                   @click="gtag('event', 'Click', {'event_category': 'SellerInstagram', 'event_label': '{{ $seller->analytics }}'})">
                                    <i class="fa fa-instagram fa-lg"></i> @lang('Instagram')</a>
                            @endif
                            @if ($seller->linkedin)
                                <a href="{{ $seller->linkedin }}" rel="nofollow noopener"
                                   title="{{ __('Linkedin') . ' ' . $seller->store_name }}" target="_blank" class="mr-2"
                                   @click="gtag('event', 'Click', {'event_category': 'SellerLinkedin', 'event_label': '{{ $seller->analytics }}'})">
                                    <i class="fa fa-linkedin fa-lg"></i> @lang('Linkedin')</a>
                            @endif
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-map-marker text-secondary"></i>
                            @lang('Address'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $seller->user->city->state->name . '، ' . trim($seller->user->city->name) . '، ' . $seller->address }}
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-phone text-secondary"></i>
                            @lang('TEL'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            <a href="tel:{{ $seller->pre_tel . $seller->tel }}"
                               rel="nofollow">{{ $seller->pre_tel . $seller->tel }}</a>
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-fax text-secondary"></i>
                            @lang('Fax'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $seller->pre_fax . $seller->fax }}
                        </div>

                        {{-- mobile --}}
                        @if ($seller->user->mobile_public === 1)
                            <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-mobile text-secondary"></i>
                                @lang('Mobile'): </label>
                            <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                <a href="tel:{{ $seller->user->mobile }}" rel="nofollow">{{ $seller->user->mobile }}</a>
                            </div>
                        @endif

                        {{--
                                          The following lines are commented out for specific reasons,
                                          Please do not leave the comment mode.

                                          <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                                              <i class="fa fa-lg fa-exclamation-triangle text-secondary"></i>
                                              وضعیت فروشگاه: </label>
                                          <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                              @if ($seller->user->activeMembershipService || $seller->user->activeBannerService || $seller->user->activeItTakhfifService)
                                                  <div class="text-success">
                                                      فعال
                                                      <span title="فعال" class="text-success">
                                                          <i class="fa fa-lg fa-check-circle"></i>
                                                      </span>
                                                  </div>
                                              @else
                                                  <div class="text-danger">
                                                      در حال حاضر "{{ $seller->store_name }}" طرف قرارداد با سایت آی تی بازار نمی باشد!
                                                  </div>
                                              @endif
                                          </div>
                                              --}}

                        {{--
                                          @if ($seller->user->activeMembershipService || $seller->user->activeBannerService)
                                              <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                                                  <i class="fa fa-lg fa-calendar-check-o text-secondary"></i>
                                                  مدت همکاری با آی تی بازار: </label>
                                              <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">

                                              </div>
                                          @endif
                                          --}}

                            @if ($seller->user->collaboration?->total_service)
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-lg fa-clock-o text-secondary"></i>
                                    مدت همکاری با آی تی بازار: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    {{ $seller->user->collaboration->total_service_human }}
                                </div>
                            @endif
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-comment text-secondary"></i>
                            @lang('Activity Description'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $seller->activity_description }}
                        </div>



                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3 text-center">
                            @if ($seller->logo)
                                <img src="{{ $seller->logo->url['small'] }}" alt="{{ $seller->logo->title }}"
                                     title="{{ $seller->logo->alt }}" width="164" height="150"/>
                            @endif
                        </div>
                        @if (Auth::check() && isset($show_avatar) && $show_avatar == true)
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <p>
                                            @if ($seller->manager_avatar)
                                                <img src="{{ $seller->manager_avatar->url['small'] }}"
                                                     alt="{{ $seller->manager_avatar->title }}"
                                                     title="{{ $seller->manager_avatar->alt }}"/>
                                            @endif
                                        </p>
                                        {{-- <p>{{ $seller->manager_name }}</p> --}}
                                    </div>
                                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                                        <p>
                                            @if ($seller->user_avatar)
                                                <img src="{{ $seller->user_avatar->url['small'] }}"
                                                     alt="{{ $seller->user_avatar->title }}"
                                                     title="{{ $seller->user_avatar->alt }}"/>
                                            @endif
                                        </p>
                                        {{-- <p>{{ $seller->user->name }}</p> --}}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            @if (isset($style) && $style === 'card')
        </div>
    </div>
@endif

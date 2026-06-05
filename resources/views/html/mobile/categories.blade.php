@if (isset($categories))
    <div class="category-sidebar-cover" @click.prevent="$root.closeCategoryMenu()"></div>
    <div class="mobile-category-menu">
        <button class="btn btn-m open-btn" @click.prevent="$root.openCategoryMenu()">
            <i class="it it-category mit"></i>
        </button>
        <div id="categoryMenuSideBar" class="sidebar shadow bg-white text-left">
            <h5 class="text-center p-3">
                دسته بندی ها
            </h5>
            {{--            <button href="#" class="btn close-btn" @click.prevent="$root.closeCategoryMenu()">--}}
            {{--                <i class="it it-close"></i>--}}
            {{--            </button>--}}
            <div class="accordion" id="accordionCategories">
                @foreach($categories as $category)
                    <div class="top-mobile-category">
                        <div id="heading-mcat-{{ $category->id }}">
                            <div class="main-menu-button-box d-flex align-items-center">
                                <button class="btn btn-block text-left main-menu-button"
                                        type="button" data-toggle="collapse"
                                        data-target="#collapse-mcat-{{ $category->id }}"
                                        aria-expanded="false" aria-controls="collapse-mcat-{{ $category->id }}">
                                    {{ $category->name }}
                                </button>
                            </div>
                        </div>
                        <div id="collapse-mcat-{{ $category->id }}" class="collapse collapse-box"
                             aria-labelledby="heading-mcat-{{ $category->id }}"
                             data-parent="#accordionCategories">
                            <ul class="mobile-header-menu">
                                <li class="d-flex align-items-center ca-parent-link align-items-center">
                                        <a class="d-flex" href="{{ $category->link }}" title="{{$category->name}}">
                                            <span>همه ی موارد این دسته</span>
                                            <span class="it it-arrow-left p-0"></span>
                                        </a>
                                </li>
                                @foreach($category->children as $child)
                                    <li
                                            @if(!$child->children->count())
                                                class="d-flex align-items-center"
                                            @endif
                                    >
                                        @if(!$child->children->count())
                                            <a href="{{ $child->link }}">{{ $child->name }}</a>
                                        @else
                                            <!------------------------------------------------>
                                            <div class="accordion" id="accordionCategories2">
                                                <div class="top-mobile-category">
                                                    <div id="heading-mcat-{{ $child->id }}">
                                                        <div class="main-menu-button-box d-flex align-items-center">
                                                            <button class="btn btn-block text-left main-menu-button sub-ca-btn"
                                                                    type="button" data-toggle="collapse"
                                                                    data-target="#collapse-mcat-{{ $child->id }}"
                                                                    aria-expanded="false"
                                                                    aria-controls="collapse-mcat-{{ $child->id }}">
                                                                {{ $child->name }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="collapse-mcat-{{ $child->id }}"
                                                     class="collapse collapse-box"
                                                     aria-labelledby="heading-mcat-{{ $child->id }}"
                                                     data-parent="#accordionCategories2">
                                                    <ul class="mobile-header-menu">
                                                        <li class="d-flex align-items-center ca-parent-link align-items-center">
                                                            <a class="d-flex" href="{{ $child->link }}" title="{{$child->name}}">
                                                                <span>همه ی موارد این دسته</span>
                                                                <span class="it it-arrow-left p-0"></span>
                                                            </a>
                                                        </li>
                                                        @foreach($child->children as $sub_child)
                                                            <li class="d-flex align-items-center">
                                                                <a href="{{ $sub_child->link }}">{{ $sub_child->name }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                            <!------------------------------------------------>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@else
    <!--    <div class="category-sidebar-cover" @click.prevent="$root.closeCategoryMenu()"></div>
    <categories mobile>
        <div class="mobile-category-menu">
            <button class="btn btn-m open-btn">
                <i class="it it-category mit"></i>
            </button>
        </div>
    </categories>
    -->
@endif

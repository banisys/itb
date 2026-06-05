@if (isset($categories))
    <div id="category-menu-container">
        <a href="#"
           id="btn-category-menu"
           @click.prevent="$root.showCategoryMenu"
           @mouseover="$root.showCategoryMenu"
           @mouseleave="$root.hideCategoryMenu"
           class="d-flex"
        >
            <div class="ca-menu-btn-icon d-flex justify-content-center align-items-center">
                <i class="it it-category"></i>
            </div>
            <div class="ca-menu-btn-text d-flex justify-content-center align-items-center">
                دسته بندی
            </div>
        </a>


        <div id="category-menu"
             @mouseleave="$root.hideCategoryMenu"
             @click="$root.showCategoryMenu"
             @mouseover="$root.showCategoryMenu"
        >
            {{--
            <div class="category-menu-wrapper" @mousemove="$root.hideCategoryMenu"></div>
            <a href="#"
               id="btn-2-category-menu"
               @click.prevent="$root.showCategoryMenu"
               class="btn btn-block">
                <i class="it it-category"></i>
                دسته بندی
            </a>
            --}}
            <div class="row">
                <div class="l-1 col main-cats">
                    @foreach($categories as $category)
                        <div
                                data-id="#cat-{{ $category->id }}" class="{{ $loop->index === 0 ? 'active' : '' }}">
                            <a href="{{ $category->link }}"
                               @mouseover="$root.showSubCategory('#cat-{{ $category->id }}')">
                                <i class="it it-{{ $category->icon }}"></i>{{ $category->name }}</a>
                        </div>
                    @endforeach
                </div>
                <div class="col sub-cats" style="position: relative">
                    @foreach($categories as $category)
                        <div id="cat-{{ $category->id }}" class="sub"
                             style="{{ $loop->index === 0 ? 'display:block;' : '' }}">
                            <div class="flex-container">
                                @foreach($category->children as $child)
                                    <div class="flex-item">
                                        <a href="{{ $child->link }}">{{ $child->name }}</a>
                                    </div>
                                    @if ($child->children->count())
                                        @foreach($child->children as $child1)
                                            <div class="l-3 flex-item">
                                                <a href="{{ $child1->link }}">{{ $child1->name }}</a>
                                            </div>
                                        @endforeach
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@else
    <div id="category-menu-container">
        <categories>
            <a href="#"
               id="btn-category-menu"
               class="btn btn-block">
                <i class="it it-category"></i>
                دسته بندی
            </a>
        </categories>
    </div>
@endif

<div class="simple-products {{ $class }}">
    <h3 class="box-title">{{ $title }}</h3>

    <div class="bg-white shadow-sm rounded">
        <div class="row no-gutters">
            @foreach($products as $product)
                <div class="col text-center pt-2 pr-2 pl-2 pb-4">
                    <a href="{{ $product->link }}" title="{{ $product->name }}">
                        @if($image = $product->image)
                            <picture>
                                <source type="image/jpg" srcset="{{ $image['url']['small'] }}">
                                <img
                                    src="{{ $image['url']['small'] }}"
                                    alt="{{ $product->name }}"
                                    title="{{ $product->name }}"
                                    width="164" height="150">
                            </picture>
                        @endif
                    </a>
                    <div class="title mt-2 mb-2">
                        <a href="{{ $product->link }}">
                            {{ $product->name }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

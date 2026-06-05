@extends('layouts.modules.index')

@section('module_content_' . $module->id)
    @if($module->widget->data)
        <categories-tree-active-check
                :category-id="{{ isset($category) ? ($category->parent ? ($category->parent->parent ? $category->parent->parent->id : $category->parent->id) : $category->id) : 0 }}"></categories-tree-active-check>
        <div id="categories-accordion" class="categories-tree">
            <div class="list-group list-group-flush">
                @foreach($module->widget->data['categories'] as $category)
                    <div class="h">
                        <div class="list-group-item list-group-item-action" data-toggle="collapse"
                             data-target="#category-{{ $category->id }}" aria-expanded="false"
                             aria-controls="category-{{ $category->id }}">
                            <span><i class="fa fa-plus"></i></span>
                            <span><i class="fa fa-minus"></i></span>
                            <span>{{ $category->name }}</span>
                        </div>
                        <a class="a" href="{{ route('site.category.products', [$category->id]) }}"><i
                                    class="fa fa-external-link"></i></a>

                        <div id="category-{{ $category->id }}" class="collapse" data-parent="#categories-accordion">
                            <div class="list-group list-group-flush">
                                @foreach($category->children as $child)

                                    <a href="{{ route('site.category.products', [$child->id]) }}"
                                       class="list-group-item list-group-item-action">{{ $child->name }}</a>
                                    @if ($child->children->count() > 0)
                                        <div class="list-group">
                                            @foreach($child->children as $child1)
                                                <a class="list-group-item"
                                                   href="{{ route('site.category.products', [$child1->id]) }}">{{ $child1->name }}</a>
                                            @endforeach
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
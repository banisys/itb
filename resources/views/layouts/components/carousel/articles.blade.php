<div id="{{ isset($id) ? $id : '' }}" class="{{ isset($class) ? $class : '' }}">
    @if (isset($title))
        <h3 class="part-title">{{ $title }}</h3>
    @endif

    <div style="min-height:155px;">
        <my-articles
                :images="{{ json_encode($articles) }}"
                with-caption
                tag-category="{{ isset($tag_category) ? $tag_category : ''}}"
                tag-parent-category="{{ isset($tag_parent_category) ? $tag_parent_category : '' }}"
                url="{{ $url }}"
        >
        </my-articles>
    </div>
</div>


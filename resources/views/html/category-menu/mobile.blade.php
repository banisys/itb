@if (isset($categories))
    <div class="category-menu-sidebar-cover" @click.prevent="$root.closeCategoryMenu()"></div>

    <div class="mobile-category-menu">
    </div>
@endif

<ul class="nav nav-tabs" id="myTab" role="tablist">
    @foreach ($tabs as $tab)
        <li class="nav-item" @click="{{ isset($tab['onclick']) ? $tab['onclick'] : '' }}">
            @if (!isset($tab['link']))
                <a class="nav-link {{ isset($tab['active']) ? 'active' : ''}}" id="{{ $tab['name'] }}-tab" data-toggle="tab" href="#{{ $tab['name'] }}" role="tab" aria-controls="{{ $tab['name'] }}" aria-selected="{{ isset($tab['active']) ? 'true' : 'false'}}">
                    @if (isset($tab['icon']))
                        <i class="{{ $tab['icon'] }}"></i>
                    @endif
                    {!! $tab['label'] !!}
                </a>
            @else
                <a class="nav-link" href="#" @click.prevent="$root.scrollTo('{{ $tab['link'] }}')">
                    @if (isset($tab['icon']))
                        <i class="{{ $tab['icon'] }}"></i>
                    @endif
                    {!! $tab['label'] !!}
                </a>
            @endif
        </li>
    @endforeach
</ul>
<div class="tab-content" id="myTabContent">

    @foreach ($tabs as $tab)
        @if (!isset($tab['link']))
            <div class="tab-pane fade {{ isset($tab['active']) ? 'show active' : ''}}"
                 id="{{ $tab['name'] }}" role="tabpanel" aria-labelledby="{{ $tab['name'] }}-tab">
                @if(isset(${$tab['name']}))
                {{ ${$tab['name']} }}
                @endif
            </div>
        @endif
    @endforeach

</div>
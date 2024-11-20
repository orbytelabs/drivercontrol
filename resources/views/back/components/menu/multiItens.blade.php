<!-- Layouts -->
<li class="menu-item">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons {{ $icon }}"></i>
      <div class="text-truncate" data-i18n="{{ $name }}">{{ $name }}</div>
    </a>
    @isset($subitens)
        <ul class="menu-sub">
            @foreach ($subitens as $x)
                <li class="menu-item">
                    <a href="{{ Route($x['route']) }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">{{ $x['name'] }}</div>
                    </a>
                </li>
            @endforeach
        </ul>
    @endisset
  </li>
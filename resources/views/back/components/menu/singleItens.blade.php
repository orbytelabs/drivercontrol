<li class="menu-item menu-item-{{ $link }}">
    <a href="{{ route($link) }}" class="menu-link">
      <i class="menu-icon tf-icons {{ $icon }}"></i>
      <div class="text-truncate" data-i18n="Basic">{{ $name }}</div>
      @isset($bagde)
        <span class="badge rounded-pill bg-danger ms-auto">{{ $bagde }}</span>
      @endisset
          
    </a>
  </li>


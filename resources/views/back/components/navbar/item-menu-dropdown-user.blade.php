<li>
    <a class="dropdown-item" href="{{ route($route) }}">
      <i class="{{ $icon }} bx-md me-3"></i><span>{{ $title }}</span>
      @if (isset($bgCount))
        <span class="flex-shrink-0 badge rounded-pill bg-danger">{{ $bgCount }}</span>
      @endif
    </a>
  </li>

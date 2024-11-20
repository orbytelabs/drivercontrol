<li>
    <a class="dropdown-item" href={{ route($route) }}">
      <div class="d-flex">
        <div class="flex-shrink-0 me-3">
          <div class="avatar avatar-online">
            <img src="../assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
          </div>
        </div>
        <div class="flex-grow-1">
          <h6 class="mb-0">{{ Auth::user()->first_name .' '. Auth::user()->last_name }}</h6>
          <small class="text-muted">Admin</small>
        </div>
      </div>
    </a>
  </li>
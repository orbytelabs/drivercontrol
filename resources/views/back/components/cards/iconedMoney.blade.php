<div class="col-lg-6 col-md-12 col-6 mb-6">
    <div class="card h-100">
      <div class="card-body">
        <div class="card-title d-flex align-items-start justify-content-between mb-4">
          <div class="avatar flex-shrink-0">
            <img
              src="../assets/img/icons/unicons/{{ $unicons }}.png"
              alt="chart success"
              class="rounded" />
          </div>
          <div class="dropdown">
            <button
              class="btn p-0"
              type="button"
              id="cardOpt3"
              data-bs-toggle="dropdown"
              aria-haspopup="true"
              aria-expanded="false">
              <i class="bx bx-dots-vertical-rounded text-muted"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
              <a class="dropdown-item" href="javascript:void(0);">Abrir {{ $title }}</a>
              {{-- <a class="dropdown-item" href="javascript:void(0);">Apagar</a> --}}
            </div>
          </div>
        </div>
        <p class="mb-1">{{ $title }}</p>
        <h4 class="card-title mb-3">R$ {{ $money }}</h4>
        <small class="text-success fw-medium"><i class="bx bx-up-arrow-alt"></i> {{ $precent }}</small>
      </div>
    </div>
  </div>
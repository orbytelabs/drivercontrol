<div class="col-xxl-12 mb-12 order-0">
    <div class="card">
      <div class="d-flex align-items-start row">
        <div class="col-sm-7">
          <div class="card-body">
            <h5 class="card-title text-primary mb-3">Parabéns John! 🎉</h5>
            <p class="mb-6">
                @if(isset($textCongrats))
                    {{ $textCongrats }}
                @else
                    Nada para ver aqui!
                @endif
            </p>

            <a href="javascript:;" class="btn btn-sm btn-outline-primary">Ver Conquistas</a>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-left">
          <div class="card-body pb-0 px-0 px-md-6">
            <img
              src="../assets/img/illustrations/man-with-laptop.png"
              height="175"
              class="scaleX-n1-rtl"
              alt="View Badge User" />
          </div>
        </div>
      </div>
    </div>
  </div>
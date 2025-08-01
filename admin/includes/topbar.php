<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">
  <!-- Sidebar Toggle -->
  <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
    <i class="fa fa-bars"></i>
  </button>

  <!-- Tìm kiếm -->
  <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 navbar-search">
    <div class="input-group">
      <input type="text" class="form-control bg-light border-0 small" placeholder="Tìm kiếm..." />
      <div class="input-group-append">
        <button class="btn btn-primary" type="button">
          <i class="fas fa-search fa-sm"></i>
        </button>
      </div>
    </div>
  </form>

  <!-- Đăng xuất -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
        <span class="mr-2 text-gray-600 small">
          <?= $_SESSION['user']['name'] ?? 'Người dùng'; ?>
        </span>
        <img class="img-profile rounded-circle" src="../img/undraw_profile.svg" />
      </a>
      <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
          <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Đăng xuất
        </a>
      </div>
    </li>
  </ul>
</nav>

<!-- Modal Đăng xuất -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bạn muốn đăng xuất?</h5>
        <button class="close" type="button" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">Chọn "Đăng xuất" nếu bạn thật sự muốn kết thúc phiên làm việc.</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-dismiss="modal">Huỷ</button>
        <a class="btn btn-primary" href="<?= (basename(__DIR__) === 'includes') ? '../dangxuat.php' : '../dangxuat.php' ?>">
          Đăng xuất
        </a>
      </div>
    </div>
  </div>
</div>
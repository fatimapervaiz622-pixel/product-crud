<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
function box($name, $type = 'text') {
    $extra = $type === 'number' ? 'min="0" step="any"' : '';
    echo "<input form='rowForm' name='$name' type='$type' placeholder='$name' $extra class='form-control form-control-sm mb-1' required>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shoe Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
  <aside class="bg-white border-end p-2 col-2">
    <div class="nav nav-pills flex-column gap-1">
      <a class="nav-link link-secondary" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      <a class="nav-link active" href="dashboard.php"><i class="bi bi-box me-2"></i>Products</a>
      <span class="nav-link disabled"><i class="bi bi-tag me-2"></i>Categories</span>
      <span class="nav-link disabled"><i class="bi bi-gear me-2"></i>Settings</span>
      <hr class="my-1">
      <a class="nav-link link-secondary" href="index.php" target="_blank"><i class="bi bi-shop me-2"></i>View Shop</a>
      <a class="nav-link link-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
    </div>
  </aside>

  <main class="col-10 p-3">
    <div class="card border-0 shadow-sm rounded-4 card-body">
      <div class="d-flex justify-content-between mb-2">
        <div><h4 class="fw-bold mb-0">Products</h4><small class="text-muted">Manage shoes, pricing, and stock.</small></div>
        <button id="add" class="btn btn-primary align-self-start"><i class="bi bi-plus-lg me-1"></i>Add Product</button>
      </div>
      <form id="rowForm"><input type="hidden" name="id"></form>
      <div class="table-responsive">
        <table id="products" class="table align-middle w-100">
          <thead class="table-light">
            <tr><th>ID</th><th>PRODUCT</th><th>BRAND</th><th>SPECS</th><th>PRICE</th><th>STOCK</th><th>ACTIONS</th></tr>
            <tr id="inputRow" class="d-none table-warning">
              <th>New</th>
              <th><?php box('name'); box('sku'); box('description'); ?>
                <input form="rowForm" type="file" name="photo" accept="image/*" class="form-control form-control-sm"></th>
              <th><?php box('brand'); box('category'); ?></th>
              <th><?php box('size'); box('color'); ?></th>
              <th><?php box('price', 'number'); ?></th>
              <th><?php box('stock', 'number'); ?></th>
              <th class="text-nowrap">
                <button form="rowForm" class="btn btn-success btn-sm"><i class="bi bi-check-lg"></i></button>
                <button type="button" id="cancel" class="btn btn-secondary btn-sm"><i class="bi bi-x-lg"></i></button>
              </th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function () {
  const form = $('#rowForm')[0];
  const esc = t => $('<div>').text(t).html();
  const small = t => '<div class="small text-muted">' + esc(t) + '</div>';

  const table = $('#products').DataTable({
    ajax: 'api.php?action=list',
    order: [],
    orderCellsTop: true,
    autoWidth: false,
    layout: { topStart: 'search', topEnd: 'info', bottomStart: null, bottomEnd: 'paging' },
    language: { search: '', searchPlaceholder: 'Search products' },
    columns: [
      { data: 'id', render: d => '#' + esc(d) },
      { data: 'name', render: (d, type, r) => {
          const pic = r.image
            ? $('<img>').attr({ src: r.image, width: 50, height: 50, class: 'rounded object-fit-cover' }).prop('outerHTML')
            : '<span class="fs-2">👟</span>';
          return '<div class="d-flex gap-2 align-items-center">' + pic + '<div><b>' + esc(d) + '</b>' +
            small(r.sku) + small(r.description) + '</div></div>';
      } },
      { data: 'brand', render: (d, type, r) => '<span class="badge rounded-pill text-bg-light border">' + esc(d) + '</span>' + small(r.category) },
      { data: 'size', render: (d, type, r) => 'Size ' + esc(d) + small(r.color) },
      { data: 'price', render: (d, type) => type === 'display' ? '<b>Rs ' + Number(d).toLocaleString() + '</b>' : Number(d) },
      { data: 'stock', render: (d, type) => type !== 'display' ? Number(d) :
          '<span class="badge rounded-pill ' + (d < 10 ? 'text-bg-warning' : 'text-bg-success') + '">' + Number(d) + ' in stock</span>' },
      { data: null, orderable: false, className: 'text-nowrap', defaultContent:
          '<button class="btn btn-warning btn-sm edit"><i class="bi bi-pencil-fill"></i></button> ' +
          '<button class="btn btn-danger btn-sm delete"><i class="bi bi-trash-fill"></i></button>' }
    ]
  });

  function closeRow() {
    form.reset();
    form.elements.id.value = '';
    $('#inputRow').addClass('d-none');
  }
  function openRow(row) {
    closeRow();
    if (row) {
      ['id', 'name', 'sku', 'description', 'brand', 'category', 'size', 'color', 'price', 'stock']
        .forEach(f => form.elements[f].value = row[f]);
    }
    $('#inputRow').removeClass('d-none');
    form.elements.name.focus();
  }
  const done = () => { closeRow(); table.ajax.reload(null, false); };
  const fail = x => alert(x.responseJSON?.error || 'Request failed');
  const rowOf = button => table.row($(button).closest('tr')).data();

  $('#add').on('click', () => openRow());
  $('#cancel').on('click', closeRow);
  $('#products').on('click', '.edit', function () { openRow(rowOf(this)); });
  $('#products').on('click', '.delete', function () {
    const row = rowOf(this);
    if (confirm('Delete ' + row.name + '?')) $.post('api.php?action=delete', { id: row.id }).done(done).fail(fail);
  });
  $('#rowForm').on('submit', function (e) {
    e.preventDefault();
    $.ajax({ url: 'api.php?action=save', method: 'POST', data: new FormData(form), processData: false, contentType: false })
      .done(done).fail(fail);
  });
});
</script>
</body>
</html>
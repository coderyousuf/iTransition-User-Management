<?php
require_once 'auth_check.php';
require_once 'config.php';

$mysqli = db_connect();
$sql = "SELECT id, name, email, status, last_login, created_at 
        FROM users 
        ORDER BY (last_login IS NULL), last_login DESC, id DESC";
$q = $mysqli->prepare($sql);
$q->execute();
$res = $q->get_result();
$users = $res->fetch_all(MYSQLI_ASSOC);
$q->close();
$mysqli->close();


require_once 'header.php';
?>
<div class="row">
  <div class="col-12">
    <h2>User List</h2>

    <form method="post" action="<?= base_url('/actions.php') ?>" id="toolbarForm">
      <div class="toolbar d-flex gap-2">
        <button name="action" value="block" class="btn btn-outline-primary">Block</button>
        <button name="action" value="unblock" class="btn btn-outline-success">Unblock</button>
        <button name="action" value="delete" class="btn btn-outline-danger">Delete</button>
        <button name="action" value="delete_unverified" class="btn btn-outline-danger">Delete unverified</button>
        <div class="ms-auto">
          <input type="text" name="filter" placeholder="Filter e-mail/name" class="form-control" id="filterInput">
        </div>
      </div>

      <table class="table table-bordered mt-2">
        <thead>
          <tr>
            <th class="table-checkbox"><input id="selectAll" type="checkbox"></th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Last login</th>
          </tr>
        </thead>
        <tbody id="usersTable">
          <?php foreach ($users as $u): ?>
            <tr>
              <td class="table-checkbox">
                <input type="checkbox" name="ids[]" value="<?= (int)$u['id'] ?>">
              </td>
              <td><?= htmlspecialchars($u['name']) ?></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= htmlspecialchars($u['status']) ?></td>
              <td><?= $u['last_login'] ? htmlspecialchars($u['last_login']) : '—' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </form>
  </div>
</div>

<script>
document.getElementById('selectAll').addEventListener('change', function(){
  const checked = this.checked;
  document.querySelectorAll('input[name="ids[]"]').forEach(cb => cb.checked = checked);
});

// Filter client-side (basic)
document.getElementById('filterInput').addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('#usersTable tr').forEach(tr => {
    const name = tr.cells[1].textContent.toLowerCase();
    const email = tr.cells[2].textContent.toLowerCase();
    tr.style.display = (name.includes(q) || email.includes(q)) ? '' : 'none';
  });
});

// Submit toolbar form only if at least one check or action that doesn't need selection
document.querySelectorAll('button[name="action"]').forEach(btn => {
  btn.addEventListener('click', function(e){
    const action = this.value;
    const ids = Array.from(document.querySelectorAll('input[name="ids[]"]:checked')).map(n => n.value);
    if (action !== 'delete_unverified' && ids.length === 0) {
      e.preventDefault();
      alert('Select at least one user.');
    } else {
      // let form submit
    }
  });
});
</script>

<?php require_once 'footer.php'; ?>

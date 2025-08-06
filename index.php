<?php
$conn = new mysqli("localhost", "root", "", "coverage_db");
if ($conn->connect_error) die("DB connection failed");

$result = $conn->query("SELECT * FROM db_inventory ORDER BY part_type, model");
$shipment_result = $conn->query("SELECT * FROM shipment_data");

$months = ['jul', 'aug', 'sep', 'oct', 'nov'];
$monthHeaders = [
  'jul' => ['Jul 25', '95K'],
  'aug' => ['Aug 25', '115K'],
  'sep' => ['Sep 25', '130K'],
  'oct' => ['Oct 25', '130K'],
  'nov' => ['Nov 25', '120K'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title></title>
  <h4 class="animated-title">Import Inventory Coverage - Components</h4>

  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { background: #f4f6f9; font-family: Arial, sans-serif; }
    h4 { font-weight: bold; text-align: center; margin-bottom: 20px; }
    table th, table td {
      text-align: center; font-size: 13px; vertical-align: middle; padding: 4px;
    }
    .table-bordered th, .table-bordered td { border: 1px solid #000 !important; }
    .bar-cell {
      width: 28px; height: 18px; border: 1px solid #999; cursor: pointer;
      margin: auto; border-radius: 2px;
    }
    .bar-filled { background-color: #28a745; }
    .bar-hatched {
      background: repeating-linear-gradient(45deg, #a8e6a2, #a8e6a2 2px, white 2px, white 4px);
      border: 1px solid #999;
    }
    .table-dark th {
      background-color: #212529 !important;
      color: #fff !important;
      font-weight: bold;
    }
    .shipment-table {
      width: 75%; margin: 0 auto 20px; font-size: 13px;
    }
    .shipment-table th, .shipment-table td {
      border: 1px solid #000; padding: 6px 10px; text-align: center;
    }
    .shipment-table thead { background-color: #e9ecef; font-weight: bold; }
    .shipment-title {
      font-weight: bold; margin-top: 30px; text-align: center; font-size: 16px;
    }
    .shipment-alert {
      background-color: #f6c344; border: 1px solid #cc9900; color: #000;
      font-weight: bold; padding: 12px; border-radius: 4px; text-align: center;
    }


.animated-title {
  color: red;
  text-align: center;
  font-weight: bold;
  font-size: 24px;
  animation: fadeBounce 1.2s ease-in-out;
}

@keyframes fadeBounce {
  0% {
    opacity: 0;
    transform: translateY(-20px);
  }
  50% {
    opacity: 0.7;
    transform: translateY(10px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
</head>
<body>
<div class="container mt-4">
  <table class="table table-bordered table-sm">
    <thead class="table-dark">
      <tr>
        <th rowspan="2">SN</th>
        <th rowspan="2">Part</th>
        <th rowspan="2">Model</th>
        <th rowspan="2">Coverage Days</th>
        <th rowspan="2">After Arrival</th>
        <th rowspan="2">Status</th>
        <?php foreach ($monthHeaders as $label => $info): ?>
          <th colspan="4">
            <div style="display:flex; flex-direction:column; align-items:center; width:100%;">
              <div style="background:#343a40; color:#fff; padding:4px 6px; font-size:13px; font-weight:bold; width:100%;">
                <?= $info[0] ?>
              </div>
              <div style="background:#ffc107; color:#000; padding:4px 6px; font-size:13px; font-weight:bold; width:100%;">
                <?= $info[1] ?>
              </div>
            </div>
          </th>
        <?php endforeach; ?>
      </tr>
      <tr>
        <?php foreach ($months as $m): ?>
          <?php for ($w = 1; $w <= 4; $w++): ?>
            <th><small>W<?= $w ?></small></th>
          <?php endfor; ?>
        <?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
      <?php $sn = 1; while($r = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $sn++ ?></td>
          <td contenteditable onblur="upd(<?= $r['id'] ?>,'part_type',this.innerText)"><?= $r['part_type'] ?></td>
          <td contenteditable onblur="upd(<?= $r['id'] ?>,'model',this.innerText)"><?= $r['model'] ?></td>
          <td contenteditable onblur="upd(<?= $r['id'] ?>,'coverage_days',this.innerText)"><?= $r['coverage_days'] ?></td>
          <td contenteditable onblur="upd(<?= $r['id'] ?>,'arrival_week',this.innerText)"><?= $r['arrival_week'] ?></td>
          <td contenteditable onblur="upd(<?= $r['id'] ?>,'shipment_status',this.innerText)"><?= $r['shipment_status'] ?></td>
          <?php foreach ($months as $month): ?>
            <?php for ($w = 1; $w <= 4; $w++): 
              $fullCol = "{$month}_wk{$w}";
              $partialCol = "{$month}_wk{$w}_partial";
              $isFilled = isset($r[$fullCol]) && $r[$fullCol] == 1;
              $isPartial = isset($r[$partialCol]) && $r[$partialCol] == 1;
            ?>
            <td>
              <div class="bar-cell <?= $isFilled ? 'bar-filled' : ($isPartial ? 'bar-hatched' : '') ?>"
                   onclick="toggleBar(<?= $r['id'] ?>, '<?= $fullCol ?>', '<?= $partialCol ?>', this)">
              </div>
            </td>
            <?php endfor; ?>
          <?php endforeach; ?>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<div class="shipment-alert">
  Remark
</div>

<h5 class="shipment-title">Shipment Detail</h5>
<table class="shipment-table">
  <thead>
    <tr>
      <th>ETA</th>
      <th>QTY</th>
    </tr>
  </thead>
  <tbody>
    <?php while($s = $shipment_result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($s['ETA']) ?></td>
        <td><?= htmlspecialchars($s['QTY']) ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<div class="shipment-alert">
  Shipment at port. Under clearance due to EDB quota expiry
</div>

<script>
function upd(id, col, val) {
  fetch('updatedata.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `id=${id}&column=${col}&value=${encodeURIComponent(val)}`
  });
}

function toggleBar(id, fullCol, partialCol, cell) {
  if (cell.classList.contains('bar-filled')) {
    cell.classList.remove('bar-filled');
    cell.classList.add('bar-hatched');
    upd(id, fullCol, 0);
    upd(id, partialCol, 1);
  } else if (cell.classList.contains('bar-hatched')) {
    cell.classList.remove('bar-hatched');
    upd(id, partialCol, 0);
  } else {
    cell.classList.add('bar-filled');
    upd(id, fullCol, 1);
  }
}
</script>
</body>
</html>

<?php
session_start();
require_once "db.php";

$msg = "";
$err = "";

// --- Actions (POST) ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $act = $_POST["action"] ?? "";

    if ($act === "login") {
        $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
        $pass = $_POST["password"] ?? "";
        $res = mysqli_query($conn, "SELECT customer_id, full_name, email, password_hash FROM customers WHERE email='$email' LIMIT 1");
        $user = $res ? mysqli_fetch_assoc($res) : null;
        $valid = false;
        if ($user) {
            if (password_verify($pass, $user["password_hash"])) {
                $valid = true;
            } elseif (hash_equals($user["password_hash"], $pass)) {
                $valid = true;
            }
        }
        if ($valid) {
            $_SESSION["customer_id"] = (int)$user["customer_id"];
            $_SESSION["customer_name"] = $user["full_name"];
            $msg = "Welcome back, " . $user["full_name"] . ".";
        } else {
            $err = "Invalid email or password.";
        }
    } elseif ($act === "logout") {
        unset($_SESSION["customer_id"], $_SESSION["customer_name"]);
        $msg = "Logged out.";
    } elseif ($act === "add_car") {
        $plate = mysqli_real_escape_string($conn, trim($_POST["plate_id"]));
        $model = mysqli_real_escape_string($conn, trim($_POST["model"]));
        $year = (int)$_POST["year"];
        $color = mysqli_real_escape_string($conn, trim($_POST["color"]));
        $cat = mysqli_real_escape_string($conn, trim($_POST["category"]));
        $rate = (float)$_POST["daily_rate"];
        $status = mysqli_real_escape_string($conn, $_POST["status"]);
        $office_id = (int)$_POST["office_id"];
        $ok = mysqli_query($conn, "INSERT INTO cars (plate_id,model,year,color,category,daily_rate,status,office_id) VALUES ('$plate','$model',$year,'$color','$cat',$rate,'$status',$office_id)");
        $ok ? $msg = "Car added." : $err = mysqli_error($conn);
    } elseif ($act === "car_status") {
        $id = (int)$_POST["car_id"];
        $status = mysqli_real_escape_string($conn, $_POST["status"]);
        $ok = mysqli_query($conn, "UPDATE cars SET status='$status' WHERE car_id=$id");
        $ok ? $msg = "Car #$id updated." : $err = mysqli_error($conn);
    } elseif ($act === "add_customer") {
        $name = mysqli_real_escape_string($conn, trim($_POST["full_name"]));
        $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
        $pass = mysqli_real_escape_string($conn, password_hash($_POST["password"], PASSWORD_DEFAULT));
        $phone = mysqli_real_escape_string($conn, trim($_POST["phone"]));
        $lic = mysqli_real_escape_string($conn, trim($_POST["license_number"]));
        $addr = mysqli_real_escape_string($conn, trim($_POST["address"]));
        $ok = mysqli_query($conn, "INSERT INTO customers (full_name,email,password_hash,phone,license_number,address) VALUES ('$name','$email','$pass','$phone','$lic','$addr')");
        if ($ok) {
            $new_id = (int)mysqli_insert_id($conn);
            $_SESSION["customer_id"] = $new_id;
            $_SESSION["customer_name"] = $name;
            $msg = "Customer registered and signed in.";
        } else {
            $err = mysqli_error($conn);
        }
    } elseif ($act === "reserve") {
        $cust_id = (int)$_POST["customer_id"];
        $car_id = (int)$_POST["car_id"];
        $p_off = (int)$_POST["pickup_office_id"];
        $r_off = (int)$_POST["return_office_id"];
        $start = mysqli_real_escape_string($conn, $_POST["start_date"]);
        $end = mysqli_real_escape_string($conn, $_POST["end_date"]);
        $car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT daily_rate, status FROM cars WHERE car_id=$car_id"));
        if (!$car || $car["status"] !== "Active" || $end < $start) {
            $err = "Invalid car or dates.";
        } else {
            $days = max(1, (strtotime($end) - strtotime($start)) / 86400 + 1);
            $total = round($days * (float)$car["daily_rate"], 2);
            $ok = mysqli_query($conn, "INSERT INTO reservations (customer_id,car_id,pickup_office_id,return_office_id,start_date,end_date,reservation_status,total_amount) VALUES ($cust_id,$car_id,$p_off,$r_off,'$start','$end','Reserved',$total)");
            $ok ? $msg = "Reserved #$car_id (Total: $total)." : $err = mysqli_error($conn);
        }
    } elseif ($act === "pickup") {
        $rid = (int)$_POST["reservation_id"];
        $cid = (int)$_POST["car_id"];
        mysqli_query($conn, "UPDATE reservations SET reservation_status='Picked Up', pickup_date=NOW() WHERE reservation_id=$rid");
        mysqli_query($conn, "UPDATE cars SET status='Rented' WHERE car_id=$cid");
        $msg = "Reservation #$rid picked up.";
    } elseif ($act === "return_car") {
        $rid = (int)$_POST["reservation_id"];
        $cid = (int)$_POST["car_id"];
        $roff = (int)$_POST["return_office_id"];
        mysqli_query($conn, "UPDATE reservations SET reservation_status='Returned', return_date=NOW(), return_office_id=$roff WHERE reservation_id=$rid");
        mysqli_query($conn, "UPDATE cars SET status='Active', office_id=$roff WHERE car_id=$cid");
        $msg = "Reservation #$rid returned.";
    } elseif ($act === "cancel") {
        $rid = (int)$_POST["reservation_id"];
        mysqli_query($conn, "UPDATE reservations SET reservation_status='Cancelled' WHERE reservation_id=$rid");
        $msg = "Reservation #$rid cancelled.";
    } elseif ($act === "pay") {
        $rid = (int)$_POST["reservation_id"];
        $amt = (float)$_POST["amount"];
        $method = mysqli_real_escape_string($conn, $_POST["payment_method"]);
        $status = mysqli_real_escape_string($conn, $_POST["payment_status"]);
        mysqli_query($conn, "INSERT INTO payments (reservation_id,payment_date,amount,payment_method,payment_status) VALUES ($rid,CURDATE(),$amt,'$method','$status')");
        $msg = "Payment recorded for #$rid.";
    }
}

// --- Filters & Data ---
$tab = $_GET["tab"] ?? "search";
$active_cust_id = (int)($_SESSION["customer_id"] ?? 0);
$start_date = $_GET["start_date"] ?? "2026-12-21";
$end_date = $_GET["end_date"] ?? "2026-12-23";
$cat_f = $_GET["category"] ?? "";
$model_f = trim($_GET["model"] ?? "");
$color_f = trim($_GET["color"] ?? "");
$max_rate = $_GET["max_rate"] ?? "";
$office_f = $_GET["office_id"] ?? "";
$only_avail = isset($_GET["only_available"]);

$offices = [];
$q = mysqli_query($conn, "SELECT * FROM offices ORDER BY office_name");
while ($r = mysqli_fetch_assoc($q)) $offices[] = $r;

$customers = [];
$q = mysqli_query($conn, "SELECT * FROM customers ORDER BY full_name");
while ($r = mysqli_fetch_assoc($q)) $customers[] = $r;

$stats = [
    "cars" => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM cars"))["c"],
    "active" => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM cars WHERE status='Active'"))["c"],
    "bookings" => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM reservations"))["c"],
    "paid" => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) s FROM payments WHERE payment_status='Paid'"))["s"],
];

$cars_sql = "SELECT cars.*, offices.office_name FROM cars JOIN offices ON cars.office_id=offices.office_id WHERE 1=1";
if ($office_f !== "" && is_numeric($office_f)) $cars_sql .= " AND cars.office_id=" . (int)$office_f;
if ($cat_f !== "") $cars_sql .= " AND cars.category='" . mysqli_real_escape_string($conn, $cat_f) . "'";
if ($model_f !== "") $cars_sql .= " AND cars.model LIKE '%" . mysqli_real_escape_string($conn, $model_f) . "%'";
if ($color_f !== "") $cars_sql .= " AND cars.color LIKE '%" . mysqli_real_escape_string($conn, $color_f) . "%'";
if ($max_rate !== "" && is_numeric($max_rate)) $cars_sql .= " AND cars.daily_rate<=" . (float)$max_rate;
if ($only_avail) {
    $s = mysqli_real_escape_string($conn, $start_date);
    $e = mysqli_real_escape_string($conn, $end_date);
    $cars_sql .= " AND cars.status='Active' AND cars.car_id NOT IN (SELECT car_id FROM reservations WHERE reservation_status IN ('Reserved','Picked Up') AND NOT (end_date<'$s' OR start_date>'$e'))";
}
$cars_q = mysqli_query($conn, $cars_sql . " ORDER BY cars.car_id");

$bookings_q = mysqli_query($conn, "SELECT r.*, c.full_name, cars.model, cars.plate_id, po.office_name p_off, ro.office_name r_off FROM reservations r JOIN customers c ON r.customer_id=c.customer_id JOIN cars ON r.car_id=cars.car_id JOIN offices po ON r.pickup_office_id=po.office_id JOIN offices ro ON r.return_office_id=ro.office_id ORDER BY r.reservation_id DESC");

// Reports
$r1_from = $_GET["r1_from"] ?? "2026-12-01"; $r1_to = $_GET["r1_to"] ?? "2026-12-25";
$r2_day = $_GET["r2_day"] ?? "2026-12-14";
$r3_cust = (int)($_GET["r3_cust"] ?? 1);
$r4_from = $_GET["r4_from"] ?? "2026-12-01"; $r4_to = $_GET["r4_to"] ?? "2026-12-31";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Car Rental System</title>
<style>
  *{box-sizing:border-box} body{margin:0;font-family:Segoe UI,Arial,sans-serif;background:#f3f5fa;color:#111827}
  nav{background:#0f172a;color:#fff;padding:14px 24px;display:flex;gap:10px;flex-wrap:wrap;align-items:center}
  nav b{margin-right:auto;font-size:18px}
  nav a{color:#cbd5e1;text-decoration:none;padding:7px 12px;border-radius:8px;font-size:14px}
  nav a.active,nav a:hover{background:#2563eb;color:#fff}
  .wrap{max-width:1220px;margin:22px auto;padding:0 16px 40px}
  .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:16px}
  .box{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:14px}
  .box small{color:#6b7280;display:block} .box strong{font-size:24px}
  .card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px;margin-bottom:16px}
  .row{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
  input,select,button{padding:8px 10px;border:1px solid #cbd5e1;border-radius:8px;font-size:13px}
  button{background:#2563eb;color:#fff;border:none;font-weight:600;cursor:pointer}
  button.sec{background:#475569}
  .msg{background:#dcfce7;color:#166534;padding:10px 14px;border-radius:8px;margin-bottom:12px}
  .err{background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:8px;margin-bottom:12px}
  .tw{overflow-x:auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px}
  table{width:100%;border-collapse:collapse;font-size:13px}
  th,td{padding:9px 10px;border-bottom:1px solid #e5e7eb;text-align:left;white-space:nowrap}
  th{background:#f8fafc}
  .badge{padding:3px 8px;border-radius:999px;font-size:11px;font-weight:700;background:#e2e8f0}
  .Active,.Paid,.Returned{background:#dcfce7;color:#166534}
  .Rented,.Reserved,.Picked\ Up{background:#fef3c7;color:#92400e}
  .Out\ of\ Service,.Cancelled,.Refunded{background:#fee2e2;color:#991b1b}
</style>
</head>
<body>
<nav>
  <b>Car Rental System</b>
  <a class="<?= $tab==='search'?'active':'' ?>" href="?tab=search">Search & Reserve</a>
  <a class="<?= $tab==='cars'?'active':'' ?>" href="?tab=cars">Cars</a>
  <a class="<?= $tab==='customers'?'active':'' ?>" href="?tab=customers">Sign Up / Customers</a>
  <a class="<?= $tab==='login'?'active':'' ?>" href="?tab=login"><?= $active_cust_id ? htmlspecialchars($_SESSION["customer_name"]) : "Login" ?></a>
  <a class="<?= $tab==='bookings'?'active':'' ?>" href="?tab=bookings">Bookings & Pay</a>
  <a class="<?= $tab==='reports'?'active':'' ?>" href="?tab=reports">Reports</a>
</nav>
<div class="wrap">
  <?php if ($msg): ?><div class="msg"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="err"><?= htmlspecialchars($err) ?></div><?php endif; ?>

  <div class="stats">
    <div class="box"><small>Total Cars</small><strong><?= $stats["cars"] ?></strong></div>
    <div class="box"><small>Active Cars</small><strong><?= $stats["active"] ?></strong></div>
    <div class="box"><small>Reservations</small><strong><?= $stats["bookings"] ?></strong></div>
    <div class="box"><small>Total Paid</small><strong><?= number_format((float)$stats["paid"],2) ?></strong></div>
  </div>

  <?php if ($tab === "login"): ?>
    <div class="card">
      <?php if ($active_cust_id): ?>
        <p class="row">Signed in as <strong><?= htmlspecialchars($_SESSION["customer_name"]) ?></strong> (#<?= $active_cust_id ?>)
          <form method="POST" class="row"><input type="hidden" name="action" value="logout"><button class="sec">Logout</button></form>
        </p>
      <?php else: ?>
        <form method="POST" class="row">
          <input type="hidden" name="action" value="login">
          <input type="email" name="email" placeholder="Email" required>
          <input type="password" name="password" placeholder="Password" required>
          <button>Login</button>
        </form>
      <?php endif; ?>
    </div>

  <?php elseif ($tab === "search"): ?>
    <div class="card">
      <form method="GET" class="row">
        <input type="hidden" name="tab" value="search">
        <select name="office_id"><option value="">All Offices</option><?php foreach($offices as $o): ?><option value="<?=$o['office_id']?>" <?=$office_f==$o['office_id']?'selected':''?>><?=htmlspecialchars($o['office_name'])?></option><?php endforeach; ?></select>
        <input name="category" placeholder="Category" value="<?=htmlspecialchars($cat_f)?>">
        <input name="model" placeholder="Model" value="<?=htmlspecialchars($model_f)?>">
        <input name="color" placeholder="Color" value="<?=htmlspecialchars($color_f)?>">
        <input type="number" step="0.01" name="max_rate" placeholder="Max rate" value="<?=htmlspecialchars($max_rate)?>">
        <input type="date" name="start_date" value="<?=$start_date?>">
        <input type="date" name="end_date" value="<?=$end_date?>">
        <label><input type="checkbox" name="only_available" <?=$only_avail?'checked':''?>> Available</label>
        <button>Search</button>
      </form>
    </div>
    <div class="tw"><table>
      <thead><tr><th>ID</th><th>Plate</th><th>Model</th><th>Year</th><th>Color</th><th>Category</th><th>Rate</th><th>Status</th><th>Office</th><th>Reserve</th></tr></thead>
      <tbody><?php while($c=mysqli_fetch_assoc($cars_q)): ?><tr>
        <td><?=$c['car_id']?></td><td><?=htmlspecialchars($c['plate_id'])?></td><td><?=htmlspecialchars($c['model'])?></td>
        <td><?=$c['year']?></td><td><?=htmlspecialchars($c['color'])?></td><td><?=htmlspecialchars($c['category'])?></td>
        <td><?=$c['daily_rate']?></td><td><span class="badge <?=htmlspecialchars($c['status'])?>"><?=htmlspecialchars($c['status'])?></span></td>
        <td><?=htmlspecialchars($c['office_name'])?></td>
        <td><?php if($c['status']==='Active'): ?>
          <form method="POST" class="row">
            <input type="hidden" name="action" value="reserve">
            <input type="hidden" name="car_id" value="<?=$c['car_id']?>">
            <input type="hidden" name="pickup_office_id" value="<?=$c['office_id']?>">
            <input type="hidden" name="start_date" value="<?=$start_date?>">
            <input type="hidden" name="end_date" value="<?=$end_date?>">
            <select name="customer_id"><?php foreach($customers as $cu): ?><option value="<?=$cu['customer_id']?>" <?=$active_cust_id===$cu['customer_id']?'selected':''?>><?=htmlspecialchars($cu['full_name'])?></option><?php endforeach; ?></select>
            <select name="return_office_id"><?php foreach($offices as $o): ?><option value="<?=$o['office_id']?>" <?=$o['office_id']==$c['office_id']?'selected':''?>><?=htmlspecialchars($o['office_name'])?></option><?php endforeach; ?></select>
            <button>Book</button>
          </form>
        <?php else: ?>—<?php endif; ?></td>
      </tr><?php endwhile; ?></tbody>
    </table></div>

  <?php elseif ($tab === "cars"): ?>
    <div class="card">
      <form method="POST" class="row">
        <input type="hidden" name="action" value="add_car">
        <input name="plate_id" placeholder="Plate" required>
        <input name="model" placeholder="Model" required>
        <input type="number" name="year" value="2025" required>
        <input name="color" placeholder="Color" required>
        <input name="category" placeholder="Category" required>
        <input type="number" step="0.01" name="daily_rate" value="1050" required>
        <select name="status"><option>Active</option><option>Rented</option><option>Out of Service</option></select>
        <select name="office_id"><?php foreach($offices as $o): ?><option value="<?=$o['office_id']?>"><?=htmlspecialchars($o['office_name'])?></option><?php endforeach; ?></select>
        <button>Add Car</button>
      </form>
    </div>
    <div class="tw"><table>
      <thead><tr><th>ID</th><th>Plate</th><th>Model</th><th>Office</th><th>Status</th></tr></thead>
      <tbody><?php mysqli_data_seek($cars_q,0); while($c=mysqli_fetch_assoc($cars_q)): ?><tr>
        <td><?=$c['car_id']?></td><td><?=htmlspecialchars($c['plate_id'])?></td><td><?=htmlspecialchars($c['model'])?></td><td><?=htmlspecialchars($c['office_name'])?></td>
        <td><form method="POST" class="row"><input type="hidden" name="action" value="car_status"><input type="hidden" name="car_id" value="<?=$c['car_id']?>">
          <select name="status"><?php foreach(['Active','Rented','Out of Service'] as $s): ?><option <?=$c['status']===$s?'selected':''?>><?=$s?></option><?php endforeach; ?></select><button>Save</button></form></td>
      </tr><?php endwhile; ?></tbody>
    </table></div>

  <?php elseif ($tab === "customers"): ?>
    <div class="card">
      <form method="POST" class="row">
        <input type="hidden" name="action" value="add_customer">
        <input name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input name="phone" placeholder="Phone" required>
        <input name="license_number" placeholder="License" required>
        <input name="address" placeholder="Address" required>
        <button>Register</button>
      </form>
    </div>
    <div class="tw"><table>
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>License</th><th>Address</th></tr></thead>
      <tbody><?php foreach($customers as $cu): ?><tr>
        <td><?=$cu['customer_id']?></td><td><?=htmlspecialchars($cu['full_name'])?></td><td><?=htmlspecialchars($cu['email'])?></td>
        <td><?=htmlspecialchars($cu['phone'])?></td><td><?=htmlspecialchars($cu['license_number'])?></td><td><?=htmlspecialchars($cu['address'])?></td>
      </tr><?php endforeach; ?></tbody>
    </table></div>

  <?php elseif ($tab === "bookings"): ?>
    <div class="tw"><table>
      <thead><tr><th>#</th><th>Customer</th><th>Car</th><th>Pickup → Return</th><th>Dates</th><th>Total</th><th>Status</th><th>Action</th><th>Pay</th></tr></thead>
      <tbody><?php while($b=mysqli_fetch_assoc($bookings_q)): ?><tr>
        <td><?=$b['reservation_id']?></td><td><?=htmlspecialchars($b['full_name'])?></td><td><?=htmlspecialchars($b['model'])?></td>
        <td><?=htmlspecialchars($b['p_off'])?> → <?=htmlspecialchars($b['r_off'])?></td><td><?=$b['start_date']?>..<?=$b['end_date']?></td><td><?=$b['total_amount']?></td>
        <td><span class="badge <?=htmlspecialchars($b['reservation_status'])?>"><?=$b['reservation_status']?></span></td>
        <td>
          <?php if($b['reservation_status']==='Reserved'): ?>
            <form method="POST" class="row"><input type="hidden" name="action" value="pickup"><input type="hidden" name="reservation_id" value="<?=$b['reservation_id']?>"><input type="hidden" name="car_id" value="<?=$b['car_id']?>"><button>Pick Up</button></form>
            <form method="POST" class="row"><input type="hidden" name="action" value="cancel"><input type="hidden" name="reservation_id" value="<?=$b['reservation_id']?>"><button class="sec">Cancel</button></form>
          <?php elseif($b['reservation_status']==='Picked Up'): ?>
            <form method="POST" class="row"><input type="hidden" name="action" value="return_car"><input type="hidden" name="reservation_id" value="<?=$b['reservation_id']?>"><input type="hidden" name="car_id" value="<?=$b['car_id']?>"><input type="hidden" name="return_office_id" value="<?=$b['return_office_id']?>"><button>Return</button></form>
          <?php else: ?>—<?php endif; ?>
        </td>
        <td><form method="POST" class="row">
          <input type="hidden" name="action" value="pay"><input type="hidden" name="reservation_id" value="<?=$b['reservation_id']?>">
          <input type="number" step="0.01" name="amount" value="<?=$b['total_amount']?>" style="width:80px">
          <select name="payment_method"><option>Card</option><option>Cash</option><option>Online</option></select>
          <select name="payment_status"><option>Paid</option><option>Pending</option><option>Refunded</option></select>
          <button>Pay</button>
        </form></td>
      </tr><?php endwhile; ?></tbody>
    </table></div>

  <?php else: ?>
    <div class="card"><h3>1. Reservations in Period</h3>
      <form method="GET" class="row"><input type="hidden" name="tab" value="reports"><input type="date" name="r1_from" value="<?=$r1_from?>"><input type="date" name="r1_to" value="<?=$r1_to?>"><button>Run</button></form>
      <div class="tw" style="margin-top:8px"><table><thead><tr><th>ID</th><th>Customer</th><th>Car</th><th>Dates</th><th>Status</th><th>Total</th></tr></thead><tbody>
        <?php $q1=mysqli_query($conn,"SELECT r.*,c.full_name,cars.model FROM reservations r JOIN customers c ON r.customer_id=c.customer_id JOIN cars ON r.car_id=cars.car_id WHERE r.start_date<='".mysqli_real_escape_string($conn,$r1_to)."' AND r.end_date>='".mysqli_real_escape_string($conn,$r1_from)."'"); while($x=mysqli_fetch_assoc($q1)): ?>
        <tr><td><?=$x['reservation_id']?></td><td><?=htmlspecialchars($x['full_name'])?></td><td><?=htmlspecialchars($x['model'])?></td><td><?=$x['start_date']?>..<?=$x['end_date']?></td><td><?=$x['reservation_status']?></td><td><?=$x['total_amount']?></td></tr>
        <?php endwhile; ?>
      </tbody></table></div>
    </div>

    <div class="card"><h3>2. Cars Status on Day</h3>
      <form method="GET" class="row"><input type="hidden" name="tab" value="reports"><input type="date" name="r2_day" value="<?=$r2_day?>"><button>Run</button></form>
      <div class="tw" style="margin-top:8px"><table><thead><tr><th>ID</th><th>Plate</th><th>Model</th><th>Status</th></tr></thead><tbody>
        <?php $d=mysqli_real_escape_string($conn,$r2_day); $q2=mysqli_query($conn,"SELECT car_id,plate_id,model,CASE WHEN status='Out of Service' THEN 'Out of Service' WHEN EXISTS(SELECT 1 FROM reservations WHERE car_id=cars.car_id AND reservation_status IN ('Reserved','Picked Up') AND '$d' BETWEEN start_date AND end_date) THEN 'Rented / Reserved on this day' ELSE 'Active / Available' END st FROM cars"); while($x=mysqli_fetch_assoc($q2)): ?>
        <tr><td><?=$x['car_id']?></td><td><?=$x['plate_id']?></td><td><?=htmlspecialchars($x['model'])?></td><td><?=$x['st']?></td></tr>
        <?php endwhile; ?>
      </tbody></table></div>
    </div>

    <div class="card"><h3>3. Customer Reservations</h3>
      <form method="GET" class="row"><input type="hidden" name="tab" value="reports"><input type="number" name="r3_cust" value="<?=$r3_cust?>"><button>Run</button></form>
      <div class="tw" style="margin-top:8px"><table><thead><tr><th>Customer</th><th>Res #</th><th>Car</th><th>Plate</th><th>Dates</th><th>Total</th></tr></thead><tbody>
        <?php $q3=mysqli_query($conn,"SELECT c.full_name,r.reservation_id,r.start_date,r.end_date,r.total_amount,cars.model,cars.plate_id FROM customers c JOIN reservations r ON c.customer_id=r.customer_id JOIN cars ON r.car_id=cars.car_id WHERE c.customer_id=$r3_cust"); while($x=mysqli_fetch_assoc($q3)): ?>
        <tr><td><?=htmlspecialchars($x['full_name'])?></td><td><?=$x['reservation_id']?></td><td><?=htmlspecialchars($x['model'])?></td><td><?=$x['plate_id']?></td><td><?=$x['start_date']?>..<?=$x['end_date']?></td><td><?=$x['total_amount']?></td></tr>
        <?php endwhile; ?>
      </tbody></table></div>
    </div>

    <div class="card"><h3>4. Daily Payments</h3>
      <form method="GET" class="row"><input type="hidden" name="tab" value="reports"><input type="date" name="r4_from" value="<?=$r4_from?>"><input type="date" name="r4_to" value="<?=$r4_to?>"><button>Run</button></form>
      <div class="tw" style="margin-top:8px"><table><thead><tr><th>Date</th><th>Count</th><th>Total</th></tr></thead><tbody>
        <?php $q4=mysqli_query($conn,"SELECT payment_date,COUNT(*) cnt,SUM(amount) tot FROM payments WHERE payment_status='Paid' AND payment_date BETWEEN '".mysqli_real_escape_string($conn,$r4_from)."' AND '".mysqli_real_escape_string($conn,$r4_to)."' GROUP BY payment_date ORDER BY payment_date"); while($x=mysqli_fetch_assoc($q4)): ?>
        <tr><td><?=$x['payment_date']?></td><td><?=$x['cnt']?></td><td><?=$x['tot']?></td></tr>
        <?php endwhile; ?>
      </tbody></table></div>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
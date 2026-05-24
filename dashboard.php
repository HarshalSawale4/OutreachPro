<?php

include "db.php";

// Counts
$total =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM mail_logs")
)['total'];

$delivered =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM mail_logs
WHERE status='Delivered'")
)['total'];

$opened =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM mail_logs
WHERE opened=1")
)['total'];

$replied =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM mail_logs
WHERE replied=1")
)['total'];

$pending =
mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM mail_logs
WHERE status='Pending'")
)['total'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Email Dashboard</title>

<style>

body{
    background:#0f172a;
    color:white;
    font-family:Arial;
    padding:30px;
}

.cards{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:#1e293b;
    padding:25px;
    border-radius:15px;
}

.card h2{
    font-size:35px;
    margin:10px 0;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
}

th,td{
    padding:15px;
    border-bottom:1px solid #334155;
    text-align:left;
}

th{
    background:#111827;
}

.delivered{
    color:#22c55e;
}

.opened{
    color:#3b82f6;
}

.replied{
    color:#eab308;
}

.pending{
    color:#f97316;
}

.failed{
    color:#ef4444;
}

</style>

</head>

<body>

<h1>📧 Cold Mail Dashboard</h1>

<div class="cards">

<div class="card">
<h3>Total Emails</h3>
<h2><?php echo $total; ?></h2>
</div>

<div class="card">
<h3>Delivered</h3>
<h2 class="delivered">
<?php echo $delivered; ?>
</h2>
</div>

<div class="card">
<h3>Opened</h3>
<h2 class="opened">
<?php echo $opened; ?>
</h2>
</div>

<div class="card">
<h3>Replies</h3>
<h2 class="replied">
<?php echo $replied; ?>
</h2>
</div>

<div class="card">
<h3>Pending</h3>
<h2 class="pending">
<?php echo $pending; ?>
</h2>
</div>

</div>

<table>

<tr>
<th>Email</th>
<th>Recruiter</th>
<th>Company</th>
<th>Status</th>
<th>Opened</th>
<th>Reply</th>
<th>Date</th>
</tr>

<?php

$query =
mysqli_query($conn,
"SELECT * FROM mail_logs
ORDER BY id DESC");

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td>
<?php echo $row['email']; ?>
</td>

<td>
<?php echo $row['recruiter_name']; ?>
</td>

<td>
<?php echo $row['company_name']; ?>
</td>

<td>

<?php

if($row['status']=="Delivered"){
    echo "<span class='delivered'>
    Delivered
    </span>";
}

elseif($row['status']=="Failed"){
    echo "<span class='failed'>
    Failed
    </span>";
}

else{
    echo "<span class='pending'>
    Pending
    </span>";
}

?>

</td>

<td>

<?php

if($row['opened']==1){

    echo "👀 Seen";

}else{

    echo "Not Opened";
}

?>

</td>

<td>

<?php

if($row['replied']==1){

    echo "💬 Replied";

}else{

    echo "No Reply";
}

?>

</td>

<td>
<?php echo $row['created_at']; ?>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>
<?php
$conn = new mysqli("localhost","root","","college_event_new");

$sql = "
SELECT e.event_name, a.status, COUNT(*) as total
FROM attendance a
JOIN events e ON a.event_id = e.id
GROUP BY a.event_id, a.status
";

$result = $conn->query($sql);
?>

<table border="1" class="table">
<tr>
    <th>Event</th>
    <th>Status</th>
    <th>Total</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['event_name']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['total']; ?></td>
</tr>
<?php } ?>

</table>